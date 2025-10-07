<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $usuarios = file('usuarios.txt');
    foreach ($usuarios as $usuario) {
        list($nome, $email_salvo, $senha_salva) = explode('|', trim($usuario));
        if ($email === $email_salvo && $senha === $senha_salva) {
            $_SESSION['nome'] = $nome;
            $_SESSION['email'] = $email;
            header('Location: bemvindo.php');
            exit;
        }
    }
    $erro = "E-mail ou senha incorretos.";
}

$email_cookie = $_COOKIE['email_salvo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body class="tela-login">
    <form method="POST">
    <h2>Login</h2>
    <?php if (isset($erro)) echo "<p style='color:red;'>$erro</p>"; ?>
    <input type="email" name="email" placeholder="E-mail" value="<?php echo $email_cookie; ?>" required><br>
    <input type="password" name="senha" placeholder="Senha" required><br>
    <button type="submit">Entrar</button>
</form>

</body>
</html>
