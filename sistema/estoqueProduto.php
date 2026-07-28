<?php

    require_once "includes/auth.php";
    require_once "database/conexao.php";

    $usuarioId = $_SESSION["id_usuario"];
    $mensagem = "";
    $alerta = '';
    $tipoMovimentacao = 'entrada';
    $quantidade = '';
    $dataOperacao = date('Y-m-d');
    $produtoSelecionadoId = intval($_POST['id_produto'] ?? 0);
    $produtosAbaixoMinimo = [];

    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $tipoMovimentacao = $_POST['tipo_movimentacao'] ?? 'entrada';
        $quantidade = intval($_POST['quantidade'] ?? 0);
        $dataOperacao = $_POST['data_operacao'] ?? date('Y-m-d');

        if ($produtoSelecionadoId <= 0) {
            $mensagem = 'Selecione um produto para movimentação.';
        } elseif ($quantidade <= 0) {
            $mensagem = 'Informe uma quantidade válida.';
        } else {
            $stmt = $conexao->prepare('SELECT * FROM produto WHERE id_produto = :id');
            $stmt->execute(['id' => $produtoSelecionadoId]);
            $produto = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$produto) {
                $mensagem = 'Produto não encontrado.';
            } else {
                $quantidadeAtual = intval($produto['quantidade_disponivel']);
                $novoTotal = $tipoMovimentacao === 'entrada'
                    ? $quantidadeAtual + $quantidade
                    : $quantidadeAtual - $quantidade;

                if ($tipoMovimentacao === 'saida' && $quantidade > $quantidadeAtual) {
                    $mensagem = 'Não é possível retirar mais do que o estoque disponível.';
                } else {
                    $stmt = $conexao->prepare('UPDATE produto SET quantidade_disponivel = :quantidade WHERE id_produto = :id');
                    $stmt->execute([
                        'quantidade' => $novoTotal,
                        'id' => $produtoSelecionadoId,
                    ]);

                    $stmt = $conexao->prepare('INSERT INTO movimentacao_estoque (id_produto, id_usuario, tipo_movimentacao, quantidade, data_operacao, observacao) VALUES (:produto, :usuario, :tipo, :quantidade, :data, :observacao)');
                    $stmt->execute([
                        'produto' => $produtoSelecionadoId,
                        'usuario' => $_SESSION['id_usuario'],
                        'tipo' => $tipoMovimentacao,
                        'quantidade' => $quantidade,
                        'data' => $dataOperacao,
                        'observacao' => null,
                    ]);

                    $mensagem = 'Movimentação registrada com sucesso.';

                    if ($novoTotal < intval($produto['estoque_minimo'])) {
                        $alerta = 'Atenção: o estoque ficou abaixo do mínimo configurado.';
                    }
                }
            }
        }
    }

    $stmt = $conexao->query('SELECT * FROM produto ORDER BY nome');
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($produtos as $produto) {
        if (intval($produto['quantidade_disponivel']) < intval($produto['estoque_minimo'])) {
            $produtosAbaixoMinimo[] = $produto;
        }
    }

    $stmt = $conexao->query('SELECT m.id_movimentacao, p.nome AS produto, u.nome AS usuario, m.tipo_movimentacao, m.quantidade, m.data_operacao FROM movimentacao_estoque m JOIN produto p ON m.id_produto = p.id_produto JOIN usuario u ON m.id_usuario = u.id_usuario ORDER BY m.data_operacao DESC, m.id_movimentacao DESC');
    $movimentacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Estoque</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page page-stock">
    <?php include "includes/header.php"; ?>
    <main class="page-main">
        <section class="page-section">
            <h1 class="page-title">Gestão de Estoque</h1>

            <?php if ($mensagem !== ''): ?>
                <div class="alert alert-error"><?= e($mensagem) ?></div>
            <?php endif; ?>

            <?php if ($alerta !== ''): ?>
                <div class="alert alert-warning"><?= e($alerta) ?></div>
            <?php endif; ?>

            <?php if (count($produtosAbaixoMinimo) > 0): ?>
                <div class="alert alert-warning">
                    <strong>Atenção:</strong> existem produtos com estoque abaixo do mínimo:
                    <ul>
                        <?php foreach ($produtosAbaixoMinimo as $produtoAbaixo): ?>
                            <li><?= e($produtoAbaixo['nome']) ?> (disponível: <?= e($produtoAbaixo['quantidade_disponivel']) ?>, mínimo: <?= e($produtoAbaixo['estoque_minimo']) ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="form-card" method="post" action="estoqueProduto.php">
                <div class="form-row">
                    <label class="form-label" for="id_produto">Produto</label>
                    <select class="form-select" id="id_produto" name="id_produto" required>
                        <option value="">Selecione um produto</option>
                        <?php foreach ($produtos as $produto): ?>
                            <option value="<?= e((string)$produto['id_produto']) ?>" <?= $produtoSelecionadoId === intval($produto['id_produto']) ? 'selected' : '' ?>>
                                <?= e($produto['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row form-radio-group">
                    <span class="form-label">Tipo de movimentação</span>
                    <label class="radio-label"><input type="radio" name="tipo_movimentacao" value="entrada" <?= $tipoMovimentacao === 'entrada' ? 'checked' : '' ?>> Entrada</label>
                    <label class="radio-label"><input type="radio" name="tipo_movimentacao" value="saida" <?= $tipoMovimentacao === 'saida' ? 'checked' : '' ?>> Saída</label>
                </div>
                <div class="form-row">
                    <label class="form-label" for="quantidade">Quantidade</label>
                    <input class="form-input" type="number" id="quantidade" name="quantidade" min="1" value="<?= e((string)$quantidade) ?>" required>
                </div>
                <div class="form-row">
                    <label class="form-label" for="data_operacao">Data da movimentação</label>
                    <input class="form-input" type="date" id="data_operacao" name="data_operacao" value="<?= e($dataOperacao) ?>" required>
                </div>
                <button class="button button-primary" type="submit">Registrar movimentação</button>
            </form>

            <h2 class="section-title">Produtos em estoque</h2>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Categoria</th>
                            <th>Quantidade disponível</th>
                            <th>Estoque mínimo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr class="<?= intval($produto['quantidade_disponivel']) < intval($produto['estoque_minimo']) ? 'table-row--warning' : '' ?>">
                                <td><?= e($produto['nome']) ?></td>
                                <td><?= e($produto['categoria']) ?></td>
                                <td><?= e($produto['quantidade_disponivel']) ?></td>
                                <td><?= e($produto['estoque_minimo']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <h2 class="section-title">Histórico de movimentações</h2>
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Produto</th>
                            <th>Tipo</th>
                            <th>Quantidade</th>
                            <th>Responsável</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimentacoes as $movimento): ?>
                            <tr>
                                <td><?= e($movimento['data_operacao']) ?></td>
                                <td><?= e($movimento['produto']) ?></td>
                                <td><?= e($movimento['tipo_movimentacao']) ?></td>
                                <td><?= e($movimento['quantidade']) ?></td>
                                <td><?= e($movimento['usuario']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="actions-row">
                <a class="button button-secondary" href="principal.php">Voltar à página principal</a>
            </div>
        </section>
    </main>
    <?php include "includes/footer.php"; ?>
</body>
</html>