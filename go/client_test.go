package formyl_test

import (
	"bytes"
	"context"
	"encoding/hex"
	"encoding/json"
	"fmt"
	"log"
	"net/http"
	"net/http/httptest"
	"os"
	"strings"
	"testing"

	formyl "github.com/FormylAI/formyl-sdks/go"
	"github.com/FormylAI/formyl-sdks/go/formylapi"
)

// A stand-in for a key, deliberately not shaped like formyl's (so no scan takes it for one).
const testKey = "test-not-a-key-0123456789abcdef"

// The SDK's version, as VERSION holds it.
func version(t *testing.T) string {
	t.Helper()
	b, err := os.ReadFile("VERSION")
	if err != nil {
		t.Fatal(err)
	}
	return strings.TrimSpace(string(b))
}

// A fake API: it records each request's headers and path, and answers getMe.
type fakeAPI struct {
	*httptest.Server
	requests []*http.Request
}

func newFakeAPI(t *testing.T) *fakeAPI {
	t.Helper()
	f := &fakeAPI{}
	f.Server = httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		f.requests = append(f.requests, r.Clone(context.Background()))
		w.Header().Set("Content-Type", "application/json")
		_, _ = w.Write([]byte(`{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","publicId":"w1",` +
			`"name":"fixture","plan":"free"},"role":"member","userId":null}`))
	}))
	t.Cleanup(f.Close)
	return f
}

func (f *fakeAPI) last(t *testing.T) *http.Request {
	t.Helper()
	if len(f.requests) == 0 {
		t.Fatal("the fake API got no request")
	}
	return f.requests[len(f.requests)-1]
}

// No FORMYL_ variable from the shell running the tests.
func cleanEnv(t *testing.T) {
	t.Helper()
	t.Setenv("FORMYL_API_KEY", "")
	t.Setenv("FORMYL_API_URL", "")
}

func TestNewWithoutAKeyFailsNamingFORMYL_API_KEY(t *testing.T) {
	cleanEnv(t)
	client, err := formyl.New()
	if err == nil {
		t.Fatalf("New() with no key: want an error, got a client %v", client)
	}
	if !strings.Contains(err.Error(), "FORMYL_API_KEY") {
		t.Fatalf("the error should name FORMYL_API_KEY: %q", err)
	}
	if _, err := formyl.New(formyl.WithAPIKey("  ")); err == nil || !strings.Contains(err.Error(), "FORMYL_API_KEY") {
		t.Fatalf("New(WithAPIKey(blank)): want an error naming FORMYL_API_KEY, got %v", err)
	}
}

func TestNewReadsTheEnvironment(t *testing.T) {
	cleanEnv(t)
	api := newFakeAPI(t)
	t.Setenv("FORMYL_API_KEY", testKey)
	t.Setenv("FORMYL_API_URL", api.URL+"/")
	client, err := formyl.New()
	if err != nil {
		t.Fatal(err)
	}
	me, _, err := client.GetMe(context.Background()).Execute()
	if err != nil {
		t.Fatal(err)
	}
	if me.Role != "member" {
		t.Fatalf("role: %q", me.Role)
	}
	r := api.last(t)
	if got := r.URL.Path; got != "/v1/me" {
		t.Fatalf("path: %q (FORMYL_API_URL's trailing slash should be dropped)", got)
	}
	if got := r.Header.Get("Authorization"); got != "Bearer "+testKey {
		t.Fatal("Authorization isn't `Bearer <FORMYL_API_KEY>`")
	}
	if got, want := r.Header.Get("User-Agent"), "formyl-go/"+version(t); got != want {
		t.Fatalf("User-Agent: %q, want %q", got, want)
	}
}

