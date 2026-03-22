<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Escola Inovar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="img/favicon.png">
</head>
<body class="home-page">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="#">🤖 Escola Inovar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navHome" aria-controls="navHome" aria-expanded="false" aria-label="Abrir menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navHome">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link home-nav-link" href="#destaques">Destaques</a></li>
        <li class="nav-item"><a class="nav-link home-nav-link" href="#noticias">Notícias</a></li>
        <li class="nav-item"><a class="nav-link home-nav-link" href="#inscricao">Inscreva-se</a></li>
        <li class="nav-item"><a class="nav-link home-nav-link" href="#faq">Dúvidas</a></li>
        <li class="nav-item ms-lg-2">
          <a href="login.php" class="btn btn-outline-light btn-sm btn-portal">🎓 Portal Acadêmico</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Carrossel compacto (não ocupa a tela inteira) -->
<div class="container mt-3 mt-md-4" id="topo">
  <div class="carousel-home rounded-4 overflow-hidden shadow position-relative home-reveal">
    <div id="carouselEscola" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5500" data-bs-pause="hover">
      <div class="carousel-indicators carousel-indicators-home">
        <button type="button" data-bs-target="#carouselEscola" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselEscola" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselEscola" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="img/banner1.jpg" class="d-block w-100 carousel-home-img" alt="Bem-vindo à Escola Inovar">
          <div class="carousel-caption carousel-caption-home text-start">
            <span class="badge bg-white text-dark mb-2">Ensino técnico</span>
            <h2 class="carousel-title">Bem-vindo à Escola Inovar</h2>
            <p class="d-none d-md-block mb-3">Tecnologia, inovação e futuro no mesmo lugar.</p>
            <a href="#inscricao" class="btn btn-light btn-sm fw-semibold home-scroll">Quero me inscrever</a>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/banner2.jpg" class="d-block w-100 carousel-home-img" alt="Cursos modernos">
          <div class="carousel-caption carousel-caption-home text-start">
            <h2 class="carousel-title">Cursos modernos</h2>
            <p class="d-none d-md-block mb-3">Preparando você para o mercado e para o futuro digital.</p>
            <a href="#destaques" class="btn btn-outline-light btn-sm fw-semibold home-scroll">Ver destaques</a>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/banner3.jpg" class="d-block w-100 carousel-home-img" alt="Eventos e atividades">
          <div class="carousel-caption carousel-caption-home text-start">
            <h2 class="carousel-title">Eventos e atividades</h2>
            <p class="d-none d-md-block mb-3">Participe da nossa comunidade escolar.</p>
            <a href="#noticias" class="btn btn-outline-light btn-sm fw-semibold home-scroll">Ver agenda</a>
          </div>
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselEscola" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselEscola" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Próximo</span>
      </button>
    </div>
  </div>

  <!-- Atalhos rápidos (interação) -->
  <div class="d-flex flex-wrap justify-content-center gap-2 mt-3 home-reveal" style="animation-delay: 0.1s;">
    <a href="#noticias" class="btn btn-sm btn-outline-primary rounded-pill home-scroll">📰 Notícias</a>
    <a href="#inscricao" class="btn btn-sm btn-primary rounded-pill home-scroll">📋 Inscrição</a>
    <a href="login.php" class="btn btn-sm btn-outline-secondary rounded-pill">🔐 Já sou aluno</a>
  </div>
</div>

<!-- Conteúdo principal -->
<div class="container mt-4 mb-5" id="destaques">
  <div class="row g-4">
    <!-- Coluna esquerda -->
    <div class="col-lg-6">
      <div id="noticias" class="card mb-3 home-reveal">
        <div class="card-header card-header-yellow d-flex justify-content-between align-items-center">
          <h5 class="mb-0">📰 Notícias da Escola</h5>
          <button class="btn btn-sm btn-link text-dark p-0" type="button" data-bs-toggle="collapse" data-bs-target="#listaNoticias" aria-expanded="true" aria-controls="listaNoticias">
            recolher
          </button>
        </div>
        <div id="listaNoticias" class="collapse show">
          <div class="card-body">
            <ul class="list-unstyled mb-0 home-news-list">
              <li class="mb-2"><span class="text-muted small">Novo</span> — Reunião de pais e mestres na próxima semana.</li>
              <li class="mb-2">Entrega de boletins marcada para dia 20.</li>
              <li>Atualização do calendário escolar.</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="card home-reveal" style="animation-delay: 0.05s;">
        <div class="card-header card-header-cyan d-flex justify-content-between align-items-center">
          <h5 class="mb-0 text-white">📅 Eventos e Atividades</h5>
          <button class="btn btn-sm btn-link text-white p-0" type="button" data-bs-toggle="tooltip" data-bs-placement="left" title="Datas podem ser alteradas — confirme na secretaria">
            ℹ️
          </button>
        </div>
        <div class="card-body">
          <ul class="list-unstyled mb-0">
            <li class="d-flex align-items-center gap-2 mb-2"><span class="home-event-dot bg-warning"></span> Feira de Ciências — <strong>10/04</strong></li>
            <li class="d-flex align-items-center gap-2 mb-2"><span class="home-event-dot bg-info"></span> Semana Cultural — <strong>15/04</strong></li>
            <li class="d-flex align-items-center gap-2"><span class="home-event-dot bg-danger"></span> Simulado geral — <strong>25/04</strong></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Coluna direita: destaques clicáveis -->
    <div class="col-lg-6">
      <div class="home-highlight-stack home-reveal" style="animation-delay: 0.1s;">
        <a href="#inscricao" class="home-highlight-card home-scroll text-decoration-none text-dark">
          <div class="home-highlight-icon">🎯</div>
          <div>
            <strong>Matrículas abertas</strong>
            <p class="small text-muted mb-0">Garanta sua vaga nos cursos técnicos.</p>
          </div>
          <span class="ms-auto text-primary small">Ir →</span>
        </a>
        <a href="login.php" class="home-highlight-card text-decoration-none text-dark">
          <div class="home-highlight-icon">🎓</div>
          <div>
            <strong>Portal Acadêmico</strong>
            <p class="small text-muted mb-0">Notas, horários e mensagens.</p>
          </div>
          <span class="ms-auto text-primary small">Entrar →</span>
        </a>
        <button type="button" class="home-highlight-card home-highlight-btn text-start border-0 w-100 bg-white" data-bs-toggle="modal" data-bs-target="#modalContato">
          <div class="home-highlight-icon">📞</div>
          <div>
            <strong>Fale com a secretaria</strong>
            <p class="small text-muted mb-0">Horário e canais de atendimento.</p>
          </div>
          <span class="ms-auto text-primary small">Abrir →</span>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- FAQ interativo -->
