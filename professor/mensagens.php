<?php
session_start();
if (!isset($_SESSION['tipo_usuario'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mensagens</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-header card-header-cyan">
            <h4>✉️ Mensagens</h4>
        </div>
        <div class="card-body">
            <p>Aqui você poderá visualizar mensagens enviadas pela secretaria ou professores.</p>
            <ul class="list-group">
                <li class="list-group-item">Reunião marcada para sexta-feira.</li>
                <li class="list-group-item">Entrega de trabalhos até dia 20.</li>
            </ul>
            <a href="<?php echo $_SESSION['tipo_usuario'] == 'aluno' ? 'portal_aluno.php' : 'portal_professor.php'; ?>" class="btn btn-secondary mt-3">Voltar</a>
        </div>
    </div>
</div>
</body>
</html>