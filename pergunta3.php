<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: pagina4.php?nome=" . urlencode($nome));
}
if (isset($_POST['resposta'])) {
    $_SESSION['pontos'] += $_POST['resposta'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pergunta 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<form action="pergunta4.php" method="post">

<h2>3. Uma vulnerabilidade SQL Injection explora principalmente qual componente?</h2>

<input type="radio" name="resposta" value="1" required>
Banco de Dados

<br><br>

<input type="radio" name="resposta" value="0">
Sistema Operacional

<br><br>

<input type="radio" name="resposta" value="0">
Rede Wi-Fi

<br><br>

<button type="submit">Próxima</button>

</form>

</div>

</body>
</html>