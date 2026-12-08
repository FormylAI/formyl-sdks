package ai.formyl;

import static ai.formyl.FakeApi.TEST_KEY;
import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertNull;
import static org.junit.jupiter.api.Assertions.assertTrue;

import ai.formyl.model.ApiKey;
import ai.formyl.model.CaseSideTrialsInnerScoresInner;
import ai.formyl.model.Me;
import ai.formyl.model.ModelPrice;
import ai.formyl.model.ModelTotals;
import ai.formyl.model.PromptVersion;
import ai.formyl.model.Rates;
import ai.formyl.model.Run;
import ai.formyl.model.RunDetail;
import ai.formyl.model.RunSource;
import ai.formyl.model.RunStatus;
import ai.formyl.model.Score;
import ai.formyl.model.ScoreValue;
import com.fasterxml.jackson.databind.ObjectMapper;
import java.math.BigDecimal;
import java.util.UUID;
import org.junit.jupiter.api.Test;

/**
 * The generated models read the API's answers as they are and as they will be: nulls in both of the 3.0 input's
 * nullable forms, integers past 32 bits, and fields and enum values added by later minor versions of the API. Each is
 * read with the client's own ObjectMapper, the one every operation reads its answer with.
 */
class DecodeTest {
  private static final ObjectMapper JSON =
      Formyl.builder().apiKey(TEST_KEY).baseUrl("https://api.formyl.ai").build().apiClient().getObjectMapper();

  private static final String SCORE =
      "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"outputId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20\","
          + "\"caseKey\":\"c1\",\"trial\":1,\"scorerId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21\","
          + "\"scorer\":\"length\",\"judgeTrial\":0,\"value\":VALUE,\"reason\":null,\"error\":null,"
          + "\"source\":\"upload\",\"tokens\":null,\"costMicros\":null,\"createdAt\":\"2026-01-01T00:00:00Z\"}";

  private static final String TRIAL_SCORE = "{\"judgeTrial\":0,\"value\":VALUE,\"reason\":null,\"error\":null}";

  /**
   * ScoreValue is a scalar oneOf (number, boolean or label) that a score may hold as null; the 3.0 copy of the spec
   * gives it as allOf + nullable, at two sites. Each reads null as null, and each of the three kinds of value as
   * itself (templates/libraries/native/oneof_model.mustache, and the client's ObjectMapper coercing no scalar).
   */
  @Test
  void aScoreValueOfNullANumberAStringOrABooleanDecodesAtBothSites() throws Exception {
    Object[][] cases = {
      {"null", null},
      {"0.5", new BigDecimal("0.5")},
      {"1", new BigDecimal("1")},
      {"\"good\"", "good"},
      {"true", Boolean.TRUE},
      {"false", Boolean.FALSE},
    };
    for (Object[] c : cases) {
      String json = (String) c[0];
      Score score = JSON.readValue(SCORE.replace("VALUE", json), Score.class);
      assertSame(c[1], score.getValue(), "Score.value " + json);
      CaseSideTrialsInnerScoresInner trial =
          JSON.readValue(TRIAL_SCORE.replace("VALUE", json), CaseSideTrialsInnerScoresInner.class);
      assertSame(c[1], trial.getValue(), "CaseSide's trial score value " + json);
    }
  }

  private static void assertSame(Object want, ScoreValue got, String what) {
    if (want == null) {
      assertNull(got, what);
      return;
    }
    Object actual = got.getActualInstance();
    if (want instanceof BigDecimal w) {
      assertTrue(actual instanceof BigDecimal a && a.compareTo(w) == 0, what + ": " + actual);
    } else {
      assertEquals(want, actual, what);
    }
  }

  /** Microseconds and micro-dollars outgrow 32 bits: every integer the spec gives no format is a Long. */
  @Test
  void integersPast32BitsDecode() throws Exception {
    ModelPrice price =
        JSON.readValue(
            "{\"provider\":\"anthropic\",\"model\":\"m\",\"calls\":3,\"unpricedCalls\":0,"
                + "\"lastSeenUs\":1765000000000000,\"source\":\"builtin\",\"price\":null,\"upcoming\":[]}",
            ModelPrice.class);
    assertEquals(1_765_000_000_000_000L, price.getLastSeenUs());
    assertNull(price.getPrice(), "a price of null (allOf + nullable, an object)");
    // A 40-minute call, and 3,000 dollars, in micro-units.
    ModelTotals totals =
        JSON.readValue(
            "{\"calls\":100,\"costMicros\":3000000000,\"unpriced\":0,\"durationUs\":2400000000}", ModelTotals.class);
    assertEquals(2_400_000_000L, totals.getDurationUs());
    assertEquals(3_000_000_000L, totals.getCostMicros());
  }

  /** An optional field the API answers as null reads as present and null, apart from one it leaves out. */
  @Test
  void nullsInOptionalAndRequiredFieldsDecode() throws Exception {
    ApiKey key =
        JSON.readValue(
            "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"name\":\"k\",\"prefix\":\"p\",\"scopes\":[\"read\"],"
                + "\"projectId\":null,\"createdBy\":null,\"createdByRole\":null,\"createdAt\":\"2026-01-01T00:00:00Z\","
                + "\"lastUsedAt\":null,\"revokedAt\":null}",
            ApiKey.class);
    assertNull(key.getLastUsedAt());
    assertNull(key.getProjectId());
    assertTrue(key.getCreatedByRole_JsonNullable().isPresent(), "createdByRole: null, answered");
    assertNull(key.getCreatedByRole());
  }

