<?php include 'config.php';
if (isset($_POST['nome'])) {
    $_SESSION['pontos'] = 0;  // inicializa os pontos aqui

    $_SESSION['nome'] = $_POST['nome'];
    header("Location: pagina2.php?nome=" . urlencode($nome));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz de Segurança</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Quiz de Testes e Pentest</h1>

    <form action="pergunta2.php" method="post">
        <input type="text" name="nome" placeholder="Digite seu nome" required>

        <button type="submit">Começar</button>
    </form>
</div>

</body>
</html>