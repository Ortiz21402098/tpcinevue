<?php
// CORS headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Content-Type: application/json");

// Conexión a la base de datos
$servidor = "localhost";
$contraseña = "";
$usuario = "root";
$nombre_bd = "cinevue";

$conexion = mysqli_connect($servidor, $usuario, $contraseña, $nombre_bd);

// Verificar conexión
if (!$conexion) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión: ' . mysqli_connect_error()]);
    exit;
}

// Query corregida
$sql = "SELECT v.id_ventas as codigo, v.fecha_venta as fecha, a.producto, a.seccion, 
        dv.precio_unitario as precio, dv.cantidad, v.medio_pago, v.total_venta as total 
        FROM ventas v 
        INNER JOIN detalle_venta dv ON v.id_ventas = dv.id_ventas
        INNER JOIN articulos a ON dv.id_articulo = a.id_articulo";

$result = mysqli_query($conexion, $sql);

// Verificar si la query fue exitosa
if ($result) {
    $pedidos = [];
    
    // Obtener todos los resultados
    while ($fila = mysqli_fetch_assoc($result)) {
        $pedidos[] = $fila;
    }
    
    // Devolver los datos en formato JSON
    echo json_encode($pedidos);
} else {
    // Error en la consulta
    echo json_encode(['success' => false, 'error' => 'Error en la consulta: ' . mysqli_error($conexion)]);
}

// Cerrar conexión
mysqli_close($conexion);
?>