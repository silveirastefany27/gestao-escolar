<?php
session_start();
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'aluno') {
    header("Location: login_aluno.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Disciplinas do Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header card-header-cyan">
            <h4>📚 Minhas Disciplinas</h4>
        </div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item">Matemática</li>
                <li class="list-group-item">Português</li>
                <li class="list-group-item">História</li>
            </ul>
            <a href="portal_aluno.php" class="btn btn-secondary mt-3">Voltar</a>
        </div>
    </div>
</div>
</body>
</html>