<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Salgadê</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header class="menu">

        <div class="logo">
            <img src="img/salgade.png">
        </div>

        <nav class="links">
            <a href="#inicio">Início</a>
            <a href="#produtos">Produtos</a>
            <a href="#sobre">Sobre</a>
            <?php if (isset($_SESSION['Logado']) && $_SESSION['Logado'] == "ok"): ?>
                <div class="user-name"><?php echo htmlspecialchars($_SESSION['Nome']); ?></div>
                <a href="logout.php">Sair</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['AdminLogado']) && $_SESSION['AdminLogado'] == "ok"): ?>
                <a href="admin/index.php">Administração</a>
            <?php endif; ?>
            <a href="carrinho.php">Carrinho</a>
        </nav>

    </header>

    <section class="banner" id="inicio">

        <h1>SALGADÊ</h1>

        <p>O sabor que vicia</p>

        <a href="#produtos" class="btn-banner">
            Ver Produtos
        </a>

    </section>

    <h1 id="produtos">Nossos Produtos</h1>

<?php

include "arq/cons.php";
require_once "arq/DLL.php";

$consulta_produtos = "SELECT * FROM produtos ORDER BY categoria, id";
$resultado_produtos = banco($server, $user, $password, $db, $consulta_produtos);

$categoria_atual = "";

while($produto = $resultado_produtos->fetch_assoc()){

    if($categoria_atual != $produto['categoria']){

        if($categoria_atual != ""){
            echo '</div>';
        }

        $categoria_atual = $produto['categoria'];

        echo '<h1>'.htmlspecialchars($categoria_atual).'</h1>';
        echo '<div class="produtos">';
    }

?>

        <div class="card">

            <img src="img/<?php echo htmlspecialchars($produto['imagem']); ?>">

            <h2><?php echo htmlspecialchars($produto['nome']); ?></h2>

            <p><?php echo htmlspecialchars($produto['descricao']); ?></p>

            <h3>R$ <?php echo number_format($produto['preco'],2,",","."); ?></h3>

            <form action="adicionar_carrinho.php" method="POST">

                <input type="hidden" name="produto" value="<?php echo htmlspecialchars($produto['nome']); ?>">

                <input type="hidden" name="valor" value="<?php echo htmlspecialchars($produto['preco']); ?>">

                <input type="hidden" name="imagem" value="<?php echo htmlspecialchars($produto['imagem']); ?>">

                <input type="submit" value="Adicionar ao Carrinho" class="botao">

            </form>

        </div>

<?php

}

if($categoria_atual != ""){
    echo '</div>';
}

?>

    <section id="sobre" class="sobre">

        <h1>Sobre a Salgadê</h1>

        <p>
            Especializada em salgados artesanais feitos diariamente,
            com ingredientes de qualidade e muito sabor.
        </p>

    </section>

    <footer class="rodape">

        <div class="rodape-conteudo">

            <div>
                <img src="img/salgade.png" width="100">
                <p>O sabor que vicia.</p>
            </div>

            <div>

                <h3>Contato</h3>

                <p>Eunápolis - BA</p>

                <p>(73) 99999-9999</p>

                <p>contato@salgade.com</p>

            </div>

        </div>

        <div class="rodape-copy">

            © <?php echo date("Y"); ?> Salgadê

        </div>

    </footer>

</body>

</html>