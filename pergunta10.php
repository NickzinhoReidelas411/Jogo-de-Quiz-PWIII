<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: resultado.php?nome=" . urlencode($nome));
}
if (isset($_POST['resposta'])) {
    $_SESSION['pontos'] += $_POST['resposta'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pergunta 9</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<form action="resultado.php" method="post">

<h2>10. Qual princípio reduz privilégios excessivos?</h2>

<input type="radio" name="resposta" value="1" required>
Least Privilege

<br>

<input type="radio" name="resposta" value="0">
Admin Full

<br>

<input type="radio" name="resposta" value="0">
Root Access

<br><br>

<button>Finalizar</button>

</form>

</div>

</body>
</html>