<?php
// Habilitar reporte de errores (colocar al principio del archivo)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Función para calcular el total
function calcularTotal() {
    $total = 0;
    if (!empty($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $item) {
            if (isset($item['precio']) && isset($item['cantidad'])) {
                $precio = is_numeric($item['precio']) ? floatval($item['precio']) : 0;
                $cantidad = is_numeric($item['cantidad']) ? floatval($item['cantidad']) : 0;
                $total += $precio * $cantidad;
            }
        }
    }
    return $total;
}

// Procesar acciones del carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'actualizar':
                if (isset($_POST['item_index'], $_POST['cantidad'])) {
                    $index = intval($_POST['item_index']);
                    $cantidad = floatval($_POST['cantidad']);
                    
                    if (isset($_SESSION['carrito'][$index])) {
                        if ($cantidad > 0) {
                            $_SESSION['carrito'][$index]['cantidad'] = $cantidad;
                        } else {
                            unset($_SESSION['carrito'][$index]);
                            $_SESSION['carrito'] = array_values($_SESSION['carrito']);
                        }
                    }
                }
                break;
                
            case 'eliminar':
                if (isset($_POST['item_index'])) {
                    $index = intval($_POST['item_index']);
                    if (isset($_SESSION['carrito'][$index])) {
                        unset($_SESSION['carrito'][$index]);
                        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
                    }
                }
                break;
                
            case 'vaciar':
                $_SESSION['carrito'] = [];
                break;
        }
    }
    header('Location: carrito.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - AUTOSERVICIO LILY</title>
    <link rel="icon" href="imagenes/Mercado/logo del negocio.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="mercado.css">
    <style>
        .cart-container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .cart-items {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .item-name {
            font-weight: bold;
        }
        
        .item-price {
            color: #27ae60;
            font-weight: bold;
        }
        
        .item-quantity input {
            width: 60px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }
        
        .item-total {
            font-weight: bold;
            color: #2c3e50;
        }
        
        .remove-item {
            color: #e74c3c;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2em;
            padding: 5px;
        }
        
        .remove-item:hover {
            color: #c0392b;
        }
        
        .cart-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .summary-total {
            font-size: 1.3em;
            font-weight: bold;
            color: #2c3e50;
            border-top: 2px solid #ddd;
            padding-top: 10px;
        }
        
        .cart-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        
        .empty-cart {
            text-align: center;
            padding: 40px;
            color: #7f8c8d;
        }
        
        .empty-cart i {
            margin-bottom: 20px;
            color: #bdc3c7;
        }
        
        .btn-whatsapp {
            background: #25D366;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
        }
        
        .btn-whatsapp:hover {
            background: #128C7E;
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            text-align: center;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .btn-secondary {
            background: #95a5a6;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        
        .quantity-input {
            width: 70px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Barra superior -->
    <div class="top-bar">
        <div class="social-icons">
            <a href="https://www.facebook.com/share/1YBcBCKxv4/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.instagram.com/_autoserviciolily_?igsh=bXlvZzZqc3Jscmsy" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        </div>
        <div class="user-options">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="auth/mi_cuenta.php"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
                <a href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
            <?php else: ?>
                <a href="auth/login.php"><i class="fas fa-user"></i> Iniciar sesión</a>
                <a href="auth/register.php"><i class="fas fa-user-plus"></i> Registrarse</a>
            <?php endif; ?>
            <a href="carrito.php" class="cart-link">
                <i class="fas fa-shopping-cart"></i> Carrito 
                <span class="cart-count"><?php echo count($_SESSION['carrito']); ?></span>
            </a>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="header-content">
            <div class="logo-container">
                <a href="mercado.php">
                    <img src="imagenes/Mercado/logo del negocio.png" alt="Logo Autoservicio Lily" class="logo">
                </a>
                <div class="titles">
                    <h1>AUTOSERVICIO LILY</h1>
                    <h2>NEGOCIO FAMILIAR</h2>
                </div>
            </div>
        </div>
    </header>

    <!-- Navegación -->
    <nav>
        <div class="nav-container">
            <a href="mercado.php" class="nav-link">Inicio</a>
            <div class="dropdown">
                <button onclick="toggleMenu()" class="nav-btn">Comprar <i class="fas fa-caret-down"></i></button>
                <div id="dropdownMenu" class="dropdown-content">
                    <a href="verduras.php"><i class="fas fa-carrot"></i> Verduras</a>
                    <a href="frutas.php"><i class="fas fa-apple-alt"></i> Frutas</a>
                    <a href="bebidas.php"><i class="fas fa-wine-bottle"></i> Bebidas</a>
                    <a href="lacteos.php"><i class="fas fa-cheese"></i> Lácteos</a>
                    <a href="fiambre.php"><i class="fas fa-drumstick-bite"></i> Fiambres</a>
                    <a href="helado.php"><i class="fas fa-ice-cream"></i> Helados</a>
                </div>
            </div>
            <a href="Frescura Natural.php" class="nav-link">Frescura Natural</a>
            <a href="contacto.php" class="nav-link">Contacto</a>
            <a href="terminos y condiciones.php" class="nav-link">Terminos y condiciones</a>
        </div>
    </nav>

    <main class="cart-container">
        <div class="cart-header">
            <h2><i class="fas fa-shopping-cart"></i> Mi Carrito de Compras</h2>
        </div>

        <?php if (!empty($_SESSION['carrito'])): ?>
            <div class="cart-items">
                <?php foreach ($_SESSION['carrito'] as $index => $item): ?>
                    <?php if (isset($item['nombre']) && isset($item['precio']) && isset($item['cantidad'])): ?>
                        <div class="cart-item">
                            <div class="item-name"><?php echo htmlspecialchars($item['nombre']); ?></div>
                            <div class="item-price">$<?php echo number_format($item['precio'], 0, ',', '.'); ?></div>
                            
                            <div class="item-quantity">
                                <form method="POST" style="display: flex; align-items: center; gap: 10px;">
                                    <input type="hidden" name="accion" value="actualizar">
                                    <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                    <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" 
                                           min="0.1" step="0.1" class="quantity-input" 
                                           onchange="this.form.submit()">
                                </form>
                            </div>
                            
                            <div class="item-total">
                                $<?php echo number_format($item['precio'] * $item['cantidad'], 0, ',', '.'); ?>
                            </div>
                            
                            <form method="POST">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="item_index" value="<?php echo $index; ?>">
                                <button type="submit" class="remove-item" title="Eliminar producto">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <div class="cart-summary">
                <div class="summary-row summary-total">
                    <span>Total:</span>
                    <span>$<?php echo number_format(calcularTotal(), 0, ',', '.'); ?></span>
                </div>
            </div>

            <div class="cart-actions">
                <a href="mercado.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Seguir comprando
                </a>
                
                <form method="POST">
                    <input type="hidden" name="accion" value="vaciar">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Vaciar carrito
                    </button>
                </form>
                
                <button onclick="generarTicket()" class="btn">
                    <i class="fas fa-receipt"></i> Generar Ticket
                </button>
                
                
            </div>

        <?php else: ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart fa-4x"></i>
                <h3>Tu carrito está vacío</h3>
                <p>¡Agrega algunos productos para comenzar a comprar!</p>
                <a href="mercado.php" class="btn">
                    <i class="fas fa-store"></i> Ir a comprar
                </a>
            </div>
        <?php endif; ?>
    </main>

    <script>
        // Función para el menú desplegable
        function toggleMenu() {
            document.getElementById("dropdownMenu").classList.toggle("show");
        }

        // Cerrar menú al hacer clic fuera
        window.onclick = function(e) {
            if (!e.target.matches('.nav-btn')) {
                let dropdowns = document.getElementsByClassName("dropdown-content");
                for (let i = 0; i < dropdowns.length; i++) {
                    let openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }

        function generarTicket() {
            const items = <?php echo json_encode($_SESSION['carrito']); ?>;
            
            // Validar que haya items en el carrito
            if (!items || items.length === 0) {
                alert("El carrito está vacío. Agrega productos primero.");
                return;
            }

            try {
                // Crear formulario para enviar los datos del carrito
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'tickets/generate_ticket.php';
                form.target = '_blank';
                
                // Agregar items del carrito
                const itemsInput = document.createElement('input');
                itemsInput.type = 'hidden';
                itemsInput.name = 'items';
                itemsInput.value = JSON.stringify(items);
                form.appendChild(itemsInput);
                
                // Agregar total
                const totalInput = document.createElement('input');
                totalInput.type = 'hidden';
                totalInput.name = 'total';
                totalInput.value = <?php echo calcularTotal(); ?>;
                form.appendChild(totalInput);
                
                // Agregar usuario
                const userInput = document.createElement('input');
                userInput.type = 'hidden';
                userInput.name = 'usuario';
                userInput.value = "<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Cliente'; ?>";
                form.appendChild(userInput);
                
                // Enviar formulario
                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);
                
            } catch (error) {
                console.error('Error al generar ticket:', error);
                alert('Error al generar el ticket. Por favor, intenta nuevamente.');
            }
        }

        function enviarPedidoWhatsApp() {
            const items = <?php echo json_encode($_SESSION['carrito']); ?>;
            
            // Validar que haya items en el carrito
            if (!items || items.length === 0) {
                alert("El carrito está vacío. Agrega productos primero.");
                return;
            }

            try {
                let mensaje = "Hola! Quiero hacer este pedido:\n\n";
                let total = 0;

                items.forEach(item => {
                    if (item.nombre && item.precio && item.cantidad) {
                        const subtotal = item.precio * item.cantidad;
                        total += subtotal;
                        mensaje += `✅ ${item.nombre} x ${item.cantidad}kg = $${subtotal.toLocaleString()}\n`;
                    }
                });

                mensaje += `\n💰 Total: $${total.toLocaleString()}`;
                const numero = "5492984578331";
                const url = `https://wa.me/${numero}?text=${encodeURIComponent(mensaje)}`;
                window.open(url, "_blank");
                
            } catch (error) {
                console.error('Error al enviar por WhatsApp:', error);
                alert('Error al preparar el pedido para WhatsApp.');
            }
        }
    </script>
</body>
</html>