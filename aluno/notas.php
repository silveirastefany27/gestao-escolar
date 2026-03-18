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
    <title>Notas do Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header card-header-cyan">
            <h4>📘 Minhas Notas</h4>
        </div>
        <div class="card-body">
            <p>Aqui você verá suas notas cadastradas pela secretaria/professores.</p>
            <!-- Exemplo de tabela -->
            <table class="table table-striped">
                <thead><tr><th>Disciplina</th><th>Nota</th></tr></thead>
                <tbody>
                    <tr><td>Matemática</td><td>8.5</td></tr>
                    <tr><td>Português</td><td>9.0</td></tr>
                </tbody>
            </table>
            <a href="portal_aluno.php" class="btn btn-secondary">Voltar</a>
        </div>
    </div>
</div>
</body>
</html>