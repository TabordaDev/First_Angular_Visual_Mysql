<?php

    // ✅ HEADERS CORS (AGREGAR ESTO ARRIBA DE TODO)
    header("Access-Control-Allow-Origin: http://localhost:4200");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");

    // ✅ Preflight request
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }

    $host="localhost";
    $usuario="root";
    $password="";
    $bd="universidadd";

    $conn = new mysqli($host, $usuario, $password, $bd);

    if ($conn->connect_error) {
        die("Error de conexion: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM usuarios";

    $resultado= $conn->query($sql);

    $usuarios= array();

    if($resultado->num_rows>0){
        while($fila = $resultado->fetch_assoc()){
            $usuarios[]=$fila;
        }
    }

    header('Content-Type: application/json');

    echo json_encode($usuarios, JSON_PRETTY_PRINT);

    $conn->close();

?>