func TestOptionsWinOverTheEnvironment(t *testing.T) {
	cleanEnv(t)
	api := newFakeAPI(t)
	t.Setenv("FORMYL_API_KEY", "test-not-a-key-from-the-environment")
	t.Setenv("FORMYL_API_URL", "http://127.0.0.1:1")
	seen := 0
	hc := &http.Client{Transport: roundTripFunc(func(r *http.Request) (*http.Response, error) {
		seen++
		return http.DefaultTransport.RoundTrip(r)
	})}
	client, err := formyl.New(formyl.WithAPIKey(testKey), formyl.WithBaseURL(api.URL), formyl.WithHTTPClient(hc))
	if err != nil {
		t.Fatal(err)
	}
	if _, _, err := client.DefaultAPI.GetMe(context.Background()).Execute(); err != nil {
		t.Fatal(err)
	}
	if seen != 1 {
		t.Fatalf("WithHTTPClient's transport saw %d requests, want 1", seen)
	}
	r := api.last(t)
	if r.Header.Get("Authorization") != "Bearer "+testKey {
		t.Fatal("Authorization isn't `Bearer <WithAPIKey's key>`")
	}
	if got, want := r.Header.Get("User-Agent"), "formyl-go/"+version(t); got != want {
		t.Fatalf("User-Agent: %q, want %q", got, want)
	}
	// The caller's client is left as it was: the bearer is added to a copy.
	if _, ok := hc.Transport.(roundTripFunc); !ok {
		t.Fatal("WithHTTPClient's client was changed")
	}
}

func TestTheBaseURLDefaultsToFormylsAPI(t *testing.T) {
	cleanEnv(t)
	client, err := formyl.New(formyl.WithAPIKey(testKey))
	if err != nil {
		t.Fatal(err)
	}
	if got := client.BaseURL(); got != "https://api.formyl.ai" {
		t.Fatalf("BaseURL(): %q", got)
	}
	url, err := client.GetConfig().ServerURL(0, nil)
	if err != nil || url != "https://api.formyl.ai" {
		t.Fatalf("the generated client's server: %q, %v", url, err)
	}
}

func TestABaseURLThatIsNoHTTPURLFailsNamingIt(t *testing.T) {
	cleanEnv(t)
	t.Setenv("FORMYL_API_KEY", testKey)
	for _, bad := range []string{"api.formyl.ai", "ftp://api.formyl.ai", "https://", "http://exa mple.com"} {
		t.Setenv("FORMYL_API_URL", bad)
		if _, err := formyl.New(); err == nil || !strings.Contains(err.Error(), "FORMYL_API_URL") {
			t.Errorf("FORMYL_API_URL=%q: want an error naming it, got %v", bad, err)
		}
		if _, err := formyl.New(formyl.WithBaseURL(bad)); err == nil || !strings.Contains(err.Error(), "WithBaseURL") {
			t.Errorf("WithBaseURL(%q): want an error naming it, got %v", bad, err)
		}
	}
}

func TestTheKeyIsSentToTheAPIsOriginOnly(t *testing.T) {
	cleanEnv(t)
	other := newFakeAPI(t)
	api := httptest.NewServer(http.HandlerFunc(func(w http.ResponseWriter, r *http.Request) {
		http.Redirect(w, r, other.URL+"/v1/me", http.StatusTemporaryRedirect)
	}))
	t.Cleanup(api.Close)
	client, err := formyl.New(formyl.WithAPIKey(testKey), formyl.WithBaseURL(api.URL))
	if err != nil {
		t.Fatal(err)
	}
	if _, _, err := client.GetMe(context.Background()).Execute(); err != nil {
		t.Fatal(err)
	}
	if got := other.last(t).Header.Get("Authorization"); got != "" {
		t.Fatal("a redirect to another origin carried the key")
	}
}

func TestTheKeyNeverAppearsInTheClientsPrintedForms(t *testing.T) {
	cleanEnv(t)
	client, err := formyl.New(formyl.WithAPIKey(testKey))
	if err != nil {
		t.Fatal(err)
	}
	cfg := client.GetConfig()
	values := map[string]any{
		"client":                      *client,
		"*client":                     client,
		"config":                      *cfg,
		"*config":                     cfg,
		"config.HTTPClient":           *cfg.HTTPClient,
		"*config.HTTPClient":          cfg.HTTPClient,
		"config.HTTPClient.Transport": cfg.HTTPClient.Transport,
		"client.APIClient":            client.APIClient,
	}
	for name, v := range values {
		for _, verb := range []string{"%v", "%+v", "%#v", "%s", "%q", "%x"} {
			out := fmt.Sprintf(verb, v)
			if strings.Contains(out, testKey) || strings.Contains(out, testKey[len("test-"):]) ||
				strings.Contains(out, hex.EncodeToString([]byte(testKey))) {
				t.Errorf("fmt.Sprintf(%q, %s) holds the key", verb, name)
			}
		}
	}
	if out := fmt.Sprint(client); !strings.Contains(out, "https://api.formyl.ai") || !strings.Contains(out, "redacted") {
		t.Errorf("the client's string form should show its base URL and that its key is redacted: %s", out)
	}
}

