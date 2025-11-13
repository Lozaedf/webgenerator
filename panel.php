<?php
session_start();
if(!isset($_SESSION['idUsuario'])) header("Location: login.php");

require_once("conexion.php");

if($_POST && isset($_POST['nombre'])){
    $nombre = $_POST['nombre'];
    $dominio = $nombre . $_SESSION['idUsuario'];

    $consulta = $conexion->consultar("SELECT * FROM webs WHERE dominio='$dominio'");
    if(count($consulta)==0){
        $conexion->ejecutar("INSERT INTO webs (idUsuario, dominio) VALUES ('".$_SESSION['idUsuario']."', '$dominio')");

        // Ejecutar el script wix.sh como especifica la actividad (patrón CLASE_7)
        shell_exec('chmod 777 wix.sh');
        $resultado = shell_exec("./wix.sh $dominio '<html><head><title>$dominio</title></head><body><h1>Sitio web: $dominio</h1></body></html>' 2>&1");

        // Mostrar resultado para depuración
        if($resultado) {
            echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px 0;'>Resultado wix.sh: " . htmlspecialchars($resultado) . "</div>";
        }
    }
}

if(isset($_GET['eliminar'])){
    $dominio = $_GET['eliminar'];
    $conexion->ejecutar("DELETE FROM webs WHERE dominio='$dominio' AND idUsuario='".$_SESSION['idUsuario']."'");
    shell_exec("rm -rf $dominio");
}

if(isset($_GET['descargar'])){
    $dominio = $_GET['descargar'];
    $ruta_base = __DIR__;
    shell_exec("cd '$ruta_base' && zip -r '$dominio.zip' '$dominio' 2>&1");

    // Verificar si el archivo se creó
    if(file_exists("$ruta_base/$dominio.zip")){
        header("Location: $dominio.zip");
        exit();
    } else {
        echo "Error: No se pudo generar el archivo ZIP de la carpeta $dominio";
    }
}
?>

<h1>Bienvenido a tu panel</h1>
<a href="logout.php">Cerrar sesión de <?=$_SESSION['idUsuario']?></a><br><br>

<h3>Generar Web de:</h3>
<form method="post">
    Nombre: <input type="text" name="nombre" required>
    <input type="submit" value="Crear web">
</form>
<br><br>

<h3>Tus webs:</h3>
<?php
if($_SESSION['email'] == 'admin@server.com'){
    $consulta = $conexion->consultar("SELECT * FROM webs");
}else{
    $consulta = $conexion->consultar("SELECT * FROM webs WHERE idUsuario='".$_SESSION['idUsuario']."'");
}

foreach($consulta as $web){
    echo "<a href='$web[dominio]/index.php'>$web[dominio]</a> ";
    echo "<a href='?descargar=$web[dominio]'>descargar web</a> ";
    echo "<a href='?eliminar=$web[dominio]'>Eliminar</a><br>";
}
?>