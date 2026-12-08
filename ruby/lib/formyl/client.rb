# frozen_string_literal: true

require "uri"

# formyl's public API client: Formyl.client makes it.
module Formyl
  # The API, when neither base_url: nor FORMYL_API_URL names another.
  DEFAULT_API_URL = "https://api.formyl.ai"

  class << self
    # The API's client, made from the environment, or from what is given here instead:
    #
    #   client = Formyl.client                                      # FORMYL_API_KEY and FORMYL_API_URL
    #   client = Formyl.client(api_key: key, base_url: "https://api.formyl.ai")
    #
    # api_key: an API key of the workspace; FORMYL_API_KEY when not given. Required: without one it raises an
    # ArgumentError naming the variable.
    # base_url: the API's address; FORMYL_API_URL when not given, and https://api.formyl.ai when neither is (or the
    # variable is empty).
    #
    # It raises an ArgumentError naming the argument or the variable a value came from when it can't use it, and never
    # shows the key.
    def client(api_key: nil, base_url: nil)
      Client.new(api_key: api_key, base_url: base_url)
    end
  end

  # The API's client: the generated Formyl::DefaultApi, every operation of the API a method (get_me, list_projects,
  # create_run …, each with its _with_http_info variant), sending the key as `Authorization: Bearer <key>` and
  # `User-Agent: formyl-ruby/<version>` to the base URL. Made by Formyl.client.
  #
  # Its configuration (api_client.config) is its own, never the generator's global Formyl::Configuration.default. The
  # key is held only by the configuration's access_token_getter, a closure, so neither the client's inspect and to_s
  # nor its configuration's show it. It follows no redirect (Faraday doesn't), so the key goes to the base URL only.
  class Client < DefaultApi
    # The API's address, as the requests are sent to it (no trailing slash).
    attr_reader :base_url

    # api_key:, base_url: as Formyl.client takes them.
    def initialize(api_key: nil, base_url: nil)
      key = Settings.api_key(api_key)
      url = Settings.base_url(base_url)
      config = Configuration.new
      config.scheme = url.scheme
      config.host = url.port == url.default_port ? url.host : "#{url.host}:#{url.port}"
      config.base_path = url.path
      config.access_token_getter = -> { key }
      api_client = ApiClient.new(config)
      api_client.user_agent = "formyl-ruby/#{VERSION}"
      super(api_client)
      @base_url = config.base_url
    end

    # The client, its key redacted.
    def inspect
      "#<#{self.class.name} base_url=#{base_url.inspect} api_key=[redacted]>"
    end

    alias to_s inspect

    # pp shows what inspect does, not the instance variables.
    def pretty_print(printer)
      printer.text(inspect)
    end
  end

  # Reads and checks Formyl.client's settings, naming where each came from when one can't be used.
  module Settings
    # A key is sent in an HTTP header: printable ASCII, no space.
    KEY = /\A[\x21-\x7e]+\z/

    module_function

    def api_key(given)
      source, value = given.nil? ? ["FORMYL_API_KEY", ENV.fetch("FORMYL_API_KEY", nil)] : ["api_key:", given]
      if value.nil? || value == ""
        raise ArgumentError, "#{source} is #{value.nil? ? "not set" : "empty"}: give an API key of your workspace " \
                             "(the console makes one on its API keys page)"
      end
      unless value.is_a?(String) && value.match?(KEY)
        raise ArgumentError, "#{source} isn't an API key: a key is printable ASCII with no space"
      end

      value
    end

    def base_url(given)
      source, value = given.nil? ? ["FORMYL_API_URL", ENV.fetch("FORMYL_API_URL", nil)] : ["base_url:", given]
      return URI(DEFAULT_API_URL) if given.nil? && (value.nil? || value == "")

      url = parse(value)
      return url if url

      raise ArgumentError, "#{source} isn't the API's address: give an http or https URL with a host, and no user, " \
                           "query or fragment (https://api.formyl.ai unless you run your own)"
    end

    # The URL, or nil when it isn't one the client can send requests to: http or https, with a host and a port, and
    # nothing a request's URL can't carry or mustn't (a user, a query, a fragment).
    def parse(value)
      url = value.is_a?(String) ? URI.parse(value) : nil
      url if url.is_a?(URI::HTTP) && !url.host.to_s.empty? && url.port.between?(1, 65_535) &&
             [url.userinfo, url.query, url.fragment].none?
    rescue URI::Error
      nil
    end
  end
  private_constant :Settings
end
