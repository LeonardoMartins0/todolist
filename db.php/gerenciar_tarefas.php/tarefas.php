<?php
include("DB.php");

// Função para buscar tarefas por status
function listar($status) {
  global $conn;
  $sql = "SELECT t.*, u.nome FROM tasks t 
          JOIN users u ON t.usuario_id = u.id 
          WHERE t.status = '$status'";
  return mysqli_query($conn, $sql);
}
?>

<h2>Gerenciamento de Tarefas</h2>

<div style="display:flex; gap:20px;">

  <div style="flex:1; border:1px solid #ccc; padding:10px;">
    <h3>A Fazer</h3>
    <?php
    $tarefas = listar('a fazer');
    while ($t = mysqli_fetch_assoc($tarefas)) {
      echo "<p><b>{$t['descricao']}</b><br>
            Setor: {$t['setor']}<br>
            Prioridade: {$t['prioridade']}<br>
            Usuário: {$t['nome']}</p><hr>";
    }
    ?>
  </div>

  <div style="flex:1; border:1px solid #ccc; padding:10px;">
    <h3>Fazendo</h3>
    <?php
    $tarefas = listar('fazendo');
    while ($t = mysqli_fetch_assoc($tarefas)) {
      echo "<p><b>{$t['descricao']}</b><br>
            Setor: {$t['setor']}<br>
            Prioridade: {$t['prioridade']}<br>
            Usuário: {$t['nome']}</p><hr>";
    }
    ?>
  </div>

  <div style="flex:1; border:1px solid #ccc; padding:10px;">
    <h3>Pronto</h3>
    <?php
    $tarefas = listar('pronto');
    while ($t = mysqli_fetch_assoc($tarefas)) {
      echo "<p><b>{$t['descricao']}</b><br>
            Setor: {$t['setor']}<br>
            Prioridade: {$t['prioridade']}<br>
            Usuário: {$t['nome']}</p><hr>";
    }
    ?>
  </div>

</div>

<br>
<a href="cadastro_usuario.php">Cadastrar Usuário</a> |
<a href="cadastro_tarefa.php">Cadastrar Tarefa</a>
