<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: pagina3.php?nome=" . urlencode($nome));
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

<form action="pergunta3.php" method="post">

<h2>2. Qual ferramenta é muito usada em Pentest?</h2>

<input type="radio" name="resposta" value="1">
Nmap

<br>

<input type="radio" name="errada" value="0">
Photoshop

<br>

<input type="radio" name="errada" value="0">
Word

<br><br>

<button type="submit">Próxima</button>

</form>

</div>

</body>
</html>