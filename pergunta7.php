<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: pagina8.php?nome=" . urlencode($nome));
}
if (isset($_POST['resposta'])) {
    $_SESSION['pontos'] += $_POST['resposta'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pergunta 7</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<form action="pergunta8.php" method="post">

<h2>7. A ferramenta Burp Suite é utilizada principalmente para:</h2>

<input type="radio" name="resposta" value="1" required>
Testar e analisar aplicações web

<br><br>

<input type="radio" name="resposta" value="0">
Editar imagens

<br><br>

<input type="radio" name="resposta" value="0">
Gerenciar banco de dados

<br><br>

<button type="submit">Próxima</button>

</form>

</div>

</body>
</html>