<?php

// Página de diagnóstico: envia um e-mail de teste para o próprio remetente configurado.
// Só acessível para o administrador logado.

session_start();

if(!isset($_SESSION['AdminLogado']) || $_SESSION['AdminLogado'] != "ok"){
    header("Location: login.php");
    exit;
}

require_once "../arq/email.php";

$resultado = '';
$config_path = caminho_config_smtp();

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    if($config_path === ''){
        $resultado = 'Falha: arquivo smtp.php não encontrado.';
    }else{
        $config = require $config_path;
        $para = $config['usuario'] ?? '';

        if(enviar_email($para, 'Salgadê - teste de e-mail', '<b>Teste de envio do Salgadê!</b>', 'Teste de envio do Salgadê!')){
            $resultado = 'Mensagem entregue ao servidor SMTP. Confira a caixa de entrada e o spam de ' . $para . '.';
        }else{
            $resultado = 'Falha no envio: ' . ultimo_erro_email();
        }
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Teste de e-mail - Salgadê</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="card2">

        <h1>Teste de e-mail</h1>

        <p>PHPMailer: <?php echo class_exists('PHPMailer\\PHPMailer\\PHPMailer') ? 'instalado' : 'NÃO instalado (rode composer install)'; ?></p>

        <p>Credenciais: <?php echo $config_path !== '' ? 'encontradas' : 'NÃO encontradas (veja o README)'; ?></p>

        <br>

        <form method="POST">
            <input type="submit" value="Enviar e-mail de teste" class="botao">
        </form>

        <?php if($resultado !== ''){ ?>
            <br>
            <p><?php echo htmlspecialchars($resultado); ?></p>
        <?php } ?>

        <br>

        <a href="index.php"><button type="button" class="botao">Voltar</button></a>

    </div>

</body>

</html>
