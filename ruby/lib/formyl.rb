# frozen_string_literal: true

# formyl's Ruby SDK: the client of formyl's public API generated from its OpenAPI spec (generated/lib:
# Formyl::DefaultApi, the models, Formyl::ApiClient, Formyl::Configuration, Formyl::ApiError), and Formyl.client
# (lib/formyl/client.rb), which makes it from FORMYL_API_KEY and FORMYL_API_URL.
#
# The gem's require paths are lib, then generated/lib (formyl.gemspec), so `require "formyl"` loads this file, and the
# generated files' own requires (`formyl/api_client` …) find theirs; generated/lib is added here too when this file
# is loaded some other way (`ruby -I lib`).
generated = File.expand_path("../generated/lib", __dir__)
$LOAD_PATH.push(generated) unless $LOAD_PATH.include?(generated)

require_relative "../generated/lib/formyl"
require_relative "formyl/client"
