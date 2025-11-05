<?php
include_once("conexao.php");

// Quando o formulário é enviado
if (isset($_POST['enviar'])) {
    $nome = $_POST['nome_completo'];
    $email = $_POST['email'];
    $assunto = $_POST['assunto'];
    $mensagem = $_POST['mensagem'];

    $stmt = $conn->prepare("INSERT INTO fale_conosco (nome_completo, email, assunto, mensagem) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nome, $email, $assunto, $mensagem);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success text-center mt-3 shadow-sm'>Mensagem enviada com sucesso!</div>";
    } else {
        echo "<div class='alert alert-danger text-center mt-3 shadow-sm'>Erro ao enviar mensagem!</div>";
    }

    $stmt->close();
}
?>

<!-- Estilo adicional -->
<style>
    body {
        background: linear-gradient(135deg, #007bff, #6610f2);
        font-family: 'Segoe UI', sans-serif;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0;
    }

    .form-container {
        width: 100%;
        max-width: 550px;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        padding: 40px;
        animation: fadeIn 0.8s ease-in-out;
    }

    .form-header {
        text-align: center;
        margin-bottom: 25px;
    }

    .form-header h3 {
        font-weight: bold;
        color: #0d6efd;
    }

    .btn-success {
        transition: 0.3s ease;
    }

    .btn-success:hover {
        transform: scale(1.05);
        background-color: #198754 !important;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<!-- Formulário centralizado -->
<div class="form-container">
    <div class="form-header">
        <h3>📩 Fale Conosco</h3>
        <p class="text-muted">Envie sua mensagem e entraremos em contato</p>
    </div>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label fw-bold">Nome completo:</label>
            <input type="text" name="nome_completo" class="form-control shadow-sm" placeholder="Digite seu nome" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">E-mail:</label>
            <input type="email" name="email" class="form-control shadow-sm" placeholder="Seu e-mail" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Assunto:</label>
            <input type="text" name="assunto" class="form-control shadow-sm" placeholder="Assunto da mensagem" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Mensagem:</label>
            <textarea name="mensagem" class="form-control shadow-sm" rows="5" placeholder="Digite sua mensagem..." required></textarea>
        </div>

        <div class="text-center mt-4">
            <button type="submit" name="enviar" class="btn btn-success px-4 py-2 shadow-sm">
                Enviar Mensagem
            </button>
        </div>
    </form>
</div>
