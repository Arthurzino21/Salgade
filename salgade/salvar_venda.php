<?php

session_start();

if(!isset($_SESSION['Logado'])){
    header("Location: login.php");
    exit;
}

if(empty($_SESSION['carrinho'])){
    header("Location: carrinho.php");
    exit;
}

include "arq/cons.php";
require_once "arq/DLL.php";
require_once "arq/email.php";

extract($_POST);

if(!isset($nomecartao)){
    $nomecartao = '';
}

$num = rand(1000,9999);
$data_banco = date("Y-m-d H:i:s");
$data = date("d/m/Y H:i:s");

$total = 0;

foreach($_SESSION['carrinho'] as $item){
    $total += $item['valor'] * $item['quantidade'];
}

$cliente = $_SESSION['Nome'];


$consulta = "INSERT INTO vendas (num, cliente, pagamento, data_venda, nome_cartao, total)
             VALUES ('$num', '$cliente', '$pagamento', '$data_banco', '$nomecartao', '$total')";

banco($server, $user, $password, $db, $consulta);


$consulta_id = "SELECT id FROM vendas WHERE num = '$num' ORDER BY id DESC LIMIT 1";
$resultado = banco($server, $user, $password, $db, $consulta_id);
$linha = $resultado->fetch_assoc();
$venda_id = $linha['id'];


foreach($_SESSION['carrinho'] as $item){

    $subtotal = $item['valor'] * $item['quantidade'];

    $consulta_item = "INSERT INTO vendas_itens (venda_id, produto, quantidade, valor, subtotal)
                      VALUES ('$venda_id', '{$item['produto']}', '{$item['quantidade']}', '{$item['valor']}', '$subtotal')";

    banco($server, $user, $password, $db, $consulta_item);

}


// Opção B - envio do comprovante por e-mail (PHPMailer)
$consulta_email = "SELECT email FROM usuarios WHERE cpf = '{$_SESSION['CPF']}'";
$resultado_email = banco($server, $user, $password, $db, $consulta_email);
$linha_email = $resultado_email->fetch_assoc();
$email_cliente = $linha_email['email'] ?? '';
$email_enviado = false;

if(!empty($email_cliente)){

    $html = "<h2>Pedido #$num</h2>";
    $html .= "<p><b>Cliente:</b> " . htmlspecialchars($cliente) . "</p>";
    $html .= "<p><b>Pagamento:</b> " . htmlspecialchars($pagamento) . "</p>";

    foreach($_SESSION['carrinho'] as $item){
        $html .= "<p>" . htmlspecialchars($item['produto'])
              . " - Qtd: " . $item['quantidade']
              . " - R$ " . number_format($item['valor'] * $item['quantidade'], 2, ",", ".") . "</p>";
    }

    $html .= "<h3>Total: R$ " . number_format($total, 2, ",", ".") . "</h3>";

    $email_enviado = enviar_email($email_cliente, "Salgadê - Pedido #$num", $html, "Pedido #$num - Total: R$ " . number_format($total, 2, ",", "."));

}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Compra Realizada</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <div class="sucesso">

        <div class="infossucesso">

            <h1>✅ Compra Realizada com Sucesso!</h1>

            <h2>Pedido #<?php echo $num; ?></h2>

            <p>
                <strong>Data:</strong>
                <?php echo $data; ?>
            </p>

            <p>
                <strong>Cliente:</strong>
                <?php echo $_SESSION['Nome']; ?>
            </p>

            <p>
                <strong>Pagamento:</strong>
                <?php echo $pagamento; ?>
            </p>

            <?php if(!empty($email_cliente)){ ?>
            <p>
                <?php
                if($email_enviado){
                    echo "📧 Comprovante enviado ao servidor de e-mail para " . htmlspecialchars($email_cliente) . ".";
                }else{
                    echo "Não foi possível enviar o comprovante por e-mail.";
                }
                ?>
            </p>
            <?php } ?>

            <hr>

            <h2>Produtos Comprados</h2>

            <?php

foreach($_SESSION['carrinho'] as $item){

    $subtotal =
    $item['valor'] *
    $item['quantidade'];

?>

            <p>

                <?php echo $item['produto']; ?>

                -

                Qtd:
                <?php echo $item['quantidade']; ?>

                -

                R$
                <?php echo number_format($subtotal,2,",","."); ?>

            </p>

            <?php

}

?>

            <hr>

            <h2>

                Total:
                R$
                <?php echo number_format($total,2,",","."); ?>

            </h2>

            <br>

            <a href="index.php">

                <button class="botao">

                    Voltar à Loja

                </button>

            </a>

        </div>

    </div>

</body>

</html>

<?php

unset($_SESSION['carrinho']);

?>
