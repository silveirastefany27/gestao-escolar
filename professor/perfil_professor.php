<?php
session_start();
include("../includes/conexao.php"); 

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'professor') {
    header("Location: login_professor.php");
    exit;
}

$id_professor = $_SESSION['id_professor'] ?? null;

$sql = "SELECT nome, email, telefone, especialidade 
        FROM professores 
        WHERE id_professor = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_professor);
$stmt->execute();
$result = $stmt->get_result();
$professor = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil do Professor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style_professor.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4>⚙ Perfil do Professor</h4>
        </div>
        <div class="card-body">
            <?php if ($professor): ?>
                <p><strong>Nome:</strong> <?php echo $professor['nome']; ?></p>
                <p><strong>Email:</strong> <?php echo $professor['email']; ?></p>
                <p><strong>Telefone:</strong> <?php echo $professor['telefone']; ?></p>
                <p><strong>Especialidade:</strong> <?php echo $professor['especialidade']; ?></p>

                <!-- Botão de editar -->
                <a href="editar_perfil_professor.php" class="btn btn-primary mt-3">✏️ Editar Perfil</a>
            <?php else: ?>
                <p>Não foi possível carregar suas informações de perfil.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>