# frozen_string_literal: true

require "socket"

# A fake of formyl's API on a loopback port: it answers each request with what its handler returns (status, headers,
# body), and keeps every request it was sent, so a spec can check what the client sent. One request a connection, as
# it answers `Connection: close`.
class FakeApi
  # A request as received: its verb (method), path (with the query), headers (names lowercased) and body.
  Request = Struct.new(:verb, :path, :headers, :body)

  # The key every spec gives the client: not shaped like a formyl key.
  TEST_KEY = "test-not-a-key"

  # handler: a block given the Request, answering [status, headers, body]; by default a 200 with an empty JSON object.
  def initialize(&handler)
    @handler = handler || ->(_request) { [200, {}, "{}"] }
    @requests = []
    @lock = Mutex.new
    @server = TCPServer.new("127.0.0.1", 0)
    @thread = Thread.new { serve }
  end

  # A fake answering every request with one status and body (JSON unless the headers say otherwise).
  def self.answering(status, body, headers = {})
    new { |_request| [status, headers, body] }
  end

  # Its base URL, http://127.0.0.1:<port>.
  def url
    "http://127.0.0.1:#{@server.addr[1]}"
  end

  # The requests received so far, oldest first. Each is kept before it is answered, so a call's request is here once
  # the call returns.
  def requests
    @lock.synchronize { @requests.dup }
  end

  def stop
    @server.close
    @thread.join(5)
  end

  private

  def serve
    loop do
      socket = @server.accept
      handle(socket)
    rescue IOError, Errno::EBADF
      break
    end
  end

  def handle(socket)
    socket.binmode
    request = read_request(socket)
    @lock.synchronize { @requests << request }
    status, headers, body = @handler.call(request)
    write_response(socket, status, headers, body.to_s.b)
  rescue StandardError => e
    warn "FakeApi: #{e.class}: #{e.message}"
  ensure
    socket.close
  end

  def read_request(socket)
    method, path = socket.gets("\r\n").split(" ", 3)
    headers = {}
    while (line = socket.gets("\r\n")) && line != "\r\n"
      name, value = line.chomp("\r\n").split(":", 2)
      headers[name.downcase] = value.strip
    end
    length = headers.fetch("content-length", "0").to_i
    body = length.positive? ? socket.read(length) : +""
    Request.new(method, path, headers, body.force_encoding(Encoding::UTF_8))
  end

  def write_response(socket, status, headers, body)
    headers = { "Content-Type" => "application/json" }.merge(headers)
    head = "HTTP/1.1 #{status} Fake\r\n"
    headers.each { |name, value| head << "#{name}: #{value}\r\n" }
    head << "Content-Length: #{body.bytesize}\r\nConnection: close\r\n\r\n"
    socket.write(head.b, body)
  end
end
