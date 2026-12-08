package ai.formyl;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertNull;
import static org.junit.jupiter.api.Assertions.assertTrue;

import ai.formyl.api.DefaultApi;
import ai.formyl.client.ApiClient;
import ai.formyl.model.ListScores200Response;
import ai.formyl.model.Score;
import com.fasterxml.jackson.databind.ObjectMapper;
import java.math.BigDecimal;
import java.util.UUID;
import org.junit.jupiter.api.Test;

/**
 * The generated client read without Formyl, as its docs' examples once taught: the generator's own ObjectMapper reads a
 * ScoreValue of every kind (templates/libraries/native/oneof_model.mustache tries a scalar member for its own kind of
 * JSON token only, whatever the mapper's coercion of scalars, which is on by default).
 */
class GeneratedLayerTest {
  private static final String SCORE =
      "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"outputId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20\","
          + "\"caseKey\":\"c1\",\"trial\":1,\"scorerId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21\","
          + "\"scorer\":\"length\",\"judgeTrial\":0,\"value\":VALUE,\"reason\":null,\"error\":null,"
          + "\"source\":\"upload\",\"tokens\":null,\"costMicros\":null,\"createdAt\":\"2026-01-01T00:00:00Z\"}";

  @Test
  void aBareApiClientsMapperReadsEveryKindOfScoreValue() throws Exception {
    ObjectMapper json = new ApiClient().getObjectMapper();
    assertEquals(0, new BigDecimal("0.5").compareTo((BigDecimal) read(json, "0.5").getValue().getActualInstance()));
    assertEquals(0, BigDecimal.ONE.compareTo((BigDecimal) read(json, "1").getValue().getActualInstance()));
    assertEquals("good", read(json, "\"good\"").getValue().getActualInstance());
    assertEquals("0.5", read(json, "\"0.5\"").getValue().getActualInstance(), "a number in a string stays a string");
    assertEquals(Boolean.TRUE, read(json, "true").getValue().getActualInstance());
    assertNull(read(json, "null").getValue());
  }

  @Test
  void aBareDefaultApiReadsScoresFromTheWire() throws Exception {
    String body = "{\"scores\":[" + SCORE.replace("VALUE", "0.5") + "],\"nextCursor\":null}";
    try (FakeApi api = FakeApi.answering(200, body)) {
      ApiClient client = new ApiClient();
      client.updateBaseUri(api.url);
      ListScores200Response scores =
          new DefaultApi(client).listScores(UUID.fromString("01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f"), null, null, null);
      Object value = scores.getScores().get(0).getValue().getActualInstance();
      assertTrue(value instanceof BigDecimal b && b.compareTo(new BigDecimal("0.5")) == 0, String.valueOf(value));
    }
  }

  private static Score read(ObjectMapper json, String value) throws Exception {
    return json.readValue(SCORE.replace("VALUE", value), Score.class);
  }
}
