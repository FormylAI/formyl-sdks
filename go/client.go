// Package formyl is formyl's API client for Go.
//
// New makes a client from FORMYL_API_KEY and FORMYL_API_URL, or from options. Every operation of formyl's public API
// is a method of the client, from the generated package formylapi, whose types its requests and answers are:
//
//	client, err := formyl.New()
//	if err != nil {
//		log.Fatal(err)
//	}
//	me, _, err := client.GetMe(ctx).Execute()
package formyl

import (
	_ "embed"
	"errors"
	"fmt"
	"net"
	"net/http"
	"net/url"
	"os"
	"strings"

	"github.com/FormylAI/formyl-sdks/go/formylapi"
)

//go:embed VERSION
var versionFile string

// Version is the SDK's version. Every request carries it as `User-Agent: formyl-go/<Version>`.
var Version = strings.TrimSpace(versionFile)

// DefaultBaseURL is formyl's API, used when neither WithBaseURL nor FORMYL_API_URL gives another.
const DefaultBaseURL = "https://api.formyl.ai"

// Client calls formyl's public API: the generated client (formylapi.APIClient), its operations promoted, so
// client.GetMe(ctx) is client.DefaultAPI.GetMe(ctx). Every request carries the key as `Authorization: Bearer <key>`,
// to the API's origin only, and the key appears in none of the client's printed forms.
type Client struct {
	*formylapi.APIClient
	*formylapi.DefaultAPIService

	baseURL string
}

// Option sets how New makes a client.
type Option func(*settings)

type settings struct {
	key, keyFrom         string
	baseURL, baseURLFrom string
	httpClient           *http.Client
}

// WithAPIKey gives the API key, in place of FORMYL_API_KEY.
func WithAPIKey(key string) Option {
	return func(s *settings) { s.key, s.keyFrom = key, "WithAPIKey" }
}

// WithBaseURL gives the API's base URL, in place of FORMYL_API_URL (DefaultBaseURL when neither is given).
func WithBaseURL(baseURL string) Option {
	return func(s *settings) { s.baseURL, s.baseURLFrom = baseURL, "WithBaseURL" }
}

// WithHTTPClient gives the http.Client requests go through (its transport, timeout, proxy). New uses a copy, with
// the key added by a transport wrapped around the client's own; the client given is left as it is.
func WithHTTPClient(client *http.Client) Option {
	return func(s *settings) { s.httpClient = client }
}

// New makes a client. The key is WithAPIKey's, or FORMYL_API_KEY's (required: without one, New fails, naming it); the
// base URL is WithBaseURL's, or FORMYL_API_URL's, or DefaultBaseURL.
func New(opts ...Option) (*Client, error) {
	s := settings{
		key: os.Getenv("FORMYL_API_KEY"), keyFrom: "FORMYL_API_KEY",
		baseURL: os.Getenv("FORMYL_API_URL"), baseURLFrom: "FORMYL_API_URL",
	}
	for _, opt := range opts {
		opt(&s)
	}

	key := strings.TrimSpace(s.key)
	if key == "" {
		if s.keyFrom == "WithAPIKey" {
			return nil, errors.New("formyl: WithAPIKey was given an empty key; give a key, or leave it out to read FORMYL_API_KEY")
		}
		return nil, errors.New("formyl: FORMYL_API_KEY is not set; set it to a formyl API key, or pass formyl.WithAPIKey")
	}

	raw := strings.TrimSpace(s.baseURL)
	if raw == "" {
		raw = DefaultBaseURL
	}
	base, err := url.Parse(raw)
	if err != nil || (base.Scheme != "https" && base.Scheme != "http") || base.Host == "" || base.Hostname() == "" ||
		base.User != nil || base.RawQuery != "" || base.Fragment != "" {
		// The URL itself isn't repeated: one with a password or token in it would land in a log.
		return nil, fmt.Errorf("formyl: %s is not an http or https URL with a host (such as %s)", s.baseURLFrom, DefaultBaseURL)
	}
	baseURL := strings.TrimRight(base.String(), "/")

	cfg := formylapi.NewConfiguration()
	cfg.Servers = formylapi.ServerConfigurations{{URL: baseURL, Description: "formyl's API"}}
	cfg.UserAgent = "formyl-go/" + Version
	if s.httpClient != nil {
		hc := *s.httpClient
		cfg.HTTPClient = &hc
	}
	// With no http.Client given, the generated client makes its own (a copy of http.DefaultClient, with its redirect
	// policy); either way cfg.HTTPClient is the SDK's own copy, and the key goes in through its transport, so it is in
	// no field of the configuration.
	api := formylapi.NewAPIClient(cfg)
	cfg.HTTPClient.Transport = &bearer{base: cfg.HTTPClient.Transport, origin: origin(base), key: key}

	return &Client{APIClient: api, DefaultAPIService: api.DefaultAPI, baseURL: baseURL}, nil
}

// BaseURL is the API's base URL the client calls.
func (c *Client) BaseURL() string { return c.baseURL }

// String shows the client's base URL, never its key.
func (c Client) String() string {
	return fmt.Sprintf("formyl.Client{BaseURL: %q, APIKey: [redacted]}", c.baseURL)
}

// GoString is String, for %#v.
func (c Client) GoString() string { return c.String() }

// bearer adds `Authorization: Bearer <key>` to each request to the API's origin that has none (a redirect elsewhere
// gets no key), then sends it through the transport it wraps.
type bearer struct {
	base   http.RoundTripper
	origin string
	key    string
}

func (b *bearer) RoundTrip(r *http.Request) (*http.Response, error) {
	base := b.base
	if base == nil {
		base = http.DefaultTransport
	}
	if r.Header.Get("Authorization") != "" || origin(r.URL) != b.origin {
		return base.RoundTrip(r)
	}
	r = r.Clone(r.Context()) // a RoundTripper doesn't change the request it is given
	r.Header.Set("Authorization", "Bearer "+b.key)
	return base.RoundTrip(r)
}

// Format prints the transport, whatever the verb, without its key.
func (b bearer) Format(f fmt.State, _ rune) {
	_, _ = fmt.Fprintf(f, "formyl.bearer{origin: %q, key: [redacted]}", b.origin)
}

// origin is a URL's scheme and host, its port given even when it's the scheme's default.
func origin(u *url.URL) string {
	scheme := strings.ToLower(u.Scheme)
	port := u.Port()
	if port == "" {
		port = map[string]string{"http": "80", "https": "443"}[scheme]
	}
	return scheme + "://" + net.JoinHostPort(strings.ToLower(u.Hostname()), port)
}
