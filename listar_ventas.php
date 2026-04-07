<?php
include 'conexion.php';

$sql = "SELECT * FROM ventas ORDER BY id ASC";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Ventas | Sistema de Ventas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container container-table">
        <div class="header">
            <div class="logo-icon">📋</div>
            <h1>Listado de Ventas</h1>
            <div class="subtitle">Gestión completa de transacciones</div>
        </div>
        
        <div class="button-group" style="margin-bottom: 20px;">
            <button class="btn btn-register" onclick="window.location.href='index.html'">
                <span>➕</span> Nueva Venta
            </button>
        </div>
        
        <div class="table-container">
            <?php if ($resultado->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Total</th>
                            <th>Fecha y Hora</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($venta = $resultado->fetch_assoc()): ?>
                            <tr>
                                <td><span class="badge">#<?php echo $venta['id']; ?></span></td>
                                <td><?php echo htmlspecialchars($venta['cliente']); ?></td>
                                <td><?php echo htmlspecialchars($venta['producto']); ?></td>
                                <td><?php echo $venta['cantidad']; ?></td>
                                <td>S/ <?php echo number_format($venta['precio'], 2); ?></td>
                                <td><strong>S/ <?php echo number_format($venta['total'], 2); ?></strong></td>
                                <td><?php echo $venta['fecha']; ?></td>
                                <td>
                                    <a href="editar.php?id=<?php echo $venta['id']; ?>" class="btn-edit">
                                        ✏️ Editar
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-message">
                    <p>📭 No hay ventas registradas aún</p>
                    <button class="btn btn-register" onclick="window.location.href='index.html'">
                        Registrar primera venta
                    </button>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="button-group" style="margin-top: 20px;">
            <button class="btn btn-back" onclick="window.location.href='index.html'">
                <span>←</span> Volver al Inicio
            </button>
        </div>
    </div>
</body>
</html>

<?php $conn->close(); ?>