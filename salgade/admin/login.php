<?php
session_start();

if(isset($_SESSION['AdminLogado']) && $_SESSION['AdminLogado'] == "ok"){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>

    <title>Área Administrativa</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <form action="processa_login.php" method="POST" class="formulario">

        <h1>Área Administrativa</h1>

        <input type="text" name="login" placeholder="Login" required>

        <input type="password" name="senha" placeholder="Senha" required>

        <input type="submit" value="Entrar" class="botao">

        <br><br>

        <a href="../index.php">Voltar à loja</a>

    </form>

</body>

</html>
