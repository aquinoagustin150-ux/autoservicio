<?php
session_start();
require_once 'includes/functions.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AUTOSERVICIO LILY - CONTACTO</title>
  <link rel="icon" href="imagenes/Mercado/logo del negocio.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="mercado.css">
  <link rel="stylesheet" href="contacto.css">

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
      <a href="terminos y condiciones.php" class="nav-link">Términos y Condiciones</a>
    </div>
  </nav>

  <!-- Contenido principal de contacto -->
  <div class="contacto-container">
    <h1 style="text-align: center; color: #4CAF50; margin-bottom: 2rem;">Contáctanos</h1>
    
    <div class="contacto-info-grid">
      <!-- Información de contacto -->
      <div class="info-card">
        <h3><i class="fas fa-info-circle"></i> Información de Contacto</h3>
        <p><strong><i class="fas fa-map-marker-alt"></i> Dirección:</strong><br> Misiones 903, General Roca, Argentina</p>
        <p><strong><i class="fas fa-phone"></i> Teléfono:</strong><br> +54 11 1234-5678</p>
        <p><strong><i class="fab fa-whatsapp"></i> WhatsApp:</strong><br> +54 9 11 1234-5678</p>
        <p><strong><i class="fas fa-envelope"></i> Email:</strong><br> autoserviciolily@gmail.com</p>
      </div>
      
      <!-- Horario de atención -->
      <div class="info-card">
        <h3><i class="fas fa-clock"></i> Horario de atención</h3>
        <p><strong>Lunes a Viernes:</strong><br> 9:00-14:30 y 18:30-22:30</p>
        <p><strong>Sábado y Domingo:</strong><br> 9:00-14:30 y 19:00-22:30</p>
      </div>
      
      <!-- Redes sociales -->
      <div class="info-card">
        <h3><i class="fas fa-share-alt"></i> Redes Sociales</h3>
        <div class="redes-sociales">
          <a href="https://www.facebook.com/share/1YBcBCKxv4/" class="red-social" target="_blank">
            <i class="fab fa-facebook" style="color: #3b5998; margin-right: 0.5rem;"></i> Facebook
          </a>
          <a href="https://www.instagram.com/_autoserviciolily_?igsh=bXlvZzZqc3Jscmsy" class="red-social" target="_blank">
            <i class="fab fa-instagram" style="color: #e4405f; margin-right: 0.5rem;"></i> Instagram
          </a>
        </div>
        
        
      </div>
    </div>
    
    <!-- Mapa -->
    <div class="mapa">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3063.8552642903385!2d-67.5868992!3d-39.0341713!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x960a1d3adf1cae75%3A0xd4c4045aa70e9b39!2sMisiones%20903%2C%20R8332%20Gral.%20Roca%2C%20R%C3%ADo%20Negro!5e0!3m2!1ses-419!2sar!4v1716830300000!5m2!1ses-419!2sar" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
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