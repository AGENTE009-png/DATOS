<?php
session_start();
require 'config.php';
require 'User.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $login = $user->login($_POST['username'], $_POST['password']);

    if($login){
        $_SESSION['user'] = $login['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Iniciar Sesión</title>
</head>
<body>
    <h2>Login</h2>
    <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        <label>Usuario:</label>
        <input type="text" name="username" required><br><br>
        <label>Contraseña:</label>
        <input type="password" name="password" required><br><br>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>