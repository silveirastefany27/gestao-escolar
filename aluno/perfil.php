<?php
session_start();
include("../includes/conexao.php"); 

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'aluno') {
    header("Location: login_aluno.php");
    exit;
}

// Agora usamos id_aluno salvo na sessão
$id_aluno = $_SESSION['id_aluno'] ?? null;

if ($id_aluno) {
    $sql = "SELECT nome, email, data_nascimento, telefone 
            FROM alunos WHERE id_aluno = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_aluno);
    $stmt->execute();
    $result = $stmt->get_result();
    $aluno = $result->fetch_assoc();
} else {
    $aluno = null;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil do Aluno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header card-header-cyan">
            <h4>⚙ Perfil do Aluno</h4>
        </div>
        <div class="card-body">
            <?php if ($aluno): ?>
                <p><strong>Nome:</strong> <?php echo $aluno['nome']; ?></p>
                <p><strong>Email:</strong> <?php echo $aluno['email']; ?></p>
                <p><strong>Data de Nascimento:</strong> <?php echo $aluno['data_nascimento']; ?></p>
                <p><strong>Telefone:</strong> <?php echo $aluno['telefone']; ?></p>
    
            <?php else: ?>
                <p>Não foi possível carregar suas informações de perfil.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>