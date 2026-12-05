<?php
session_start();

require_once 'app/cons.php'; 
require_once 'app/DLL.php'; 


$sql_panteoes = "SELECT * FROM panteao";
$res_panteoes = banco($server, $user, $password, $db, $sql_panteoes);

// 2. Consulta das categorias
$sql_categorias = "SELECT * FROM categorias";
$res_categorias = banco($server, $user, $password, $db, $sql_categorias);

// 3. Consulta e filtro dos produtos
if (isset($_GET['panteao']) && isset($_GET['categoria'])) {
    $panteao = (int) $_GET['panteao'];
    $categoria = (int) $_GET['categoria'];

    $sql_produtos = "SELECT * FROM produtos
                     WHERE Id_Panteão = $panteao
                     AND Id_categoria = $categoria";

} elseif (isset($_GET['panteao'])) {
    $id = (int) $_GET['panteao'];
    $sql_produtos = "SELECT * FROM produtos WHERE Id_Panteão = $id";

} elseif (isset($_GET['categoria'])) {
    $id = (int) $_GET['categoria'];
    $sql_produtos = "SELECT * FROM produtos WHERE Id_categoria = $id";

} else {
    $sql_produtos = "SELECT * FROM produtos";
}

$resultado = banco($server, $user, $password, $db, $sql_produtos);

// Guarda os filtros selecionados para os links
$filtro_categoria = "";
$filtro_panteao = "";

if (isset($_GET['categoria'])) {
    $filtro_categoria = "&categoria=" . (int) $_GET['categoria'] .
                        "&nome_categoria=" . urlencode($_GET['nome_categoria'] ?? '');
}

if (isset($_GET['panteao'])) {
    $filtro_panteao = "&panteao=" . (int) $_GET['panteao'] .
                     "&nome_panteao=" . urlencode($_GET['nome_panteao'] ?? '');
}



if (isset($_SESSION['usuario_id'])) {
    $nome = htmlspecialchars($_SESSION['usuario_nome']);
    $linkLogin = "<a href='Carrinho.php' class='btn-carrinho'>🛒</a>
        <span>$nome</span>  
        <a href='Controle_PHP.php?acao=sair'>Sair</a>";
} else {
    $linkLogin = '<a href="Login.php">Entre ou Cadastre</a>';
}
?>
<!DOCTYPE html>
<html>
<head> 
    <title>DemonsCorps</title> 
    <link rel="stylesheet" href="paginaInicial.css"> 
</head>
<body>
    <header class="top-header">
        <div class="logo">
            <h1>DemonsCorps</h1>
        </div>
        <nav class="top-nav">
            <?php echo $linkLogin; ?>
        </nav>
    </header>

<nav class="categories-nav">
    <div class="nav-item">
        <span class="texto-info">Religiões ▾</span>
        <div class="sub-navbar">
            <a href="Vitrine.php?<?php echo ltrim($filtro_categoria, '&'); ?>">
                Padrão
            </a>
            <?php while ($r = $res_panteoes->fetch_assoc()): ?>
                <a href="Vitrine.php?panteao=<?php echo $r['id']; ?>&nome_panteao=<?php echo urlencode($r['nome']); ?><?php echo $filtro_categoria; ?>">
                    <?php echo $r['nome']; ?>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
    <div class="nav-item">
        <span class="texto-info">Categorias ▾</span>
        <div class="sub-navbar">
            <a href="Vitrine.php?<?php echo ltrim($filtro_panteao, '&'); ?>">
                Padrão
            </a>
            <?php while ($c = $res_categorias->fetch_assoc()): ?>
                <a href="Vitrine.php?categoria=<?php echo $c['Id_categoria']; ?>&nome_categoria=<?php echo urlencode($c['Nome_categoria']); ?><?php echo $filtro_panteao; ?>">
                    <?php echo $c['Nome_categoria']; ?>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
    <div class="nav-item suporte">  
        <a href="Suporte.php">
        Contato ao Suporte
        </a>
    </div>
</nav>

<div class="titulo-categoria">
    <?php if (isset($_GET['panteao'])): ?>
        <span>
            Religião: <?php echo htmlspecialchars($_GET['nome_panteao']); ?>
        </span>
    <?php endif; ?>
    <?php if (isset($_GET['categoria'])): ?>
        <span>
            Categoria: <?php echo htmlspecialchars($_GET['nome_categoria']); ?>
        </span>
    <?php endif; ?>
    <?php if (!isset($_GET['panteao']) && !isset($_GET['categoria'])): ?>
        <span>Todos os produtos</span>
    <?php endif; ?>
</div>

<div class="parent">
    <?php while ($produto = $resultado->fetch_assoc()): ?>
        <div class="card-produto">
            <div class="foto-produto">
                <img src="<?php echo $produto['foto_produto']; ?>" class="img-produto">
            </div>

            <div class="info-produto">
                <h3 class="nome-produto"><?php echo $produto['nome_produto']; ?></h3>
                <p>R$ <?php echo $produto['valor_produto']; ?></p>

                <div class="botoes-card">
                    <a href="" class="btn-ver-mais">Ver mais</a>
                    <form action="Controle_PHP.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $produto['id_produto']; ?>">
                        <input type="hidden" name="nome" value="<?php echo $produto['nome_produto']; ?>">
                        <input type="hidden" name="valor" value="<?php echo $produto['valor_produto']; ?>">
                        <input type="hidden" name="foto" value="<?php echo $produto['foto_produto']; ?>">
                        <button type="submit" name="add_carrinho" class="btn-add-carrinho">Adicionar</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>
<footer>
    <p>&copy; DemonsCorps - Todos os direitos reservados.</p>
</footer> 
</body>
</html>