// The generated client's Debug logs each request and answer; the key is added after that dump, so it isn't logged.
func TestTheKeyIsNotInTheGeneratedClientsDebugLog(t *testing.T) {
	cleanEnv(t)
	api := newFakeAPI(t)
	client, err := formyl.New(formyl.WithAPIKey(testKey), formyl.WithBaseURL(api.URL))
	if err != nil {
		t.Fatal(err)
	}
	var logged bytes.Buffer
	log.SetOutput(&logged)
	t.Cleanup(func() { log.SetOutput(os.Stderr) })
	client.GetConfig().Debug = true
	if _, _, err := client.GetMe(context.Background()).Execute(); err != nil {
		t.Fatal(err)
	}
	if !strings.Contains(logged.String(), "GET /v1/me") {
		t.Fatalf("Debug logged no request: %q", logged.String())
	}
	if strings.Contains(logged.String(), testKey) {
		t.Fatal("Debug's log holds the key")
	}
	if api.last(t).Header.Get("Authorization") != "Bearer "+testKey {
		t.Fatal("Authorization wasn't sent")
	}
}

// ScoreValue is a scalar oneOf (number, boolean or label) that a score may hold as null; the 3.0 copy of the spec
// gives it as allOf + nullable, at two sites. Each must decode "value": null as null, not fail.
func TestAScoreValueOfNullDecodesAtBothSites(t *testing.T) {
	score := `{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","outputId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",` +
		`"caseKey":"c1","trial":1,"scorerId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","scorer":"length","judgeTrial":0,` +
		`"value":%s,"reason":null,"error":null,"source":"upload","tokens":null,"costMicros":null,` +
		`"createdAt":"2026-01-01T00:00:00Z"}`
	var s formylapi.Score
	if err := json.Unmarshal([]byte(fmt.Sprintf(score, "null")), &s); err != nil {
		t.Fatalf("Score with value null: %v", err)
	}
	if !s.Value.IsSet() || s.Value.Get() != nil {
		t.Fatalf("Score.Value: want set and null, got %+v", s.Value.Get())
	}
	if err := json.Unmarshal([]byte(fmt.Sprintf(score, "0.5")), &s); err != nil {
		t.Fatalf("Score with value 0.5: %v", err)
	}
	if v := s.Value.Get(); v == nil || v.Float64 == nil || *v.Float64 != 0.5 {
		t.Fatalf("Score.Value: want 0.5, got %+v", v)
	}

	for _, b := range []bool{true, false} {
		if err := json.Unmarshal([]byte(fmt.Sprintf(score, fmt.Sprint(b))), &s); err != nil {
			t.Fatalf("Score with value %v: %v", b, err)
		}
		if v := s.Value.Get(); v == nil || v.Bool == nil || *v.Bool != b || v.Float64 != nil || v.String != nil {
			t.Fatalf("Score.Value: want %v, got %+v", b, v)
		}
	}

	inner := `{"judgeTrial":0,"value":%s,"reason":null,"error":null}`
	var c formylapi.CaseSideTrialsInnerScoresInner
	if err := json.Unmarshal([]byte(fmt.Sprintf(inner, "null")), &c); err != nil {
		t.Fatalf("CaseSide's trial score with value null: %v", err)
	}
	if !c.Value.IsSet() || c.Value.Get() != nil {
		t.Fatalf("CaseSide's trial score value: want set and null, got %+v", c.Value.Get())
	}
	if err := json.Unmarshal([]byte(fmt.Sprintf(inner, `"good"`)), &c); err != nil {
		t.Fatalf(`CaseSide's trial score with value "good": %v`, err)
	}
	if v := c.Value.Get(); v == nil || v.String == nil || *v.String != "good" {
		t.Fatalf(`CaseSide's trial score value: want "good", got %+v`, v)
	}
}

