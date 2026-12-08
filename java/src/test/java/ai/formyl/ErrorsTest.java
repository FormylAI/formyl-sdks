package ai.formyl;

import static ai.formyl.FakeApi.TEST_KEY;
import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertThrows;
import static org.junit.jupiter.api.Assertions.assertTrue;

import ai.formyl.client.ApiException;
import ai.formyl.model.CompletedOutput;
import ai.formyl.model.CreateRunRequest;
import ai.formyl.model.ErrorBody;
import ai.formyl.model.FinishRunRequest;
import ai.formyl.model.NewRunSource;
import ai.formyl.model.NewScore;
import ai.formyl.model.RunLimit;
import com.fasterxml.jackson.databind.JsonNode;
import com.fasterxml.jackson.databind.ObjectMapper;
import java.util.UUID;
import org.junit.jupiter.api.Test;

/**
 * An answer that isn't a success is an ApiException holding its HTTP status (getCode()) and its body as sent
 * (getResponseBody()): a caller branches on the status, and reads the body as the type the API documents for it.
 */
class ErrorsTest {
  private static final UUID UNKNOWN = UUID.fromString("00000000-0000-4000-8000-000000000000");

  private static Formyl client(FakeApi api) {
    return Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url).build();
  }

  @Test
  void a404IsItsStatusWithTheErrorsCodeInItsBody() throws Exception {
    try (FakeApi api = FakeApi.answering(404, "{\"error\":\"not_found\"}")) {
      Formyl formyl = client(api);
      ApiException e = assertThrows(ApiException.class, () -> formyl.getDataset(UNKNOWN));
      assertEquals(404, e.getCode());
      ErrorBody body = formyl.apiClient().getObjectMapper().readValue(e.getResponseBody(), ErrorBody.class);
      assertEquals("not_found", body.getError());
    }
  }

  @Test
  void a401IsItsStatus() throws Exception {
    try (FakeApi api = FakeApi.answering(401, "{\"error\":\"unauthorized\"}")) {
      Formyl formyl = client(api);
      ApiException e = assertThrows(ApiException.class, formyl::getMe);
      assertEquals(401, e.getCode());
      ErrorBody body = formyl.apiClient().getObjectMapper().readValue(e.getResponseBody(), ErrorBody.class);
      assertEquals("unauthorized", body.getError());
    }
  }

  /** createRun's 413 is a RunLimit, read from the body by the caller who branched on the status. */
  @Test
  void a413IsItsStatusWithItsRunLimitInItsBody() throws Exception {
    try (FakeApi api = FakeApi.answering(413, "{\"error\":\"metadata_too_large\",\"limit\":65536}")) {
      Formyl formyl = client(api);
      CreateRunRequest request =
          new CreateRunRequest().dataset(UNKNOWN.toString()).version(1L).name("r").source(NewRunSource.SDK);
      ApiException e = assertThrows(ApiException.class, () -> formyl.createRun(request));
      assertEquals(413, e.getCode());
      RunLimit limit = formyl.apiClient().getObjectMapper().readValue(e.getResponseBody(), RunLimit.class);
      assertEquals(RunLimit.ErrorEnum.METADATA_TOO_LARGE, limit.getError());
      assertEquals(65536L, limit.getLimit());
    }
  }

  /** A status the operation doesn't list, and a body of no documented shape, are still the status and the body. */
  @Test
  void anyOtherStatusOrBodyIsStillItsStatus() throws Exception {
    try (FakeApi api = FakeApi.answering(500, "{\"error\":\"internal\"}")) {
      ApiException e = assertThrows(ApiException.class, client(api)::getMe);
      assertEquals(500, e.getCode());
    }
    try (FakeApi api = FakeApi.answering(404, "<html>not json</html>")) {
      ApiException e = assertThrows(ApiException.class, () -> client(api).getDataset(UNKNOWN));
      assertEquals(404, e.getCode());
      assertEquals("<html>not json</html>", e.getResponseBody());
    }
  }

  /** A required parameter left null is refused before anything is sent. */
  @Test
  void aRequiredParameterLeftOutIsRefusedBeforeTheCall() throws Exception {
    try (FakeApi api = FakeApi.start()) {
      ApiException e = assertThrows(ApiException.class, () -> client(api).getDataset((UUID) null));
      assertTrue(e.getMessage().contains("datasetId"), e.getMessage());
      assertEquals(null, e.getResponseHeaders(), "no answer: nothing was sent");
      assertTrue(api.requests().isEmpty());
    }
  }

  /**
   * A request body's required field the caller forgot is sent as null, which the API refuses: never a default that
   * would make it a valid request the caller didn't mean (an enum's first value, a zero, false, an empty list).
   */
  @Test
  void aRequiredFieldLeftOutIsSentAsNullNotAsADefault() throws Exception {
    ObjectMapper json =
        Formyl.builder().apiKey(TEST_KEY).baseUrl("https://api.formyl.ai").build().apiClient().getObjectMapper();
    JsonNode run = json.valueToTree(new CreateRunRequest());
    for (String field : new String[] {"dataset", "version", "name", "source"}) {
      assertTrue(run.has(field) && run.get(field).isNull(), "CreateRunRequest." + field + ": " + run);
    }
    JsonNode finish = json.valueToTree(new FinishRunRequest());
    assertTrue(finish.get("status").isNull(), "FinishRunRequest.status: " + finish);
    JsonNode score = json.valueToTree(new NewScore());
    for (String field : new String[] {"caseKey", "trial", "scorer"}) {
      assertTrue(score.get(field).isNull(), "NewScore." + field + ": " + score);
    }
    JsonNode output = json.valueToTree(new CompletedOutput());
    for (String field : new String[] {"caseKey", "trial", "status", "startedAt", "finishedAt"}) {
      assertTrue(output.get(field).isNull(), "CompletedOutput." + field + ": " + output);
    }

    // And on the wire.
    try (FakeApi api = FakeApi.answering(400, "{\"error\":\"invalid_body\"}")) {
      ApiException e = assertThrows(ApiException.class, () -> client(api).createRun(new CreateRunRequest()));
      assertEquals(400, e.getCode());
      JsonNode sent = json.readTree(api.last().body());
      assertTrue(sent.get("source").isNull() && sent.get("version").isNull(), sent.toString());
    }
  }
}
