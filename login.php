<?php
session_start();
include("includes/conexao.php");

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? "");
    $senha = trim($_POST['senha'] ?? "");

    if ($email !== "" && $senha !== "") {
        // Busca usuário
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $usuario = $result->fetch_assoc();

            if ($senha == $usuario['senha']) {
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

                // Se for aluno, faz JOIN para pegar id_aluno
                if ($usuario['tipo_usuario'] == 'aluno') {
                    $sqlAluno = "SELECT a.id_aluno 
                                 FROM alunos a 
                                 INNER JOIN usuarios u ON a.id_usuario = u.id_usuario 
                                 WHERE u.id_usuario = ?";
                    $stmtAluno = $conn->prepare($sqlAluno);
                    $stmtAluno->bind_param("i", $usuario['id_usuario']);
                    $stmtAluno->execute();
                    $resultAluno = $stmtAluno->get_result();
                    if ($resultAluno->num_rows == 1) {
                        $aluno = $resultAluno->fetch_assoc();
                        $_SESSION['id_aluno'] = $aluno['id_aluno'];
                    }
                    header("Location: aluno/portal_aluno.php");

                // Se for professor, faz JOIN para pegar id_professor
                } elseif ($usuario['tipo_usuario'] == 'professor') {
                    $sqlProf = "SELECT p.id_professor 
                                FROM professores p 
                                INNER JOIN usuarios u ON p.id_usuario = u.id_usuario 
                                WHERE u.id_usuario = ?";
                    $stmtProf = $conn->prepare($sqlProf);
                    $stmtProf->bind_param("i", $usuario['id_usuario']);
                    $stmtProf->execute();
                    $resultProf = $stmtProf->get_result();
                    if ($resultProf->num_rows == 1) {
                        $prof = $resultProf->fetch_assoc();
                        $_SESSION['id_professor'] = $prof['id_professor'];
                    }
                    header("Location: professor/portal_professor.php");
                }

                exit;
            } else {
                $erro = "Senha incorreta!";
            }
        } else {
            $erro = "Usuário não encontrado!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema Escolar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">

<div class="container-fluid d-flex login-container">
    <!-- Coluna esquerda: login -->
    <div class="col-md-6 d-flex align-items-center justify-content-center login-left">
        <div class="card login-card w-75">
            <div class="card-header card-header-cyan text-center">
                <h4>🔐 Login - Sistema Escolar</h4>
            </div>
            <div class="card-body">
                <?php if($erro != ""){ ?>
                <div class="alert alert-danger text-center">
                    <?php echo htmlspecialchars($erro); ?>
                </div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>

                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="senha" class="form-control" placeholder="Senha" required>
                    </div>

                    <div class="mb-3 text-end">
                        <a href="./recuperar_senha.php" class="text-decoration-none">Esqueceu sua senha?</a>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-login">Entrar</button>
                </form>

                <div class="text-center mt-3">
                    <a href="../escola_inovar/index.php" class="btn btn-outline-secondary w-100 voltar">← Voltar para página inicial</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Coluna direita: imagem acadêmica -->
    <div class="col-md-6 d-flex align-items-center justify-content-center login-illustration">
        <img src="img/academico.png" alt="Imagem acadêmica" class="img-fluid">
    </div>
</div>



</body>
</html>