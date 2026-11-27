<?php
//Como usamos un return en config, lo podemos almacenar en una variable
//Cargar la configuracion 
$config = require __DIR__ . "/config.php";

//Extraer las variables de entorno
$host       = $config["DB_HOST"];
$dbname     = $config["DB_NAME"];
$user       = $config["DB_USER"];
$pass       = $config["DB_PASS"];
$charset    = $config["DB_CHARSET"];

//Configurar pdo
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,//Ayuda a lanzar excepciones de mysql cuando hay error
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,//Devuelve un arreglo
    PDO::ATTR_EMULATE_PREPARES => false,//Desactiva la emulacion de consultas preparadas
];
try {
    //Dsn: Indica el motor + host + nombreDB + charset || configuracion de pdo  
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log("Error de conexión a la base de datos: " . $e->getMessage());
    http_response_code(500);
    exit("No se pudo conectar con la base de datos.");
}