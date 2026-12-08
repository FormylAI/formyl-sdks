package ai.formyl;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertTrue;

import java.io.File;
import java.nio.charset.StandardCharsets;
import java.util.List;
import java.util.concurrent.TimeUnit;
import org.junit.jupiter.api.Test;

/**
 * An answer is read as UTF-8 whatever the JVM's default charset: before JDK 18 that is the locale's (US-ASCII under
 * LANG=C), and the generated client decoded bodies with it (templates/libraries/native/api.mustache).
 */
class CharsetTest {
  private static final String TEXT = "Café — 日本 ’";

  @Test
  void anAnswerReadsAsUtf8WhateverTheDefaultCharset() throws Exception {
    String me = FakeApi.ME.replace("\"fixture\"", "\"" + TEXT + "\"");
    try (FakeApi ok = FakeApi.answering(200, me);
        FakeApi missing = FakeApi.answering(404, "{\"error\":\"" + TEXT + "\"}")) {
      String java = System.getProperty("java.home") + File.separator + "bin" + File.separator + "java";
      Process p =
          new ProcessBuilder(
                  List.of(
                      java,
                      "-Dfile.encoding=ISO-8859-1",
                      "-Dsun.jnu.encoding=ISO-8859-1",
                      "-cp",
                      System.getProperty("java.class.path"),
                      CharsetProbe.class.getName(),
                      ok.url,
                      missing.url))
              .redirectErrorStream(true)
              .start();
      String out = new String(p.getInputStream().readAllBytes(), StandardCharsets.UTF_8);
      assertTrue(p.waitFor(60, TimeUnit.SECONDS), "the probe didn't end");
      assertEquals(0, p.exitValue(), out);
      String escaped = CharsetProbe.escape(TEXT);
      assertEquals("charset ISO-8859-1\nname " + escaped + "\nerror " + escaped, out.strip());
    }
  }
}
