# frozen_string_literal: true

# The gem as built from formyl.gemspec: formyl's name, version, authors and licence; its one runtime dependency
# (faraday, with logger, which Ruby 4.0 moves out of its default gems); no publishing configuration; and the generated
# client made by the openapi-generator release sdks/generator.lock pins, from templates that each name it. The last two
# are checked in formyl's repository only: the public copy of the SDK (FormylAI/formyl-sdks) holds neither the lock nor
# the templates, and builds all the same.
RSpec.describe "The gem" do
  let(:spec) { Gem::Specification.load(File.join(SDK_ROOT, "formyl.gemspec")) }
  let(:lock) { File.join(SDK_ROOT, "../generator.lock") }
  let(:pinned) { File.read(lock)[/^version=(.+)$/, 1] }

  it "is formyl's, at the version in VERSION, under MIT" do
    expect(spec.name).to eq("formyl")
    expect(spec.version.to_s).to eq(File.read(File.join(SDK_ROOT, "VERSION")).strip)
    expect(spec.version.to_s).to eq(Formyl::VERSION)
    expect([spec.authors, spec.email, spec.homepage, spec.license])
      .to eq([["Formyl, LLC"], ["support@formyl.ai"], "https://formyl.ai", "MIT"])
    expect(File.read(File.join(SDK_ROOT, "LICENSE"))).to start_with("MIT License\n\nCopyright (c) 2026 Formyl, LLC")
    expect(spec.required_ruby_version.to_s).to eq(">= 3.3")
  end

  it "depends on faraday and logger alone, and loads neither faraday-multipart nor marcel" do
    expect(spec.runtime_dependencies.map(&:name)).to contain_exactly("faraday", "logger")
    expect(spec.runtime_dependencies.find { |d| d.name == "faraday" }.requirement)
      .to eq(Gem::Requirement.new(">= 2.0", "< 3.0"))
    expect($LOADED_FEATURES.grep(%r{/marcel|faraday/multipart})).to be_empty
  end

  it "has no publishing configuration" do
    expect(spec.metadata.keys).to eq(["source_code_uri"])
    expect([spec.signing_key, spec.cert_chain]).to eq([nil, []])
  end

  it "holds the hand-written and the generated library, and none of the SDK's tests or tools" do
    expect(spec.require_paths).to eq(["lib", "generated/lib"])
    expect(spec.files).to include("lib/formyl.rb", "lib/formyl/client.rb", "generated/lib/formyl.rb",
                                  "generated/lib/formyl/api/default_api.rb", "LICENSE", "README.md", "VERSION")
    expect(spec.files.grep(%r{\A(spec|conformance|templates)/})).to be_empty
  end

  it "has a generated client made by the pinned openapi-generator" do
    skip "sdks/generator.lock is formyl's repository's, not in a copy of the SDK" unless File.exist?(lock)
    expect(File.read(File.join(SDK_ROOT, "generated/.openapi-generator/VERSION")).strip).to eq(pinned)
    expect(File.read(File.join(SDK_ROOT, "generated/lib/formyl/api_client.rb")))
      .to include("Generator version: #{pinned}")
  end

  it "overrides only templates that name the pinned release and keep the Apache-2.0 notice" do
    skip "the templates are formyl's repository's, not in a copy of the SDK" unless File.exist?(lock)
    templates = Dir[File.join(SDK_ROOT, "templates/**/*.mustache")]
    expect(templates).not_to be_empty
    templates.each do |template|
      text = File.read(template)
      expect(text).to include("formyl: from openapi-generator #{pinned}"), template
      expect(text).to include("Apache License, Version 2.0"), template
    end
  end
end
