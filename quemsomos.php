<?php

// Não é estritamente necessário, mas boa prática para manter o código PHP no topo
// O HTML abaixo será renderizado dentro do seu index.php

?>

<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container text-center">
        <h1 class="fw-bold mb-3 text-dark">
            <i class="bi bi-people-fill text-warning me-2"></i> Nossa <span class="text-warning">História</span>
        </h1>
        <p class="lead text-secondary mb-5 mx-auto" style="max-width: 800px;">
            No MeuSite.com, acreditamos que a tecnologia deve ser uma ponte, não uma barreira. Desde 2010,
            ajudamos empresas a transformar ideias em realidade digital, focando sempre na inovação e na
            experiência do usuário.
        </p>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-4 shadow-sm border rounded-3 h-100">
                    <i class="bi bi-rocket-takeoff-fill fs-2 text-warning mb-3"></i>
                    <h4 class="fw-bold text-dark">Missão</h4>
                    <p class="text-muted">
                        Fornecer soluções digitais inovadoras e acessíveis que impulsionam o crescimento e o sucesso de nossos clientes.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 shadow-sm border rounded-3 h-100">
                    <i class="bi bi-lightbulb-fill fs-2 text-warning mb-3"></i>
                    <h4 class="fw-bold text-dark">Visão</h4>
                    <p class="text-muted">
                        Ser a principal referência em desenvolvimento web no Nordeste, reconhecida pela excelência técnica e pelo impacto positivo nos negócios.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 shadow-sm border rounded-3 h-100">
                    <i class="bi bi-hand-thumbs-up-fill fs-2 text-warning mb-3"></i>
                    <h4 class="fw-bold text-dark">Valores</h4>
                    <ul class="list-unstyled text-muted text-start mx-auto" style="width: fit-content;">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Transparência</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Inovação Contínua</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Foco no Cliente</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container text-center">
        <h2 class="fw-bold mb-5 text-dark">
            <i class="bi bi-person-workspace text-warning me-2"></i> Conheça Nossa <span class="text-warning">Equipe</span>
        </h2>
        
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-lg h-100" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="mx-auto bg-secondary-subtle rounded-circle d-flex align-items-center justify-content-center mb-3" 
                             style="width: 120px; height: 120px;">
                            <i class="bi bi-person-fill fs-1 text-secondary"></i>
                        </div>
                        <h5 class="fw-bold">Gabriel</h5>
                        <p class="text-warning small mb-2">CEO & Fundadora</p>
                        <p class="text-muted small">
                            Lidera a visão estratégica e garante que nossa missão seja cumprida em cada projeto.
                        </p>
                        <a href="#" class="text-secondary small"><i class="bi bi-linkedin"></i> Perfil</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-lg h-100" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="mx-auto bg-secondary-subtle rounded-circle d-flex align-items-center justify-content-center mb-3" 
                             style="width: 120px; height: 120px;">
                            <i class="bi bi-person-fill fs-1 text-secondary"></i>
                        </div>
                        <h5 class="fw-bold">Gabriel</h5>
                        <p class="text-warning small mb-2">Desenvolvedor Sênior</p>
                        <p class="text-muted small">
                            Mestre em PHP e JavaScript, é responsável por garantir a qualidade e performance do código.
                        </p>
                        <a href="#" class="text-secondary small"><i class="bi bi-linkedin"></i> Perfil</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-lg h-100" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="mx-auto bg-secondary-subtle rounded-circle d-flex align-items-center justify-content-center mb-3" 
                             style="width: 120px; height: 120px;">
                            <i class="bi bi-person-fill fs-1 text-secondary"></i>
                        </div>
                        <h5 class="fw-bold">Gabriel</h5>
                        <p class="text-warning small mb-2">Designer UI/UX</p>
                        <p class="text-muted small">
                            Garante que cada interface seja intuitiva, bonita e focada na experiência do usuário final.
                        </p>
                        <a href="#" class="text-secondary small"><i class="bi bi-linkedin"></i> Perfil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 text-center text-white" style="background: linear-gradient(135deg, #1a1a1a, #3a3a3a);">
  <div class="container">
    <h2 class="fw-bold mb-3">Pronto para trabalhar conosco?</h2>
    <p class="lead mb-4">Entre em contato e descubra como nossa equipe pode ajudar a sua empresa!</p>
    <a href="index.php?pg=faleconosco" class="btn btn-warning btn-lg fw-bold rounded-pill shadow-sm">
      <i class="bi bi-envelope-fill me-2"></i> Fale Conosco
    </a>
  </div>
</section>