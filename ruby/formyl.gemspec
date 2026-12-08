# frozen_string_literal: true

# The formyl gem: the generated client of formyl's public API (generated/lib: Formyl::DefaultApi, the models,
# Formyl::ApiClient and Formyl::Configuration) and the hand-written Formyl.client (lib), loaded together by
# `require "formyl"`. Not published to a package site yet: it is installed from formyl's public repository
# (README.md), so it has no publishing configuration.
Gem::Specification.new do |s|
  s.name = "formyl"
  s.version = File.read(File.join(__dir__, "VERSION")).strip
  s.summary = "formyl's public API client for Ruby"
  s.description = "The client of formyl's public API, generated from its OpenAPI spec, with Formyl.client, " \
                  "which makes it from FORMYL_API_KEY and FORMYL_API_URL."
  s.authors = ["Formyl, LLC"]
  s.email = ["support@formyl.ai"]
  s.homepage = "https://formyl.ai"
  s.license = "MIT"
  s.metadata = { "source_code_uri" => "https://github.com/FormylAI/formyl-sdks/tree/main/ruby" }

  # Ruby 3.3: the oldest release Ruby's maintainers still support (3.2 left support on 2026-04-01).
  s.required_ruby_version = ">= 3.3"

  # lib first, so `require "formyl"` loads the hand-written lib/formyl.rb, which loads the generated client.
  s.require_paths = ["lib", "generated/lib"]
  s.files = Dir[
    "lib/**/*.rb", "generated/lib/**/*.rb", "generated/README.md", "generated/docs/*.md",
    "README.md", "LICENSE", "VERSION", "formyl.gemspec"
  ]

  # Faraday, the HTTP library the generated client is written for (openapi-generator's ruby generator, library
  # faraday, asks for >= 1.0.1, < 3.0; 2.0 is the first that needs no faraday-multipart for a plain request). logger,
  # which the generated client requires, leaves Ruby's default gems in 4.0. Nothing else: no operation of the API
  # sends multipart, so faraday-multipart and marcel aren't needed (templates/api_client_faraday_partial.mustache).
  s.add_dependency "faraday", ">= 2.0", "< 3.0"
  s.add_dependency "logger", "~> 1.5"
end
