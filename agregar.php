<?php
//cors
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");

//conexion
$conn = new mysqli('localhost', 'root', '', 'cinevue');

// Recibir los datos del cuerpo de la solicitud
$data = json_decode(file_get_contents('php://input'), true);

// Validación simple
if (!$data) {
    echo json_encode(['success' => false, 'error' => 'Datos no válidos']);
    exit;
}

$codigo = $data['codigo'];
$producto = $data['producto'];
$seccion = $data['seccion'];
$precio = $data['precio'];


$sql = "INSERT INTO `articulos`(`codigo`, `producto`, `seccion`, `precio`) VALUES 
            ('$codigo','$producto','$seccion','$precio')";
$stmt = $conn->prepare($sql);

//mensaje o query
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$conn->close();
?>
