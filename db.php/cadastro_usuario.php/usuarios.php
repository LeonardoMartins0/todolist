<?php
include("DB.php");

if (isset($_POST['salvar'])) {
  $nome = $_POST['nome'];
  $email = $_POST['email'];

  $sql = "INSERT INTO users (nome, email) VALUES ('$nome', '$email')";
  if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green;'>✅ Cadastro concluído com sucesso!</p>";
  } else {
    echo "<p style='color:red;'>Erro ao cadastrar!</p>";
  }
}
?>

<h2>Cadastro de Usuário</h2>
<form method="post">
  Nome: <input type="text" name="nome" required><br><br>
  E-mail: <input type="email" name="email" required><br><br>
  <button type="submit" name="salvar">Salvar</button>
</form>

<br>
<a href="cadastro_tarefa.php">Ir para Cadastro de Tarefas</a> |
<a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
