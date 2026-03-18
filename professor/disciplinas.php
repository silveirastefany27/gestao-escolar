<?php
session_start();
include("../includes/conexao.php");

// Verifica se o usuário é professor
if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'professor') {
    header("Location: login_professor.php");
    exit;
}

$id_professor = $_SESSION['id_usuario'];

// Consulta disciplinas vinculadas às turmas do professor
$sql = "SELECT DISTINCT d.nome
        FROM disciplinas d
        INNER JOIN turma_disciplina td ON d.id_disciplina = td.id_disciplina
        INNER JOIN turmas t ON td.id_turma = t.id_turma
        INNER JOIN professor_turma pt ON pt.id_turma = t.id_turma
        WHERE pt.id_usuario = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_professor);
$stmt->execute();
$result = $stmt->get_result();

$disciplinas = [];
while ($row = $result->fetch_assoc()) {
    $disciplinas[] = $row['nome'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Disciplinas do Professor</title>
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
            <?php if (count($disciplinas) > 0): ?>
                <ul class="list-group">
                    <?php foreach ($disciplinas as $disciplina): ?>
                        <li class="list-group-item"><?php echo htmlspecialchars($disciplina); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Nenhuma disciplina vinculada a você no momento.</p>
            <?php endif; ?>
            <a href="portal_professor.php" class="btn btn-secondary mt-3">Voltar</a>
        </div>
    </div>
</div>
</body>
</html>