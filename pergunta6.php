<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: pagina7.php?nome=" . urlencode($nome));
}
if (isset($_POST['resposta'])) {
    $_SESSION['pontos'] += $_POST['resposta'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pergunta 6</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<form action="pergunta7.php" method="post">

<h2>6. O que significa XSS?</h2>

<input type="radio" name="resposta" value="0" required>
Extended Security Service

<br><br>

<input type="radio" name="resposta" value="1">
Cross Site Scripting

<br><br>

<input type="radio" name="resposta" value="0">
Cross Server Security

<br><br>

<button type="submit">Próxima</button>

</form>

</div>

</body>
</html>