# frozen_string_literal: true

require "formyl"
require "json"
require_relative "support/fake_api"

# The SDK's directory (sdks/ruby), which specs read files of.
SDK_ROOT = File.expand_path("..", __dir__)

RSpec.configure do |config|
  config.disable_monkey_patching!
  config.order = :random
  Kernel.srand config.seed

  # No spec reads the shell's FORMYL_ variables by accident: each runs with neither set, and those that set them put
  # them back (with_env).
  config.around do |example|
    saved = ENV.to_h.slice("FORMYL_API_KEY", "FORMYL_API_URL")
    ENV.delete("FORMYL_API_KEY")
    ENV.delete("FORMYL_API_URL")
    example.run
  ensure
    %w[FORMYL_API_KEY FORMYL_API_URL].each { |name| saved.key?(name) ? ENV[name] = saved[name] : ENV.delete(name) }
  end
end

# Sets the environment's variables for the block (nil unsets one); the around hook puts them back.
def with_env(vars)
  vars.each { |name, value| value.nil? ? ENV.delete(name) : ENV[name] = value }
  yield
end
