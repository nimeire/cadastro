
<?php
session_start();
if (!isset($_SESSION['nome'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-Vindo(a)</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body class="tela-area">
    <h2>Seja bem-vindo(a), <?php echo $_SESSION['nome'];?> </h2>
<h3>Nome de usuario: <?php echo $_SESSION['nome']; ?></h3>
<h3>E-mail: <?php echo $_SESSION['email']; ?></h3>
<a href="logout.php"><button>Logout</button></a>

</body>
</html>
