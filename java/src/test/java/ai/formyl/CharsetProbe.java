package ai.formyl;

import ai.formyl.client.ApiException;
import ai.formyl.model.ErrorBody;
import java.nio.charset.Charset;
import java.util.UUID;

/**
 * CharsetTest's child JVM, started with a default charset that isn't UTF-8: reads an answer's text and an error's body
 * from the fake APIs whose URLs it is given, and prints them with every non-ASCII character escaped (so its own output's
 * charset doesn't matter), after the default charset it ran with.
 */
public final class CharsetProbe {
  public static void main(String[] args) throws Exception {
    System.out.println("charset " + Charset.defaultCharset().name());
    Formyl ok = Formyl.builder().apiKey(FakeApi.TEST_KEY).baseUrl(args[0]).build();
    System.out.println("name " + escape(ok.getMe().getWorkspace().getName()));
    Formyl missing = Formyl.builder().apiKey(FakeApi.TEST_KEY).baseUrl(args[1]).build();
    try {
      missing.getDataset(UUID.fromString("00000000-0000-4000-8000-000000000000"));
    } catch (ApiException e) {
      ErrorBody body = ok.apiClient().getObjectMapper().readValue(e.getResponseBody(), ErrorBody.class);
      System.out.println("error " + escape(body.getError()));
    }
  }

  static String escape(String s) {
    StringBuilder out = new StringBuilder();
    s.chars().forEach(c -> out.append(c < 0x80 ? String.valueOf((char) c) : String.format("\\u%04x", c)));
    return out.toString();
  }
}
