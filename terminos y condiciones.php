<?php
session_start();
require_once 'includes/functions.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Términos y Condiciones - AUTOSERVICIO LILY</title>
  <link rel="icon" href="imagenes/Mercado/logo del negocio.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="mercado.css">
  <style>
    .terms-container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 1rem;
    }
    
    .terms-header {
      text-align: center;
      margin-bottom: 3rem;
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    .terms-header h1 {
      color: #4CAF50;
      margin-bottom: 0.5rem;
    }
    
    .last-update {
      color: #666;
      font-style: italic;
    }
    
    .terms-content {
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    .term-section {
      display: flex;
      margin-bottom: 2rem;
      padding-bottom: 2rem;
      border-bottom: 1px solid #eee;
    }
    
    .term-section:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }
    
    .term-number {
      font-size: 2.5rem;
      font-weight: bold;
      color: #4CAF50;
      margin-right: 1.5rem;
      min-width: 50px;
    }
    
    .term-content h2 {
      color: #c62828;
      margin-top: 0;
      margin-bottom: 1rem;
    }
    
    .term-list {
      list-style: none;
      padding: 0;
    }
    
    .term-list li {
      margin-bottom: 0.5rem;
      padding: 0.5rem;
      background: #f9f9f9;
      border-radius: 4px;
    }
    
    .term-list li i {
      margin-right: 0.5rem;
      width: 20px;
      color: #4CAF50;
    }
    
    .policy-box {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-top: 1rem;
    }
    
    .policy-item {
      padding: 1rem;
      border-radius: 8px;
      background: #f8f9fa;
      border-left: 4px solid #4CAF50;
    }
    
    .policy-item.warning {
      border-left-color: #ff9800;
      background: #fff3e0;
    }
    
    .policy-item h3 {
      margin-top: 0;
      color: #333;
    }
    
    .policy-item i {
      margin-right: 0.5rem;
      color: #4CAF50;
    }
    
    .policy-item.warning i {
      color: #ff9800;
    }
    
    .contact-section .contact-info {
      display: grid;
      grid-template-columns: 1fr;
      gap: 1rem;
    }
    
    .contact-item {
      display: flex;
      align-items: center;
      padding: 1rem;
      background: #f8f9fa;
      border-radius: 8px;
    }
    
    .contact-item i {
      margin-right: 1rem;
      color: #4CAF50;
      font-size: 1.2rem;
      min-width: 30px;
    }
    
    @media (max-width: 768px) {
      .term-section {
        flex-direction: column;
      }
      
      .term-number {
        margin-right: 0;
        margin-bottom: 1rem;
        text-align: center;
      }
      
      .policy-box {
        grid-template-columns: 1fr;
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
      
      <?php if (isLoggedIn()): ?>
        <a href="auth/mi_cuenta.php"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['user_name']); ?></a>
        <a href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
      <?php else: ?>
        <a href="auth/login.php"><i class="fas fa-user"></i> Iniciar sesión</a>
        <a href="auth/register.php"><i class="fas fa-user-plus"></i> Registrarse</a>
      <?php endif; ?>
      
    </div>
  </div>

  <!-- Encabezado principal -->
  <header>
    <div class="header-content">
      <div class="logo-container">
        <img src="imagenes/Mercado/logo del negocio.png" alt="Logo Autoservicio Lily" class="logo">
        <div class="titles">
          <h1>AUTOSERVICIO LILY</h1>
          <h2>TÉRMINOS Y CONDICIONES</h2>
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
      <a href="terminos y condiciones.php" class="nav-link active">Términos y Condiciones</a>
    </div>
  </nav>

  <!-- Contenido principal de Términos y Condiciones -->
  <main class="terms-container">
    <section class="terms-header">
      <h1><i class="fas fa-file-contract"></i> Términos y Condiciones de Autoservicio Lily</h1>
      <p class="last-update">Última actualización: 04/08/2025</p>
    </section>

    <article class="terms-content">
      <section class="term-section">
        <div class="term-number">1</div>
        <div class="term-content">
          <h2>ACEPTACIÓN DE TÉRMINOS</h2>
          <p>Bienvenidos a <strong>Autoservicio Lily</strong>, que le ofrece servicios presenciales, en línea o mediante delivery. Al ingresar usted acepta estos términos y condiciones, ya que al acceder y utilizar nuestros servicios de <strong>Autoservicio Lily</strong>, así como nuestra <strong>Política de Privacidad</strong>. Si desea realizar otras ideas que sean constructivas son bienvenidas. Si no está de acuerdo, absténgase de usar nuestros servicios.</p>
        </div>
      </section>
      
      <section class="term-section">
        <div class="term-number">2</div>
        <div class="term-content">
          <h2>SERVICIOS OFRECIDOS</h2>
          <ul class="term-list">
            <li><i class="fas fa-store"></i> <strong>Venta de productos:</strong> Helados, fiambrería, verdulería, bebidas y más.</li>
            <li><i class="fas fa-tag"></i> <strong>Promociones:</strong> Descuentos válidos solo en fechas indicadas y hasta agotar existencias.</li>
            <li><i class="fas fa-truck"></i> <strong>Delivery:</strong> Disponible en zonas señaladas, con costo adicional según ubicación.</li>
          </ul>
        </div>
      </section>
      
      <section class="term-section">
        <div class="term-number">3</div>
        <div class="term-content">
          <h2>COMPRAS Y PAGOS</h2>
          <ul class="term-list">
            <li><i class="fas fa-tags"></i> <strong>Precios:</strong> Mostrados en pesos argentinos ($), incluyen IVA. Podrían variar sin previo aviso.</li>
            <li><i class="fas fa-credit-card"></i> <strong>Métodos de pago:</strong> Efectivo, tarjetas (débito/crédito), Mercado Pago y transferencias.</li>
            <li><i class="fas fa-receipt"></i> <strong>Facturación:</strong> Solicítala al momento de la compra. No se emiten facturas después de 48 horas.</li>
          </ul>
        </div>
      </section>
      
      <section class="term-section">
        <div class="term-number">4</div>
        <div class="term-content">
          <h2>POLÍTICA DE CAMBIOS Y DEVOLUCIONES</h2>
          <div class="policy-box">
            <div class="policy-item">
              <h3><i class="fas fa-box-open"></i> Productos no perecederos</h3>
              <p>Cambios dentro de las 72 horas con ticket de compra y empaque original.</p>
            </div>
            <div class="policy-item warning">
              <h3><i class="fas fa-exclamation-triangle"></i> Productos perecederos</h3>
              <p>No aceptamos devoluciones salvo defectos comprobables (ej.: alimentos vencidos).</p>
            </div>
          </div>
        </div>
      </section>
      
      <section class="term-section">
        <div class="term-number">5</div>
        <div class="term-content">
          <h2>PRIVACIDAD Y DATOS PERSONALES</h2>
          <p><i class="fas fa-shield-alt"></i> Protegemos sus datos según la <strong>Ley de Protección de Datos Personales (Argentina)</strong>.</p>
          <p><i class="fas fa-user-lock"></i> Usamos su información solo para procesar compras, enviar promociones (si autoriza) y mejorar nuestro servicio.</p>
        </div>
      </section>
      
      <section class="term-section">
        <div class="term-number">6</div>
        <div class="term-content">
          <h2>RESPONSABILIDADES DEL CLIENTE</h2>
          <ul class="term-list">
            <li><i class="fas fa-check-circle"></i> Verificar fechas de vencimiento y estado de productos antes de comprar.</li>
            <li><i class="fas fa-camera"></i> No difamar o usar imágenes/fotos del establecimiento con fines comerciales sin autorización.</li>
          </ul>
        </div>
      </section>
      
      <section class="term-section">
        <div class="term-number">7</div>
        <div class="term-content">
          <h2>LIMITACIÓN DE RESPONSABILIDAD</h2>
          <p><i class="fas fa-info-circle"></i> No nos hacemos responsables por:</p>
          <ul class="term-list">
            <li><i class="fas fa-times-circle"></i> Daños por mal uso de productos.</li>
            <li><i class="fas fa-wifi"></i> Interrupciones del servicio web por fallas técnicas.</li>
            <li><i class="fas fa-clock"></i> Retrasos en delivery por factores externos (tráfico, clima, etc.).</li>
          </ul>
        </div>
      </section>
      
      <section class="term-section">
        <div class="term-number">8</div>
        <div class="term-content">
          <h2>CAMBIOS EN LOS TÉRMINOS</h2>
          <p><i class="fas fa-sync-alt"></i> Nos reservamos el derecho de modificar estos términos. Las actualizaciones se publicarán en nuestro <strong>sitio web o local físico</strong>.</p>
        </div>
      </section>

      <section class="term-section contact-section">
        <div class="term-number">9</div>
        <div class="term-content">
          <h2>CONTACTO</h2>
          <div class="contact-info">
            <div class="contact-item">
              <i class="fas fa-envelope"></i>
              <p><strong>Email:</strong> autoserviciolily@gmail.com</p>
            </div>
            <div class="contact-item">
              <i class="fas fa-phone"></i>
              <p><strong>Teléfono:</strong> (011) 1234-5678</p>
            </div>
            <div class="contact-item">
              <i class="fas fa-map-marker-alt"></i>
              <p><strong>Dirección:</strong> Misiones 903, General Roca, Argentina</p>
            </div>
          </div>
        </div>
      </section>
    </article>
  </main>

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
  </script>
</body>
</html>