<div class="container mb-5" id="faq">
  <h3 class="h5 fw-bold mb-3 home-reveal">Perguntas frequentes</h3>
  <div class="accordion accordion-flush home-accordion shadow-sm rounded-4 overflow-hidden home-reveal" id="accordionFaq">
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
          Como faço a matrícula?
        </button>
      </h2>
      <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionFaq">
        <div class="accordion-body text-muted small">
          Preencha o formulário abaixo em <strong>Inscreva-se</strong> ou ligue para a secretaria. Enviaremos as próximas etapas por e-mail.
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
          Onde acesso notas e horários?
        </button>
      </h2>
      <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFaq">
        <div class="accordion-body text-muted small">
          Alunos e responsáveis usam o <strong>Portal Acadêmico</strong> (botão no topo), com o e-mail cadastrado na escola.
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
          Há eventos abertos à comunidade?
        </button>
      </h2>
      <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionFaq">
        <div class="accordion-body text-muted small">
          Sim — feiras, semana cultural e palestras. Acompanhe em <strong>Notícias</strong> e <strong>Eventos</strong> nesta página.
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Seção de inscrição -->
<div class="container my-5" id="inscricao">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card home-reveal">
        <div class="card-header card-header-cyan text-center py-3">
          <h4 class="mb-0 text-white">📋 Quero me inscrever</h4>
        </div>
        <div class="card-body p-4">
          <form method="POST" action="processa_inscricao.php">
            <div class="mb-3">
              <label for="nome" class="form-label">Nome completo</label>
              <input type="text" class="form-control form-control-lg" id="nome" name="nome" required placeholder="Seu nome">
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">E-mail</label>
              <input type="email" class="form-control" id="email" name="email" required placeholder="email@exemplo.com">
            </div>
            <div class="mb-3">
              <label for="telefone" class="form-label">Telefone</label>
              <input type="text" class="form-control" id="telefone" name="telefone" placeholder="(00) 00000-0000">
            </div>
            <div class="mb-3">
              <label for="curso" class="form-label">Curso desejado</label>
              <select class="form-select" id="curso" name="curso" required>
                <option value="">Selecione...</option>
                <option value="informatica">Informática</option>
                <option value="programador_web">Programador Web</option>
                <option value="ciber_seguranca">Ciber Segurança</option>
                <option value="Robotica">Robótica</option>
                <option value="Inteligencia_Artificial">Inteligência Artificial</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Enviar inscrição</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal contato -->
<div class="modal fade" id="modalContato" tabindex="-1" aria-labelledby="modalContatoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold" id="modalContatoLabel">Secretaria — Escola Inovar</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2"><strong>E-mail:</strong> <a href="mailto:secretaria@escolainovar.com">secretaria@escolainovar.com</a></p>
        <p class="mb-2"><strong>Horário:</strong> segunda a sexta, 8h às 17h</p>
        <p class="text-muted small mb-0">Dúvidas sobre matrícula, documentos e rematrícula.</p>
      </div>
      <div class="modal-footer border-0 pt-0">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
        <a href="mailto:secretaria@escolainovar.com" class="btn btn-primary">Enviar e-mail</a>
      </div>
    </div>
  </div>
</div>

<footer class="text-white text-center p-4 mt-4" style="background: var(--color-primary);">
    <p class="mb-1">© 2026 Escola Inovar - Sistema de Gestão Escolar</p>
    <p class="mb-0 small opacity-75"><a href="mailto:secretaria@escolainovar.com" class="text-white">secretaria@escolainovar.com</a></p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
  document.querySelectorAll('.home-scroll').forEach(function (el) {
    el.addEventListener('click', function (e) {
      var href = this.getAttribute('href');
      if (href && href.startsWith('#') && href.length > 1) {
        var target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    });
  });

  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function (el) { return new bootstrap.Tooltip(el); });

  if ('IntersectionObserver' in window) {
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) entry.target.classList.add('home-reveal-visible');
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
    document.querySelectorAll('.home-reveal').forEach(function (el) { obs.observe(el); });
  } else {
    document.querySelectorAll('.home-reveal').forEach(function (el) { el.classList.add('home-reveal-visible'); });
  }
})();
</script>
</body>
</html>
