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
    <title>Minhas Turmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header card-header-cyan">
            <h4>👩‍🏫 Minhas Turmas</h4>
        </div>
        <div class="card-body">
            <p>Lista das turmas que você leciona:</p>
            <table class="table table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Turma</th>
                        <th>Série</th>
                        <th>Disciplina</th>
                        <th>Qtd. Alunos</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Turma A</td>
                        <td>7º Ano</td>
                        <td>Matemática</td>
                        <td>28</td>
                    </tr>
                    <tr>
                        <td>Turma B</td>
                        <td>8º Ano</td>
                        <td>História</td>
                        <td>30</td>
                    </tr>
                    <tr>
                        <td>Turma C</td>
                        <td>9º Ano</td>
                        <td>Ciências</td>
                        <td>29</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>