<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Escola Inovar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="img/favicon.png">
    <style>
        .banner-img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="#">🤖 Escola Inovar</a>
    <!--Botão Portal Acadêmico-->
   <div class="ms-auto">
  <a href="login.php" class="btn btn-outline-light btn-sm btn-portal">
    🎓 Portal Acadêmico
  </a>
</div>

  </div>
</nav>

<div class="container mt-4">
  <div class="row">
    <!-- Coluna Esquerda: Notícias + Eventos -->
    <div class="col-md-6">
      <!-- Notícias -->
      <div class="card mb-3">
        <div class="card-header card-header-yellow">
          <h5>📰 Notícias da Escola</h5>
        </div>
        <div class="card-body">
          <ul>
            <li>Reunião de pais e mestres na próxima semana.</li>
            <li>Entrega de boletins marcada para dia 20.</li>
            <li>Atualização do calendário escolar.</li>
          </ul>
        </div>
      </div>

      <!-- Eventos -->
      <div class="card">
        <div class="card-header card-header-cyan">
          <h5>📅 Eventos e Atividades</h5>
        </div>
        <div class="card-body">
          <ul>
            <li>📅 Feira de Ciências - 10/04</li>
            <li>🎭 Semana Cultural - 15/04</li>
            <li>📚 Simulado geral - 25/04</li>
          </ul>
        </div>
      </div>
    </div>

   <!-- Coluna Direita: Banner -->
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body text-center">
          <img src="img/escola.jpg" alt="Escola Inovar" class="banner-img">
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
    <p>© 2026 Escola Inovar - Sistema de Gestão Escolar</p>
    <p>Contato: secretaria@escolainovar.com</p>
</footer>

</body>
</html>