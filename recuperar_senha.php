<?php
session_start();
include("includes/conexao.php");

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Verifica se o email existe na tabela usuarios
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $usuario = $result->fetch_assoc();
        $tipo = ucfirst($usuario['tipo_usuario']); // Aluno ou Professor

        // Aqui você pode implementar envio de email com link de redefinição
        $mensagem = "Um link para redefinir sua senha foi enviado para o e-mail informado. Perfil: $tipo.";
    } else {
        $mensagem = "E-mail não encontrado em nossa base.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Senha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">

<div class="container d-flex align-items-center justify-content-center login-container">
    <div class="card login-card w-50">
        <div class="card-header card-header-yellow text-center">
            <h4>🔑 Recuperar Senha</h4>
        </div>
        <div class="card-body">
            <?php if($mensagem != ""): ?>
                <div class="alert alert-info text-center">
                    <?php echo htmlspecialchars($mensagem); ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Digite seu e-mail cadastrado</label>
                    <input type="email" name="email" class="form-control" placeholder="Seu e-mail" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-login">Enviar</button>
            </form>

            <div class="text-center mt-3">
                <a href="login.php" class="btn btn-outline-secondary w-100 voltar">← Voltar para Login</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>