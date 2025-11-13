<?php
session_start();
if(isset($_SESSION['idUsuario'])) header("Location: panel.php");

require_once("conexion.php");
if($_POST){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $consulta = $conexion->consultar("SELECT * FROM usuarios WHERE email='$email' AND password='$password'");
    if(count($consulta)>0){
        $usuario = $consulta[0];
        $_SESSION['idUsuario'] = $usuario['idUsuario'];
        $_SESSION['email'] = $usuario['email'];
        header("Location: panel.php");
    }else{
        $error = "Datos incorrectos";
    }
}
?>

<h1>webgenerator</h1>
<form method="post">
    Email: <input type="email" name="email" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    <input type="submit" value="Ingresar">
</form>
<?php if(isset($error)) echo $error; ?>
<br>
<a href="register.php">Registrarse</a>