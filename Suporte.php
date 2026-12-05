
<?php
session_start();
$mensagem_status = "";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: Login.php");
    exit;
}

if (isset($_POST['Enviar'])) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $mensagem = trim($_POST['mensagem']);

    if (empty($nome) || empty($email) || empty($mensagem)) {
        $mensagem_status = "erro";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem_status = "erro";
    } else {

    
        $suporte = "suport.demonscorps@gmail.com";

        $cabecalhos = "From: DemonsCorps <$suporte>\r\n";
        $cabecalhos .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        $assuntoSuporte = "Nova solicitacao de suporte";

        $mensagemSuporte =
            "Nova solicitacao recebida!\n\n" .
            "Nome: $nome\n" .
            "E-mail: $email\n\n" .
            "Problema relatado:\n" .
            "$mensagem";

        $cabecalhosSuporte = $cabecalhos;
        $cabecalhosSuporte .= "Reply-To: $email\r\n";

        if (mail($suporte, $assuntoSuporte, $mensagemSuporte, $cabecalhosSuporte)) {

            $assuntoCliente = "Recebemos sua solicitacao - DemonsCorps";

            $mensagemCliente =
                "Ola, $nome!\n\n" .
                "Agradecemos por entrar em contato com o suporte da DemonsCorps.\n" .
                "Sua solicitacao foi recebida com sucesso e nossa equipe ira analisar o ocorrido.\n" .
                "Faremos o possivel para resolver o problema dentro dos proximos dias.\n" .
                "Agradecemos pela paciencia e compreensão!\n" .
                "Atenciosamente,\n" .
                "Equipe DemonsCorps.";

            if (mail($email, $assuntoCliente, $mensagemCliente, $cabecalhos)) {
                $mensagem_status = "sucesso";
            } else {
                $mensagem_status = "confirmacao";
            }
        } else {
            $mensagem_status = "erro";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Suporte - DemonsCorps</title>
    <link rel="stylesheet" href="paginaInicial.css">
</head>

<body>

<header class="top-header">
    <div class="logo">
        <h1>DemonsCorps</h1>
    </div>

    <nav class="top-nav">
        <a href="Vitrine.php">Voltar à vitrine</a>
    </nav>
</header>

<div class="form-suporte">

    <h2>Contato com o Suporte</h2>

    <p>Encontrou algum problema? Conte para nós o que aconteceu.</p>

    <?php if ($mensagem_status == "sucesso"): ?>

        <p class="sucesso">
            Sua solicitação foi enviada com sucesso!
            Verifique seu e-mail e caixa de span.
        </p>

    <?php elseif ($mensagem_status == "erro"): ?>

        <p class="erro">
            Não foi possível enviar sua solicitação.
            Verifique os dados e tente novamente.
        </p>

    <?php elseif ($mensagem_status == "confirmacao"): ?>

        <p class="sucesso">
            Sua solicitação chegou ao suporte, mas não conseguimos
            enviar o e-mail de confirmação.
        </p>

    <?php endif; ?>

    <form action="Suporte.php" method="POST">

        <label>Nome:</label>
        <input type="text" name="nome" required maxlength="100">

        <label>E-mail:</label>
        <input type="email" name="email" required maxlength="254">

        <label>O que aconteceu?</label>
        <textarea name="mensagem"
                  rows="7"
                  required
                  maxlength="5000"
                  placeholder="Descreva seu problema aqui..."></textarea>

        <button type="submit" name="Enviar">
            Enviar solicitação
        </button>

    </form>

</div>

</body>
</html>
