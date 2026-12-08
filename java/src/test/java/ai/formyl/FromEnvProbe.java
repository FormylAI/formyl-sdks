package ai.formyl;

/**
 * FromEnvTest's child JVM: makes a client with Formyl.fromEnv() and prints its base URL; when FORMYL_API_URL is a local
 * address, calls getMe there too. A client it can't make prints the error's message and exits 1.
 */
public final class FromEnvProbe {
  public static void main(String[] args) throws Exception {
    Formyl formyl;
    try {
      formyl = Formyl.fromEnv();
    } catch (IllegalStateException e) {
      System.out.println(e.getMessage());
      System.exit(1);
      return;
    }
    System.out.println("base " + formyl.baseUrl());
    if (formyl.baseUrl().startsWith("http://127.0.0.1:")) {
      System.out.println("role " + formyl.getMe().getRole().getValue());
    }
  }
}
