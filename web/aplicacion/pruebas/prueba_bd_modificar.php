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


$datos = [
    "id_persona" => 0,
    "nombre" => "",
    "domicilio" => "",
    "edad" => 0
];


$errores = [];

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


$datos = $fila;


//verificar el formulario
if (isset($_POST["mod"])) {
    $nombre = "";
    if (isset($_POST["nombre"]))
        {
            $nombre = mb_trim($_POST["nombre"]);
        }
    //verifico que el nombre es correcto
    if (!$nombre || !validaCadena($nombre, 10, $nombre)) {
        $nombre = mb_substr($nombre, 0, 10);
        $errores["nombre"][] = "El nombre no puede estar vacío y tener 10 caracteres como máximo";
    }   

    $datos["nombre"] = $nombre;

    //si no hay errores
    if (!$errores) {

        //se almacena en la base de datos
        //convertir/escapar
        //siempre que hayamos recogido, lo escapamos, 
        //si es un dato de un tipo, convertirlo a ese tipo
        $nombre = $bd->escape_string($nombre);




        //se almacena en la base de datos
        $sentencia = "update personas set ". 
                        "   nombre = '$nombre'".
                        "   where id_persona = $id";

        //ejecuto la sentencia
        $resultado = $bd->execute_query($sentencia);

        //siempre verificamos si hay errores
        if (!$resultado) { //se ha producido un error
            $errores["general"][] = "se ha producido un error en el almacenamiento";
        }
        else {
            header("Location: prueba_bd_abrir.php?id=$id");
            exit;
        }
    }   
}

// Cerramos la conexión (buena práctica)
mysqli_close($bd);

//dibuja la plantilla de la vista
inicioCabecera("APLICACION PRIMER TRIMESTRE");
cabecera();
finCabecera();
inicioCuerpo("PASO PARÁMETROS", $barraUbicacion);
cuerpo($datos);  //llamo a la vista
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
function cuerpo(array $datos)
{
?>
    <br><br>
    MODIFICAR PERSONA <br>
    <form method="post">

        <!-- aquí no ponemos htmlspecialchars porque queremos lo que nos den -->
        <input type="hidden" name="id" value="<?= $datos["id_persona"] ?>"><br>
        nombre: <input type="text" name="nombre" value="<?php $datos["nombre"] ?>"><br>
        <input type="submit" value="modificar" name="mod">

    </form>
    
<?php
    
}