// generator.yaml's own user agent and package version are the SDK's VERSION too.
func TestTheGeneratedClientCarriesTheSDKsVersion(t *testing.T) {
	if got, want := formylapi.NewConfiguration().UserAgent, "formyl-go/"+version(t); got != want {
		t.Fatalf("generator.yaml's httpUserAgent: %q, want %q", got, want)
	}
	if got := formyl.Version; got != version(t) {
		t.Fatalf("formyl.Version: %q, want VERSION's %q", got, version(t))
	}
}

type roundTripFunc func(*http.Request) (*http.Response, error)

func (f roundTripFunc) RoundTrip(r *http.Request) (*http.Response, error) { return f(r) }

// Microseconds and micro-dollars outgrow 32 bits: every integer the spec gives no format is int64 in the SDK's input.
func TestLargeIntegersDecode(t *testing.T) {
	var p formylapi.ModelPrice
	price := `{"provider":"anthropic","model":"m","calls":3,"unpricedCalls":0,"lastSeenUs":1765000000000000,` +
		`"source":"builtin","price":null,"upcoming":[]}`
	if err := json.Unmarshal([]byte(price), &p); err != nil {
		t.Fatalf("ModelPrice with lastSeenUs 1765000000000000: %v", err)
	}
	if got := fmt.Sprint(*p.LastSeenUs.Get()); got != "1765000000000000" {
		t.Fatalf("lastSeenUs: %s", got)
	}
	var m formylapi.ModelTotals
	totals := `{"calls":100,"costMicros":3000000000,"unpriced":0,"durationUs":2400000000}`
	if err := json.Unmarshal([]byte(totals), &m); err != nil {
		t.Fatalf("ModelTotals with durationUs 2400000000 (40 minutes): %v", err)
	}
	if fmt.Sprint(m.DurationUs) != "2400000000" || fmt.Sprint(m.CostMicros) != "3000000000" {
		t.Fatalf("ModelTotals: %+v", m)
	}
}

