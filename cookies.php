<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];

    if (!empty($nome)) {
        setcookie("nome_usuario", $nome, time() + (7 * 24 * 60 * 60));
        header("Location: cookies.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cookies</title>
</head>
<body>

<h2>Sistema com Cookies</h2>

<?php
if (isset($_COOKIE["nome_usuario"])) {
    echo "<h3>Bem-vindo, " . $_COOKIE["nome_usuario"] . "!</h3>";
} else {
?>

<form method="post">
    Digite seu nome:
    <input type="text" name="nome">
    <button type="submit">Salvar</button>
</form>

<?php
}
?>

</body>
</html>