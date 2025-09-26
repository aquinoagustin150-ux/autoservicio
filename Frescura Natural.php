<?php
session_start();
require_once 'includes/functions.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AUTOSERVICIO LILY - FRUTAS</title>
  <link rel="icon" href="imagenes/Mercado/logo del negocio.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="mercado.css">
  <style>
    .frutas-container {
      max-width: 1200px;
      margin: 2rem auto;
      padding: 0 1rem;
    }
    
    .frutas-header {
      text-align: center;
      margin-bottom: 3rem;
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    .frutas-header h1 {
      color: #4CAF50;
      margin-bottom: 0.5rem;
    }
    
    .beneficios-nutricionales {
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 2rem;
    }
    
    .grid-beneficios {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.5rem;
      margin-top: 1.5rem;
    }
    
    .beneficio-item {
      text-align: center;
      padding: 1.5rem;
      background: #f8f9fa;
      border-radius: 8px;
      transition: transform 0.3s;
    }
    
    .beneficio-item:hover {
      transform: translateY(-5px);
      background: #e8f5e8;
    }
    
    .beneficio-item i {
      font-size: 2.5rem;
      color: #4CAF50;
      margin-bottom: 1rem;
    }
    
    .beneficio-item h4 {
      color: #c62828;
      margin-bottom: 0.5rem;
    }
    
    .porque-comer-frutas {
      background: white;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-bottom: 2rem;
    }
    
    .razones-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.5rem;
      margin-top: 1.5rem;
    }
    
    .razon-item {
      padding: 1.5rem;
      background: #f8f9fa;
      border-radius: 8px;
      border-left: 4px solid #4CAF50;
    }
    
    .razon-item h4 {
      color: #c62828;
      margin-bottom: 0.5rem;
    }
    
    .intro-text {
      text-align: center;
      font-size: 1.1rem;
      margin-bottom: 2rem;
      color: #555;
      line-height: 1.6;
    }
    
    .frutas-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      margin-bottom: 3rem;
    }
    
    .fruta-categoria {
      text-align: center;
      padding: 1.5rem;
      background: white;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    
    .fruta-categoria i {
      font-size: 3rem;
      color: #4CAF50;
      margin-bottom: 1rem;
    }
    
    .fruta-categoria h3 {
      color: #c62828;
      margin-bottom: 1rem;
    }
    
    .fruta-categoria ul {
      list-style: none;
      padding: 0;
      text-align: left;
    }
    
    .fruta-categoria li {
      padding: 0.3rem 0;
      border-bottom: 1px solid #eee;
    }
    
    .fruta-categoria li:last-child {
      border-bottom: none;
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
          <a href="frutas.php" class="active"><i class="fas fa-apple-alt"></i> Frutas</a>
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

  <!-- Encabezado de frutas -->
  <div class="frutas-header">
    <img src="imagenes/Verduras/verduras y frutas.png" alt="Icono de frutas" style="height: 80px; margin-bottom: 1rem;">
    <h1>FRUTAS FRESCAS Y NATURALES</h1>
    <p>Descubre los beneficios de una alimentación saludable</p>
  </div>

  <!-- Contenido principal de frutas -->
  <div class="frutas-container">
    
    <!-- Introducción -->
    <div class="intro-text">
      <p>En <strong>Autoservicio Lily</strong> creemos en el poder de una alimentación natural y saludable. 
      Las frutas son esenciales para mantener una vida equilibrada y llena de energía. 
      Descubre por qué incorporarlas en tu dieta diaria puede transformar tu salud.</p>
    </div>

    <!-- Tipos de frutas disponibles -->
    <div class="frutas-grid">
      <div class="fruta-categoria">
        <i class="fas fa-apple-alt"></i>
        <h3>Frutas de Temporada</h3>
        <ul>
          <li>🍎 Manzanas</li>
          <li>🍊 Naranjas</li>
          <li>🍌 Plátanos</li>
          <li>🍓 Frutillas</li>
          <li>🍇 Uvas</li>
        </ul>
      </div>
      
      <div class="fruta-categoria">
        <i class="fas fa-lemon"></i>
        <h3>Frutas Cítricas</h3>
        <ul>
          <li>🍋 Limones</li>
          <li>🍊 Mandarinas</li>
          <li>🍈 Pomelos</li>
          <li>🥝 Kiwis</li>
          <li>🍍 Piñas</li>
        </ul>
      </div>
      
      <div class="fruta-categoria">
        <i class="fas fa-watermelon"></i>
        <h3>Frutas Tropicales</h3>
        <ul>
          <li>🍉 Sandías</li>
          <li>🍈 Melones</li>
          <li>🥭 Mangos</li>
          <li>🍑 Duraznos</li>
          <li>🥥 Coco</li>
        </ul>
      </div>
    </div>

    <!-- Por qué comer frutas y verduras -->
    <div class="porque-comer-frutas">
      <h3><i class="fas fa-apple-alt"></i> ¿Por qué debes comer frutas y verduras?</h3>
      <div class="razones-grid">
        <div class="razon-item">
          <h4>💪 Fortalecen tu sistema inmunológico</h4>
          <p>Las frutas y verduras son ricas en vitaminas y minerales esenciales que ayudan a tu cuerpo a combatir enfermedades y mantener tus defensas altas.</p>
        </div>
        
        <div class="razon-item">
          <h4>❤️ Mejoran la salud cardiovascular</h4>
          <p>Su alto contenido en fibra y antioxidantes ayuda a reducir el colesterol, controlar la presión arterial y mantener un corazón saludable.</p>
        </div>
        
        <div class="razon-item">
          <h4>⚖️ Ayudan al control de peso</h4>
          <p>Son bajas en calorías y altas en fibra, lo que te ayuda a sentirte satisfecho por más tiempo y mantener un peso equilibrado.</p>
        </div>
        
        <div class="razon-item">
          <h4>🌿 Desintoxican tu organismo</h4>
          <p>Ayudan a eliminar toxinas, mejoran la digestión y mantienen tu sistema digestivo funcionando correctamente.</p>
        </div>
        
        <div class="razon-item">
          <h4>🧠 Mejoran la función cerebral</h4>
          <p>Los antioxidantes protegen tus células cerebrales, mejoran la memoria, concentración y previenen el deterioro cognitivo.</p>
        </div>
        
        <div class="razon-item">
          <h4>✨ Mejoran la apariencia de tu piel</h4>
          <p>Las vitaminas y antioxidantes promueven una piel más joven, hidratada, radiante y libre de impurezas.</p>
        </div>
        
        <div class="razon-item">
          <h4>⚡️ Proporcionan energía natural</h4>
          <p>Los azúcares naturales de las frutas te dan energía sostenida sin los picos de glucosa de los alimentos procesados.</p>
        </div>
        
        <div class="razon-item">
          <h4>🦴 Fortalecen huesos y dientes</h4>
          <p>Muchas frutas y verduras son ricas en calcio, magnesio y otros minerales esenciales para una estructura ósea fuerte.</p>
        </div>
      </div>
    </div>

    <!-- Beneficios nutricionales generales -->
    <div class="beneficios-nutricionales">
      <h3><i class="fas fa-heart"></i> Beneficios de una dieta rica en frutas</h3>
      <div class="grid-beneficios">
        <div class="beneficio-item">
          <i class="fas fa-heartbeat"></i>
          <h4>Prevención de enfermedades</h4>
          <p>Reducen el riesgo de enfermedades crónicas como diabetes, cáncer y problemas cardíacos.</p>
        </div>
        
        <div class="beneficio-item">
          <i class="fas fa-seedling"></i>
          <h4>Fuente de antioxidantes</h4>
          <p>Combaten el estrés oxidativo y el envejecimiento celular prematuro.</p>
        </div>
        
        <div class="beneficio-item">
          <i class="fas fa-hands-helping"></i>
          <h4>Mejora la digestión</h4>
          <p>La fibra natural promueve un sistema digestivo saludable y regular.</p>
        </div>
        
        <div class="beneficio-item">
          <i class="fas fa-smile"></i>
          <h4>Mejora el estado de ánimo</h4>
          <p>Los nutrientes esenciales contribuyen a un mejor equilibrio emocional y mental.</p>
        </div>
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