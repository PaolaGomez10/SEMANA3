// Obtener elementos del DOM
const clienteInput = document.getElementById("cliente");
const productoInput = document.getElementById("producto");
const cantidadInput = document.getElementById("cantidad");
const precioInput = document.getElementById("precio");
const totalInput = document.getElementById("total");
const calcularBtn = document.getElementById("calcularBtn");
const registrarBtn = document.getElementById("registrarBtn");

// Variable para guardar el total numérico (sin formato)
let totalNumerico = 0;

// Función para mejorar inputs numéricos (borrar el 0 al hacer clic)
function mejorarInputNumerico(input) {
    input.addEventListener("focus", function() {
        if (this.value == "0" || this.value == "0.00") {
            this.value = "";
        }
    });
    
    input.addEventListener("blur", function() {
        if (this.value === "" || this.value === null) {
            this.value = "0";
        }
        if (parseFloat(this.value) < 0) {
            this.value = "0";
        }
    });
}

// Aplicar mejora
mejorarInputNumerico(cantidadInput);
mejorarInputNumerico(precioInput);

// Validar valores
function validarValores() {
    let cantidad = parseFloat(cantidadInput.value);
    let precio = parseFloat(precioInput.value);
    
    if (isNaN(cantidad) || cantidad < 0) {
        cantidadInput.value = 0;
    }
    if (isNaN(precio) || precio < 0) {
        precioInput.value = 0;
    }
}

// Formatear moneda
function formatearMoneda(valor) {
    return new Intl.NumberFormat('es-PE', {
        style: 'currency',
        currency: 'PEN',
        minimumFractionDigits: 2
    }).format(valor);
}

// Calcular total
calcularBtn.addEventListener("click", function() {
    validarValores();
    
    let cantidad = parseFloat(cantidadInput.value);
    let precio = parseFloat(precioInput.value);
    
    if (isNaN(cantidad)) cantidad = 0;
    if (isNaN(precio)) precio = 0;
    
    // Guardar el total numérico para enviar al backend
    totalNumerico = cantidad * precio;
    
    // Mostrar con formato de moneda en pantalla
    totalInput.value = formatearMoneda(totalNumerico);
    
    // Mensaje profesional
    alert(`✅ CÁLCULO REALIZADO\n\n📊 Detalle:\n━━━━━━━━━━━━━━━━━━━━━━\n🔢 Cantidad: ${cantidad}\n💰 Precio: ${formatearMoneda(precio)}\n━━━━━━━━━━━━━━━━━━━━━━\n💵 TOTAL: ${formatearMoneda(totalNumerico)}`);
});

// Registrar venta
registrarBtn.addEventListener("click", function() {
    let cliente = clienteInput.value.trim();
    let producto = productoInput.value.trim();
    let cantidad = cantidadInput.value;
    let precio = precioInput.value;
    
    validarValores();
    
    // Validaciones
    if (cliente === "") {
        alert("⚠️ Error: Por favor, ingrese el nombre del cliente");
        clienteInput.style.borderColor = "#ef4444";
        clienteInput.focus();
        setTimeout(() => clienteInput.style.borderColor = "", 2000);
        return;
    }
    
    if (producto === "") {
        alert("⚠️ Error: Por favor, ingrese el producto");
        productoInput.style.borderColor = "#ef4444";
        productoInput.focus();
        setTimeout(() => productoInput.style.borderColor = "", 2000);
        return;
    }
    
    let cantidadNum = parseFloat(cantidad);
    if (isNaN(cantidadNum) || cantidadNum <= 0) {
        alert("⚠️ Error: Ingrese una cantidad válida mayor a 0");
        cantidadInput.style.borderColor = "#ef4444";
        cantidadInput.focus();
        setTimeout(() => cantidadInput.style.borderColor = "", 2000);
        return;
    }
    
    let precioNum = parseFloat(precio);
    if (isNaN(precioNum) || precioNum <= 0) {
        alert("⚠️ Error: Ingrese un precio válido mayor a 0");
        precioInput.style.borderColor = "#ef4444";
        precioInput.focus();
        setTimeout(() => precioInput.style.borderColor = "", 2000);
        return;
    }
    
    // Verificar que se haya calculado el total
    if (totalNumerico <= 0 && (cantidadNum > 0 && precioNum > 0)) {
        alert("⚠️ Error: Primero calcule el total antes de registrar");
        calcularBtn.style.animation = "pulse 0.5s";
        setTimeout(() => calcularBtn.style.animation = "", 500);
        return;
    }
    
    if (totalNumerico <= 0) {
        alert("⚠️ Error: Primero calcule el total antes de registrar");
        calcularBtn.style.animation = "pulse 0.5s";
        setTimeout(() => calcularBtn.style.animation = "", 500);
        return;
    }
    
    // Enviar al backend con el total numérico (sin formato)
    fetch("registrar_venta.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded",
        },
        body: "cliente=" + encodeURIComponent(cliente) +
              "&producto=" + encodeURIComponent(producto) +
              "&cantidad=" + cantidadNum +
              "&precio=" + precioNum +
              "&total=" + totalNumerico
    })
    .then(response => response.text())
    .then(data => {
        if (data.includes("correctamente")) {
            alert(`✅ ¡VENTA REGISTRADA!\n\nCliente: ${cliente}\nProducto: ${producto}\nTotal: ${formatearMoneda(totalNumerico)}\n\n📋 Factura generada correctamente.`);
            
            // Limpiar formulario
            clienteInput.value = "";
            productoInput.value = "";
            cantidadInput.value = "0";
            precioInput.value = "0";
            totalInput.value = "";
            totalNumerico = 0;
            clienteInput.focus();
            
            // Preguntar si quiere ver el listado
            if (confirm("¿Desea ver el listado de ventas?")) {
                window.location.href = "listar_ventas.php";
            }
            
            // Efecto visual de éxito
            registrarBtn.style.transform = "scale(0.98)";
            setTimeout(() => registrarBtn.style.transform = "", 200);
        } else {
            alert("❌ Error: " + data);
        }
    })
    .catch(error => {
        alert("❌ Error de conexión: " + error);
    });
});

// Prevenir valores negativos
cantidadInput.addEventListener("input", function() {
    let val = parseFloat(this.value);
    if (val < 0 || isNaN(val)) {
        this.value = 0;
    }
});

precioInput.addEventListener("input", function() {
    let val = parseFloat(this.value);
    if (val < 0 || isNaN(val)) {
        this.value = 0;
    }
});

// Si cambian cantidad o precio después de calcular, resetear el total mostrado
function resetearTotal() {
    if (totalInput.value !== "") {
        totalInput.value = "";
        totalNumerico = 0;
    }
}

cantidadInput.addEventListener("change", resetearTotal);
precioInput.addEventListener("change", resetearTotal);

// Efecto de entrada
const inputs = document.querySelectorAll('input');
inputs.forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateX(5px)';
    });
    input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateX(0)';
    });
});