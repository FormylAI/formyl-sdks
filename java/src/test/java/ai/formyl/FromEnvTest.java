package ai.formyl;

import static ai.formyl.FakeApi.TEST_KEY;
import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.api.Assertions.assertTrue;

import java.io.File;
import java.nio.charset.StandardCharsets;
import java.util.HashMap;
import java.util.List;
import java.util.Map;
import java.util.concurrent.TimeUnit;
import java.util.function.Function;
import org.junit.jupiter.api.Test;

/**
 * Formyl.fromEnv(), reading FORMYL_API_KEY and FORMYL_API_URL. A JVM can't change its own environment, so the
 * builder's reading is tested with an environment given as a map, and fromEnv() itself in a child JVM whose environment
 * is set (FromEnvProbe).
 */
class FromEnvTest {
  private static Function<String, String> env(String key, String url) {
    Map<String, String> vars = new HashMap<>();
    if (key != null) vars.put("FORMYL_API_KEY", key);
    if (url != null) vars.put("FORMYL_API_URL", url);
    return vars::get;
  }

  @Test
  void withoutAKeyItFailsNamingTheVariable() {
    for (String missing : new String[] {null, "", "   "}) {
      IllegalStateException e =
          assertThrows(IllegalStateException.class, () -> Formyl.builder().buildFrom(env(missing, null)));
      assertTrue(e.getMessage().contains("FORMYL_API_KEY"), "the error should name FORMYL_API_KEY: " + e.getMessage());
    }
  }

  @Test
  void withAKeyAndNoUrlTheApiIsFormyls() {
    assertEquals("https://api.formyl.ai", Formyl.builder().buildFrom(env(TEST_KEY, null)).baseUrl());
    assertEquals("https://api.formyl.ai", Formyl.builder().buildFrom(env(TEST_KEY, "")).baseUrl());
    assertEquals("https://api.formyl.ai", Formyl.builder().buildFrom(env(TEST_KEY, "  ")).baseUrl());
  }

  @Test
  void aUrlThatIsNoHttpUrlFailsNamingTheVariable() {
    for (String bad : new String[] {"api.formyl.ai", "ftp://api.formyl.ai", "https://", "http://exa mple.com"}) {
      IllegalStateException e =
          assertThrows(IllegalStateException.class, () -> Formyl.builder().buildFrom(env(TEST_KEY, bad)), bad);
      assertTrue(e.getMessage().contains("FORMYL_API_URL"), "FORMYL_API_URL=" + bad + ": " + e.getMessage());
    }
  }

  @Test
  void aKeyAnHttpHeaderCannotCarryFailsNamingTheVariable() {
    IllegalStateException e =
        assertThrows(
            IllegalStateException.class, () -> Formyl.builder().buildFrom(env("test-not-a-key\r\nX: y", null)));
    assertTrue(e.getMessage().contains("FORMYL_API_KEY") && !e.getMessage().contains("X: y"), e.getMessage());
  }

  @Test
  void theBuildersValuesWinOverTheEnvironmentsAndWhatItLeavesOutComesFromIt() throws Exception {
    try (FakeApi api = FakeApi.start()) {
      Formyl.builder()
          .apiKey(TEST_KEY)
          .baseUrl(api.url)
          .buildFrom(env("test-not-a-key-from-the-environment", "http://127.0.0.1:1"))
          .getMe();
      assertTrue(("Bearer " + TEST_KEY).equals(api.last().header("authorization")), "apiKey didn't win");

      Formyl.builder().buildFrom(env("test-not-a-key-from-the-environment", api.url)).getMe();
      assertTrue(
          "Bearer test-not-a-key-from-the-environment".equals(api.last().header("authorization")),
          "the builder didn't read FORMYL_API_KEY");
    }
  }

  /** fromEnv() in a JVM of its own, whose environment holds only what each case sets. */
  @Test
  void fromEnvReadsTheProcesssEnvironment() throws Exception {
    Probe noKey = probe(null, null);
    assertEquals(1, noKey.exit, noKey.out);
    assertTrue(noKey.out.contains("FORMYL_API_KEY"), "the error should name FORMYL_API_KEY: " + noKey.out);

    Probe badUrl = probe(TEST_KEY, "ftp://api.formyl.ai");
    assertEquals(1, badUrl.exit, badUrl.out);
    assertTrue(badUrl.out.contains("FORMYL_API_URL"), badUrl.out);

    Probe noUrl = probe(TEST_KEY, null);
    assertEquals(0, noUrl.exit, noUrl.out);
    assertEquals("base https://api.formyl.ai", noUrl.out.strip());

    try (FakeApi api = FakeApi.start()) {
      Probe called = probe(TEST_KEY, api.url + "/");
      assertEquals(0, called.exit, called.out);
      assertEquals("base " + api.url + "\nrole member", called.out.strip());
      FakeApi.Request r = api.last();
      assertEquals("/v1/me", r.path(), "FORMYL_API_URL's trailing slash should be dropped");
      assertTrue(("Bearer " + TEST_KEY).equals(r.header("authorization")), "Authorization isn't the key's");
      assertEquals("formyl-java/" + FakeApi.version(), r.header("user-agent"));
    }
  }

  private record Probe(int exit, String out) {}

  private static Probe probe(String key, String url) throws Exception {
    String java = System.getProperty("java.home") + File.separator + "bin" + File.separator + "java";
    ProcessBuilder pb =
        new ProcessBuilder(
                List.of(java, "-cp", System.getProperty("java.class.path"), FromEnvProbe.class.getName()))
            .redirectErrorStream(true);
    pb.environment().keySet().removeIf(name -> name.startsWith("FORMYL_"));
    if (key != null) pb.environment().put("FORMYL_API_KEY", key);
    if (url != null) pb.environment().put("FORMYL_API_URL", url);
    Process p = pb.start();
    String out = new String(p.getInputStream().readAllBytes(), StandardCharsets.UTF_8);
    assertTrue(p.waitFor(60, TimeUnit.SECONDS), "the probe didn't end");
    return new Probe(p.exitValue(), out);
  }
}