  /**
   * The API's minor versions add optional fields and enum values; an SDK fetched before them must still read the
   * answers. A field this SDK doesn't know is ignored (the client's ObjectMapper doesn't fail on unknown properties),
   * and an enum value it doesn't list reads as the enum's UNKNOWN_DEFAULT_OPEN_API (generator.yaml:
   * enumUnknownDefaultCase), the nullable enums' included.
   */
  @Test
  void answersFromALaterMinorVersionDecode() throws Exception {
    Run run =
        JSON.readValue(
            "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"projectId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20\","
                + "\"name\":\"nightly\",\"dataset\":{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21\",\"name\":\"d\","
                + "\"version\":2},\"trials\":1,\"scorers\":[],\"metadata\":{},"
                + "\"git\":{\"commit\":null,\"branch\":null},\"source\":\"from_a_later_minor\","
                + "\"status\":\"paused_in_a_later_minor\","
                + "\"startedAt\":\"2026-01-01T00:00:00Z\",\"finishedAt\":null,\"promptVersionId\":null,"
                + "\"addedInALaterMinor\":{\"x\":1}}",
            Run.class);
    assertEquals(UUID.fromString("01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f"), run.getId());
    assertEquals("nightly", run.getName());
    assertEquals(2L, run.getDataset().getVersion());
    assertEquals(1L, run.getTrials());
    assertNull(run.getFinishedAt());
    assertTrue(run.getPromptVersionId_JsonNullable().isPresent(), "promptVersionId: null, answered");
    assertNull(run.getPromptVersionId());
    assertEquals(RunStatus.UNKNOWN_DEFAULT_OPEN_API, run.getStatus());
    assertEquals(RunSource.UNKNOWN_DEFAULT_OPEN_API, run.getSource());
    assertEquals(RunStatus.UNKNOWN_DEFAULT_OPEN_API, JSON.readValue("\"paused_in_a_later_minor\"", RunStatus.class));
    assertEquals(RunStatus.FINISHED, JSON.readValue("\"finished\"", RunStatus.class), "a RunStatus it lists");

    Me me =
        JSON.readValue(
            "{\"workspace\":{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"publicId\":\"w1\",\"name\":\"n\","
                + "\"plan\":\"free\",\"addedInALaterMinor\":true},\"role\":\"member\",\"userId\":null}",
            Me.class);
    assertEquals("n", me.getWorkspace().getName());

    // A nullable enum: its new value isn't read as null, which the API's null means.
    ApiKey key =
        JSON.readValue(
            "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"name\":\"k\",\"prefix\":\"p\",\"scopes\":[\"read\","
                + "\"a_later_scope\"],\"projectId\":null,\"createdBy\":null,\"createdByRole\":\"auditor\","
                + "\"createdAt\":\"2026-01-01T00:00:00Z\",\"lastUsedAt\":null,\"revokedAt\":null}",
            ApiKey.class);
    assertEquals(ApiKey.CreatedByRoleEnum.UNKNOWN_DEFAULT_OPEN_API, key.getCreatedByRole());
    assertEquals(ai.formyl.model.Scope.UNKNOWN_DEFAULT_OPEN_API, key.getScopes().get(1));

    // Schemas the spec closes against unknown request fields are open in the SDK's input too (downlevel drops
    // additionalProperties: false): a prompt's model gaining a setting, a message a hint, a price's rates a kind.
    PromptVersion version =
        JSON.readValue(
            "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"promptId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20\","
                + "\"name\":\"support\",\"version\":3,\"kind\":\"chat\",\"messages\":[{\"role\":\"user\","
                + "\"content\":\"hi\",\"cacheHint\":\"later\"}],\"variables\":[],\"model\":{\"provider\":\"anthropic\","
                + "\"model\":\"m\",\"temperature\":0.2,\"reasoningEffort\":\"high\"},\"note\":null,"
                + "\"authorMemberId\":null,\"authorKeyId\":null,\"createdAt\":\"2026-01-01T00:00:00Z\"}",
            PromptVersion.class);
    assertEquals("m", version.getModel().getModel());
    assertEquals(0, new BigDecimal("0.2").compareTo(version.getModel().getTemperature()));
    assertEquals(3L, version.getVersion());
    assertEquals("hi", version.getMessages().get(0).getContent());

    Rates rates = JSON.readValue("{\"inputPerMTok\":3,\"outputPerMTok\":15,\"audioInputPerMTok\":40}", Rates.class);
    assertEquals(0, new BigDecimal(3).compareTo(rates.getInputPerMTok()));
    assertEquals(0, new BigDecimal(15).compareTo(rates.getOutputPerMTok()));
  }

  /** The same, through an operation: getRun reads a grown answer from the wire. */
  @Test
  void anOperationReadsAGrownAnswer() throws Exception {
    String body =
        "{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"projectId\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20\","
            + "\"name\":\"nightly\",\"dataset\":{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21\",\"name\":\"d\","
            + "\"version\":2},\"trials\":1,\"scorers\":[],\"metadata\":{},\"git\":{\"commit\":null,\"branch\":null},"
            + "\"source\":\"sdk\",\"status\":\"queued_in_a_later_minor\",\"startedAt\":\"2026-01-01T00:00:00Z\","
            + "\"finishedAt\":null,\"promptVersionId\":null,\"addedInALaterMinor\":[1,2]}";
    try (FakeApi api = FakeApi.answering(200, body)) {
      Formyl formyl = Formyl.builder().apiKey(TEST_KEY).baseUrl(api.url).build();
      RunDetail run = formyl.getRun(UUID.fromString("01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f"));
      assertEquals(RunStatus.UNKNOWN_DEFAULT_OPEN_API, run.getStatus());
      assertEquals(RunSource.SDK, run.getSource());
      assertTrue(run.getPromptVersionId_JsonNullable().isPresent(), "promptVersionId: null, answered");
      assertNull(run.getPromptVersionId());
    }
  }
}
