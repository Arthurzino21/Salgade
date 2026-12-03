<?php

session_start();

if(!isset($_SESSION['AdminLogado']) || $_SESSION['AdminLogado'] != "ok"){
    header("Location: login.php");
    exit;
}

include "../arq/cons.php";
require_once "../arq/DLL.php";

$consulta = "SELECT * FROM produtos ORDER BY categoria, nome";
$resultado = banco($server, $user, $password, $db, $consulta);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Administração - Salgadê</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <div class="card2">

        <h1>Área Administrativa</h1>

        <?php if(isset($_GET['ok'])){ ?>
            <p>✅ Produto cadastrado com sucesso!</p>
        <?php } ?>

        <h2>Adicionar novo produto</h2>

        <form action="salvar_produto.php" method="POST" enctype="multipart/form-data" class="formulario">

            <input type="text" name="nome" placeholder="Nome do produto" required>

            <input type="text" name="descricao" placeholder="Descrição" required>

            <input type="number" name="preco" placeholder="Preço" step="0.01" min="0" required>

            <select name="categoria" required>

                <option value="Salgados">Salgados</option>
                <option value="Bebidas">Bebidas</option>

            </select>

            <input type="file" name="imagem" accept=".jpg,.jpeg,.png,.webp,.gif" required>

            <small>Formatos: JPG, PNG, WEBP ou GIF - até 2 MiB.</small>

            <input type="submit" value="Cadastrar Produto" class="botao">

        </form>

        <h2>Produtos cadastrados</h2>

        <?php while($produto = $resultado->fetch_assoc()){ ?>

            <div class="card2">

                <img src="../img/<?php echo htmlspecialchars($produto['imagem']); ?>" width="180">

                <h2><?php echo htmlspecialchars($produto['nome']); ?></h2>

                <p><?php echo htmlspecialchars($produto['descricao']); ?></p>

                <p>
                    R$ <?php echo number_format($produto['preco'],2,",","."); ?>
                    -
                    <?php echo htmlspecialchars($produto['categoria']); ?>
                </p>

            </div>

        <?php } ?>

        <a href="teste_email.php">

            <button type="button" class="botao">Testar envio de e-mail</button>

        </a>

        <br><br>

        <a href="logout.php">

            <button type="button" class="botao">Sair da Administração</button>

        </a>

        <br><br>

        <a href="../index.php">

            <button type="button" class="botao">Voltar à Loja</button>

        </a>

    </div>

</body>

</html>
