# Entrega 1:

## Requisitos Funcionais

| Requisito | Descrição | Importância |
| - | - | - |
| RF-001 | O sistema deve possuir autenticação de usuário com login e logout | Essencial |
| RF-002 | Em caso de falha na autenticação, o sistema deve informar o motivo da falha e permitir nova tentativa | Essencial |
| RF-003 | A interface principal deve exibir o nome do usuário logado | Essencial |
| RF-004 | A interface principal deve oferecer acesso ao cadastro de produto e à gestão de estoque | Essencial |
| RF-005 | O sistema deve listar os produtos cadastrados em uma tabela na tela de cadastro de produto, carregando os dados automaticamente ao acessar a interface | Essencial |
| RF-006 | A tela de cadastro de produto deve permitir busca por termo e atualizar a listagem conforme o filtro | Essencial |
| RF-007 | O sistema deve permitir inserir novo produto com dados de nome, categoria, material, tamanho, peso, estoque mínimo e quantidade disponível | Essencial |
| RF-008 | O sistema deve permitir editar os dados de um produto existente | Essencial |
| RF-009 | O sistema deve permitir excluir um produto existente do banco de dados | Essencial |
| RF-010 | O sistema deve realizar validação dos campos ao criar ou alterar produto e exibir alertas em caso de dados ausentes ou inválidos | Essencial |
| RF-011 | A interface de gestão de estoque deve listar os produtos cadastrados em ordem alfabética | Essencial |
| RF-012 | A interface de gestão de estoque deve permitir selecionar um produto e escolher o tipo de movimentação: entrada ou saída | Essencial |
| RF-013 | A interface de gestão de estoque deve permitir registrar a data da movimentação de estoque | Essencial |
| RF-014 | O sistema deve emitir alerta automático quando uma movimentação de saída deixar o estoque abaixo do mínimo configurado | Essencial |
| RF-015 | O sistema deve registrar o histórico de cada movimentação de estoque, incluindo responsável, data, tipo e quantidade | Essencial |
| RF-016 | Deve haver navegação clara para retornar à interface principal a partir das interfaces de cadastro de produto e gestão de estoque | Essencial |
| RF-017 | O sistema deve manter rastreabilidade e transparência das operações de estoque | Essencial |

### Descrição dos requisitos

- RF-001 a RF-004 tratam do acesso seguro e da navegação entre telas de login, principal, cadastro de produto e gestão de estoque.
- RF-005 a RF-010 detalham as operações de CRUD de produto e a validação de dados na interface de cadastro.
- RF-011 a RF-015 estabelecem o controle de estoque, incluindo ordenação alfabética, movimentações de entrada/saída, mínimo de estoque e registro de histórico.
- RF-016 garante que o usuário encontre formas claras de retorno à tela principal.
- RF-017 assegura que todas as movimentações sejam registradas para auditoria e análise posterior.

---

# Entrega 2:

## Diagrama Entidade-Relacionamento (DER)

### Banco de dados
- Nome do banco de dados: `saep_db`

### Entidades

### `usuario`
| Campo | Tipo | Restrições | Descrição |
| - | - | - | - |
| `id_usuario` | `integer` | PK, auto incremento | Identificador único do usuário |
| `nome` | `varchar(100)` | NOT NULL | Nome completo do usuário que realiza login |
| `email` | `varchar(150)` | NOT NULL | Email usado para autenticação |
| `senha` | `varchar(255)` | NOT NULL | Senha criptografada do usuário |

### ``produto``
| Campo | Tipo | Restrições | Descrição |
| - | - | - | - |
| `id_produto` | `integer` | PK, auto incremento | Identificador único do produto |
| `nome` | `varchar(150)` | NOT NULL | Nome do produto ou ferramenta |
| `categoria` | `varchar(80)` | NOT NULL | Categoria do item, por exemplo martelo ou chave de fenda |
| `material` | `varchar(80)` | NOT NULL | Material principal do produto |
| `tamanho` | `varchar(50)` | NOT NULL | Dimensão ou tamanho do produto |
| `peso` | `numeric(6,2)` | NOT NULL | Peso do produto em quilogramas |
| `estoque_minimo` | `integer` | NOT NULL | Quantidade mínima para alerta de estoque baixo |
| `quantidade_disponivel` | `integer` | NOT NULL | Quantidade atual disponível no estoque |

