# frozen_string_literal: true

require "open3"
require "rbconfig"

# The generated client works without the hand-written Formyl.client: loaded alone (generated/lib, in a process that
# never loads lib/), with its own Configuration, it sends the token and reads an answer, ScoreValue and an enum value
# it doesn't list included.
RSpec.describe "The generated layer, alone" do
  it "has formyl's user agent by default" do
    expect(Formyl::ApiClient.new(Formyl::Configuration.new).default_headers["User-Agent"])
      .to eq("formyl-ruby/#{Formyl::VERSION}")
  end

  scores = '{"scores":[SCORE],"nextCursor":null}'.sub(
    "SCORE",
    '{"id":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f","outputId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e20",' \
    '"caseKey":"c1","trial":1,"scorerId":"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e21","scorer":"length",' \
    '"judgeTrial":0,"value":1,"reason":null,"error":null,"source":"a_later_source","tokens":null,' \
    '"costMicros":null,"createdAt":"2026-01-01T00:00:00Z"}'
  )

  it "calls the API and reads its answer with the generator's own configuration" do
    api = FakeApi.answering(200, scores)
    script = <<~RUBY
      require "formyl"
      raise "the hand-written layer was loaded" if Formyl.respond_to?(:client)
      config = Formyl::Configuration.new
      config.scheme = "http"
      config.host = ARGV.fetch(0)
      config.access_token = ARGV.fetch(1)
      page = Formyl::DefaultApi.new(Formyl::ApiClient.new(config)).list_scores("01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f")
      score = page.scores.fetch(0)
      print [score.value.inspect, score.source, page.next_cursor.inspect, Formyl::VERSION].join(" ")
    RUBY
    host = api.url.delete_prefix("http://")
    out, err, status = Open3.capture3(RbConfig.ruby, "-rbundler/setup", "-I", File.join(SDK_ROOT, "generated/lib"),
                                      "-e", script, host, FakeApi::TEST_KEY, chdir: SDK_ROOT)

    expect(status).to be_success, err
    expect(out).to eq("1.0 unknown_default_open_api nil #{Formyl::VERSION}")
    expect(api.requests.fetch(0).headers["authorization"]).to eq("Bearer #{FakeApi::TEST_KEY}")
    # The generated client's own default user agent is formyl's (generator.yaml: httpUserAgent), as Formyl.client's.
    expect(api.requests.fetch(0).headers["user-agent"]).to eq("formyl-ruby/#{Formyl::VERSION}")
    expect(api.requests.fetch(0).path).to eq("/v1/runs/01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f/scores")
  ensure
    api&.stop
  end
end
