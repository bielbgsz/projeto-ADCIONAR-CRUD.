<?php
include_once("conexao.php");

// Excluir mensagem
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);
    $conn->query("DELETE FROM fale_conosco WHERE id = $id");
    echo "<div class='alert alert-warning text-center mt-3 shadow-sm'>Mensagem excluída!</div>";
}

// Buscar mensagens
$result = $conn->query("SELECT * FROM fale_conosco ORDER BY id DESC");
?>

<!-- Estilo adicional -->
<style>
    body {
        background: linear-gradient(135deg, #007bff, #6610f2);
        font-family: 'Segoe UI', sans-serif;
        min-height: 100vh;
        margin: 0;
        padding-top: 40px;
    }

    .card {
        border-radius: 15px;
        overflow: hidden;
        animation: fadeIn 0.8s ease-in-out;
    }

    .card-header {
        font-weight: bold;
        font-size: 1.3rem;
        letter-spacing: 0.5px;
    }

    .table {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
    }

    .table th {
        vertical-align: middle;
    }

    .table td {
        vertical-align: middle;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f5ff;
        transition: 0.3s ease;
    }

    .btn-danger {
        transition: 0.3s ease;
    }

    .btn-danger:hover {
        transform: scale(1.05);
        background-color: #c82333 !important;
    }

    .alert {
        width: 80%;
        margin: 0 auto;
        border-radius: 10px;
        animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<!-- Conteúdo -->
<div class="container mb-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white text-center">
            <h3 class="m-0">📬 Mensagens Recebidas - Fale Conosco</h3>
        </div>
        <div class="card-body p-4">

            <?php if ($result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle text-center shadow-sm">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Assunto</th>
                                <th>Mensagem</th>
                                <th>Data</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['nome_completo']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= htmlspecialchars($row['assunto']) ?></td>
                                    <td class="text-start"><?= nl2br(htmlspecialchars($row['mensagem'])) ?></td>
                                    <td><?= $row['data_envio'] ?></td>
                                    <td>
                                        <a href="?pg=faleconosco-admin&del=<?= $row['id'] ?>" 
                                           class="btn btn-danger btn-sm shadow-sm"
                                           onclick="return confirm('Deseja excluir esta mensagem?')">
                                           🗑 Excluir
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info text-center shadow-sm mt-3">
                    Nenhuma mensagem enviada ainda.
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
