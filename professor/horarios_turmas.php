<?php
session_start();
include("../includes/conexao.php"); 

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'professor') {
    header("Location: login_professor.php");
    exit;
}

$id_professor = $_SESSION['id_professor'] ?? null;

// Exemplo de consulta (ajuste conforme seu banco)
$sql = "SELECT t.nome_turma, h.dia_semana, h.horario_inicio, h.horario_fim, d.nome_disciplina 
        FROM horarios h
        INNER JOIN turmas t ON h.id_turma = t.id_turma
        INNER JOIN disciplinas d ON h.id_disciplina = d.id_disciplina
        WHERE t.id_professor = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_professor);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Horários das Turmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style_professor.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4>📅 Horários das Turmas</h4>
        </div>
        <div class="card-body">
            <table class="table text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Turma</th>
                        <th>Dia da Semana</th>
                        <th>Horário</th>
                        <th>Disciplina</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['nome_turma']; ?></td>
                                <td><?php echo $row['dia_semana']; ?></td>
                                <td><?php echo $row['horario_inicio'] . " - " . $row['horario_fim']; ?></td>
                                <td><?php echo $row['nome_disciplina']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Nenhum horário cadastrado para suas turmas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>