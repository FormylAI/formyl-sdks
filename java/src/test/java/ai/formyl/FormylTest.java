package ai.formyl;

import static ai.formyl.FakeApi.TEST_KEY;
import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertFalse;
import static org.junit.jupiter.api.Assertions.assertNotNull;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.api.Assertions.assertTrue;

import ai.formyl.api.DefaultApi;
import ai.formyl.client.ApiException;
import ai.formyl.model.Me;
import ai.formyl.model.Role;
import java.net.http.HttpClient;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.List;
import java.util.regex.Matcher;
import java.util.regex.Pattern;
import org.junit.jupiter.api.Test;

/**
 * The client made with Formyl.builder(), against a fake API. Every test gives the key and the base URL in code, so the
 * shell's FORMYL_ variables don't matter here (FromEnvTest covers reading them).
 */
class FormylTest {
  @Test
  void aCallSendsTheBearerAndTheUserAgentToTheBaseUrl() throws Exception {
    try (FakeApi api = FakeApi.start()) {
      Formyl formyl = Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url + "/").build();
      Me me = formyl.getMe();
      assertEquals(Role.MEMBER, me.getRole());
      assertEquals("fixture", me.getWorkspace().getName());
      FakeApi.Request r = api.last();
      assertEquals("GET", r.method());
      assertEquals("/v1/me", r.path(), "the base URL's trailing slash is dropped");
      assertTrue(("Bearer " + TEST_KEY).equals(r.header("authorization")), "Authorization isn't `Bearer <key>`");
      assertEquals("formyl-java/" + FakeApi.version(), r.header("user-agent"));
      assertEquals(api.url, formyl.baseUrl());
    }
  }

  @Test
  void aBaseUrlWithAPathKeepsIt() throws Exception {
    try (FakeApi api = FakeApi.start()) {
      Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url + "/behind/a/proxy/").build().getMe();
      assertEquals("/behind/a/proxy/v1/me", api.last().path());
    }
  }

  @Test
  void theHttpClientGivenSendsTheRequests() throws Exception {
    try (FakeApi api = FakeApi.start()) {
      Formyl formyl =
          Formyl.builder()
              .apiKey(TEST_KEY)
              .baseUrl(api.url)
              .httpClient(http -> http.version(HttpClient.Version.HTTP_1_1))
              .build();
      formyl.getMe();
      FakeApi.Request r = api.last();
      assertTrue(("Bearer " + TEST_KEY).equals(r.header("authorization")), "Authorization isn't `Bearer <key>`");
      assertEquals("formyl-java/" + FakeApi.version(), r.header("user-agent"));

      // A builder's settings can't be seen on the wire, but a proxy on a closed port never reaches the API: the call
      // fails, and the fake API gets nothing. So the caller's setup is the one used.
      java.net.ProxySelector dead = java.net.ProxySelector.of(new java.net.InetSocketAddress("127.0.0.1", 1));
      Formyl viaProxy = Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url).httpClient(http -> http.proxy(dead)).build();
      int before = api.requests().size();
      assertThrows(ApiException.class, viaProxy::getMe, "the caller's setup (a dead proxy) wasn't used");
      assertEquals(before, api.requests().size());
    }
  }

  @Test
  void aBlankApiKeyFailsNamingIt() {
    for (String blank : new String[] {"", "  ", null}) {
      IllegalArgumentException e =
          assertThrows(
              IllegalArgumentException.class,
              () -> Formyl.builder().apiKey(blank).baseUrl("https://api.formyl.ai").build());
      assertTrue(e.getMessage().contains("apiKey") && e.getMessage().contains("FORMYL_API_KEY"), e.getMessage());
    }
  }

  @Test
  void aKeyAnHttpHeaderCannotCarryFailsWithoutShowingIt() {
    IllegalArgumentException e =
        assertThrows(
            IllegalArgumentException.class,
            () -> Formyl.builder().apiKey("test-not-a-key\nsecond-line").baseUrl("https://api.formyl.ai").build());
    assertTrue(e.getMessage().contains("apiKey") && !e.getMessage().contains("second-line"), e.getMessage());
  }

  @Test
  void aBaseUrlThatIsNoHttpUrlFailsNamingIt() {
    for (String bad :
        new String[] {
          "api.formyl.ai", "ftp://api.formyl.ai", "https://", "http://exa mple.com", "https://api.formyl.ai?x=1",
          "https://api.formyl.ai#top", "", " ", null
        }) {
      IllegalArgumentException e =
          assertThrows(
              IllegalArgumentException.class,
              () -> Formyl.builder().apiKey(TEST_KEY).baseUrl(bad).build(),
              "baseUrl(" + bad + ")");
      assertTrue(e.getMessage().contains("baseUrl"), "baseUrl(" + bad + "): " + e.getMessage());
    }
    // The URL isn't repeated: one with a password or a token in it would land in a log. (Put together here, so no
    // literal in the file looks like an email address.)
    String withCredentials = "https://someone:hunter2-secret" + '@' + "api.formyl.ai";
    IllegalArgumentException e =
        assertThrows(
            IllegalArgumentException.class,
            () -> Formyl.builder().apiKey(TEST_KEY).baseUrl(withCredentials).build());
    assertTrue(e.getMessage().contains("baseUrl") && !e.getMessage().contains("hunter2"), e.getMessage());
  }

  /** A redirect isn't followed, whatever the caller's client would do: the key goes to the API's address only. */
  @Test
  void theKeyIsSentToTheApisOriginOnly() throws Exception {
    try (FakeApi other = FakeApi.start(); FakeApi api = FakeApi.redirecting(other.url + "/v1/me")) {
      java.util.function.Consumer<HttpClient.Builder> following =
          http -> http.followRedirects(HttpClient.Redirect.ALWAYS);
      for (boolean follow : new boolean[] {false, true}) {
        Formyl.Builder builder = Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url);
        if (follow) builder.httpClient(following);
        ApiException e = assertThrows(ApiException.class, builder.build()::getMe);
        assertEquals(307, e.getCode(), "the redirect is the answer");
        assertNotNull(api.last().header("authorization"), "the API's own origin got no key");
        assertTrue(other.requests().isEmpty(), "the redirect was followed to another origin");
      }
    }
  }

  @Test
  void theKeyNeverAppearsInTheClientsPrintedForms() {
    Formyl formyl = Formyl.builder().apiKey(TEST_KEY).baseUrl("https://api.formyl.ai").build();
    Formyl.Builder builder = Formyl.builder().apiKey(TEST_KEY);
    List<String> forms =
        List.of(
            formyl.toString(),
            builder.toString(),
            String.valueOf(formyl.apiClient()),
            String.valueOf(formyl.apiClient().getRequestInterceptor()));
    for (String out : forms) {
      assertFalse(
          out.contains(TEST_KEY) || out.contains(TEST_KEY.substring(5)), "a printed form holds the key: " + out);
    }
    String shown = formyl.toString();
    assertTrue(shown.contains("https://api.formyl.ai") && shown.contains("redacted"), shown);
    assertTrue(builder.toString().contains("redacted"), builder.toString());
  }

  @Test
  void theDefaultBaseUrlIsFormylsApi() {
    assertEquals("https://api.formyl.ai", Formyl.DEFAULT_BASE_URL);
  }

  /** VERSION, pom.xml's version, generator.yaml's and Formyl.VERSION (the user agent's) are one. */
  @Test
  void theSdksVersionIsOneEverywhere() throws Exception {
    String version = FakeApi.version();
    assertEquals(version, Formyl.VERSION, "Formyl.VERSION isn't VERSION's");
    Pattern pom =
        Pattern.compile(
            "<artifactId>formyl</artifactId>\\s*(?:<!--.*?-->\\s*)?<version>([^<]+)</version>", Pattern.DOTALL);
    Matcher m = pom.matcher(Files.readString(Path.of("pom.xml")));
    assertTrue(m.find(), "pom.xml has no version for ai.formyl:formyl");
    assertEquals(version, m.group(1), "pom.xml's version isn't VERSION's");
    // generator.yaml generates the client in formyl's repository; a copy of the SDK without it builds all the same.
    Path generatorYaml = Path.of("generator.yaml");
    if (Files.exists(generatorYaml)) {
      String generator = Files.readString(generatorYaml);
      assertTrue(generator.contains("artifactVersion: " + version + "\n"), "generator.yaml's artifactVersion");
    }
  }

  /** A call's own headers (each operation takes a map of them) don't replace the key or the user agent. */
  @Test
  void aCallsOwnHeadersKeepTheKeyAndTheUserAgent() throws Exception {
    try (FakeApi api = FakeApi.start()) {
      Formyl formyl = Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url).build();
      formyl.getMe(java.util.Map.of("Authorization", "Bearer something-else", "User-Agent", "other", "X-Extra", "1"));
      FakeApi.Request r = api.last();
      assertTrue(("Bearer " + TEST_KEY).equals(r.header("authorization")), "a call's header replaced the key");
      assertEquals("formyl-java/" + FakeApi.version(), r.header("user-agent"));
      assertEquals("1", r.header("x-extra"));
    }
  }

  /** searchTraces has 13 optional parameters: its request object sends the ones set, and only those. */
  @Test
  void aRequestObjectSendsOnlyTheParametersItSets() throws Exception {
    try (FakeApi api = FakeApi.answering(400, "{\"error\":\"project_required\"}")) {
      Formyl formyl = Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url).build();
      DefaultApi.APISearchTracesRequest request =
          DefaultApi.APISearchTracesRequest.newBuilder().project("support").limit(5L).build();
      ApiException e = assertThrows(ApiException.class, () -> formyl.searchTraces(request));
      assertEquals(400, e.getCode());
      assertEquals("/v1/traces?project=support&limit=5", api.last().path());
    }
  }

  /**
   * Over plain http (a local API, or one behind a proxy) a request is HTTP/1.1: the JDK's client would otherwise ask to
   * upgrade it to HTTP/2 (`Upgrade: h2c`), which a proxy may refuse or never answer. Over https, HTTP/2 is agreed in
   * TLS, as the JDK does by default.
   */
  @Test
  void aPlainHttpRequestAsksForNoUpgrade() throws Exception {
    try (FakeApi api = FakeApi.start()) {
      Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url).build().getMe();
      Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url).httpClient(http -> {}).build().getMe();
      for (FakeApi.Request r : api.requests()) {
        assertEquals(null, r.header("upgrade"), "an http request asked to upgrade");
        assertEquals(null, r.header("http2-settings"), "an http request sent HTTP2-Settings");
      }
      assertEquals(2, api.requests().size());
    }
  }
}

