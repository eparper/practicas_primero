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
$servidor = getenv("MYSQL_SERVIDOR");
$basedatos = getenv("MYSQL_DATABASE");

//Sintaxis procedimental 
//Establece una conexión a un servidor MySQL 
//el arroba @ es para que no generara la salida estándar de los warnings (si hay algo mal, no salen warnings)
$bd = @mysqli_connect($servidor, $usuario, $contrasenia, $basedatos); 

if (!$bd || $bd->connect_errno) { //  si ha fallado o hay algún error

    paginaError("No se ha podido conectar a la base de datos");
    exit;
}

//establece la página de códigos del cliente 
$bd->set_charset("utf8"); 

$id = intval($_REQUEST["id"])??-1; //todo dato debe estar saneado

if ($id == -1) {
    paginaError("No se ha indicado la persona");
    exit;
}

//verifico que existe la persona
$sentencia = "select * from personas where id_persona = $id";
$consulta = mysqli_query($bd, $sentencia); 
if (!$consulta) {
    paginaError("Se ha producido un error en base de datos");
    exit;
}

//obtener
$fila = $consulta -> fetch_assoc(); //sintaxis orientada en clases, no procedimental

if (!$fila) {
    paginaError("No se encuentra la persona");
    exit;
}

//si necesito hago cambios en campos,
//por ejemplo la fecha de formato americano al español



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
    PERSONA <br>
    <!-- htmlspecialchars es para la inyección de código, 
    si te meten una etiqueta la convierte a no-html -->
    NOMBRE: <?= htmlspecialchars($fila["nombre"]) ?> 
    
    
<?php
    
}

