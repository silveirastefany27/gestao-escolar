<?php
session_start();
include("../includes/conexao.php"); 

if (!isset($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] != 'aluno') {
    header("Location: login_aluno.php");
    exit;
}

$id_aluno = $_SESSION['id_aluno'] ?? null;

// Se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $data_nascimento = $_POST['data_nascimento'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];

    $sqlUpdate = "UPDATE alunos SET nome=?, email=?, data_nascimento=?, telefone=?, endereco=? WHERE id_aluno=?";
    $stmt = $conn->prepare($sqlUpdate);
    $stmt->bind_param("sssssi", $nome, $email, $data_nascimento, $telefone, $endereco, $id_aluno);
    $stmt->execute();

    header("Location: perfil.php");
    exit;
}

// Carregar dados atuais
$sql = "SELECT nome, email, data_nascimento, telefone, endereco FROM alunos WHERE id_aluno=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_aluno);
$stmt->execute();
$result = $stmt->get_result();
$aluno = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil</title>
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
                    <input type="text" name="nome" class="form-control" value="<?php echo $aluno['nome']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $aluno['email']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Data de Nascimento</label>
                    <input type="date" name="data_nascimento" class="form-control" value="<?php echo $aluno['data_nascimento']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="telefone" class="form-control" value="<?php echo $aluno['telefone']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Endereço</label>
                    <input type="text" name="endereco" class="form-control" value="<?php echo $aluno['endereco']; ?>">
                </div>
                <button type="submit" class="btn btn-success">Salvar Alterações</button>
                <a href="perfil.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>