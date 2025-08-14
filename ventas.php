<?php

//cors
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST");

//conexion
$conn = new mysqli('localhost', 'root', '', 'cinevue');

// Verificar conexión
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Error de conexión: ' . $conn->connect_error]);
    exit;
}

// Determinar el método HTTP
$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    // Obtener lista de productos para el select
    try {
        $sql = "SELECT id_articulo, producto, precio FROM articulos ORDER BY producto";
        $result = $conn->query($sql);
        
        $productos = array();
        while ($row = $result->fetch_assoc()) {
            $productos[] = array(
                'id' => $row['id_articulo'],
                'nombre' => $row['producto'],
                'precio' => $row['precio']
            );
        }
        
        echo json_encode(['success' => true, 'productos' => $productos]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Error al obtener productos: ' . $e->getMessage()]);
    }
    
} elseif ($method == 'POST') {
    // Procesar venta
    
    // Recibir los datos del cuerpo de la solicitud
    $data = json_decode(file_get_contents('php://input'), true);

    // Validación simple
    if (!$data) {
        echo json_encode(['success' => false, 'error' => 'Datos no válidos']);
        exit;
    }

    $producto = $data['producto'];
    $cantidad = $data['cantidad'];
    $pago = $data['pago'];
    $fecha = date("Y-m-d");

    // Validar que los campos necesarios estén presentes
    if (empty($producto) || empty($cantidad) || empty($pago)) {
        echo json_encode(['success' => false, 'error' => 'Faltan datos obligatorios']);
        exit;
    }

    // Validar que la cantidad sea un número positivo
    if (!is_numeric($cantidad) || $cantidad <= 0) {
        echo json_encode(['success' => false, 'error' => 'La cantidad debe ser un número mayor a 0']);
        exit;
    }

    try {
        // Obtener precio del producto usando prepared statements
        $stmt = $conn->prepare("SELECT precio FROM articulos WHERE id_articulo = ?");
        $stmt->bind_param("i", $producto);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            echo json_encode(['success' => false, 'error' => 'Producto no encontrado']);
            exit;
        }
        
        $fila = $result->fetch_assoc();
        $precio = $fila['precio'];
        $total = $precio * $cantidad;
        $stmt->close();

        // Insertar venta usando prepared statements
        $stmt = $conn->prepare("INSERT INTO ventas (fecha_venta, medio_pago, total_venta) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $fecha, $pago, $total);
        
        if (!$stmt->execute()) {
            echo json_encode(['success' => false, 'error' => 'Error al insertar venta: ' . $stmt->error]);
            exit;
        }
        
        $id_venta = $conn->insert_id;
        $stmt->close();

        // Insertar detalle de venta usando prepared statements
        $stmt = $conn->prepare("INSERT INTO detalle_venta (id_ventas, id_articulo, cantidad, precio_unitario, sub_total) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isidd", $id_venta, $producto, $cantidad, $precio, $total);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true, 
                'message' => 'Venta registrada correctamente',
                'data' => [
                    'id_venta' => $id_venta,
                    'total' => $total,
                    'fecha' => $fecha
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al insertar detalle: ' . $stmt->error]);
        }
        
        $stmt->close();

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Error del servidor: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
}

$conn->close();

?>