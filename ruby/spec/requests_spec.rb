# frozen_string_literal: true

# What a call sends: its body as the API's JSON, times in RFC 3339 (in the body and in the query), and a list in the
# query as its key repeated.
RSpec.describe "Requests" do
  run_id = "01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f"
  let(:api) { FakeApi.answering(200, '{"outputs":[]}') }
  let(:client) { Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url) }

  after { api.stop }

  it "sends a body's times in RFC 3339, in UTC, with a fraction only when there is one" do
    started = Time.utc(2026, 1, 1)
    outputs = [
      Formyl::CompletedOutput.new(case_key: "c1", trial: 1, status: "ok", outcome: 4, started_at: started,
                                  finished_at: started + 1.5, metrics: { latency_ms: 12 }),
      Formyl::CompletedOutput.new(case_key: "c2", trial: 1, status: "error", error: "timeout",
                                  started_at: Time.new(2026, 1, 1, 1, 0, 0, "+01:00"), finished_at: started + 30)
    ]
    client.complete_outputs(run_id, "test-idempotency-1", Formyl::CompleteOutputsRequest.new(outputs: outputs))

    request = api.requests.fetch(0)
    expect([request.verb, request.path]).to eq(["PUT", "/v1/runs/#{run_id}/outputs"])
    expect(request.headers["idempotency-key"]).to eq("test-idempotency-1")
    expect(request.headers["content-type"]).to eq("application/json")
    expect(JSON.parse(request.body)).to eq(
      "outputs" => [
        { "caseKey" => "c1", "trial" => 1, "status" => "ok", "outcome" => 4, "startedAt" => "2026-01-01T00:00:00Z",
          "finishedAt" => "2026-01-01T00:00:01.500000Z", "metrics" => { "latency_ms" => 12 } },
        { "caseKey" => "c2", "trial" => 1, "status" => "error", "error" => "timeout",
          "startedAt" => "2026-01-01T00:00:00Z", "finishedAt" => "2026-01-01T00:00:30Z" }
      ]
    )
    expect(outputs[1].started_at.utc_offset).to eq(3600) # the caller's time isn't changed
  end

  it "sends a time in the query in RFC 3339" do
    overview = FakeApi.answering(404, '{"error":"not_found"}')
    from = Time.new(2026, 1, 1, 1, 0, 0, "+01:00")
    expect do
      Formyl.client(api_key: FakeApi::TEST_KEY, base_url: overview.url).get_overview(from: from, to: from + 3600)
    end.to raise_error(Formyl::ApiError)
    expect(overview.requests.fetch(0).path)
      .to eq("/v1/overview?from=2026-01-01T00%3A00%3A00Z&to=2026-01-01T01%3A00%3A00Z")
  ensure
    overview&.stop
  end

  it "sends a list in the query as its key repeated, as the API reads it" do
    runs = %w[1f 20 21].map { |end_of_id| "01a24468-bca6-7d6e-9c1f-3a5b7c9d0e#{end_of_id}" }
    refusing = FakeApi.answering(404, '{"error":"not_found"}')
    expect do
      Formyl.client(api_key: FakeApi::TEST_KEY, base_url: refusing.url).get_comparison(runs[0], runs[1..])
    end.to raise_error(Formyl::ApiError)
    expect(refusing.requests.fetch(0).path)
      .to eq("/v1/comparisons?baseline=#{runs[0]}&candidate=#{runs[1]}&candidate=#{runs[2]}")
  ensure
    refusing&.stop
  end

  it "sends a request's optional fields only when given, and a null it was given as null" do
    refusing = FakeApi.answering(404, '{"error":"not_found"}')
    client = Formyl.client(api_key: FakeApi::TEST_KEY, base_url: refusing.url)
    [{ project: "support", name: "d" }, { project: "support", name: "d", description: nil }].each do |fields|
      expect { client.create_dataset(Formyl::CreateDatasetRequest.new(fields)) }.to raise_error(Formyl::ApiError)
    end
    expect(refusing.requests.map { |r| JSON.parse(r.body) }).to eq(
      [{ "project" => "support", "name" => "d" }, { "project" => "support", "name" => "d", "description" => nil }]
    )
  ensure
    refusing&.stop
  end
end
