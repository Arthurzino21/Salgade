# Salgadê

Loja virtual de salgados e bebidas desenvolvida em **PHP procedural** com **MySQL**, para a disciplina de Desenvolvimento Web do IFBA – Campus Eunápolis. Roda localmente no **XAMPP** (Windows).

## Funcionalidades

- Vitrine de produtos lida do banco de dados, agrupada por categoria (Salgados e Bebidas)
- Cadastro de cliente, com validação de CPF, e login
- Carrinho de compras na sessão, com alteração de quantidade
- Finalização da compra com Pix, cartão ou dinheiro; a venda é gravada nas tabelas `vendas` e `vendas_itens`
- Envio do comprovante do pedido por e-mail, com PHPMailer e Gmail
- Área administrativa (`admin/`) com login próprio e cadastro de produtos com upload de imagem
- Página de teste de envio de e-mail (`admin/teste_email.php`)

## Upload de imagem

O cadastro de produtos (`admin/salvar_produto.php`) segue o manual *Upload de Arquivos com PHP*:

- aceita apenas requisições POST;
- trata cada código de erro de `$_FILES` com uma mensagem específica;
- limita o arquivo a 2 MiB;
- confere o tipo MIME real com `finfo` (JPG, PNG, WEBP e GIF);
- salva com nome aleatório gerado por `random_bytes()`, usando `move_uploaded_file()`;
- grava o produto no banco com consulta preparada e apaga a imagem se o banco recusar;
- registra data, nome gerado e tamanho em `logs/registro.txt`.

A pasta `img/` possui um `.htaccess` que bloqueia a listagem da pasta e a execução de scripts. A pasta `logs/` possui um `.htaccess` que bloqueia o acesso pelo navegador.

## Envio de e-mail

`arq/email.php` segue o manual *Configuração do XAMPP para Envio de E-mails* (Método B):

- PHPMailer com SMTP do Gmail, porta 587 e STARTTLS;
- senha de aplicativo do Google;
- credenciais em `smtp.php`, fora do `htdocs` (`C:\xampp\config\smtp.php`);
- destinatário validado e erros registrados com `error_log()`;
- ao finalizar a compra, o comprovante é enviado para o e-mail cadastrado do cliente.

## Estrutura

```
salgade/
├── index.php                  vitrine de produtos
├── login.php, processa_login.php, logout.php, erro.php
├── cadastro1.php, cadastro2.php, salvar_usuario.php, salvar_login.php
├── adicionar_carrinho.php, carrinho.php, limpar_carrinho.php
├── confirmar.php, salvar_venda.php
├── admin/
│   ├── index.php, login.php, processa_login.php, logout.php
│   ├── salvar_produto.php     cadastro de produto com upload
│   └── teste_email.php        teste de envio de e-mail
├── arq/
│   ├── cons.php               dados de conexão com o banco
│   ├── DLL.php                funções auxiliares (banco, formulário etc.)
│   ├── email.php              envio de e-mail com PHPMailer
│   ├── smtp.exemplo.php       modelo do arquivo de credenciais
│   └── banco.php, exemplo.php, form.html
├── banco/banco_salgade.sql    script de criação do banco
├── css/style.css
├── js/validacoes.js           validação de CPF
├── img/                       imagens dos produtos
├── logs/                      registro de uploads
├── vendas/                    arquivos .dat de vendas
├── docs/modelo_conceitual.md  modelo conceitual
└── composer.json              dependência do PHPMailer
```

## Como rodar

**Pré-requisitos:** XAMPP com Apache e MySQL. Para o e-mail, o [Composer](https://getcomposer.org/download/) configurado com o PHP do XAMPP (`C:\xampp\php\php.exe`).

1. Copie a pasta do projeto para `C:\xampp\htdocs\salgade`.
2. No XAMPP Control Panel, clique em **Start** em **Apache** e em **MySQL**.
3. Abra `http://localhost/phpmyadmin`, vá na aba **Importar** e selecione `banco/banco_salgade.sql`.
4. Acesse `http://localhost/salgade/`.

A conexão com o banco está em `arq/cons.php` (usuário `root`, sem senha, banco `salgade`).

### Configurar o e-mail

1. Na Conta Google, ative a verificação em duas etapas e crie uma senha de aplicativo em `myaccount.google.com/apppasswords`.
2. No PowerShell, instale o PHPMailer:
   ```powershell
   cd C:\xampp\htdocs\salgade
   composer install
   ```
3. Crie a pasta `C:\xampp\config`, copie `arq/smtp.exemplo.php` para `C:\xampp\config\smtp.php` e preencha seu Gmail e a senha de aplicativo.
4. Entre na área administrativa e use **Testar envio de e-mail**.

### Área administrativa

Acesse `http://localhost/salgade/admin/login.php` com o login `admin`.

## Banco de dados

Tabelas criadas por `banco/banco_salgade.sql`: `usuarios`, `logins`, `produtos`, `vendas`, `vendas_itens` e `administradores`. O diagrama está em [`docs/modelo_conceitual.md`](docs/modelo_conceitual.md).

## Créditos

Manuais de apoio: *Upload de Arquivos com PHP* e *Configuração do XAMPP para Envio de E-mails*, de Marco Paranhos – IFBA, Campus Eunápolis.
