<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: pagina10.php?nome=" . urlencode($nome));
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

<form action="pergunta10.php" method="post">

<h2>9. O teste de estresse é utilizado para avaliar:</h2>

<input type="radio" name="resposta" value="1" required>
O comportamento do sistema em situações extremas

<br><br>

<input type="radio" name="resposta" value="0">
A aparência do sistema

<br><br>

<input type="radio" name="resposta" value="0">
O banco de dados apenas

<br><br>

<button type="submit">Próxima</button>

</form>

</div>

</body>
</html>