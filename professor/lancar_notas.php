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
    <title>Lançar Notas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header card-header-yellow">
            <h4>📝 Lançar Notas</h4>
        </div>
        <div class="card-body">
            <p>Selecione a turma e insira as notas dos alunos:</p>
            <form>
                <div class="mb-3">
                    <label class="form-label">Turma</label>
                    <select class="form-select">
                        <option>Turma A - Matemática</option>
                        <option>Turma B - História</option>
                        <option>Turma C - Ciências</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Aluno</label>
                    <input type="text" class="form-control" placeholder="Nome do aluno">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nota</label>
                    <input type="number" class="form-control" step="0.1" min="0" max="10">
                </div>
                <button type="submit" class="btn btn-success">Salvar Nota</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>