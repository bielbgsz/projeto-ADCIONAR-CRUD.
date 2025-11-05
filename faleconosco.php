<?php
// O código PHP de processamento do formulário (envio de e-mail ou armazenamento no banco)
// deve vir aqui. Por enquanto, é apenas o layout HTML.

// Exemplo de como você processaria:
// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     // 1. Coletar dados (Nome, Email, Assunto, Mensagem)
//     // 2. Validar
//     // 3. Enviar e-mail (usando a função mail() ou uma biblioteca como PHPMailer)
//     // 4. Exibir mensagem de sucesso/erro
// }
?>

<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container text-center">
        <h1 class="fw-bold mb-3 text-dark">
            <i class="bi bi-chat-dots-fill text-warning me-2"></i> Fale <span class="text-warning">Conosco</span>
        </h1>
        <p class="lead text-secondary mb-5 mx-auto" style="max-width: 800px;">
            Tem um projeto, uma dúvida ou quer apenas tomar um café virtual? Envie-nos uma mensagem e retornaremos em breve!
        </p>
    </div>
</section>

<section class="pb-5 bg-white">
    <div class="container">
        <div class="row g-5">
            
            <div class="col-lg-7">
                <div class="p-4 border rounded-3 shadow-lg h-100">
                    <h3 class="fw-bold mb-4 text-dark">Envie sua Mensagem</h3>
                    
                    <form action="processa_contato.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="nome" class="form-label fw-semibold">Nome Completo</label>
                            <input type="text" class="form-control" id="nome" name="nome" placeholder="Seu nome" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Endereço de E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="nome@exemplo.com" required>
                            <div class="form-text">Nunca compartilharemos seu e-mail com terceiros.</div>
                        </div>

                        <div class="mb-3">
                            <label for="assunto" class="form-label fw-semibold">Assunto</label>
                            <select class="form-select" id="assunto" name="assunto" required>
                                <option value="" selected disabled>Selecione um assunto</option>
                                <option value="orcamento">Solicitar Orçamento de Projeto</option>
                                <option value="suporte">Suporte Técnico</option>
                                <option value="parceria">Proposta de Parceria</option>
                                <option value="outros">Outros Assuntos</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="mensagem" class="form-label fw-semibold">Mensagem</label>
                            <textarea class="form-control" id="mensagem" name="mensagem" rows="5" placeholder="Descreva seu projeto ou sua dúvida..." required></textarea>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning btn-lg fw-bold rounded-pill shadow">
                                <i class="bi bi-send-fill me-2"></i> Enviar Mensagem
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="p-4 border rounded-3 shadow-lg bg-light h-100">
                    <h3 class="fw-bold mb-4 text-dark">Informações Diretas</h3>

                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-envelope-fill fs-4 text-warning me-3"></i>
                        <div>
                            <p class="mb-0 fw-semibold">E-mail Comercial</p>
                            <a href="mailto:contato@meusite.com" class="text-dark text-decoration-none">contato@meusite.com</a>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center mb-3">
                        <i class="bi bi-whatsapp fs-4 text-warning me-3"></i>
                        <div>
                            <p class="mb-0 fw-semibold">WhatsApp / Telefone</p>
                            <a href="tel:+558399999999" class="text-dark text-decoration-none">(83) 99999-9999</a>
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <i class="bi bi-geo-alt-fill fs-4 text-warning me-3 pt-1"></i>
                        <div>
                            <p class="mb-0 fw-semibold">Localização</p>
                            <p class="text-muted mb-0">
                                Rua Exemplo, 123 - Bairro Centro<br>
                                João Pessoa, Paraíba - Brasil
                            </p>
                        </div>
                    </div>
                    
                    <h4 class="fw-bold mb-3 text-dark mt-4">Onde Estamos</h4>
                    <div class="ratio ratio-4x3 rounded-3 border">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.049479268311!2d-34.869375124115045!3d-7.118903578768228!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x7acd104523c9657%3A0x6e9a7e324c43a290!2sJo%C3%A3o%20Pessoa%2C%20PB%2C%20Brazil!5e0!3m2!1sen!2sbr!4v1700000000000!5m2!1spt!2sbr" 
                                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" 
                                style="border:0;"></iframe>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>