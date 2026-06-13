<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: pagina9.php?nome=" . urlencode($nome));
}
if (isset($_POST['resposta'])) {
    $_SESSION['pontos'] += $_POST['resposta'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pergunta 8</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<form action="pergunta9.php" method="post">

<h2>8. O teste funcional verifica:</h2>

<input type="radio" name="resposta" value="1" required>
Se os requisitos do sistema estão funcionando corretamente

<br><br>

<input type="radio" name="resposta" value="0">
A velocidade da internet

<br><br>

<input type="radio" name="resposta" value="0">
A temperatura do servidor

<br><br>

<button type="submit">Próxima</button>

</form>

</div>

</body>
</html>