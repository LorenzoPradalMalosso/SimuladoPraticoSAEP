<?php 

    require_once "includes/auth.php";
    require_once "database/conexao.php";

    $nome = $_SESSION['nome'] ?? 'Usuário';

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Principal</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page page-home">
    <?php include "includes/header.php"; ?>
    <main class="page-main">
        <section class="page-section page-section--center">
            <h1 class="page-title">Bem-vindo, <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></h1>
            <div class="home-actions">
                <a class="button button-primary" href="cadastroProduto.php">Cadastro de Produto</a>
                <a class="button button-secondary" href="estoqueProduto.php">Gestão de Estoque</a>
            </div>
        </section>
    </main>
    <?php include "includes/footer.php"; ?>
</body>
</html>