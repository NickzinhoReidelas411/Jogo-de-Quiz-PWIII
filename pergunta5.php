<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: pagina6.php?nome=" . urlencode($nome));
}
if (isset($_POST['resposta'])) {
    $_SESSION['pontos'] += $_POST['resposta'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pergunta 5</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<form action="pergunta6.php" method="post">

<h2>5. O OWASP Top 10 é conhecido por ser:</h2>

<input type="radio" name="resposta" value="1" required>
Uma lista das vulnerabilidades web mais críticas

<br><br>

<input type="radio" name="resposta" value="0">
Um antivírus

<br><br>

<input type="radio" name="resposta" value="0">
Um sistema operacional Linux

<br><br>

<button type="submit">Próxima</button>

</form>

</div>

</body>
</html>