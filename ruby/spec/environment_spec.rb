# frozen_string_literal: true

# Formyl.client reading FORMYL_API_KEY and FORMYL_API_URL, and refusing what it can't use, naming where it came from
# (the variable or the argument) and never showing the key.
RSpec.describe "Formyl.client's settings" do
  let(:api) { FakeApi.answering(200, { role: "member", userId: nil, workspace: workspace }.to_json) }
  let(:workspace) { { id: "01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f", publicId: "w1a2b3c4d5e6", name: "n", plan: "free" } }

  after { api.stop }

  [nil, ""].each do |missing|
    it "fails naming FORMYL_API_KEY when it is #{missing.nil? ? "unset" : "empty"}" do
      with_env("FORMYL_API_KEY" => missing, "FORMYL_API_URL" => api.url) do
        expect { Formyl.client }.to raise_error(ArgumentError, /FORMYL_API_KEY/)
      end
    end
  end

  it "fails naming api_key: when it is given empty, though FORMYL_API_KEY is set" do
    with_env("FORMYL_API_KEY" => FakeApi::TEST_KEY) do
      expect { Formyl.client(api_key: "") }.to raise_error(ArgumentError, /api_key:/)
    end
  end

  [nil, ""].each do |url|
    it "uses https://api.formyl.ai when FORMYL_API_URL is #{url.nil? ? "unset" : "empty"}" do
      with_env("FORMYL_API_KEY" => FakeApi::TEST_KEY, "FORMYL_API_URL" => url) do
        expect(Formyl.client.base_url).to eq("https://api.formyl.ai")
      end
    end
  end

  it "reads the process's FORMYL_API_KEY and FORMYL_API_URL" do
    with_env("FORMYL_API_KEY" => FakeApi::TEST_KEY, "FORMYL_API_URL" => api.url) do
      Formyl.client.get_me
    end
    expect(api.requests.fetch(0).headers["authorization"]).to eq("Bearer #{FakeApi::TEST_KEY}")
  end

  it "takes what it is given over the environment, and what it isn't given from it" do
    with_env("FORMYL_API_KEY" => "env-test-value", "FORMYL_API_URL" => "http://127.0.0.1:9") do
      Formyl.client(api_key: FakeApi::TEST_KEY, base_url: api.url).get_me
      Formyl.client(base_url: api.url).get_me
      expect(Formyl.client(api_key: FakeApi::TEST_KEY).base_url).to eq("http://127.0.0.1:9")
    end
    expect(api.requests.map { |r| r.headers["authorization"] })
      .to eq(["Bearer #{FakeApi::TEST_KEY}", "Bearer env-test-value"])
  end

  [
    "api.formyl.ai", "ftp://api.formyl.ai", "https://", "https:///v1", "https://api.formyl.ai?x=1",
    "https://api.formyl.ai#top", "not a url", "https://api.formyl.ai:99999"
  ].each do |bad|
    it "fails naming FORMYL_API_URL when it is #{bad.inspect}" do
      with_env("FORMYL_API_KEY" => FakeApi::TEST_KEY, "FORMYL_API_URL" => bad) do
        expect { Formyl.client }.to raise_error(ArgumentError, /FORMYL_API_URL/)
      end
    end

    it "fails naming base_url: when it is #{bad.inspect}" do
      expect { Formyl.client(api_key: FakeApi::TEST_KEY, base_url: bad) }.to raise_error(ArgumentError, /base_url:/)
    end
  end

  it "refuses a URL holding a user name or password, without showing it" do
    # Built here, so no fixture in the source looks like a URL with userinfo.
    url = "https://#{%w[user-part pass-part].join(":")}@api.formyl.ai"
    expect { Formyl.client(api_key: FakeApi::TEST_KEY, base_url: url) }.to raise_error(ArgumentError) { |e|
      expect(e.message).to include("base_url:")
      expect(e.message).not_to include("pass-part")
    }
  end

  ["has a\nnew line", "has a\rreturn", "has\ta tab", "has a space", "non-ascii-é", "nul\0"].each do |bad|
    it "refuses a key an HTTP header can't carry (#{bad.inspect}), naming where it came from, never showing it" do
      expect { Formyl.client(api_key: bad, base_url: api.url) }.to raise_error(ArgumentError) { |e|
        expect(e.message).to include("api_key:")
        expect(e.message).not_to include(bad)
      }
      next if bad.include?("\0") # the environment can't hold a NUL

      with_env("FORMYL_API_KEY" => bad, "FORMYL_API_URL" => api.url) do
        expect { Formyl.client }.to raise_error(ArgumentError) { |e|
          expect(e.message).to include("FORMYL_API_KEY")
          expect(e.message).not_to include(bad)
        }
      end
    end
  end

  it "takes a key or URL given as something other than a String only if it is one" do
    expect { Formyl.client(api_key: 12_345, base_url: api.url) }.to raise_error(ArgumentError, /api_key:/)
    expect { Formyl.client(api_key: FakeApi::TEST_KEY, base_url: :local) }.to raise_error(ArgumentError, /base_url:/)
  end
end
