<?php
  // Formulário de contato bem simples, só de exemplo (não envia e-mail de verdade).
  // Bom arquivo pra praticar: mexer aqui numa branch separada e depois abrir um PR.
  $enviado = false;
  $nome = "";

  if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = htmlspecialchars($_POST["nome"] ?? "");
    $enviado = true;
  }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Contato - Aprenda Git</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <nav>
      <div class="logo">Git<span>Lab</span></div>
      <ul>
        <li><a href="index.html">Início</a></li>
        <li><a href="sobre.php">Sobre</a></li>
        <li><a href="contato.php">Contato</a></li>
      </ul>
    </nav>
  </header>

  <section class="conteudo">
    <h2>Fale com a gente</h2>

    <?php if ($enviado): ?>
      <p>Valeu, <strong><?php echo $nome; ?></strong>! Essa mensagem não foi enviada de verdade,
      é só um exemplo pra praticar no lab. :)</p>
    <?php else: ?>
      <form method="POST">
        <p>
          <label for="nome">Nome:</label><br>
          <input type="text" id="nome" name="nome" required>
        </p>
        <p>
          <label for="mensagem">Mensagem:</label><br>
          <textarea id="mensagem" name="mensagem" rows="4"></textarea>
        </p>
        <button type="submit">Enviar</button>
      </form>
    <?php endif; ?>
  </section>

</body>
</html>
