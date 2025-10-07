<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    
    $linha = "$nome|$email|$senha\n";
    file_put_contents('usuarios.txt', $linha, FILE_APPEND);

    
    setcookie('email_salvo', $email, time() + 3600); // 1 hora

    
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css?v=2">
    
</head>
<body class="tela-cadastro">
    <form method="POST">
    <h2>Cadastro</h2>
    <input type="text" name="nome" placeholder="Nome" required><br>
    <input type="email" name="email" placeholder="E-mail" required><br>
    <input type="password" name="senha" placeholder="Senha" required><br>
    <button type="submit">Salvar</button>
</form>

</body>
</html>



