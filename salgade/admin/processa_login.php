<?php

session_start();

include "../arq/cons.php";
require_once "../arq/DLL.php";

extract($_POST);

$consulta = "SELECT * FROM administradores WHERE login = '$login'";
$resultado = banco($server, $user, $password, $db, $consulta);

if($linha = $resultado->fetch_assoc()){

    if(password_verify($senha, $linha['senha'])){

        $_SESSION['AdminLogado'] = "ok";
        $_SESSION['AdminLogin'] = $linha['login'];

        header("Location: index.php");
        exit;

    }

}

header("Location: login.php");
exit;

?>
