<?php
session_start();
include("../includes/conexao.php"); 

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'professor') {
    header("Location: login_professor.php");
    exit;
}

$id_professor = $_SESSION['id_professor'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $data_nascimento = $_POST['data_nascimento'];
    $telefone = $_POST['telefone'];
    $especialidade = $_POST['especialidade'];

    $sqlUpdate = "UPDATE professores 
                  SET nome=?, email=?, data_nascimento=?, telefone=?, especialidade=? 
                  WHERE id_professor=?";
    $stmt = $conn->prepare($sqlUpdate);
    $stmt->bind_param("sssssi", $nome, $email, $data_nascimento, $telefone, $especialidade, $id_professor);
    $stmt->execute();

    header("Location: perfil_professor.php");
    exit;
}

$sql = "SELECT nome, email, data_nascimento, telefone, especialidade 
        FROM professores 
        WHERE id_professor=?";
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
    <title>Editar Perfil do Professor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container mt-5">
    <div class="card">
        <div class="card-header card-header-cyan">
            <h4>✏️ Editar Perfil</h4>
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control" value="<?php echo $professor['nome']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $professor['email']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Data de Nascimento</label>
                    <input type="date" name="data_nascimento" class="form-control" value="<?php echo $professor['data_nascimento']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="telefone" class="form-control" value="<?php echo $professor['telefone']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Especialidade</label>
                    <input type="text" name="especialidade" class="form-control" value="<?php echo $professor['especialidade']; ?>">
                </div>
                <button type="submit" class="btn btn-success">Salvar Alterações</button>
                <a href="perfil_professor.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>