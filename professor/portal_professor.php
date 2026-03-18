<?php 
session_start();
include("../includes/conexao.php"); 
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'professor') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Portal do Professor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="d-flex">

    <!-- Menu lateral -->
    <div class="text-white p-3 sidebar">
        <h4 class="text-center">Escola Inovar</h4>
        <hr>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link active" href="../index.php">🏠 Início</a></li>
            <li class="nav-item"><a class="nav-link" href="turmas.php">👩‍🏫 Minhas Turmas</a></li>
            <li class="nav-item"><a class="nav-link" href="lancar_notas.php">📝 Lançar Notas</a></li>
            <li class="nav-item"><a class="nav-link" href="atividades.php">📂 Atividades</a></li>
            <li class="nav-item"><a class="nav-link" href="horarios_turmas.php">📅 Horários das Turmas</a></li>
            <li class="nav-item"><a class="nav-link" href="mensagens.php">✉️ Mensagens</a></li>
            <li class="nav-item"><a class="nav-link" href="perfil_professor.php">⚙ Perfil</a></li>
            <li class="nav-item"><a class="nav-link" href="../login.php">🚪 Sair</a></li>
        </ul>
    </div>

    <!-- Conteúdo principal -->
    <div class="container-fluid p-4">

        <h3>Bem-vindo, <?php echo $_SESSION['nome'] ?? 'Professor'; ?> 👋</h3>

        <!-- Cards resumo -->
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5>Turmas</h5>
                        <h2 class="metric-text-primary">3</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5>Total de Alunos</h5>
                        <h2 class="metric-text-success">87</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5>Avaliações Pendentes</h5>
                        <h2 class="metric-text-danger">5</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Avisos -->
        <div class="card mt-4">
            <div class="card-header card-header-cyan">
                Avisos da Coordenação
            </div>
            <div class="card-body">
                <ul>
                    <li>Entrega de notas até dia 20.</li>
                    <li>Reunião pedagógica na próxima semana.</li>
                    <li>Planejamento do semestre deve ser atualizado.</li>
                </ul>
            </div>
        </div>

    </div>
</div>

</body>
</html>