<?php
    echo "<h1>Painel Administrativo</h1>";
?>

<!-- Barra de navegação -->
<nav class="navbar navbar-expand-sm bg-primary navbar-dark">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="?pg=paginas">Gestão de Páginas</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="?pg=noticias">Notícias</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="?pg=clientes-admin">Clientes</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="?pg=contato">Dados de Contato</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" href="?pg=faleconosco-admin">Fale Conosco</a>
            </li>
        </ul>
    </div>
</nav>

<?php
    // Área de conteúdo dinâmico
    if (empty($_SERVER["QUERY_STRING"])) {
        $var = "principal";
        include_once "$var.php";
    } else {
        $pg = $_GET['pg'];
        // Verifica se o arquivo existe antes de incluir
        if (file_exists("$pg.php")) {
            include_once "$pg.php";
        } else {
            echo "<div class='alert alert-danger m-3'>Página não encontrada: $pg.php</div>";
        }
    }
?>
