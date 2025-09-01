<?php
// Habilite para depuração, se necessário. Remova ou comente depois.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "../inc/dbinfo.inc";
?>
<html>
<head>
    <title>Gerenciador de Produtos</title>
</head>
<body>

<h1>Gerenciador de Produtos</h1>

<?php
  /* Conecta ao MySQL e seleciona o banco de dados. */
  $connection = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD);

  if (mysqli_connect_errno()) echo "Falha ao conectar ao MySQL: " . mysqli_connect_error();

  $database = mysqli_select_db($connection, DB_DATABASE);

  /* Garante que a tabela PRODUTOS exista. */
  VerifyProdutosTable($connection, DB_DATABASE);

  /* Se os campos do formulário foram preenchidos, adiciona uma linha à tabela PRODUTOS. */
  $produto_nome = !empty($_POST['NOME']) ? htmlentities($_POST['NOME']) : '';
  $produto_preco = !empty($_POST['PRECO']) ? $_POST['PRECO'] : '';
  $produto_quantidade = !empty($_POST['QUANTIDADE']) ? $_POST['QUANTIDADE'] : '';

  if (strlen($produto_nome) && strlen($produto_preco) && strlen($produto_quantidade)) {
    AddProduto($connection, $produto_nome, $produto_preco, $produto_quantidade);
  }
?>

<form action="<?PHP echo $_SERVER['SCRIPT_NAME'] ?>" method="POST">
  <table border="0">
    <tr>
      <td>NOME DO PRODUTO</td>
      <td>PREÇO (ex: 12.99)</td>
      <td>QUANTIDADE</td>
    </tr>
    <tr>
      <td>
        <input type="text" name="NOME" maxlength="100" size="30" />
      </td>
      <td>
        <input type="number" step="0.01" name="PRECO" size="20" />
      </td>
      <td>
        <input type="number" name="QUANTIDADE" size="20" />
      </td>
      <td>
        <input type="submit" value="Adicionar Produto" />
      </td>
    </tr>
  </table>
</form>

<h2>Produtos Cadastrados</h2>
<table border="1" cellpadding="2" cellspacing="2">
  <tr>
    <td>ID</td>
    <td>NOME</td>
    <td>PREÇO</td>
    <td>QUANTIDADE</td>
    <td>DATA DE CADASTRO</td>
  </tr>

<?php
$result = mysqli_query($connection, "SELECT ID, NOME, PRECO, QUANTIDADE, DATA_CADASTRO FROM PRODUTOS");

while($query_data = mysqli_fetch_row($result)) {
  echo "<tr>";
  echo "<td>",$query_data[0], "</td>",
       "<td>",$query_data[1], "</td>",
       "<td>R$ ",$query_data[2], "</td>",
       "<td>",$query_data[3], "</td>",
       "<td>",$query_data[4], "</td>";
  echo "</tr>";
}
?>

</table>

<?php
  mysqli_free_result($result);
  mysqli_close($connection);
?>

</body>
</html>

<?php

/* Adiciona um produto à tabela. */
function AddProduto($connection, $nome, $preco, $quantidade) {
   $n = mysqli_real_escape_string($connection, $nome);
   $p = (float)$preco; // Garante que o preço é um número float
   $q = (int)$quantidade; // Garante que a quantidade é um número inteiro

   $query = "INSERT INTO PRODUTOS (NOME, PRECO, QUANTIDADE) VALUES ('$n', $p, $q);";

   if(!mysqli_query($connection, $query)) echo("<p>Erro ao adicionar dados do produto.</p>");
}

/* Verifica se a tabela existe e, caso não, a cria. */
function VerifyProdutosTable($connection, $dbName) {
  if(!TableExists("PRODUTOS", $connection, $dbName))
  {
     $query = "CREATE TABLE PRODUTOS (
        ID INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        NOME VARCHAR(100),
        PRECO DECIMAL(10, 2) NOT NULL,
        QUANTIDADE INT(11),
        DATA_CADASTRO TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
       )";

     if(!mysqli_query($connection, $query)) echo("<p>Erro ao criar a tabela PRODUTOS.</p>");
  }
}

/* Verifica a existência de uma tabela (função genérica, sem alterações). */
function TableExists($tableName, $connection, $dbName) {
  $t = mysqli_real_escape_string($connection, $tableName);
  $d = mysqli_real_escape_string($connection, $dbName);

  $checktable = mysqli_query($connection,
      "SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_NAME = '$t' AND TABLE_SCHEMA = '$d'");

  if(mysqli_num_rows($checktable) > 0) return true;

  return false;
}
?>