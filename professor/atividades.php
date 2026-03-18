<?php
session_start();
include("../includes/conexao.php"); 
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'professor') {
    header("Location: login_professor.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Atividades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header card-header-cyan">
            <h4>📂 Atividades</h4>
        </div>
        <div class="card-body">
            <p>Aqui você pode cadastrar, visualizar e corrigir atividades das suas turmas.</p>
            <a href="nova_atividade.php" class="btn btn-success">➕ Nova Atividade</a>
            <hr>
            <ul>
                <li>Atividade 1 - Matemática (Prazo: 20/03)</li>
                <li>Atividade 2 - História (Prazo: 25/03)</li>
                <li>Atividade 3 - Ciências (Prazo: 28/03)</li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>