<?php
require 'Form.php';

$resultado = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    // Crear el objeto de la clase
    $form = new Form($usuario, $password);

    // Llamar al método para validar
    $resultado = $form->validar();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Formulario POO</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <form method="POST">
        <label>Usuario:</label>
        <input type="text" name="usuario" required><br><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required><br><br>

        <button type="submit">Enviar</button>
    </form>

    <p style="color:blue;">
        <?php if (!empty($resultado)) echo $resultado; ?>
    </p>
</body>
</html>
