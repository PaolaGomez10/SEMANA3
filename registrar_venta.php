<?php
include 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente = $_POST['cliente'];
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    $total = $_POST['total'];
    
    $sql = "INSERT INTO ventas (cliente, producto, cantidad, precio, total) 
            VALUES ('$cliente', '$producto', '$cantidad', '$precio', '$total')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Venta registrada correctamente";
    } else {
        echo "Error: " . $conn->error;
    }
    
    $conn->close();
}
?>