<?php
include 'conexion.php';

// Obtener el ID de la venta a editar
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    header("Location: listar_ventas.php");
    exit();
}

// Obtener los datos de la venta
$sql = "SELECT * FROM ventas WHERE id = $id";
$resultado = $conn->query($sql);
$venta = $resultado->fetch_assoc();

if (!$venta) {
    header("Location: listar_ventas.php");
    exit();
}

// Procesar la actualización
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cliente = $_POST['cliente'];
    $producto = $_POST['producto'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    $total = $_POST['total'];
    
    $sql_update = "UPDATE ventas SET 
                   cliente = '$cliente',
                   producto = '$producto',
                   cantidad = $cantidad,
                   precio = $precio,
                   total = $total
                   WHERE id = $id";
    
    if ($conn->query($sql_update) === TRUE) {
        echo "<script>
                alert('✅ Venta actualizada correctamente');
                window.location.href = 'listar_ventas.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error al actualizar: " . $conn->error . "');
              </script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Venta | Sistema de Ventas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-icon">✏️</div>
            <h1>Editar Venta</h1>
            <div class="subtitle">Modificar registro existente</div>
        </div>

        <div class="info-card">
            <p>📋 ID de Venta: #<?php echo $venta['id']; ?> | Fecha: <?php echo $venta['fecha']; ?></p>
        </div>
        
        <form id="editarForm" method="POST">
            <div class="form-group">
                <label>
                    <span class="label-icon">👤</span>
                    Cliente
                </label>
                <input type="text" id="cliente" name="cliente" value="<?php echo htmlspecialchars($venta['cliente']); ?>" required autocomplete="off">
            </div>
            
            <div class="form-group">
                <label>
                    <span class="label-icon">📦</span>
                    Producto
                </label>
                <input type="text" id="producto" name="producto" value="<?php echo htmlspecialchars($venta['producto']); ?>" required autocomplete="off">
            </div>
            
            <div class="form-group">
                <label>
                    <span class="label-icon">🔢</span>
                    Cantidad
                </label>
                <input type="number" id="cantidad" name="cantidad" value="<?php echo $venta['cantidad']; ?>" min="0" step="1" required>
            </div>
            
            <div class="form-group">
                <label>
                    <span class="label-icon">💰</span>
                    Precio Unitario
                </label>
                <input type="number" id="precio" name="precio" value="<?php echo $venta['precio']; ?>" min="0" step="0.01" required>
            </div>
            
            <div class="form-group total-card">
                <label>
                    <span class="label-icon">💵</span>
                    Total a Pagar
                </label>
                <input type="text" id="total" name="total" value="<?php echo $venta['total']; ?>" readonly>
            </div>
            
            <div class="button-group">
                <button type="button" class="btn btn-calculate" id="calcularBtn">
                    <span>📊</span> Recalcular Total
                </button>
                <button type="submit" class="btn btn-register">
                    <span>💾</span> Actualizar Venta
                </button>
            </div>
            
            <div class="button-group">
                <button type="button" class="btn btn-back" onclick="window.location.href='listar_ventas.php'">
                    <span>←</span> Volver al Listado
                </button>
            </div>
        </form>
    </div>

    <script>
        const cantidadInput = document.getElementById("cantidad");
        const precioInput = document.getElementById("precio");
        const totalInput = document.getElementById("total");
        const calcularBtn = document.getElementById("calcularBtn");

        function formatearMoneda(valor) {
            return new Intl.NumberFormat('es-PE', {
                style: 'currency',
                currency: 'PEN',
                minimumFractionDigits: 2
            }).format(valor);
        }

        calcularBtn.addEventListener("click", function() {
            let cantidad = parseFloat(cantidadInput.value);
            let precio = parseFloat(precioInput.value);
            
            if (isNaN(cantidad)) cantidad = 0;
            if (isNaN(precio)) precio = 0;
            
            let total = cantidad * precio;
            totalInput.value = total.toFixed(2);
            
            alert(`✅ TOTAL RECALCULADO\n\n🔢 Cantidad: ${cantidad}\n💰 Precio: S/ ${precio.toFixed(2)}\n━━━━━━━━━━━━━━━━━━━━━━\n💵 Nuevo Total: S/ ${total.toFixed(2)}`);
        });

        // Prevenir valores negativos
        cantidadInput.addEventListener("input", function() {
            if (parseFloat(this.value) < 0) this.value = 0;
        });
        
        precioInput.addEventListener("input", function() {
            if (parseFloat(this.value) < 0) this.value = 0;
        });
    </script>
</body>
</html>