// The API's minor versions add optional fields and enum values; an SDK fetched before them must still read the
// answers: an unknown field is kept in AdditionalProperties, and an enum value the SDK doesn't list is kept as it came,
// in the string-based enum type (templates/model_enum.mustache), where IsValid() is false for it
// (generator.yaml: disallowAdditionalPropertiesIfNotPresent).
func TestAnswersFromALaterMinorVersionDecode(t *testing.T) {
	run := `{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","projectId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",` +
		`"name":"nightly","dataset":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","name":"d","version":2},"trials":1,` +
		`"scorers":[],"metadata":{},"git":{"commit":null,"branch":null},"source":"from_a_later_minor",` +
		`"status":"paused_in_a_later_minor","startedAt":"2026-01-01T00:00:00Z","finishedAt":null,` +
		`"promptVersionId":null,"addedInALaterMinor":{"x":1}}`
	var r formylapi.Run
	if err := json.Unmarshal([]byte(run), &r); err != nil {
		t.Fatalf("a Run with a new field and new enum values: %v", err)
	}
	if r.Id != "01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f" || r.Name != "nightly" || r.Dataset.Version != 2 ||
		r.FinishedAt.Get() != nil || r.Trials != 1 {
		t.Fatalf("the known fields: %+v", r)
	}
	if r.Status != formylapi.RunStatus("paused_in_a_later_minor") || r.Source != formylapi.RunSource("from_a_later_minor") {
		t.Fatalf("the new enum values: status %q, source %q", r.Status, r.Source)
	}
	if r.Status.IsValid() || r.Source.IsValid() {
		t.Fatalf("a value the SDK doesn't list must not be valid: status %q, source %q", r.Status, r.Source)
	}
	if !formylapi.RUNSTATUS_FINISHED.IsValid() {
		t.Fatalf("a listed value is valid")
	}
	if _, kept := r.AdditionalProperties["addedInALaterMinor"]; !kept {
		t.Fatalf("the new field isn't in AdditionalProperties: %v", r.AdditionalProperties)
	}
	var status formylapi.RunStatus
	if err := json.Unmarshal([]byte(`"paused_in_a_later_minor"`), &status); err != nil ||
		string(status) != "paused_in_a_later_minor" {
		t.Fatalf("a RunStatus this SDK doesn't list: %q, %v", status, err)
	}
	var me formylapi.Me
	nested := `{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","publicId":"w1","name":"n","plan":"free",` +
		`"addedInALaterMinor":true},"role":"member","userId":null}`
	if err := json.Unmarshal([]byte(nested), &me); err != nil || me.Workspace.Name != "n" {
		t.Fatalf("Me with a new field in its workspace: %v", err)
	}
	// Schemas the spec closes against unknown request fields are open in the SDK's input too (downlevel drops
	// additionalProperties: false): a prompt's model gaining a setting, or a price's rates gaining a kind.
	var pv formylapi.PromptVersion
	version := `{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","promptId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",` +
		`"name":"support","version":3,"kind":"chat","messages":[{"role":"user","content":"hi","cacheHint":"later"}],` +
		`"variables":[],"model":{"provider":"anthropic","model":"m","temperature":0.2,"reasoningEffort":"high"},` +
		`"note":null,"authorMemberId":null,"authorKeyId":null,"createdAt":"2026-01-01T00:00:00Z"}`
	if err := json.Unmarshal([]byte(version), &pv); err != nil {
		t.Fatalf("a PromptVersion whose model has a new setting: %v", err)
	}
	if pv.Model.Model != "m" || pv.Model.Temperature == nil || *pv.Model.Temperature != 0.2 || pv.Version != 3 ||
		len(pv.Messages) != 1 || pv.Messages[0].Content != "hi" {
		t.Fatalf("the PromptVersion's known fields: %+v", pv)
	}
	if pv.Model.AdditionalProperties["reasoningEffort"] != "high" {
		t.Fatalf("the model's new setting isn't in AdditionalProperties: %v", pv.Model.AdditionalProperties)
	}
	var rates formylapi.Rates
	if err := json.Unmarshal([]byte(`{"inputPerMTok":3,"outputPerMTok":15,"audioInputPerMTok":40}`), &rates); err != nil {
		t.Fatalf("Rates with a new kind of rate: %v", err)
	}
	if rates.InputPerMTok != 3 || rates.OutputPerMTok != 15 {
		t.Fatalf("the Rates' known fields: %+v", rates)
	}
	if err := json.Unmarshal([]byte(`"finished"`), &status); err != nil || status != formylapi.RUNSTATUS_FINISHED {
		t.Fatalf("a RunStatus it lists: %q, %v", status, err)
	}
}

// getComparison's 422 is a ComparisonRefused or a GroupRefusal (1.56.0): each body decodes as its own shape, with its
// code and its fields, never as the other.
func TestEachGetComparison422RefusalDecodesAsItsShape(t *testing.T) {
	var r formylapi.GetComparison422Response
	body := `{"error":"dataset_versions_differ","candidates":["019e0000-0000-7000-8000-000000000001"]}`
	if err := json.Unmarshal([]byte(body), &r); err != nil {
		t.Fatalf("dataset_versions_differ: %v", err)
	}
	if c := r.ComparisonRefused; c == nil || r.GroupRefusal != nil || c.Error != "dataset_versions_differ" ||
		len(c.Candidates) != 1 {
		t.Fatalf("dataset_versions_differ: want a ComparisonRefused with its candidate, got %+v", r)
	}

	r = formylapi.GetComparison422Response{}
	if err := json.Unmarshal([]byte(`{"error":"unknown_group_key","groupBy":"lang"}`), &r); err != nil {
		t.Fatalf("unknown_group_key: %v", err)
	}
	if g := r.GroupRefusal; g == nil || r.ComparisonRefused != nil || g.Error != "unknown_group_key" ||
		g.GetGroupBy() != "lang" {
		t.Fatalf("unknown_group_key: want a GroupRefusal with its groupBy, got %+v", r)
	}

	r = formylapi.GetComparison422Response{}
	if err := json.Unmarshal([]byte(`{"error":"too_many_groups","limit":8}`), &r); err != nil {
		t.Fatalf("too_many_groups: %v", err)
	}
	if g := r.GroupRefusal; g == nil || r.ComparisonRefused != nil || g.Error != "too_many_groups" || g.GetLimit() != 8 {
		t.Fatalf("too_many_groups: want a GroupRefusal with its limit, got %+v", r)
	}
}
