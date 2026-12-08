# frozen_string_literal: true

require "open3"
require "rbconfig"

# Every answer is read as UTF-8, the API's encoding: whatever charset its Content-Type names (none, utf-8, or a wrong
# one) and whatever the process's default encodings are. Errors' bodies too.
RSpec.describe "UTF-8" do
  name = "Café 日本 \u{1F680}"
  me = { workspace: { id: "01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f", publicId: "w1a2b3c4d5e6", name: name, plan: "free" },
         role: "member", userId: nil }.to_json

  ["application/json", "application/json; charset=utf-8", "application/json; charset=iso-8859-1"].each do |type|
    it "reads an answer sent as #{type} as UTF-8" do
      api = FakeApi.answering(200, me, "Content-Type" => type)
      read = Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url).get_me.workspace.name
      expect(read).to eq(name)
      expect(read.encoding).to eq(Encoding::UTF_8)
      expect(read).to be_valid_encoding
    ensure
      api&.stop
    end
  end

  it "reads an error's body as UTF-8" do
    api = FakeApi.answering(404, { error: "not_found", message: name }.to_json)
    Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url).get_me
  rescue Formyl::ApiError => e
    expect(e.response_body.encoding).to eq(Encoding::UTF_8)
    expect(JSON.parse(e.response_body)["message"]).to eq(name)
  ensure
    api&.stop
  end

  # A process whose default encodings (external and internal) are ISO-8859-1, as under a Latin-1 locale.
  it "reads an answer as UTF-8 in a process whose default encoding isn't" do
    api = FakeApi.answering(200, me, "Content-Type" => "application/json")
    script = <<~RUBY
      raise "the defaults are UTF-8" if Encoding.default_external == Encoding::UTF_8
      read = Formyl.client.get_me.workspace.name
      print [Encoding.default_external, Encoding.default_internal, read.encoding, read.unpack1("H*")].join(" ")
    RUBY
    env = { "FORMYL_API_KEY" => FakeApi::TEST_KEY, "FORMYL_API_URL" => api.url, "LANG" => "C", "LC_ALL" => "C" }
    out, err, status = Open3.capture3(env, RbConfig.ruby, "-E", "ISO-8859-1:ISO-8859-1", "-rbundler/setup",
                                      "-rformyl", "-e", script, chdir: SDK_ROOT)
    expect(status).to be_success, err
    expect(out).to eq("ISO-8859-1 ISO-8859-1 UTF-8 #{name.unpack1("H*")}")
  ensure
    api&.stop
  end
end
