<?php session_start(); ?>

<?php
if (!isset($_SESSION["logado"])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Painel</title>
</head>
<body>

<h2>Bem-vindo ao painel!</h2>

<a href="logout.php">Sair</a>

</body>
</html>