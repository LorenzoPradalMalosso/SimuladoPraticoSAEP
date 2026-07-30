<?php

    $host = "localhost";
    $port = "5432";
    $dbname = "saep_db";
    $user = "postgres";
    $password = "postgres";

    try {
        $conexao = new PDO(
            "pgsql:host=$host;port=$port;dbname=$dbname",
            $user,
            $password,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (PDOException $e) {
        echo "Erro na conexão: " . $e->getMessage();
        exit;
    }

?>