# frozen_string_literal: true

require "pp"

# Formyl.client(api_key:, base_url:), against a fake API. Each spec gives the key and the base URL in code
# (environment_spec.rb covers reading them from FORMYL_API_KEY and FORMYL_API_URL).
RSpec.describe "Formyl.client" do
  me = {
    workspace: { id: "01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f", publicId: "w1a2b3c4d5e6", name: "Acme", plan: "free" },
    role: "member", userId: nil
  }.to_json
  let(:api) { FakeApi.answering(200, me) }

  after { api.stop }

  it "sends the bearer and the user agent to the base URL, and reads the answer" do
    client = Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url)
    answer = client.get_me

    expect(answer).to be_a(Formyl::Me)
    expect(answer.workspace.name).to eq("Acme")
    expect(answer.role).to eq("member")
    expect(answer.user_id).to be_nil
    request = api.requests.fetch(0)
    expect(request.verb).to eq("GET")
    expect(request.path).to eq("/v1/me")
    expect(request.headers["authorization"]).to eq("Bearer #{FakeApi::TEST_KEY}")
    expect(request.headers["user-agent"]).to eq("formyl-ruby/0.1.0")
  end

  it "names the gem's version in the user agent, the version in VERSION" do
    expect(Formyl::VERSION).to eq(File.read(File.join(SDK_ROOT, "VERSION")).strip)
    Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url).get_me
    expect(api.requests.fetch(0).headers["user-agent"]).to eq("formyl-ruby/#{Formyl::VERSION}")
  end

  it "keeps a base URL's path, with or without a trailing slash" do
    Formyl.client(api_key: FakeApi::TEST_KEY, base_url: "#{api.url}/formyl").get_me
    Formyl.client(api_key: FakeApi::TEST_KEY, base_url: "#{api.url}/formyl/").get_me
    Formyl.client(api_key: FakeApi::TEST_KEY, base_url: "#{api.url}/").get_me
    expect(api.requests.map(&:path)).to eq(["/formyl/v1/me", "/formyl/v1/me", "/v1/me"])
  end

  it "is the generated client, with every operation of the API" do
    client = Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url)
    expect(client).to be_a(Formyl::DefaultApi)
    expect(client).to respond_to(:get_me, :list_projects, :create_run, :upload_scores, :get_run_with_http_info)
    expect(client.base_url).to eq(api.url)
  end

  it "never shows the key: not in inspect, to_s, pp, nor its generated client's or configuration's inspect" do
    client = Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url)
    client.get_me # the connection is made and kept

    shown = [client.inspect, client.to_s, client.pretty_inspect, client.api_client.inspect,
             client.api_client.config.inspect, client.api_client.pretty_inspect, client.instance_variables.inspect]
    shown.each { |text| expect(text).not_to include(FakeApi::TEST_KEY) }
    expect(client.inspect).to eq(%(#<Formyl::Client base_url="#{api.url}" api_key=[redacted]>))
    expect(client.to_s).to eq(client.inspect)
  end

  it "never shows the key in an error from a call" do
    failing = FakeApi.answering(401, { error: "unauthorized" }.to_json)
    client = Formyl.client(api_key: FakeApi::TEST_KEY, base_url: failing.url)
    expect { client.get_me }.to raise_error(Formyl::ApiError) { |e|
      expect([e.message, e.inspect, e.full_message]).to all(satisfy { |text| !text.include?(FakeApi::TEST_KEY) })
    }
  ensure
    failing&.stop
  end

  it "never follows a redirect, so the key goes only to the API's address" do
    elsewhere = FakeApi.answering(200, me)
    redirecting = FakeApi.new { |_request| [307, { "Location" => "#{elsewhere.url}/v1/me" }, ""] }
    client = Formyl.client(api_key: FakeApi::TEST_KEY, base_url: redirecting.url)

    expect { client.get_me }.to raise_error(Formyl::ApiError) { |e| expect(e.code).to eq(307) }
    expect(elsewhere.requests).to be_empty
  ensure
    elsewhere&.stop
    redirecting&.stop
  end

  it "makes its own configuration: neither the generator's global default nor another client's" do
    other = FakeApi.answering(200, me)
    first = Formyl.client(api_key: "first-test-value", base_url: api.url)
    second = Formyl.client(api_key: "second-test-value", base_url: other.url)
    first.get_me
    second.get_me

    expect(api.requests.map { |r| r.headers["authorization"] }).to eq(["Bearer first-test-value"])
    expect(other.requests.map { |r| r.headers["authorization"] }).to eq(["Bearer second-test-value"])
    expect(Formyl::Configuration.default.access_token).to be_nil
    expect(Formyl::Configuration.default.access_token_getter).to be_nil
    expect(Formyl::ApiClient.default.config).to equal(Formyl::Configuration.default)
  ensure
    other&.stop
  end
end
