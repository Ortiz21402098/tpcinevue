<?php
//cors
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST");

//conexion
$conn = new mysqli('localhost', 'root', '', 'cinevue');

$sql = "SELECT * FROM `articulos`";
$result = $conn->query($sql);

//mensaje o query
if($result == true){
    $articulos = [];

    while($fila = $result-> fetch_assoc()){
        $articulos[]= $fila;
    }
        echo json_encode($articulos);
}else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}

$conn->close();
?>