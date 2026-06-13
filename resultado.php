<?php
include 'config.php';

if (isset($_GET['nome'])) {
    $nome = htmlspecialchars($_GET['nome']); // Evita XSS
    header("Location: pagina3.php?nome=" . urlencode($nome));

} else {
    $nome = 'Anônimo';
}
if (isset($_POST['resposta'])) {
    $_SESSION['pontos'] += $_POST['resposta'];
}

$pontos = $_SESSION['pontos'];

if($pontos <= 3){
    $resultado = "Iniciante";
}
elseif($pontos <= 7){
    $resultado = "Intermediário";
}
else{
    $resultado = "Especialista";
}

$stmt = $conn->prepare("
INSERT INTO resultados (nome, pontuacao, resultado)
VALUES (?, ?, ?)
");

$stmt->bind_param("sis", $nome, $pontos, $resultado);
$stmt->execute();

echo $resultado;
?>