<?php
session_start();
require_once 'includes/functions.php';

// Verificar si hay un mensaje de éxito después del registro
$registration_success = isset($_GET['registration']) && $_GET['registration'] === 'success';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AUTOSERVICIO LILY - NEGOCIO FAMILIAR</title>
  <link rel="icon" href="imagenes/Mercado/logo del negocio.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="mercado.css">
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
      <a href="terminos y condiciones.php" class="nav-link">Terminos y condiciones</a>
    </div>
  </nav>

  <!-- Mensaje de bienvenida después del registro (solo una instancia) -->
  <?php if ($registration_success): ?>
    <div class="welcome-message" style="background-color: #4CAF50; color: white; padding: 15px; text-align: center;">
      <h3>¡Registro exitoso! Bienvenido a Autoservicio Lily</h3>
      <p>Ahora puedes disfrutar de todos nuestros servicios.</p>
    </div>
  <?php endif; ?>

  <!-- Carrusel de imágenes -->
  <div class="carousel">
    <div class="carousel-track">
      <div class="carousel-slide active">
        <img src="Imagenes/carousel/principal.jpg" alt="Productos frescos">
        <div class="slide-caption">
          <h3>Productos Frescos</h3>
          <p>La mejor calidad para tu hogar</p>
        </div>
      </div>
      <div class="carousel-slide">
        <img src="Imagenes/carousel/imagen 2.jpg" alt="Ofertas especiales">
        <div class="slide-caption">
          <h3>Ofertas Especiales</h3>
          <p>Descuentos todos los días</p>
        </div>
      </div>
      <div class="carousel-slide">
        <img src="Imagenes/carousel/imagen 3.jpg" alt="Delivery">
        <div class="slide-caption">
          <h3>Servicio a Domicilio</h3>
          <p>Llevamos tus compras a casa</p>
        </div>
      </div>
    </div>
    <button class="carousel-control prev">&#10094;</button>
    <button class="carousel-control next">&#10095;</button>
    <div class="carousel-indicators">
      <span class="indicator active"></span>
      <span class="indicator"></span>
      <span class="indicator"></span>
    </div>
  </div>

  <!-- Contenido principal -->
  <main class="main-content">
    <section class="welcome-section">
      <h2>Bienvenidos a Autoservicio Lily</h2>
      <p>Tu negocio de confianza con los mejores productos frescos y de calidad</p>
      <a href="contacto.php" class="cta-button">Contáctanos</a>
    </section>

    <!-- Frase motivadora simple -->
    <section class="motivational-simple">
      <div class="motivational-content">
        <h2 class="motivational-title">¡Tu satisfacción es nuestra prioridad!</h2>
        <p class="motivational-text">
          En Autoservicio Lily, cada producto que ofrecemos está seleccionado con cuidado y dedicación. 
          Trabajamos día a día para brindarte la mejor calidad al mejor precio.
        </p>
      </div>
    </section>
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

    // Carrusel de imágenes
    document.addEventListener('DOMContentLoaded', function() {
      const track = document.querySelector('.carousel-track');
      const slides = Array.from(document.querySelectorAll('.carousel-slide'));
      const indicators = Array.from(document.querySelectorAll('.indicator'));
      const prevBtn = document.querySelector('.carousel-control.prev');
      const nextBtn = document.querySelector('.carousel-control.next');
      let currentIndex = 0;
      let slideInterval;

      // Función para mover el carrusel
      function moveToSlide(index) {
        track.style.transform = `translateX(-${index * 100}%)`;
        currentIndex = index;
        
        // Actualiza los indicadores
        indicators.forEach((indicator, i) => {
          indicator.classList.toggle('active', i === currentIndex);
        });
      }

      // Función para avanzar al siguiente slide
      function nextSlide() {
        const newIndex = (currentIndex + 1) % slides.length;
        moveToSlide(newIndex);
      }

      // Función para retroceder al slide anterior
      function prevSlide() {
        const newIndex = (currentIndex - 1 + slides.length) % slides.length;
        moveToSlide(newIndex);
      }

      // Inicia el auto-avance
      function startAutoSlide() {
        slideInterval = setInterval(nextSlide, 5000);
      }

      // Event listeners para los controles
      nextBtn.addEventListener('click', () => {
        clearInterval(slideInterval);
        nextSlide();
        startAutoSlide();
      });

      prevBtn.addEventListener('click', () => {
        clearInterval(slideInterval);
        prevSlide();
        startAutoSlide();
      });

      // Event listeners para los indicadores
      indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
          clearInterval(slideInterval);
          moveToSlide(index);
          startAutoSlide();
        });
      });

      // Pausar cuando el mouse está sobre el carrusel
      const carousel = document.querySelector('.carousel');
      carousel.addEventListener('mouseenter', () => {
        clearInterval(slideInterval);
      });

      carousel.addEventListener('mouseleave', startAutoSlide);

      // Iniciar the carrusel
      startAutoSlide();
    });
  </script>
</body>
</html>