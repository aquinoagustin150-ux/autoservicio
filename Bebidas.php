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
        'categoria' => 'bebidas'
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
  <title>AUTOSERVICIO LILY - BEBIDAS</title>
  <link rel="icon" href="imagenes/Mercado/logo del negocio.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="mercado.css">
  <link rel="stylesheet" href="categorias.css">
  <style>
    /* Estilos específicos para la página de bebidas */
    .bebidas-header {
      background-color: #c62828;
      padding: 20px 0;
      margin-bottom: 30px;
      text-align: center;
      color: white;
    }
    
    .bebidas-header img {
      height: 60px;
      margin-right: 15px;
      vertical-align: middle;
    }
    
    .bebidas-container {
      display: flex;
      gap: 30px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    .bebidas-images-stacked {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    
    .bebidas-image img {
      width: 100%;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .bebidas-selection {
      flex: 2;
    }
    
    .product-table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
    }
    
    .product-table th, .product-table td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    
    .product-table th {
      background-color: #f8f9fa;
      font-weight: bold;
    }
    
    .product-table img {
      max-width: 60px;
      max-height: 60px;
      object-fit: contain;
    }
    
    .tamaños {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    
    .tamaños label {
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }
    
    .bebida-nombre {
      font-weight: bold;
      font-size: 1.1em;
    }
    
    .bebidas-buttons {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      margin-top: 30px;
    }
    
    .btn {
      background-color: #c62828;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: background-color 0.3s;
    }
    
    .btn:hover {
      background-color: #a51c1c;
    }
    
    .btn-secondary {
      background-color: #6c757d;
    }
    
    .btn-secondary:hover {
      background-color: #5a6268;
    }
    
    .cart-result {
      margin-top: 20px;
      padding: 15px;
      background-color: #f8f9fa;
      border-radius: 5px;
      border-left: 4px solid #c62828;
      white-space: pre-line;
      display: none;
    }
    
    /* Estilos para el carrito */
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
    
    .bebida-form {
        margin-bottom: 10px;
    }
    
    /* Estilos para el modal de autenticación */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
    }
    
    .modal-content {
      background-color: white;
      margin: 10% auto;
      padding: 20px;
      border-radius: 8px;
      width: 90%;
      max-width: 400px;
      position: relative;
    }
    
    .close {
      position: absolute;
      right: 15px;
      top: 10px;
      font-size: 24px;
      cursor: pointer;
    }
    
    .form-group {
      margin-bottom: 15px;
    }
    
    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    
    .form-group input {
      width: 100%;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
    }
    
    @media (max-width: 768px) {
      .bebidas-container {
        flex-direction: column;
      }
      
      .bebidas-buttons {
        flex-direction: column;
      }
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

  <!-- Encabezado de bebidas -->
  <div class="bebidas-header">
    <img src="imagenes/Bebidas/coca cola hd.webp" alt="Icono de bebidas">
    <h1>BEBIDAS</h1>
    <p>Seleccioná tus productos favoritos</p>
  </div>

  <!-- Contenido principal de bebidas -->
  <div class="bebidas-container">
    <!-- Contenedor para imágenes apiladas -->
    <div class="bebidas-images-stacked">
      <div class="bebidas-image">
        <img src="imagenes/Bebidas/Bebidas 1.jpg" alt="Bebidas">
      </div>
      <div class="bebidas-image">
        <img src="imagenes/Bebidas/jugo 2.jpg" alt="Bebidas">
      </div>
    </div>
    
    <div class="bebidas-selection">
      <h2>Elegí tus bebidas</h2>
      
      <table class="product-table">
        <thead>
          <tr>
            <th>Imagen</th>
            <th>Bebida</th>
            <th>Tamaños disponibles</th>
            <th>Cantidad</th>
            <th>Agregar</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $bebidas = [
            'Coca Cola' => [
                ['tamaño' => '500 ml', 'precio' => 1500, 'id' => 'coca_500'],
                ['tamaño' => '1 L', 'precio' => 2000, 'id' => 'coca_1l'],
                ['tamaño' => '1,5 L', 'precio' => 3800, 'id' => 'coca_15l'],
                ['tamaño' => '2 L', 'precio' => 4500, 'id' => 'coca_2l'],
                ['tamaño' => '3 L', 'precio' => 5200, 'id' => 'coca_3l']
            ],
            'Sprite' => [
                ['tamaño' => '500 ml', 'precio' => 1500, 'id' => 'sprite_500'],
                ['tamaño' => '1 L', 'precio' => 2000, 'id' => 'sprite_1l']
            ],
            'Fanta' => [
                ['tamaño' => '1,5 L', 'precio' => 3800, 'id' => 'fanta_15l']
            ],
            'Schweppes' => [
                ['tamaño' => '500 ml', 'precio' => 1500, 'id' => 'schweppes_500'],
                ['tamaño' => '1 L', 'precio' => 2000, 'id' => 'schweppes_1l'],
                ['tamaño' => '1,5 L', 'precio' => 3800, 'id' => 'schweppes_15l'],
                ['tamaño' => '2 L', 'precio' => 4500, 'id' => 'schweppes_2l'],
                ['tamaño' => '3 L', 'precio' => 5200, 'id' => 'schweppes_3l']
            ],
            'Cepita' => [
                ['tamaño' => '500 ml', 'precio' => 1000, 'id' => 'cepita_500'],
                ['tamaño' => '1 L', 'precio' => 2500, 'id' => 'cepita_1l']
            ],
            'Ades' => [
                ['tamaño' => '500 ml', 'precio' => 1500, 'id' => 'ades_500'],
                ['tamaño' => '1 L', 'precio' => 2000, 'id' => 'ades_1l'],
                ['tamaño' => '1,5 L', 'precio' => 3000, 'id' => 'ades_15l'],
                ['tamaño' => '2 L', 'precio' => 4500, 'id' => 'ades_2l'],
                ['tamaño' => '3 L', 'precio' => 5200, 'id' => 'ades_3l']
            ],
            'Aquarius' => [
                ['tamaño' => '500 ml', 'precio' => 1500, 'id' => 'aquarius_500'],
                ['tamaño' => '1,5 L', 'precio' => 2700, 'id' => 'aquarius_15l']
            ],
            'Monster' => [
                ['tamaño' => '500 ml', 'precio' => 5000, 'id' => 'monster_500']
            ]
          ];
          
          $imagenes = [
            'Coca Cola' => 'cocacolapng.webp',
            'Sprite' => 'sprite imagen.png',
            'Fanta' => 'fanta_3l.webp',
            'Schweppes' => 'Schweppes imagen.png',
            'Cepita' => 'cepita imagen.png',
            'Ades' => 'ades imagen.png',
            'Aquarius' => 'Aquarius imagen.png',
            'Monster' => 'mosters imagen.jpg'
          ];
          
          foreach ($bebidas as $bebida => $tamaños): ?>
          <tr>
            <td><img src="imagenes/Bebidas/<?php echo $imagenes[$bebida]; ?>" alt="<?php echo $bebida; ?>"></td>
            <td class="bebida-nombre"><?php echo $bebida; ?></td>
            <td class="tamaños">
              <?php foreach ($tamaños as $tamaño): ?>
              <div class="bebida-form">
                <form method="POST" class="add-to-cart-form">
                  <input type="hidden" name="agregar_carrito" value="1">
                  <input type="hidden" name="producto_id" value="<?php echo $tamaño['id']; ?>">
                  <input type="hidden" name="nombre" value="<?php echo $bebida . ' ' . $tamaño['tamaño']; ?>">
                  <input type="hidden" name="precio" value="<?php echo $tamaño['precio']; ?>">
                  <input type="hidden" name="cantidad" value="1">
                  <label>
                    <span><?php echo $tamaño['tamaño']; ?> - $<?php echo number_format($tamaño['precio'], 0, ',', '.'); ?></span>
                  </label>
                </form>
              </div>
              <?php endforeach; ?>
            </td>
            <td>
              <?php foreach ($tamaños as $tamaño): ?>
              <div class="bebida-form">
                <input type="number" name="cantidad" min="1" value="1" class="quantity-input" 
                       id="<?php echo $tamaño['id']; ?>_cant">
              </div>
              <?php endforeach; ?>
            </td>
            <td>
              <?php foreach ($tamaños as $tamaño): ?>
              <div class="bebida-form">
                <button type="button" class="btn-add-cart" onclick="agregarBebida('<?php echo $tamaño['id']; ?>')">
                  <i class="fas fa-cart-plus"></i> Agregar
                </button>
              </div>
              <?php endforeach; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      
      <div class="bebidas-buttons">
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

  <script>
    // Función para agregar bebida al carrito
    function agregarBebida(productoId) {
        const cantidadInput = document.getElementById(productoId + '_cant');
        const cantidad = parseInt(cantidadInput.value);
        
        if (cantidad < 1) {
            alert('Por favor, ingresa una cantidad válida');
            return;
        }
        
        // Encontrar el formulario correspondiente
        const forms = document.querySelectorAll('.add-to-cart-form');
        let formToSubmit = null;
        
        forms.forEach(form => {
            if (form.querySelector('input[name="producto_id"]').value === productoId) {
                formToSubmit = form;
            }
        });
        
        if (formToSubmit) {
            // Actualizar la cantidad en el formulario
            const cantidadHidden = formToSubmit.querySelector('input[name="cantidad"]');
            cantidadHidden.value = cantidad;
            
            // Enviar el formulario
            formToSubmit.submit();
        }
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

    function verCarrito() {
      const forms = document.querySelectorAll('.add-to-cart-form');
      let mensaje = "🧺 *Carrito de Bebidas:*\n\n";
      let total = 0;
      let hasItems = false;

      forms.forEach(form => {
        const nombre = form.querySelector('input[name="nombre"]').value;
        const precio = parseFloat(form.querySelector('input[name="precio"]').value);
        const productoId = form.querySelector('input[name="producto_id"]').value;
        const cantidadInput = document.getElementById(productoId + '_cant');
        const cantidad = parseInt(cantidadInput.value);
        
        if (cantidad > 0) {
          hasItems = true;
          const subtotal = precio * cantidad;
          total += subtotal;
          mensaje += `✅ ${nombre} x ${cantidad} = $${subtotal.toLocaleString()}\n`;
        }
      });

      if (!hasItems) {
        mensaje = "No ha seleccionado ninguna bebida.";
      } else {
        mensaje += `\n💰 Total: $${total.toLocaleString()}`;
      }

      const cartResult = document.getElementById("carritoResultado");
      cartResult.innerHTML = mensaje;
      cartResult.style.display = "block";
    }

    function generarTicket() {
      const forms = document.querySelectorAll('.add-to-cart-form');
      
      // Guardar los items en la sesión para el ticket
      const cartItems = [];
      let total = 0;
      let hasItems = false;

      forms.forEach(form => {
        const nombre = form.querySelector('input[name="nombre"]').value;
        const precio = parseFloat(form.querySelector('input[name="precio"]').value);
        const productoId = form.querySelector('input[name="producto_id"]').value;
        const cantidadInput = document.getElementById(productoId + '_cant');
        const cantidad = parseInt(cantidadInput.value);
        
        if (cantidad > 0) {
          hasItems = true;
          const subtotal = precio * cantidad;
          total += subtotal;
          
          cartItems.push({
            name: nombre,
            price: precio,
            quantity: cantidad
          });
        }
      });

      if (!hasItems) {
        alert("Por favor, seleccioná al menos una bebida.");
        return;
      }

      // Obtener el nombre del usuario de la sesión PHP
      const usuarioNombre = "<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Cliente'; ?>";

      // Crear formulario para enviar datos
      const formTicket = document.createElement('form');
      formTicket.method = 'POST';
      formTicket.action = 'tickets/generate_ticket.php';
      formTicket.target = '_blank';

      // Agregar datos al formulario
      const itemsInput = document.createElement('input');
      itemsInput.type = 'hidden';
      itemsInput.name = 'items';
      itemsInput.value = JSON.stringify(cartItems);
      formTicket.appendChild(itemsInput);

      const totalInput = document.createElement('input');
      totalInput.type = 'hidden';
      totalInput.name = 'total';
      totalInput.value = total;
      formTicket.appendChild(totalInput);

      const userInput = document.createElement('input');
      userInput.type = 'hidden';
      userInput.name = 'usuario';
      userInput.value = usuarioNombre;
      formTicket.appendChild(userInput);

      // Agregar formulario y enviar
      document.body.appendChild(formTicket);
      formTicket.submit();
      document.body.removeChild(formTicket);
      
      // Mostrar mensaje de éxito
      const cartResult = document.getElementById("carritoResultado");
      cartResult.innerHTML = "✔ Ticket generado correctamente. Descarga iniciada.";
      cartResult.style.display = "block";
    }

    function enviarPedido() {
      const forms = document.querySelectorAll('.add-to-cart-form');
      let hasItems = false;
      
      let mensaje = "Hola! Quiero pedir estas bebidas:\n\n";
      let total = 0;

      forms.forEach(form => {
        const nombre = form.querySelector('input[name="nombre"]').value;
        const precio = parseFloat(form.querySelector('input[name="precio"]').value);
        const productoId = form.querySelector('input[name="producto_id"]').value;
        const cantidadInput = document.getElementById(productoId + '_cant');
        const cantidad = parseInt(cantidadInput.value);
        
        if (cantidad > 0) {
          hasItems = true;
          const subtotal = precio * cantidad;
          total += subtotal;
          mensaje += `✅ ${nombre} x ${cantidad} = $${subtotal.toLocaleString()}\n`;
        }
      });

      if (!hasItems) {
        alert("Por favor, seleccioná al menos una bebida.");
        return;
      }

      mensaje += `\n💰 Total: $${total.toLocaleString()}`;
      const numero = "5492984578331";
      const url = `https://wa.me/${numero}?text=${encodeURIComponent(mensaje)}`;
      window.open(url, "_blank");
    }
  </script>
</body>
</html>