### ``movimentacao_estoque``
| Campo | Tipo | Restrições | Descrição |
| - | - | - | - |
| `id_movimentacao` | `integer` |  | Identificador único da movimentação |
| `id_produto` | `integer` | NOT NULL | Referência ao produto movimentado |
| `id_usuario` | `integer` | NOT NULL | Referência ao usuário responsável pela movimentação |
| `tipo_movimentacao` | `ENUM ('entrada', 'saida')` | NOT NULL | Tipo de movimentação de estoque |
| `quantidade` | `integer` | NOT NULL | Quantidade movimentada |
| `data_operacao` | `date` | NOT NULL | Data em que a movimentação foi registrada |
| `observacao` | `varchar(255)` |  | Observação opcional sobre a movimentação |

### Relacionamentos
- Um `usuario` pode registrar várias `movimentacao_estoque`.
- Um `produto` pode ter várias `movimentacao_estoque`.

### Diagrama simplificado

```mermaid
classDiagram
    class usuario{
        integer id_usuario
        varchar(100) nome
        varchar(150) email
        varchar(255) senha
    }

    class produto{
        integer id_produto
        varchar(150) nome
        varchar(80) categoria
        varchar(80) material
        varchar(50) tamanho
        numeric(6,2) peso
        integer estoque_minimo
        integer quantidade_disponivel
    }

    class movimentacao_estoque{
        integer id_movimentacao
        integer id_produto
        integer id_usuario
        ENUM("entrada","saida") tipo_movimentacao
        integer quantidade
        date data_operacao
        varchar(255) observacao
    }

    usuario "1" --> "1..*" movimentacao_estoque : registra
    produto "1" --> "0..*" movimentacao_estoque : movimenta
```

### Observações
- A tabela `produto` armazena as especificações de cada ferramenta, incluindo categoria, material, tamanho e peso.
- A tabela `movimentacao_estoque` registra o histórico completo de cada entrada ou saída, com data, quantidade e usuário responsável.
- O campo `estoque_minimo` serve para gerar alertas ao registrar saídas que deixam o nível abaixo do mínimo configurado.

---

# Entrega 3:

## Script de criação e população do banco de dados:

```sql
-- Script de criação e população do banco de dados saep_db para PostgreSQL

CREATE DATABASE saep_db;
\c saep_db;

CREATE TABLE IF NOT EXISTS usuario (
  id_usuario SERIAL PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS produto (
  id_produto SERIAL PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  categoria VARCHAR(80) NOT NULL,
  material VARCHAR(80) NOT NULL,
  tamanho VARCHAR(50) NOT NULL,
  peso NUMERIC(6,2) NOT NULL,
  estoque_minimo INTEGER NOT NULL CHECK (estoque_minimo >= 0),
  quantidade_disponivel INTEGER NOT NULL CHECK (quantidade_disponivel >= 0)
);

CREATE TYPE movimento_tipo AS ENUM ('entrada', 'saida');

CREATE TABLE IF NOT EXISTS movimentacao_estoque (
  id_movimentacao SERIAL PRIMARY KEY,
  id_produto INTEGER NOT NULL REFERENCES produto(id_produto) ON DELETE RESTRICT ON UPDATE CASCADE,
  id_usuario INTEGER NOT NULL REFERENCES usuario(id_usuario) ON DELETE RESTRICT ON UPDATE CASCADE,
  tipo_movimentacao movimento_tipo NOT NULL,
  quantidade INTEGER NOT NULL CHECK (quantidade >= 0),
  data_operacao DATE NOT NULL,
  observacao VARCHAR(255)
);

-- Dados de usuário
INSERT INTO usuario (nome, email, senha) VALUES
('Administrador', 'admin@saep.local', 'admin123'),
('João Silva', 'joao.silva@saep.local', 'senha123'),
('Maria Oliveira', 'maria.oliveira@saep.local', 'senha123');

-- Dados de produto
INSERT INTO produto (nome, categoria, material, tamanho, peso, estoque_minimo, quantidade_disponivel) VALUES
('Martelo de Unha', 'Martelo', 'Aço carbono / Fibra', 'Médio', 0.85, 5, 12),
('Chave de Fenda Isolada', 'Chave de Fenda', 'Aço cromo vanádio', '8 mm', 0.12, 8, 7),
('Alicate de Corte', 'Alicate', 'Aço forjado', '6"', 0.30, 6, 9);

-- Movimentações de estoque
INSERT INTO movimentacao_estoque (id_produto, id_usuario, tipo_movimentacao, quantidade, data_operacao, observacao) VALUES
(1, 1, 'entrada', 10, '2024-08-01', 'Recebimento de estoque inicial'),
(2, 2, 'saida', 5, '2024-08-05', 'Saída para montagem de kits isolantes'),
(3, 3, 'saida', 4, '2024-08-06', 'Saída para conserto de equipamento');
```

---

# Entrega 4:

