<?php
session_start();
if(isset($_SESSION['idUsuario'])) header("Location: panel.php");

require_once("conexion.php");
if($_POST){
    $email = $_POST['email'];
    $password1 = $_POST['password'];
    $password2 = $_POST['password2'];

    if($password1 != $password2){
        $error = "Las contraseñas no coinciden";
    }else{
        $consulta = $conexion->consultar("SELECT * FROM usuarios WHERE email='$email'");
        if(count($consulta)>0){
            $error = "El email ya está registrado";
        }else{
            $conexion->ejecutar("INSERT INTO usuarios (email, password) VALUES ('$email', '$password1')");
            $mensaje = "Registro exitoso";
            header("refresh:2;url=login.php");
        }
    }
}
?>

<h1>Registrarte es simple.</h1>
<form method="post">
    Email: <input type="email" name="email" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    Repetir contraseña: <input type="password" name="password2" required><br><br>
    <input type="submit" value="Registrarse">
</form>
<?php if(isset($error)) echo $error; ?>
<?php if(isset($mensaje)) echo $mensaje; ?>
<br>
<a href="login.php">Volver al login</a>