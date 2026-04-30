<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_OFF);

echo "Inicio<br>";

$conn = new mysqli(
    "lab-db.cgntznipd4qy.us-east-1.rds.amazonaws.com",
    "admin",
    "Admin1234",
    "transporte_lab",
    3306
);

if ($conn->connect_error) {
    die("Error conexión: " . $conn->connect_error);
}

echo "Conectado a RDS<br><br>";

$sql = "SELECT 
    e.id_envio,
    c.nombre AS cliente,
    v.tipo AS vehiculo,
    r.origen,
    r.destino,
    e.estado
FROM envios e
JOIN clientes c ON e.id_cliente = c.id_cliente
JOIN vehiculos v ON e.id_vehiculo = v.id_vehiculo
JOIN rutas r ON e.id_ruta = r.id_ruta
WHERE e.estado = 'Entregado';";

$result = $conn->query($sql);

if (!$result) {
    die("Error en query: " . $conn->error);
}

while($row = $result->fetch_assoc()) {
    echo $row["cliente"] . " - " . $row["estado"] . "<br>";
}

$conn->close();
?>
