<?php
session_start();
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    header("Location: auth/login.php");
    exit();
}

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Procesar agregar al carrito si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_carrito'])) {
    $producto = [
        'id' => $_POST['producto_id'],
        'nombre' => $_POST['nombre'],
        'precio' => (float)$_POST['precio'],
        'cantidad' => (int)$_POST['cantidad'],
        'categoria' => 'helados'
    ];
    
    // Buscar si el producto ya está en el carrito
    $encontrado = false;
    foreach ($_SESSION['carrito'] as $index => $item) {
        if ($item['id'] == $producto['id'] && $item['nombre'] == $producto['nombre']) {
            $_SESSION['carrito'][$index]['cantidad'] += $producto['cantidad'];
            $encontrado = true;
            break;
        }
    }
    
    // Si no se encontró, agregar nuevo producto
    if (!$encontrado) {
        $_SESSION['carrito'][] = $producto;
    }
    
    // Mensaje de éxito
    $_SESSION['mensaje_carrito'] = "Producto agregado al carrito correctamente";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HELADOS - AUTOSERVICIO LILY</title>
  <link rel="icon" href="imagenes/Mercado/logo del negocio.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="mercado.css">
  <link rel="stylesheet" href="categorias.css">
  <style>
    .cart-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #4CAF50;
        color: white;
        padding: 15px 20px;
        border-radius: 5px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 1000;
        display: none;
        animation: slideIn 0.3s ease;
    }
    
    @keyframes slideIn {
        from { transform: translateX(100px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    .btn-add-cart {
        background: #27ae60;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        transition: background 0.3s ease;
        font-size: 0.9em;
    }
    
    .btn-add-cart:hover {
        background: #219653;
    }
    
    .cart-link {
        position: relative;
        text-decoration: none;
        color: #333;
    }
    
    .cart-count {
        background: #e74c3c;
        color: white;
        border-radius: 50%;
        padding: 3px 8px;
        font-size: 0.8em;
        position: absolute;
        top: -8px;
        right: -8px;
    }
    
    .quantity-input {
        width: 70px;
        padding: 5px;
        border: 1px solid #ddd;
        border-radius: 4px;
        text-align: center;
    }
  </style>
</head>
<body>
  <!-- Barra superior con redes sociales -->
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
      
      <!-- Enlace al carrito con contador -->
      <a href="carrito.php" class="cart-link">
        <i class="fas fa-shopping-cart"></i> Carrito 
        <span class="cart-count" id="headerCartCount"><?php echo count($_SESSION['carrito']); ?></span>
      </a>
    </div>
  </div>

  <!-- Notificación de carrito -->
  <div id="cartNotification" class="cart-notification">
    <i class="fas fa-check-circle"></i> Producto agregado al carrito
  </div>

  <!-- Encabezado principal -->
  <header>
    <div class="header-content">
      <div class="logo-container">
        <img src="imagenes/Mercado/logo del negocio.png" alt="Logo Autoservicio Lily" class="logo">
        <div class="titles">
          <h1>AUTOSERVICIO LILY</h1>
          <h2>NEGOCIO FAMILIAR</h2>
        </div>
      </div>
      
    </div>
  </header>

  <!-- Navegación principal -->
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

  <!-- Encabezado de helados -->
  <div class="verduras-header">
    <img src="imagenes/Helados/helados palitos.png" alt="Icono de helados">
    <h1>HELADOS REFRESCANTES</h1>
    <p>Seleccioná tus productos favoritos</p>
  </div>

  <!-- Contenido principal de helados -->
  <div class="verduras-container">
    <div class="verduras-images-stacked">
      <div class="verduras-image">
        <img src="imagenes/Helados/helado imagen 1.jpg" alt="Helados Grido" style="max-width: 100%; height: auto;">
      </div>
      <div class="verduras-image">
        <img src="imagenes/Helados/helado imagen 2.jpg" alt="Variedad de helados Grido">
      </div>
    </div>
    <div class="verduras-selection">
      <h2>Elegí tus helados</h2>
      <table class="product-table">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Agregar al Carrito</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $productos = [
            ['id' => 'palito_bombon', 'nombre' => 'Palito bombón', 'precio' => 1800],
            ['id' => 'palito_limon', 'nombre' => 'Palito limón', 'precio' => 1600],
            ['id' => 'palito_crema', 'nombre' => 'Palito crema', 'precio' => 2500],
            ['id' => 'helado_pote_1l', 'nombre' => 'Helado en pote 1L', 'precio' => 4500],
            ['id' => 'helado_pote_medio', 'nombre' => 'Helado en pote 1/2L', 'precio' => 3000],
            ['id' => 'cono_simple', 'nombre' => 'Cono simple', 'precio' => 1600],
            ['id' => 'cono_doble', 'nombre' => 'Cono doble', 'precio' => 2800],
            ['id' => 'bombon_suizo', 'nombre' => 'Bombón suizo', 'precio' => 2200],
            ['id' => 'alfajor_helado', 'nombre' => 'Alfajor helado', 'precio' => 2500]
          ];
          
          foreach ($productos as $producto): ?>
          <tr>
            <td><?php echo $producto['nombre']; ?></td>
            <td>$<?php echo number_format($producto['precio'], 0, ',', '.'); ?></td>
            <td>
                <input type="number" id="<?php echo $producto['id']; ?>_cant" name="cantidad" 
                       min="1" step="1" value="1" class="quantity-input">
            </td>
            <td>
                <form method="POST" class="add-to-cart-form">
                    <input type="hidden" name="agregar_carrito" value="1">
                    <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                    <input type="hidden" name="nombre" value="<?php echo $producto['nombre']; ?>">
                    <input type="hidden" name="precio" value="<?php echo $producto['precio']; ?>">
                    <input type="hidden" name="cantidad" id="<?php echo $producto['id']; ?>_cant_hidden">
                    <button type="submit" class="btn-add-cart" onclick="actualizarCantidad('<?php echo $producto['id']; ?>')">
                        <i class="fas fa-cart-plus"></i> Agregar
                    </button>
                </form>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="verduras-buttons">
        <a href="carrito.php" class="btn">
          <i class="fas fa-shopping-cart"></i> Ver Carrito Completo
        </a>
      
        
        <a href="mercado.php" class="btn btn-secondary">
          <i class="fas fa-home"></i> Volver al Inicio
        </a>
        <div id="carritoResultado" class="cart-result"></div>
      </div>
    </div>
  </div>

  
  <!-- Footer -->
  <footer>
    <div class="footer-content">
      <div class="footer-section">
        <h3>Horario de atención</h3>
        <p>Lunes a Viernes: 8:00 - 20:00</p>
        <p>Sábados: 9:00 - 18:00</p>
      </div>
      <div class="footer-section">
        <h3>Contacto</h3>
        <p><i class="fas fa-envelope"></i> autoserviciolily@gmail.com</p>
        <p><i class="fas fa-phone"></i> 298-439-5367</p>
      </div>
      <div class="footer-section">
        <h3>Síguenos</h3>
        <div class="social-icons">
          <a href="https://www.facebook.com/share/1YBcBCKxv4/" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
          <a href="https://www.instagram.com/_autoserviciolily_?igsh=bXlvZzZqc3Jscmsy" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2025 Autoservicio Lily - Todos los derechos reservados</p>
      <div class="legal-links">
        <a href="terminos y condiciones.php">Términos y Condiciones</a>
      </div>
    </div>
  </footer>

  

  <!-- Modal de autenticación para Gmail -->
  <div id="authModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="cerrarModal()">&times;</span>
      <h3 class="modal-title">Iniciar sesión en Gmail</h3>
      <p id="authMessage" class="modal-message">Por favor, ingresa tus credenciales de Gmail para enviar el mensaje.</p>
      <div class="form-group">
        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" placeholder="tu@email.com">
      </div>
      <div class="form-group">
        <label for="password">Contraseña:</label>
        <input type="password" id="password" placeholder="Tu contraseña">
      </div>
      <button class="btn" onclick="iniciarSesion()">
        <i class="fas fa-sign-in-alt"></i> Iniciar sesión
      </button>
      <p style="text-align: center; margin-top: 1rem;">
        <a href="contacto.php" style="color: #c62828;">¿No tienes cuenta? Contáctanos</a>
      </p>
    </div>
  </div>

  <script>
    // Función para actualizar el campo hidden de cantidad antes de enviar el formulario
    function actualizarCantidad(productoId) {
        const cantidadInput = document.getElementById(productoId + '_cant');
        const cantidadHidden = document.getElementById(productoId + '_cant_hidden');
        cantidadHidden.value = cantidadInput.value;
    }

    // Mostrar notificación de carrito
    function mostrarNotificacion() {
        const notification = document.getElementById('cartNotification');
        notification.style.display = 'block';
        
        setTimeout(() => {
            notification.style.display = 'none';
        }, 3000);
    }

    // Actualizar contador del carrito
    function actualizarContadorCarrito() {
        fetch('includes/get_cart_count.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('headerCartCount').textContent = data.count;
            });
    }

    // Mostrar notificación si se agregó un producto
    <?php if (isset($_SESSION['mensaje_carrito'])): ?>
    document.addEventListener('DOMContentLoaded', function() {
        mostrarNotificacion();
        actualizarContadorCarrito();
        <?php unset($_SESSION['mensaje_carrito']); ?>
    });
    <?php endif; ?>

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

    // Variable para controlar el estado de autenticación
    let autenticado = false;
    
    function verCarrito() {
      const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
      let mensaje = "🧺 *Carrito de Helados:*\n\n";
      let total = 0;

      checkboxes.forEach(chk => {
        const nombre = chk.value;
        const precio = parseInt(chk.dataset.precio);
        const cantidad = parseFloat(document.getElementById(nombre + "_cant").value);
        const subtotal = precio * cantidad;
        total += subtotal;
        mensaje += `✅ ${nombre} x ${cantidad} = $${subtotal.toLocaleString()}\n`;
      });

      mensaje += `\n💰 Total: $${total.toLocaleString()}`;
      const cartResult = document.getElementById("carritoResultado");
      cartResult.innerHTML = mensaje;
      cartResult.style.display = "block";
    }

    function generarTicket() {
      const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
      if (checkboxes.length === 0) {
        alert("Por favor, seleccioná al menos un helado.");
        return;
      }

      // Guardar los items en la sesión para el ticket
      const cartItems = [];
      let total = 0;

      checkboxes.forEach(chk => {
        const nombre = chk.value;
        const precio = parseInt(chk.dataset.precio);
        const cantidad = parseFloat(document.getElementById(nombre + "_cant").value);
        const subtotal = precio * cantidad;
        total += subtotal;
        
        cartItems.push({
          name: nombre,
          price: precio,
          quantity: cantidad
        });
      });

      // Obtener el nombre del usuario de la sesión PHP
      const usuarioNombre = "<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Cliente'; ?>";

      // Crear formulario para enviar datos
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = 'tickets/generate_ticket.php';
      form.target = '_blank';

      // Agregar datos al formulario
      const itemsInput = document.createElement('input');
      itemsInput.type = 'hidden';
      itemsInput.name = 'items';
      itemsInput.value = JSON.stringify(cartItems);
      form.appendChild(itemsInput);

      const totalInput = document.createElement('input');
      totalInput.type = 'hidden';
      totalInput.name = 'total';
      totalInput.value = total;
      form.appendChild(totalInput);

      const userInput = document.createElement('input');
      userInput.type = 'hidden';
      userInput.name = 'usuario';
      userInput.value = usuarioNombre;
      form.appendChild(userInput);

      // Agregar formulario y enviar
      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);
      
      // Mostrar mensaje de éxito
      const cartResult = document.getElementById("carritoResultado");
      cartResult.innerHTML = "✔ Ticket generado correctamente. Descarga iniciada.";
      cartResult.style.display = "block";
    }

    function enviarPedido() {
      const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
      if (checkboxes.length === 0) {
        alert("Por favor, seleccioná al menos un helado.");
        return;
      }

      let mensaje = "Hola! Quiero pedir estos helados:\n\n";
      let total = 0;

      checkboxes.forEach(chk => {
        const nombre = chk.value;
        const precio = parseInt(chk.dataset.precio);
        const cantidad = parseFloat(document.getElementById(nombre + "_cant").value);
        const subtotal = precio * cantidad;
        total += subtotal;
        mensaje += `✅ ${nombre} x ${cantidad} = $${subtotal.toLocaleString()}\n`;
      });

      mensaje += `\n💰 Total: $${total.toLocaleString()}`;
      const numero = "5492984578331";
      const url = `https://wa.me/${numero}?text=${encodeURIComponent(mensaje)}`;
      window.open(url, "_blank");
    }
    
    // Funciones para el envío por Gmail
    function mostrarModalGmail() {
      const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
      if (checkboxes.length === 0) {
        alert("Por favor, seleccioná al menos un helado.");
        return;
      }
      
      if (autenticado) {
        enviarPorGmail();
      } else {
        document.getElementById('authMessage').textContent = "Por favor, ingresa tus credenciales de Gmail para enviar el mensaje.";
        document.getElementById('authModal').style.display = 'block';
      }
    }
    
    function cerrarModal() {
      document.getElementById('authModal').style.display = 'none';
    }
    
    function iniciarSesion() {
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
      
      if (!email || !password) {
        document.getElementById('authMessage').textContent = "Por favor, completa ambos campos.";
        return;
      }
      
      // Simulación de autenticación (en un caso real, esto se haría con un servidor)
      autenticado = true;
      document.getElementById('authMessage').textContent = "Autenticación exitosa. Redirigiendo...";
      
      setTimeout(() => {
        cerrarModal();
        enviarPorGmail();
      }, 1500);
    }
    
    function enviarPorGmail() {
      const checkboxes = document.querySelectorAll('input[type="checkbox"]:checked');
      let mensaje = "Pedido de helados:\n\n";
      let total = 0;

      checkboxes.forEach(chk => {
        const nombre = chk.value;
        const precio = parseInt(chk.dataset.precio);
        const cantidad = parseFloat(document.getElementById(nombre + "_cant").value);
        const subtotal = precio * cantidad;
        total += subtotal;
        mensaje += `- ${nombre} x ${cantidad} = $${subtotal.toLocaleString()}\n`;
      });

      mensaje += `\nTotal: $${total.toLocaleString()}`;
      
      // Simulación de redirección a Gmail
      const email = document.getElementById('email').value || 'tu@email.com';
      const url = `https://mail.google.com/mail/?view=cm&fs=1&to=autoserviciolily@gmail.com&su=Pedido%20de%20helados&body=${encodeURIComponent(mensaje)}`;
      window.open(url, '_blank');
    }
    
    // Cerrar el modal si se hace clic fuera de él
    window.onclick = function(event) {
      const modal = document.getElementById('authModal');
      if (event.target == modal) {
        cerrarModal();
      }
    }
  </script>
</body>
</html>