<?php

// Envio de e-mail com PHPMailer (Método B do manual "Configuração do XAMPP para Envio de E-mails").
// Gmail + senha de aplicativo, porta 587 com STARTTLS.

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

// Guarda a última mensagem de erro (útil para a página de teste)
function ultimo_erro_email($novo = null) {
    static $erro = '';
    if ($novo !== null) {
        $erro = $novo;
    }
    return $erro;
}

// Procura o arquivo de credenciais. O ideal é ficar FORA do htdocs.
function caminho_config_smtp() {
    $candidatos = [
        dirname(__DIR__, 3) . '/config/smtp.php',   // ex.: C:/xampp/config/smtp.php
        'C:/xampp/config/smtp.php',
        __DIR__ . '/smtp.php'                       // alternativa local (não vai para o Git)
    ];

    foreach ($candidatos as $caminho) {
        if (file_exists($caminho)) {
            return $caminho;
        }
    }
    return '';
}

function enviar_email($destinatario, $assunto, $mensagem_html, $mensagem_texto = '') {

    ultimo_erro_email('');

    if (!filter_var($destinatario, FILTER_VALIDATE_EMAIL)) {
        ultimo_erro_email('Endereço de destino inválido.');
        return false;
    }

    if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
        ultimo_erro_email('PHPMailer não instalado. Execute "composer install" na pasta do projeto.');
        return false;
    }

    $arquivo_config = caminho_config_smtp();
    if ($arquivo_config === '') {
        ultimo_erro_email('Arquivo smtp.php não encontrado (veja o README).');
        return false;
    }

    $config = require $arquivo_config;

    if (!is_array($config) || empty($config['usuario']) || empty($config['senha'])) {
        ultimo_erro_email('smtp.php precisa retornar "usuario" e "senha".');
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['usuario'];
        $mail->Password   = str_replace(' ', '', $config['senha']); // senha de app sem espaços
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';
        $mail->Timeout    = 15;   // não trava a compra se estiver sem internet
        $mail->SMTPDebug  = 0;    // use 2 apenas para diagnóstico local

        $mail->setFrom($config['usuario'], 'Salgadê');
        $mail->addAddress($destinatario);

        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $mensagem_html;
        $mail->AltBody = $mensagem_texto;

        $mail->send();
        return true;

    } catch (Exception $e) {
        ultimo_erro_email($mail->ErrorInfo);
        error_log('Erro PHPMailer: ' . $mail->ErrorInfo);
        return false;
    }
}

?>
