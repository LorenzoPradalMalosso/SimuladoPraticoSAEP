<?php 

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (isset($_SESSION["id_usuario"])) {
        header("Location: principal.php");
        exit;
    }

    require_once "database/conexao.php";

    $mensagem = $_SESSION["mensagem"] ?? "";
    unset($_SESSION["mensagem"]);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST["email"] ?? "");
        $senha = $_POST["senha"] ?? "";

        $stmt = $conexao->prepare(
            "SELECT * FROM usuario WHERE email = :email"
        );

        $stmt->execute([
            "email" => $email
        ]);

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (
            $usuario && (password_verify($senha, $usuario["senha"]) || $senha === $usuario["senha"])
        ) {
            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nome"] = $usuario["nome"];

            header("Location: principal.php");
            exit;
        } else {
            $mensagem = "Email ou senha incorretos";
        }
    }
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page page-login">
    <?php include "includes/header.php"; ?>
    <main class="page-main">
        <section class="form-card form-card--center">
            <h2 class="form-title">Entrar no Sistema de Almoxarifado</h2>

            <?php if (!empty($mensagem)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($mensagem) ?></div>
            <?php endif; ?>

            <form class="form" method="post">
                <div class="form-row">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-input" type="email" id="email" name="email" required>
                </div>
                <div class="form-row">
                    <label class="form-label" for="senha">Senha</label>
                    <input class="form-input" type="password" id="senha" name="senha" required>
                </div>
                <button class="button button-primary" type="submit">Entrar</button>
            </form>
        </section>
    </main>
    <?php include "includes/footer.php"; ?>
</body>
</html>