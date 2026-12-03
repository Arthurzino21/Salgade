# Modelo Conceitual – Salgadê

Modelo entidade-relacionamento (conceitual) da loja Salgadê. O diagrama abaixo usa Mermaid e é renderizado automaticamente pelo GitHub.

```mermaid
erDiagram
    USUARIO ||--o{ LOGIN : "possui"
    USUARIO ||--o{ VENDA : "realiza"
    VENDA ||--|{ ITEM_VENDA : "contém"
    PRODUTO ||--o{ ITEM_VENDA : "é vendido em"
    ADMINISTRADOR ||--o{ PRODUTO : "cadastra"

    USUARIO {
        string cpf
        string nome
        string email
        string endereco
        string bairro
        string cidade
        string estado
        string cep
    }
    LOGIN {
        string login
        string senha
    }
    PRODUTO {
        string nome
        string descricao
        decimal preco
        string imagem
        string categoria
    }
    VENDA {
        int numero
        datetime data
        string pagamento
        string nome_cartao
        decimal total
    }
    ITEM_VENDA {
        int quantidade
        decimal valor
        decimal subtotal
    }
    ADMINISTRADOR {
        string login
        string senha
    }
```

## Entidades

| Entidade | Descrição | Identificador |
|---|---|---|
| Usuário | Cliente cadastrado na loja | CPF |
| Login | Credencial de acesso do cliente | login |
| Produto | Salgado ou bebida à venda (categorias: Salgados e Bebidas) | nome |
| Venda | Pedido finalizado por um cliente | número do pedido |
| Item de venda | Produto, quantidade e valor dentro de uma venda | (venda + produto) |
| Administrador | Responsável pela área administrativa | login |

## Relacionamentos e cardinalidades

| Relacionamento | Cardinalidade | Leitura |
|---|---|---|
| Usuário **possui** Login | 1 : N | Um usuário tem um ou mais logins; cada login pertence a um usuário |
| Usuário **realiza** Venda | 1 : N | Um usuário faz várias vendas; cada venda é de um usuário |
| Venda **contém** Item de venda | 1 : N | Toda venda tem ao menos um item |
| Produto **é vendido em** Item de venda | 1 : N | Um produto pode aparecer em vários itens; um item refere-se a um produto |
| Administrador **cadastra** Produto | 1 : N | Um administrador cadastra vários produtos |

## Conceitual × banco de dados atual

O arquivo `banco/banco_salgade.sql` implementa o modelo acima com estas diferenças, que valem como pontos de melhoria:

| Relacionamento | Como está no banco hoje | Melhoria sugerida |
|---|---|---|
| Usuário realiza Venda | `vendas.cliente` guarda o **nome** (texto), sem chave estrangeira | Guardar o CPF como chave estrangeira |
| Produto é vendido em Item | `vendas_itens.produto` guarda o **nome** (texto), sem chave estrangeira | Guardar `produto_id` como chave estrangeira |
| Administrador cadastra Produto | Não é registrado quem cadastrou | Opcional: coluna `administrador_id` em `produtos` |
| Venda (`num`) | Número aleatório de 4 dígitos, pode repetir | O identificador real é `vendas.id` |

## Dicionário resumido (tabelas)

| Tabela | Chave primária | Chaves estrangeiras |
|---|---|---|
| `usuarios` | `cpf` | – |
| `logins` | `login` | `cpf` → `usuarios` |
| `produtos` | `id` (nome único) | – |
| `vendas` | `id` | – |
| `vendas_itens` | `id` | `venda_id` → `vendas` |
| `administradores` | `id` (login único) | – |
