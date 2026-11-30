<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

mysqli_report(MYSQLI_REPORT_OFF); //definimos el que se muestren los warnings
//controlador

$barraUbicacion = [
    [
        "nombre" => "Inicio",
        "url" => "/index.php"
    ],
    [
        "nombre" => "Pruebas",
        "url" => "/aplicacion/pruebas/index.php"
    ],
    [
        "nombre" => "Paso de parámetros"
    ]
    
];

$usuario = getenv("MYSQL_USER"); //cogemos del .env la variable de entorno MYSQL_USER
$contrasenia = getenv("MYSQL_PASSWORD");
$servidor = "host.docker.internal:3307";
//$servidor = "localhost:3307";
$basedatos = getenv("MYSQL_DATABASE");

//Sintaxis procedimental 
//Establece una conexión a un servidor MySQL 
$bd = mysqli_connect($servidor, $usuario, $contrasenia, $basedatos); 

if (!$bd) { //  $bd-> connect_errno connect_errno vale un valor 0 o distinto de 0

    paginaError("No se ha podido conectar a la base de datos");
    exit;
}

//establece la página de códigos del cliente 
$bd->set_charset("utf8"); 

//Ejecuto una sentencia SQL 
$consulta = mysqli_query($bd, "SELECT * FROM personas"); 

$fila = mysqli_fetch_assoc($consulta);


// Cerramos la conexión (buena práctica)
mysqli_close($bd);

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("PASO PARÁMETROS", $barraUbicacion);
cuerpo($fila);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{
    ?>
    <!-- ESTO VA EN EL HEAD -->
    <?php

    
}

//vista
function cuerpo(array $fila)
{
?>
    <br><br>

    
    
<?php
    echo $fila["nombre"];
}

