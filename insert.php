<?php

    // ✅ HEADERS CORS (OBLIGATORIOS)
    header("Access-Control-Allow-Origin: http://localhost:4200");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type");

    // ✅ Preflight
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
        die("Error de conexion: ". $conn->connect_error);
    }

    $nombre=$_GET['nombre']??'';
    $apellido=$_GET['apellido']??'';
    $email=$_GET['email']??'';
    $telefono=$_GET['telefono']??'';

    if($nombre=="" || $apellido=="" || $email=="" || $telefono==""){
        echo json_encode(["status"=>"error",
                        "mensaje"=>"Faltan Datos"
                    ]);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO usuarios(nombre, apellido, email, telefono)
        VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$nombre,$apellido,$email,$telefono);

    if($stmt->execute()){
        echo json_encode(["status"=>"success",
                        "mensaje"=>"Usuario insertado correctamente"
                    ]);
    }

    else{
        echo json_encode(["status"=>"error",
                        "mensaje"=>"Error al insertar"
                    ]);
    }

    $stmt->close();
    $conn->close();

?>