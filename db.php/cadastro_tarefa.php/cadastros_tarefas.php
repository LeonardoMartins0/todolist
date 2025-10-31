<?php
include("DB.php");

if (isset($_POST['salvar'])) {
  $usuario_id = $_POST['usuario_id'];
  $descricao = $_POST['descricao'];
  $setor = $_POST['setor'];
  $prioridade = $_POST['prioridade'];
  $data = date('Y-m-d H:i:s');

  $sql = "INSERT INTO tasks (usuario_id, descricao, setor, prioridade, data_cadastro)
          VALUES ('$usuario_id', '$descricao', '$setor', '$prioridade', '$data')";
  if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green;'>✅ Tarefa cadastrada com sucesso!</p>";
  } else {
    echo "<p style='color:red;'>Erro ao cadastrar!</p>";
  }
}
?>

<h2>Cadastro de Tarefas</h2>
<form method="post">
  ID do Usuário: <input type="number" name="usuario_id" required><br><br>
  Descrição: <input type="text" name="descricao" required><br><br>
  Setor: <input type="text" name="setor" required><br><br>
  Prioridade:
  <select name="prioridade" required>
    <option value="baixa">Baixa</option>
    <option value="media">Média</option>
    <option value="alta">Alta</option>
  </select><br><br>
  <button type="submit" name="salvar">Salvar</button>
</form>

<br>
<a href="cadastro_usuario.php">Voltar ao Cadastro de Usuário</a> |
<a href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
