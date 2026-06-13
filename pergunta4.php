<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: pagina5.php?nome=" . urlencode($nome));
}
if (isset($_POST['resposta'])) {
    $_SESSION['pontos'] += $_POST['resposta'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pergunta 4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<form action="pergunta5.php" method="post">

<h2>4. O objetivo principal de um teste de carga é medir:</h2>

<input type="radio" name="resposta" value="1" required>
Desempenho sob uso elevado

<br><br>

<input type="radio" name="resposta" value="0">
Qualidade do código-fonte

<br><br>

<input type="radio" name="resposta" value="0">
Design da interface

<br><br>

<button type="submit">Próxima</button>

</form>

</div>

</body>
</html>