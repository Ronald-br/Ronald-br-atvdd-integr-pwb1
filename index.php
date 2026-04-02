<?php
session_start();

function validar($dado) {
    return !empty($dado);
}

if (!isset($_SESSION["logado"])) {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user = $_POST["usuario"];
        $pass = $_POST["senha"];

        if ($user == "admin" && $pass == "1234") {
            $_SESSION["logado"] = true;
        } else {
            echo "<p style='color:red;'>Login inválido</p>";
        }
    }
    ?>

    <h2>Login</h2>
    <form method="post">
        Usuário: <input type="text" name="usuario"><br><br>
        Senha: <input type="password" name="senha"><br><br>
        <button type="submit">Entrar</button>
    </form>

    <?php
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["nome"])) {

    $nome = $_POST["nome"];
    $email = $_POST["email"];

    if (validar($nome) && validar($email)) {
        $_SESSION["dados"][] = [
            "nome" => $nome,
            "email" => $email
        ];
    } else {
        echo "<p style='color:red;'>Preencha todos os campos!</p>";
    }
}
?>

<h2>Cadastro</h2>

<form method="post">
    Nome: <input type="text" name="nome"><br><br>
    Email: <input type="email" name="email"><br><br>
    <button type="submit">Cadastrar</button>
</form>

<h3>Lista de cadastrados:</h3>

<?php
if (isset($_SESSION["dados"])) {
    foreach ($_SESSION["dados"] as $pessoa) {
        echo "<p>" . $pessoa["nome"] . " - " . $pessoa["email"] . "</p>";
    }
}
?>

<br>
<a href="">Atualizar página</a>