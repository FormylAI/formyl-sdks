package ai.formyl;

import static org.junit.jupiter.api.Assertions.assertTrue;

import java.io.StringWriter;
import java.net.URI;
import java.nio.file.Files;
import java.nio.file.Path;
import java.util.ArrayList;
import java.util.List;
import java.util.regex.Matcher;
import java.util.regex.Pattern;
import java.util.stream.Stream;
import javax.tools.JavaCompiler;
import javax.tools.JavaFileObject;
import javax.tools.SimpleJavaFileObject;
import javax.tools.ToolProvider;
import org.junit.jupiter.api.Test;

/**
 * Every example in the generated docs (each page of generated/docs: the operations' from
 * templates/libraries/native/api_doc.mustache, and none on a oneOf's page, model_oneof_doc.mustache) compiles against
 * this library, as a reader would copy it.
 */
class DocsTest {
  @Test
  void theGeneratedDocsExamplesCompile() throws Exception {
    List<Path> docs;
    try (Stream<Path> pages = Files.list(Path.of("generated", "docs"))) {
      docs = pages.filter(p -> p.toString().endsWith(".md")).sorted().toList();
    }
    assertTrue(docs.size() > 100, "pages found: " + docs.size());
    StringBuilder all = new StringBuilder();
    for (Path doc : docs) all.append(Files.readString(doc)).append('\n');
    Matcher m = Pattern.compile("```java\n(.*?)```", Pattern.DOTALL).matcher(all);
    List<JavaFileObject> sources = new ArrayList<>();
    while (m.find()) {
      String name = "Example" + sources.size();
      String code = m.group(1).replace("public class Example {", "public class " + name + " {");
      sources.add(
          new SimpleJavaFileObject(URI.create("string:///" + name + ".java"), JavaFileObject.Kind.SOURCE) {
            @Override
            public CharSequence getCharContent(boolean ignoreEncodingErrors) {
              return code;
            }
          });
    }
    assertTrue(sources.size() > 100, "examples found: " + sources.size());
    JavaCompiler javac = ToolProvider.getSystemJavaCompiler();
    Path out = Files.createTempDirectory("formyl-docs");
    StringWriter errors = new StringWriter();
    List<String> options =
        List.of("-proc:none", "-classpath", System.getProperty("java.class.path"), "-d", out.toString());
    boolean compiled = javac.getTask(errors, null, null, options, null, sources).call();
    String report = errors.toString();
    assertTrue(compiled, report.length() > 4000 ? report.substring(0, 4000) : report);
  }
}
