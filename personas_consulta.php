<?php
// Cabeceras para que la respuesta sea JSON y permita CORS
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

require_once "conexion.php";

try {
    // Consulta todos los registros
    $sql = "SELECT id, tipo, identificacion, nombres, apellidos, direccion, telefono FROM persona ORDER BY id ASC";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();

    // Devuelve los registros en formato JSON
    $personas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($personas);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode($e->getMessage());
}
?>
