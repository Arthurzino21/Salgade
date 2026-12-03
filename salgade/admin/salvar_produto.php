<?php

// Cadastro de produto com upload de imagem.
// Segue o manual "Upload de Arquivos com PHP" (IFBA - Marco Paranhos):
// POST -> $_FILES -> erros -> tamanho -> tipo MIME real (finfo) -> nome aleatório -> move_uploaded_file()

session_start();

if(!isset($_SESSION['AdminLogado']) || $_SESSION['AdminLogado'] != "ok"){
    header("Location: login.php");
    exit;
}

include "../arq/cons.php";
require_once "../arq/DLL.php";

// Mostra uma mensagem de erro dentro do visual da loja e encerra o script
function mensagem_erro($texto){
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Erro</title>';
    echo '<link rel="stylesheet" href="../css/style.css"></head><body>';
    echo '<div class="card2"><h1>Não foi possível cadastrar</h1>';
    echo '<p>' . htmlspecialchars($texto) . '</p><br>';
    echo '<a href="index.php"><button type="button" class="botao">Voltar</button></a>';
    echo '</div></body></html>';
    exit;
}

// 1) Só aceita acesso pelo formulário (POST)
if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    mensagem_erro('Envie os dados pelo formulário.');
}

// 2) Campos de texto
$nome      = trim($_POST['nome'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
$categoria = $_POST['categoria'] ?? '';
$preco     = str_replace(',', '.', trim($_POST['preco'] ?? ''));

if($nome === '' || strlen($nome) > 100){
    mensagem_erro('Informe o nome do produto (até 100 caracteres).');
}
if($descricao === '' || strlen($descricao) > 255){
    mensagem_erro('Informe a descrição (até 255 caracteres).');
}
if(!in_array($categoria, ['Salgados', 'Bebidas'], true)){
    mensagem_erro('Categoria inválida.');
}
if(!is_numeric($preco) || $preco < 0 || $preco >= 100000){
    mensagem_erro('Informe um preço válido.');
}
$preco = round((float)$preco, 2);

// 3) O arquivo chegou?
if(!isset($_FILES['imagem']) || !is_array($_FILES['imagem'])){
    mensagem_erro('Arquivo não recebido. Verifique post_max_size no php.ini.');
}

$arquivo = $_FILES['imagem'];

// 4) Erros de upload, com mensagem específica para cada código
switch($arquivo['error']){
    case UPLOAD_ERR_OK:
        break;
    case UPLOAD_ERR_NO_FILE:
        mensagem_erro('Nenhum arquivo foi enviado. Escolha uma imagem.');
        break;
    case UPLOAD_ERR_INI_SIZE:
    case UPLOAD_ERR_FORM_SIZE:
        mensagem_erro('A imagem excede o tamanho permitido (2 MiB).');
        break;
    case UPLOAD_ERR_PARTIAL:
        mensagem_erro('O envio foi interrompido. Tente novamente.');
        break;
    case UPLOAD_ERR_NO_TMP_DIR:
        mensagem_erro('Pasta temporária do PHP não encontrada (upload_tmp_dir).');
        break;
    case UPLOAD_ERR_CANT_WRITE:
        mensagem_erro('Falha ao gravar no disco. Verifique espaço e permissões.');
        break;
    default:
        mensagem_erro('Falha no upload. Código: ' . $arquivo['error']);
}

// 5) Tamanho máximo: 2 MiB
$limite = 2 * 1024 * 1024;
if($arquivo['size'] <= 0 || $arquivo['size'] > $limite){
    mensagem_erro('A imagem deve ter até 2 MiB.');
}

// 6) Tipo MIME real (lido do conteúdo, não do nome nem do que o navegador diz)
$tipos = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif'
];

$info = finfo_open(FILEINFO_MIME_TYPE);
if($info === false){
    mensagem_erro('A verificação do arquivo falhou (extensão fileinfo).');
}
$mime = finfo_file($info, $arquivo['tmp_name']);
finfo_close($info);

if($mime === false || !isset($tipos[$mime])){
    mensagem_erro('Formato inválido: use JPG, PNG, WEBP ou GIF.');
}

// Segunda checagem: precisa ser uma imagem de verdade
if(getimagesize($arquivo['tmp_name']) === false){
    mensagem_erro('O arquivo enviado não é uma imagem válida.');
}

// 7) Destino: a pasta img/ (as imagens precisam ser públicas para aparecer na loja)
$pasta = __DIR__ . '/../img/';
if(!is_dir($pasta)){
    if(!mkdir($pasta, 0755, true)){
        mensagem_erro('Não foi possível criar a pasta de imagens.');
    }
}

// Nome gerado pelo servidor: nunca usa o nome enviado pelo usuário
$nome_imagem = bin2hex(random_bytes(16)) . '.' . $tipos[$mime];
$destino = $pasta . $nome_imagem;

if(!move_uploaded_file($arquivo['tmp_name'], $destino)){
    mensagem_erro('Não foi possível salvar a imagem na pasta img/.');
}

// 8) Grava o produto no banco (consulta preparada)
try{

    $conexao = new mysqli($server, $user, $password, $db);
    $conexao->set_charset('utf8mb4');

    $comando = $conexao->prepare(
        "INSERT INTO produtos (nome, descricao, preco, imagem, categoria) VALUES (?, ?, ?, ?, ?)"
    );
    $comando->bind_param('ssdss', $nome, $descricao, $preco, $nome_imagem, $categoria);
    $comando->execute();
    $comando->close();
    $conexao->close();

}catch(mysqli_sql_exception $e){

    // Se o banco recusou, remove a imagem para não deixar arquivo órfão
    unlink($destino);

    if($e->getCode() == 1062){
        mensagem_erro('Já existe um produto com esse nome.');
    }
    mensagem_erro('Erro ao gravar no banco de dados.');
}

// 9) Registro simples do upload (data, nome gerado, tamanho). Sem caminhos temporários.
$pasta_log = __DIR__ . '/../logs/';
if(!is_dir($pasta_log)){
    if(mkdir($pasta_log, 0755, true)){
        file_put_contents($pasta_log . '.htaccess', "Require all denied\n");
    }
}
if(is_dir($pasta_log)){
    $linha = date('Y-m-d H:i:s') . ' | ' . $nome_imagem . ' | ' . $arquivo['size'] . " bytes\n";
    file_put_contents($pasta_log . 'registro.txt', $linha, FILE_APPEND | LOCK_EX);
}

header("Location: index.php?ok=1");
exit;

?>
