<?php
  // Página simples só pra ter um arquivo PHP no repositório
  // e praticar commit/branch/merge durante o lab.
  $equipe = ["João", "Maria", "Pedro"];
  $ano_atual = date("Y");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Sobre - Aprenda Git</title>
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
    <h2>Sobre este projeto</h2>
    <p>
      Esse site foi criado só como material de apoio pra um lab prático de Git.
      A ideia é usar esses arquivos pra treinar init, add, commit, branch, merge,
      conflitos e Pull Request num repositório de verdade.
    </p>

    <h2>Equipe de exemplo</h2>
    <ul>
      <?php foreach ($equipe as $pessoa): ?>
        <li><?php echo htmlspecialchars($pessoa); ?></li>
      <?php endforeach; ?>
    </ul>
  </section>

  <footer>
    <p>&copy; <?php echo $ano_atual; ?> - GitLab (o projeto de exemplo, não o site)</p>
  </footer>

</body>
</html>
