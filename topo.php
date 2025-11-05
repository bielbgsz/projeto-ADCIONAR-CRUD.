<!-- topo.php -->
<header>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #1f1f1f, #3a3a3a); box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
    <div class="container py-2">
      <!-- Logo -->
      <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="index.php?page=conteudo">
        <i class="bi bi-gem me-2 text-warning"></i> MeuSite<span class="text-light">.com</span>
      </a>

      <!-- Botão responsivo -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Itens do menu -->
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav fw-semibold">
          <li class="nav-item">
            <a class="nav-link active mx-2" href="index.php?pg=conteudo"><i class="bi bi-house-door me-1"></i> Início</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mx-2" href="index.php?pg=quemsomos"><i class="bi bi-people me-1"></i> Quem Somos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mx-2" href="index.php?pg=clientes"><i class="bi bi-briefcase me-1"></i> Clientes</a>
          </li>
          <li class="nav-item">
            <a class="nav-link mx-2" href="index.php?pg=faleconosco"><i class="bi bi-envelope me-1"></i> Fale Conosco</a>
          </li>
        </ul>

        <!-- Botão de destaque -->
        <a href="index.php?pg=faleconosco" class="btn btn-warning ms-lg-3 fw-bold shadow-sm">
          <i class="bi bi-chat-dots me-1"></i> Contato
        </a>
      </div>
    </div>
  </nav>
</header>

<!-- Bootstrap CSS e Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Estilo adicional -->
<style>
  .nav-link {
    transition: color 0.3s ease, transform 0.2s ease;
  }
  .nav-link:hover {
    color: #ffc107 !important;
    transform: translateY(-2px);
  }
  .navbar-brand:hover {
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.4);
  }
  .navbar {
    transition: background-color 0.4s ease;
  }
  .navbar.scrolled {
    background: linear-gradient(135deg, #000000, #2c2c2c);
  }
</style>

<!-- Efeito de mudança ao rolar -->
<script>
  window.addEventListener("scroll", function() {
    const navbar = document.querySelector(".navbar");
    navbar.classList.toggle("scrolled", window.scrollY > 50);
  });
</script>
