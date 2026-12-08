package ai.formyl;

import com.sun.net.httpserver.HttpServer;
import java.io.IOException;
import java.net.InetAddress;
import java.net.InetSocketAddress;
import java.nio.charset.StandardCharsets;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.ArrayList;
import java.util.List;
import java.util.Locale;
import java.util.Map;
import java.util.TreeMap;

/** A fake API on 127.0.0.1: it records each request and answers every one alike. */
final class FakeApi implements AutoCloseable {
  /** A stand-in for a key, deliberately not shaped like formyl's (so no scan takes it for one). */
  static final String TEST_KEY = "test-not-a-key-0123456789abcdef";

  /** getMe's answer, as the API gives it. */
  static final String ME =
      "{\"workspace\":{\"id\":\"01a24468-bca6-7d6e-9c1f-3a5b7c9d0e1f\",\"publicId\":\"w1\",\"name\":\"fixture\","
          + "\"plan\":\"free\"},\"role\":\"member\",\"userId\":null}";

  /** A request the fake API got: its method, path with its query, headers (names lower-cased) and body. */
  record Request(String method, String path, Map<String, String> headers, String body) {
    String header(String name) {
      return headers.get(name.toLowerCase(Locale.ROOT));
    }
  }

  /** The SDK's version, as VERSION holds it. */
  static String version() throws IOException {
    return Files.readString(Path.of("VERSION")).trim();
  }

  final String url;
  private final HttpServer server;
  private final List<Request> requests = new ArrayList<>();

  private FakeApi(int status, String body, Map<String, String> headers) throws IOException {
    server = HttpServer.create(new InetSocketAddress(InetAddress.getLoopbackAddress(), 0), 0);
    server.createContext(
        "/",
        exchange -> {
          Map<String, String> seen = new TreeMap<>();
          exchange.getRequestHeaders().forEach((k, v) -> seen.put(k.toLowerCase(Locale.ROOT), String.join(",", v)));
          String sent = new String(exchange.getRequestBody().readAllBytes(), StandardCharsets.UTF_8);
          synchronized (requests) {
            requests.add(new Request(exchange.getRequestMethod(), exchange.getRequestURI().toString(), seen, sent));
          }
          byte[] out = body.getBytes(StandardCharsets.UTF_8);
          exchange.getResponseHeaders().set("Content-Type", "application/json");
          headers.forEach((k, v) -> exchange.getResponseHeaders().set(k, v));
          exchange.sendResponseHeaders(status, out.length == 0 ? -1 : out.length);
          if (out.length > 0) exchange.getResponseBody().write(out);
          exchange.close();
        });
    server.start();
    url = "http://127.0.0.1:" + server.getAddress().getPort();
  }

  /** One that answers getMe. */
  static FakeApi start() throws IOException {
    return answering(200, ME);
  }

  /** One that answers this status, with this JSON body. */
  static FakeApi answering(int status, String body) throws IOException {
    return new FakeApi(status, body, Map.of());
  }

  /** One that answers 307 to this URL. */
  static FakeApi redirecting(String to) throws IOException {
    return new FakeApi(307, "", Map.of("Location", to));
  }

  List<Request> requests() {
    synchronized (requests) {
      return List.copyOf(requests);
    }
  }

  /** The last request it got. */
  Request last() {
    List<Request> all = requests();
    if (all.isEmpty()) throw new AssertionError("the fake API got no request");
    return all.get(all.size() - 1);
  }

  @Override
  public void close() {
    server.stop(0);
  }
}