**Como ainda não abordamos esse conteúdo dentro da sala de aula, o trecho da "Entrega 4" foi totalmente gerado por inteligência artificial baseado no sistema construído.**

## Casos de Teste de Software

### Ferramentas e Ambiente de Teste
- SGBD: PostgreSQL 15 ou superior
- Linguagem: PHP 8.2 ou superior
- Servidor web: Apache ou servidor integrado do PHP
- Navegador: Google Chrome, Microsoft Edge ou similar
- Sistema operacional de desenvolvimento: Windows 10/11 64-bit

### Caso de Teste 1: Autenticação bem-sucedida
- Objetivo: validar login correto do usuário.
- Pré-condição: usuário com credenciais válidas existe no banco.
- Passos:
  1. Abrir a página de login.
  2. Inserir email válido e senha correta.
  3. Enviar o formulário.
- Resultado esperado: usuário é autenticado e redirecionado para a interface principal; nome do usuário aparece na tela.

### Caso de Teste 2: Autenticação com falha
- Objetivo: validar mensagem de erro em caso de acesso inválido.
- Pré-condição: usuário ou senha incorreta.
- Passos:
  1. Abrir a página de login.
  2. Inserir email válido e senha incorreta ou email inexistente.
  3. Enviar o formulário.
- Resultado esperado: sistema exibe motivo da falha e permite nova tentativa de login.

### Caso de Teste 3: Acesso à interface principal e navegação
- Objetivo: validar acesso às telas de cadastro e gestão de estoque.
- Pré-condição: usuário autenticado.
- Passos:
  1. Logar no sistema.
  2. Verificar nome do usuário na interface principal.
  3. Clicar no link de cadastro de produto.
  4. Retornar à interface principal.
  5. Clicar no link de gestão de estoque.
- Resultado esperado: as telas são acessadas corretamente e o retorno à tela principal funciona.

### Caso de Teste 4: Cadastro de novo produto
- Objetivo: validar inclusão de produto.
- Pré-condição: usuário autenticado e formulário de produto acessível.
- Passos:
  1. Acessar a tela de cadastro de produto.
  2. Preencher os campos obrigatórios.
  3. Enviar o formulário.
- Resultado esperado: novo produto é inserido no banco e aparece na listagem.

### Caso de Teste 5: Edição de produto existente
- Objetivo: validar alteração de dados do produto.
- Pré-condição: produto cadastrado previamente.
- Passos:
  1. Localizar um produto na listagem.
  2. Abrir a opção de edição.
  3. Alterar dados válidos e salvar.
- Resultado esperado: as alterações são gravadas e refletidas na listagem.

### Caso de Teste 6: Exclusão de produto
- Objetivo: validar remoção de produto.
- Pré-condição: produto cadastrado previamente.
- Passos:
  1. Localizar um produto na lista.
  2. Solicitar exclusão do produto.
  3. Confirmar a ação se solicitado.
- Resultado esperado: produto é removido do banco e não aparece mais na listagem.

### Caso de Teste 7: Busca de produto
- Objetivo: validar mecanismo de pesquisa.
- Pré-condição: existem produtos cadastrados.
- Passos:
  1. Acessar a tela de cadastro de produto.
  2. Inserir termo de busca.
  3. Confirmar busca.
- Resultado esperado: a tabela atualiza exibindo apenas produtos que correspondem ao termo.

### Caso de Teste 8: Movimento de estoque de saída com alerta mínimo
- Objetivo: validar controle de estoque mínimo.
- Pré-condição: produto com quantidade disponível próxima ao estoque mínimo.
- Passos:
  1. Acessar a tela de gestão de estoque.
  2. Selecionar produto e tipo de movimentação "saída".
  3. Informar data e quantidade que causa queda abaixo do estoque mínimo.
  4. Confirmar movimentação.
- Resultado esperado: movimentação é registrada no histórico e alerta automático é exibido informando que o estoque ficou abaixo do mínimo.

### Caso de Teste 9: Registro de histórico de movimentação
- Objetivo: validar rastreabilidade de movimentações.
- Pré-condição: movimentação de estoque realizada.
- Passos:
  1. Realizar entrada ou saída de estoque.
  2. Consultar histórico de movimentações.
- Resultado esperado: registro contém produto, tipo de movimentação, quantidade, data e responsável.

---

# Entrega 5:

## Requisitos de Infraestrutura

1. SGBD utilizado e versão:
   - PostgreSQL 15 (ou superior)

2. Linguagem de programação e versão utilizada:
   - PHP 8.2

3. Sistema operacional utilizado e versão no desenvolvimento do sistema:
   - Windows 10 / Windows 11 64-bit