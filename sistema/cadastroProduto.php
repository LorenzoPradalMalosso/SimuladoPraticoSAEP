<?php 

    require_once "includes/auth.php";
    require_once "database/conexao.php";

    $usuarioId = $_SESSION["id_usuario"];
    $mensagem = "";

    function e(?string $value): string
    {
        return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
    }

    $search = trim($_GET['search'] ?? '');
    $produtoEdicao = null;


    if (isset($_GET['editar'])) {
        $id = intval($_GET['editar']);
        if ($id > 0) {
            $stmt = $conexao->prepare('SELECT * FROM produto WHERE id_produto = :id');
            $stmt->execute(['id' => $id]);
            $produtoEdicao = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $acao = $_POST['acao'] ?? '';
        $idProduto = intval($_POST['id_produto'] ?? 0);
        $nome = trim($_POST['nome'] ?? '');
        $categoria = trim($_POST['categoria'] ?? '');
        $material = trim($_POST['material'] ?? '');
        $tamanho = trim($_POST['tamanho'] ?? '');
        $peso = trim($_POST['peso'] ?? '');
        $estoqueMinimo = intval($_POST['estoque_minimo'] ?? 0);
        $quantidadeDisponivel = intval($_POST['quantidade_disponivel'] ?? 0);

        if ($acao === 'salvar') {
            if ($nome === '' || $categoria === '' || $material === '' || $tamanho === '' || $peso === '' || !is_numeric($peso)) {
                $mensagem = 'Preencha todos os campos corretamente.';
            } else {
                if ($idProduto > 0) {
                    $stmt = $conexao->prepare('UPDATE produto SET nome = :nome, categoria = :categoria, material = :material, tamanho = :tamanho, peso = :peso, estoque_minimo = :estoque_minimo, quantidade_disponivel = :quantidade_disponivel WHERE id_produto = :id');
                    $stmt->execute([
                        'nome' => $nome,
                        'categoria' => $categoria,
                        'material' => $material,
                        'tamanho' => $tamanho,
                        'peso' => $peso,
                        'estoque_minimo' => $estoqueMinimo,
                        'quantidade_disponivel' => $quantidadeDisponivel,
                        'id' => $idProduto,
                    ]);
                    header('Location: cadastroProduto.php');
                    exit;
                } else {
                    $stmt = $conexao->prepare('INSERT INTO produto (nome, categoria, material, tamanho, peso, estoque_minimo, quantidade_disponivel) VALUES (:nome, :categoria, :material, :tamanho, :peso, :estoque_minimo, :quantidade_disponivel)');
                    $stmt->execute([
                        'nome' => $nome,
                        'categoria' => $categoria,
                        'material' => $material,
                        'tamanho' => $tamanho,
                        'peso' => $peso,
                        'estoque_minimo' => $estoqueMinimo,
                        'quantidade_disponivel' => $quantidadeDisponivel,
                    ]);
                    header('Location: cadastroProduto.php');
                    exit;
                }
            }
        }

        if ($acao === 'excluir' && $idProduto > 0) {
            $stmt = $conexao->prepare('DELETE FROM produto WHERE id_produto = :id');
            $stmt->execute(['id' => $idProduto]);
            header('Location: cadastroProduto.php');
            exit;
        }
    }

    $query = 'SELECT * FROM produto';
    $params = [];
    if ($search !== '') {
        $query .= ' WHERE nome ILIKE :termo OR categoria ILIKE :termo OR material ILIKE :termo';
        $params['termo'] = "%{$search}%";
    }
    $query .= ' ORDER BY nome';
    $stmt = $conexao->prepare($query);
    $stmt->execute($params);
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produto</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page page-form">
    <?php include "includes/header.php"; ?>
    <main class="page-main">
        <section class="page-section">
            <h1 class="page-title">Cadastro de Produto</h1>

            <?php if ($mensagem !== ''): ?>
                <div class="alert alert-error"><?= e($mensagem) ?></div>
            <?php endif; ?>

            <div class="search-row">
                <form class="search-form" method="get" action="cadastroProduto.php">
                    <label class="search-label" for="search">Buscar</label>
                    <input class="search-input" type="text" id="search" name="search" value="<?= e($search) ?>">
                    <button class="button button-secondary" type="submit">Pesquisar</button>
                </form>
            </div>

            <form class="form-card" method="post" action="cadastroProduto.php">
                <input type="hidden" name="acao" value="salvar">
                <input type="hidden" name="id_produto" value="<?= e((string)($produtoEdicao['id_produto'] ?? '')) ?>">

                <div class="form-row">
                    <label class="form-label" for="nome">Nome</label>
                    <input class="form-input" type="text" id="nome" name="nome" value="<?= e($produtoEdicao['nome'] ?? '') ?>" required>
                </div>
                <div class="form-row">
                    <label class="form-label" for="categoria">Categoria</label>
                    <input class="form-input" type="text" id="categoria" name="categoria" value="<?= e($produtoEdicao['categoria'] ?? '') ?>" required>
                </div>
                <div class="form-row">
                    <label class="form-label" for="material">Material</label>
                    <input class="form-input" type="text" id="material" name="material" value="<?= e($produtoEdicao['material'] ?? '') ?>" required>
                </div>
                <div class="form-row">
                    <label class="form-label" for="tamanho">Tamanho</label>
                    <input class="form-input" type="text" id="tamanho" name="tamanho" value="<?= e($produtoEdicao['tamanho'] ?? '') ?>" required>
                </div>
                <div class="form-row">
                    <label class="form-label" for="peso">Peso</label>
                    <input class="form-input" type="number" step="0.01" id="peso" name="peso" value="<?= e((string)($produtoEdicao['peso'] ?? '')) ?>" required>
                </div>
                <div class="form-row">
                    <label class="form-label" for="estoque_minimo">Estoque mínimo</label>
                    <input class="form-input" type="number" id="estoque_minimo" name="estoque_minimo" value="<?= e((string)($produtoEdicao['estoque_minimo'] ?? '')) ?>" min="0" required>
                </div>
                <div class="form-row">
                    <label class="form-label" for="quantidade_disponivel">Quantidade disponível</label>
                    <input class="form-input" type="number" id="quantidade_disponivel" name="quantidade_disponivel" value="<?= e((string)($produtoEdicao['quantidade_disponivel'] ?? '')) ?>" min="0" required>
                </div>
                <button class="button button-primary" type="submit"><?= $produtoEdicao ? 'Atualizar produto' : 'Cadastrar produto' ?></button>
            </form>

            <h2 class="section-title">Produtos cadastrados</h2>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Material</th>
                            <th>Tamanho</th>
                            <th>Peso</th>
                            <th>Estoque mínimo</th>
                            <th>Quantidade disponível</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr>
                                <td><?= e($produto['nome']) ?></td>
                                <td><?= e($produto['categoria']) ?></td>
                                <td><?= e($produto['material']) ?></td>
                                <td><?= e($produto['tamanho']) ?></td>
                                <td><?= e($produto['peso']) ?></td>
                                <td><?= e($produto['estoque_minimo']) ?></td>
                                <td><?= e($produto['quantidade_disponivel']) ?></td>
                                <td class="table-actions">
                                    <a class="button button-secondary" href="cadastroProduto.php?editar=<?= e((string)$produto['id_produto']) ?>">Editar</a>
                                    <form class="inline-form" method="post" action="cadastroProduto.php">
                                        <input type="hidden" name="acao" value="excluir">
                                        <input type="hidden" name="id_produto" value="<?= e((string)$produto['id_produto']) ?>">
                                        <button class="button button-danger" type="submit" onclick="return confirm('Deseja excluir este produto?');">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <?php include "includes/footer.php"; ?>
</body>
</html>