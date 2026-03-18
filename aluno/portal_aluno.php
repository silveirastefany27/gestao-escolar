<?php 
session_start();
include("../includes/conexao.php"); 
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'aluno') {
    header("Location: ../index.php");
    exit;
}

$nome_aluno = "Aluno";
if (isset($_SESSION['id_usuario'])) {
    $sqlNome = "SELECT nome FROM usuarios WHERE id_usuario = ? LIMIT 1";
    $stmtNome = $conn->prepare($sqlNome);
    if ($stmtNome) {
        $stmtNome->bind_param("i", $_SESSION['id_usuario']);
        $stmtNome->execute();
        $resultNome = $stmtNome->get_result();
        if ($resultNome && $resultNome->num_rows === 1) {
            $rowNome = $resultNome->fetch_assoc();
            $nome_aluno = $rowNome['nome'] ?? $nome_aluno;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Portal do Aluno</title>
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
            <li class="nav-item"><a class="nav-link" href="notas.php">📊 Minhas Notas</a></li>
            <li class="nav-item"><a class="nav-link" href="horario.php">📚 Horário</a></li>
            <li class="nav-item"><a class="nav-link" href="mensagens.php">📢 Mensagens</a></li>
            <li class="nav-item"><a class="nav-link" href="perfil.php">⚙ Perfil</a></li>
            <li class="nav-item"><a class="nav-link" href="../login.php">🚪 Sair</a></li>
        </ul>
    </div>

    <!-- Conteúdo -->
    <div class="container-fluid p-4">

        <h3>Bem-vindo, <?php echo htmlspecialchars($nome_aluno); ?> 👋</h3>

        <!-- Cards -->
        <div class="row mt-4">

            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5>Média Geral</h5>
                        <h2 class="metric-text-primary">8.5</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5>Frequência</h5>
                        <h2 class="metric-text-success">92%</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body text-center">
                        <h5>Próxima Prova</h5>
                        <h2 class="metric-text-danger">15/04</h2>
                    </div>
                </div>
            </div>

        </div>

        <!-- Avisos -->
        <div class="card mt-4">
            <div class="card-header card-header-yellow">
                Avisos da Escola
            </div>
            <div class="card-body">
                <ul>
                    <li>Semana cultural começa em abril.</li>
                    <li>Entrega de boletins dia 20.</li>
                    <li>Feira de ciências aberta para inscrição.</li>
                </ul>
            </div>
        </div>

    </div>

</div>


</body>

</html>