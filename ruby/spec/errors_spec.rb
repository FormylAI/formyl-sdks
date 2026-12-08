# frozen_string_literal: true

# An answer that isn't a success raises Formyl::ApiError, read by its HTTP status (code), never by its body's shape:
# its body (response_body, as sent) is the type the API documents for that status, which the caller reads once it has
# matched on the status. And a request is checked before it is sent: nothing required is left out or given a default.
RSpec.describe "Errors" do
  dataset_id = "00000000-0000-4000-8000-000000000000"
  run_request = { project: "support", dataset: dataset_id, version: 2, name: "nightly", source: "sdk" }

  def client_of(api)
    Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url)
  end

  def raised(&)
    yield
    raise "no error was raised"
  rescue Formyl::ApiError => e
    e
  end

  it "is a 404 with the error's code in its body" do
    api = FakeApi.answering(404, '{"error":"not_found","message":"No such dataset."}')
    error = raised { client_of(api).get_dataset(dataset_id) }

    expect(error.code).to eq(404)
    body = Formyl::ErrorBody.build_from_hash(JSON.parse(error.response_body, symbolize_names: true))
    expect(body.error).to eq("not_found")
    expect(api.requests.fetch(0).path).to eq("/v1/datasets/#{dataset_id}")
  ensure
    api&.stop
  end

  it "is a 401 when the key is refused" do
    api = FakeApi.answering(401, '{"error":"unauthorized"}')
    expect(raised { client_of(api).get_me }.code).to eq(401)
  ensure
    api&.stop
  end

  it "is a 413 from createRun, its RunLimit read from the body by the caller who matched on the status" do
    api = FakeApi.answering(413, '{"error":"metadata_too_large","limit":65536}')
    error = raised { client_of(api).create_run(Formyl::CreateRunRequest.new(run_request)) }

    expect(error.code).to eq(413)
    limit = Formyl::RunLimit.build_from_hash(JSON.parse(error.response_body, symbolize_names: true))
    expect(limit.error).to eq(Formyl::RunLimitError::METADATA_TOO_LARGE)
    expect(limit.limit).to eq(65_536)
  ensure
    api&.stop
  end

  it "is decided by the status, not by the body's shape" do
    api = FakeApi.answering(404, '{"error":"metadata_too_large","limit":65536}')
    expect(raised { client_of(api).create_run(Formyl::CreateRunRequest.new(run_request)) }.code).to eq(404)
  ensure
    api&.stop
  end

  it "is still the status and the body as sent for a status the operation doesn't list, or a body of no JSON" do
    api = FakeApi.answering(502, "Bad gateway", "Content-Type" => "text/plain")
    error = raised { client_of(api).get_me }
    expect([error.code, error.response_body]).to eq([502, "Bad gateway"])
  ensure
    api&.stop
  end

  it "is an ApiError with no status when the API can't be reached" do
    closed = FakeApi.new
    url = closed.url
    closed.stop
    error = raised { Formyl.client(api_key: FakeApi::TEST_KEY, base_url: url).get_me }
    expect(error.code).to be_nil
    expect(error.message).to include("Connection failed")
  end

  it "refuses a required parameter left out before anything is sent" do
    api = FakeApi.new
    expect { client_of(api).get_dataset(nil) }.to raise_error(ArgumentError, /dataset_id/)
    expect { client_of(api).create_run(nil) }.to raise_error(ArgumentError, /create_run_request/)
    expect(api.requests).to be_empty
  ensure
    api&.stop
  end

  # A request's required fields have no default: one left out is refused when the request is made, never sent as a
  # value the caller didn't choose. An optional field left out isn't sent, except where the spec gives the API's own
  # default (createRun's trials, 1; a case's source, upload), which is then sent as that same value.
  it "never gives a required field a default" do
    %i[dataset version name source].each do |field|
      expect { Formyl::CreateRunRequest.new(run_request.except(field)) }.to raise_error(ArgumentError, /#{field}/)
    end
    expect { Formyl::FinishRunRequest.new({}) }.to raise_error(ArgumentError, /status/)
    expect { Formyl::NewScore.new(case_key: "c1", trial: 1, value: 1) }.to raise_error(ArgumentError, /scorer/)

    sent = Formyl::CreateRunRequest.new(run_request).to_hash
    expect(sent.keys).to contain_exactly(:project, :dataset, :version, :name, :source, :trials)
    expect(sent[:trials]).to eq(1)
  end
end
