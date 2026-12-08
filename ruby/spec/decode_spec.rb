# frozen_string_literal: true

# The generated models read the API's answers as they are and as they will be: nulls in both of the 3.0 input's
# nullable forms, integers past 32 bits, numbers past a double's ordinary range, and fields and enum values added by
# later minor versions of the API. Each is read as an operation reads its answer (ApiClient#convert_to_type, on JSON
# parsed with symbol keys), and the last through an operation, from the wire.
RSpec.describe "Decoding answers" do
  score = '{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","outputId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",' \
          '"caseKey":"c1","trial":1,"scorerId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","scorer":"length",' \
          '"judgeTrial":0,"value":VALUE,"reason":null,"error":null,"source":"upload","tokens":null,' \
          '"costMicros":null,"createdAt":"2026-01-01T00:00:00Z"}'
  trial_score = '{"judgeTrial":0,"value":VALUE,"reason":null,"error":null}'
  run = '{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","projectId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",' \
        '"name":"nightly","dataset":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","name":"d","version":2,' \
        '"addedInALaterMinor":"x"},"trials":1,"scorers":[],"metadata":{},"git":{"commit":null,"branch":null},' \
        '"source":"SOURCE","status":"STATUS","startedAt":"2026-01-01T00:00:00Z","finishedAt":null,' \
        '"promptVersionId":null,"addedInALaterMinor":{"status":"finished","name":"not the run\'s",' \
        '"list":[{"id":1},[2]]}}'
  api_key = '{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","name":"k","prefix":"p","scopes":SCOPES,' \
            '"projectId":null,"createdBy":null,"createdByRole":ROLE,"createdAt":"2026-01-01T00:00:00Z",' \
            '"lastUsedAt":null,"revokedAt":null}'

  def decode(json, type)
    Formyl::ApiClient.new.convert_to_type(JSON.parse(json, symbolize_names: true), type)
  end

  # ScoreValue is a scalar oneOf (number, boolean or label) that a score may hold as null; the 3.0 copy of the spec
  # gives it as allOf + nullable, at two sites. Each reads null as nil, a number as a Float (JSON's `1` too), a label
  # as a String and a boolean as itself.
  {
    "null" => nil, "0.5" => 0.5, "1" => 1.0, "0" => 0.0, "1765000000000000" => 1.765e15, "1e30" => 1e30,
    "1e-30" => 1e-30, "-2.5e-300" => -2.5e-300, '"good"' => "good", '"0.5"' => "0.5", "true" => true,
    "false" => false
  }.each do |json, want|
    it "reads a score's value of #{json} as #{want.inspect} at both sites" do
      [decode(score.sub("VALUE", json), "Score").value,
       decode(trial_score.sub("VALUE", json), "CaseSideTrialsInnerScoresInner").value].each do |value|
        expect(value).to eq(want)
        expect(value.class).to eq(want.class)
      end
    end
  end

  it "reads the API's numbers as Floats, past and below a double's everyday range" do
    rates = decode('{"inputPerMTok":1e30,"outputPerMTok":1e-30,"cachedInputPerMTok":0.2}', "Rates")
    expect([rates.input_per_m_tok, rates.output_per_m_tok, rates.cached_input_per_m_tok]).to eq([1e30, 1e-30, 0.2])
    expect(decode('{"inputPerMTok":3,"outputPerMTok":15}', "Rates").input_per_m_tok).to eql(3.0)
  end

  # A bound the spec gives (a length, a range, a pattern) is the API's to check on a request; an answer is never refused
  # for one, so a later API that moves it (a price past today's maximum, a longer ID) is still read
  # (templates/partial_model_generic.mustache).
  it "reads an answer holding a value past a bound the spec gives" do
    expect(decode('{"inputPerMTok":20000,"outputPerMTok":-1}', "Rates").input_per_m_tok).to eq(20_000.0)
    me = decode('{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","publicId":"w1","name":"n",' \
                '"plan":"free"},"role":"member","userId":null}', "Me")
    expect(me.workspace.public_id).to eq("w1")
    expect(decode(score.sub("VALUE", "1").sub('"trial":1', '"trial":0'), "Score").trial).to eq(0)
  end

  it "sends a score's value as the JSON value it holds" do
    [0.5, 1, true, false, "good"].each do |value|
      body = Formyl::NewScore.new(case_key: "c1", trial: 1, scorer: "length", value: value).to_hash
      expect(JSON.parse(body.to_json)["value"]).to eq(value)
    end
  end

  it "reads integers past 32 bits: microseconds and micro-dollars" do
    price = decode('{"provider":"anthropic","model":"m","calls":3,"unpricedCalls":0,' \
                   '"lastSeenUs":1765000000000000,"source":"builtin","price":null,"upcoming":[]}', "ModelPrice")
    expect(price.last_seen_us).to eq(1_765_000_000_000_000)
    expect(price.price).to be_nil
    # A 40-minute call, and 3,000 dollars, in micro-units.
    totals = decode('{"calls":100,"costMicros":3000000000,"unpriced":0,"durationUs":2400000000}', "ModelTotals")
    expect([totals.duration_us, totals.cost_micros]).to eq([2_400_000_000, 3_000_000_000])
  end

  it "reads null in a nullable field, required or optional, as nil, and keeps it when written" do
    key = decode(api_key.sub("SCOPES", '["read"]').sub("ROLE", "null"), "ApiKey")
    expect([key.last_used_at, key.project_id, key.revoked_at, key.created_by_role]).to all(be_nil)
    expect(key.to_hash).to include(createdByRole: nil, lastUsedAt: nil)

    run_answer = decode(run.sub("SOURCE", "sdk").sub("STATUS", "running"), "Run")
    expect([run_answer.finished_at, run_answer.prompt_version_id]).to all(be_nil)
  end

  # The API's minor versions add optional fields and enum values; an SDK fetched before them must still read the
  # answers. A field this SDK doesn't know is skipped, whatever it holds, and an enum value it doesn't list reads as
  # the enum's UNKNOWN_DEFAULT_OPEN_API, "unknown_default_open_api" (generator.yaml: enumUnknownDefaultCase, and
  # RESOLVE_INLINE_ENUMS for the enums the spec writes inline), in a field, a nullable field and a list.
  it "reads an answer from a later minor version of the API" do
    grown = decode(run.sub("SOURCE", "from_a_later_minor").sub("STATUS", "paused_in_a_later_minor"), "Run")
    expect(grown.id).to eq("01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f")
    expect(grown.name).to eq("nightly")
    expect(grown.dataset.version).to eq(2)
    expect(grown.status).to eq(Formyl::RunStatus::UNKNOWN_DEFAULT_OPEN_API)
    expect(grown.source).to eq(Formyl::RunSource::UNKNOWN_DEFAULT_OPEN_API)
    expect(grown.status).to eq("unknown_default_open_api")
    expect(decode('"finished"', "RunStatus")).to eq(Formyl::RunStatus::FINISHED)

    me = decode('{"workspace":{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","publicId":"w1a2b3c4d5e6","name":"n",' \
                '"plan":"free","addedInALaterMinor":true},"role":"member","userId":null}', "Me")
    expect(me.workspace.name).to eq("n")

    # A nullable enum's new value isn't read as nil, which the API's null means; a list's new value isn't refused.
    key = decode(api_key.sub("SCOPES", '["read","a_later_scope"]').sub("ROLE", '"auditor"'), "ApiKey")
    expect(key.created_by_role).to eq(Formyl::ApiKeyCreatedByRole::UNKNOWN_DEFAULT_OPEN_API)
    expect(key.scopes).to eq([Formyl::Scope::READ, Formyl::Scope::UNKNOWN_DEFAULT_OPEN_API])

    # An enum the spec writes inline (a score's source) as well.
    expect(decode(score.sub("VALUE", "1").sub('"upload"', '"a_later_source"'), "Score").source)
      .to eq(Formyl::ScoreSource::UNKNOWN_DEFAULT_OPEN_API)
  end

  # Every model holding an output's status (ok or error) types it as Formyl::OutputStatus, not as a class named after
  # the query parameter that first had those values (generator.yaml: schemaMappings).
  it "types an output's status as Formyl::OutputStatus, wherever it is" do
    expect(Formyl::CompletedOutput.openapi_types[:status]).to eq(:OutputStatus)
    expect(Formyl::CaseSideTrialsInner.openapi_types[:status]).to eq(:OutputStatus)
    expect(Formyl::Output.openapi_types[:status]).to eq(:OutputStatus)
    models = Formyl.constants.map { |c| Formyl.const_get(c) }.select { |k| k.respond_to?(:openapi_types) }
    named_after_a_parameter = models.flat_map do |model|
      model.openapi_types.values.grep(/Parameter\z/).map { |type| "#{model.name}: #{type}" }
    end
    expect(named_after_a_parameter).to eq([])
    expect(decode('"error"', "OutputStatus")).to eq(Formyl::OutputStatus::ERROR)
  end

  # Schemas the spec closes against unknown request fields are open in the SDK's input (downlevel drops
  # additionalProperties: false): a prompt's model gaining a setting, a message a hint, a price's rates a kind.
  it "reads a prompt version whose model gained a setting, and rates that gained a kind" do
    version = decode('{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","promptId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",' \
                     '"name":"support","version":3,"kind":"chat","messages":[{"role":"user","content":"hi",' \
                     '"cacheHint":"later"}],"variables":[],"model":{"provider":"anthropic","model":"m",' \
                     '"temperature":0.2,"reasoningEffort":"high"},"note":null,"authorMemberId":null,' \
                     '"authorKeyId":null,"createdAt":"2026-01-01T00:00:00Z"}', "PromptVersion")
    expect(version.model.model).to eq("m")
    expect(version.model.temperature).to eq(0.2)
    expect(version.version).to eq(3)
    expect(version.messages[0].content).to eq("hi")

    rates = decode('{"inputPerMTok":3,"outputPerMTok":15,"audioInputPerMTok":40}', "Rates")
    expect([rates.input_per_m_tok, rates.output_per_m_tok]).to eq([3.0, 15.0])
  end

  it "reads a grown answer through an operation, from the wire" do
    body = run.sub("SOURCE", "sdk").sub("STATUS", "queued_in_a_later_minor")
              .sub('"promptVersionId":null', '"promptVersionId":null,' \
                                             '"outputs":{"total":3,"completed":3,"errors":1,"later":0}')
    api = FakeApi.answering(200, body)
    client = Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url)
    answer = client.get_run("01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f")

    expect(answer).to be_a(Formyl::RunDetail)
    expect(answer.status).to eq(Formyl::RunStatus::UNKNOWN_DEFAULT_OPEN_API)
    expect(answer.source).to eq(Formyl::RunSource::SDK)
    expect(answer.prompt_version_id).to be_nil
    expect(answer.outputs.errors).to eq(1)
    expect(answer.started_at).to eq(Time.utc(2026, 1, 1))
  ensure
    api&.stop
  end
end
