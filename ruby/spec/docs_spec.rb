# frozen_string_literal: true

require "stringio"

# Every Ruby example a reader may copy runs as it is: each operation's and each oneOf's in the generated docs
# (templates/api_doc.mustache, partial_oneof_module_doc.mustache), the generated index's (README.mustache), and the
# SDK README's. Each makes the client with Formyl.client, here against a fake API that answers getMe and refuses
# everything else with a 404, as the examples' own rescue reads. A block holding only Gemfile lines is a Gemfile, not
# Ruby to run.
#
# Two run only to a refusal: openapi-generator makes no example of a scalar oneOf (a score's or a verdict's value: a
# number, boolean or label), writing `value: nil`, which the request refuses before anything is sent, as it refuses
# any required field left nil (README.md says so). They are named here, so another such example fails this spec.
RSpec.describe "The docs' examples" do
  nil_values = ["DefaultApi.md: submit_verdict", "DefaultApi.md: upload_scores"]

  pages = [File.join(SDK_ROOT, "README.md"), File.join(SDK_ROOT, "generated/README.md"),
           *Dir[File.join(SDK_ROOT, "generated/docs/*.md")]]
  me = { workspace: { id: "01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f", publicId: "w1a2b3c4d5e6", name: "Acme",
                      plan: "free" }, role: "member", userId: nil }.to_json

  def examples(page)
    File.read(page, encoding: "UTF-8").scan(/^```ruby\n(.*?)^```$/m).flatten
        .reject { |code| code.lines.map(&:strip).reject(&:empty?).all? { |line| line.start_with?("gem ", "#") } }
  end

  def run(code, page)
    saved = $stdout
    $stdout = StringIO.new
    Object.new.instance_eval { binding }.eval(code, page)
    $stdout.string
  ensure
    $stdout = saved
  end

  let(:api) do
    FakeApi.new do |request|
      request.path == "/v1/me" ? [200, {}, me] : [404, {}, '{"error":"not_found","message":"No such thing."}']
    end
  end

  after { api.stop }

  it "are found on every page that has them" do
    expect(examples(File.join(SDK_ROOT, "README.md")).size).to be >= 3
    expect(examples(File.join(SDK_ROOT, "generated/docs/DefaultApi.md")).size).to eq(
      File.read(File.join(SDK_ROOT, "generated/docs/DefaultApi.md")).scan(/^## [a-z_]+$/).size
    )
  end

  def operation(code)
    code[/^ *(?:result = )?client\.([a-z_]+)/, 1]
  end

  pages.each do |page|
    name = page.delete_prefix("#{SDK_ROOT}/")
    it "run as they are on #{name}" do
      with_env("FORMYL_API_KEY" => FakeApi::TEST_KEY, "FORMYL_API_URL" => api.url) do
        examples(page).each_with_index do |code, i|
          if nil_values.include?("#{File.basename(page)}: #{operation(code)}")
            sent = api.requests.size
            expect { run(code, name) }.to raise_error(ArgumentError, "value cannot be nil")
            expect(api.requests.size).to eq(sent)
          else
            expect { run(code, "#{name} example #{i + 1}") }.not_to raise_error
          end
        end
      end
    end
  end

  it "leave a value nil only where the generator can't make one" do
    found = pages.flat_map do |page|
      examples(page).select { |code| code.include?("value: nil") }
                    .map { |code| "#{File.basename(page)}: #{operation(code)}" }
    end
    expect(found).to eq(nil_values)
  end

  it "make the client with Formyl.client, never with the generator's global configuration" do
    pages.each do |page|
      text = File.read(page)
      expect(text).not_to match(/Formyl\.configure|access_token|DefaultApi\.new|YOUR_BEARER_TOKEN/), page
    end
    expect(examples(File.join(SDK_ROOT, "generated/docs/DefaultApi.md"))).to all(include("client = Formyl.client"))
  end

  it "read an answer that isn't a success by its status" do
    with_env("FORMYL_API_KEY" => FakeApi::TEST_KEY, "FORMYL_API_URL" => api.url) do
      out = run(examples(File.join(SDK_ROOT, "generated/docs/DefaultApi.md")).first, "DefaultApi.md")
      expect(out).to include("404")
    end
  end
end
