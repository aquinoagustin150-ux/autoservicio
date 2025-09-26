<?php
session_start();
require_once 'includes/functions.php';

// Simulación de base de datos de productos
$productos = [
    ['id' => 1, 'nombre' => 'Tomate perita', 'precio' => 3000, 'categoria' => 'verduras', 'imagen' => 'Imagenes/Verduras/tomate.jpg'],
    ['id' => 2, 'nombre' => 'Morron verde', 'precio' => 3500, 'categoria' => 'verduras', 'imagen' => 'Imagenes/Verduras/morron.jpg'],
    ['id' => 3, 'nombre' => 'Manzana', 'precio' => 2500, 'categoria' => 'frutas', 'imagen' => 'Imagenes/Frutas/manzana.jpg'],
    ['id' => 4, 'nombre' => 'Banana', 'precio' => 2000, 'categoria' => 'frutas', 'imagen' => 'Imagenes/Frutas/banana.jpg'],
    ['id' => 5, 'nombre' => 'Leche bebible', 'precio' => 1800, 'categoria' => 'lacteos', 'imagen' => 'Imagenes/Lacteos/leche.jpg'],
    ['id' => 6, 'nombre' => 'Queso rallado', 'precio' => 1600, 'categoria' => 'lacteos', 'imagen' => 'Imagenes/Lacteos/queso.jpg'],
    ['id' => 7, 'nombre' => 'Palito bombón', 'precio' => 1800, 'categoria' => 'helados', 'imagen' => 'Imagenes/Helados/palito.jpg'],
    ['id' => 8, 'nombre' => 'Jamón cocido', 'precio' => 4500, 'categoria' => 'fiambres', 'imagen' => 'Imagenes/Fiambres/jamon.jpg'],
    ['id' => 9, 'nombre' => 'Agua mineral', 'precio' => 1200, 'categoria' => 'bebidas', 'imagen' => 'Imagenes/Bebidas/agua.jpg'],
    ['id' => 10, 'nombre' => 'Gaseosa cola', 'precio' => 2200, 'categoria' => 'bebidas', 'imagen' => 'Imagenes/Bebidas/gaseosa.jpg'],
];

$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

// Filtrar productos según la búsqueda
$resultados = [];
if (!empty($searchQuery)) {
    foreach ($productos as $producto) {
        if (stripos($producto['nombre'], $searchQuery) !== false) {
            $resultados[] = $producto;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resultados de Búsqueda - AUTOSERVICIO LILY</title>
  <link rel="icon" href="imagenes/Mercado/logo del negocio.png" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="mercado.css">
  <style>
    .search-results {
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .results-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    
    .result-card {
        background: white;
        border-radius: 10px;
        padding: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        text-align: center;
    }
    
    .result-card img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 10px;
    }
    
    .result-card h3 {
        color: #2c3e50;
        margin-bottom: 10px;
    }
    
    .result-card .price {
        color: #27ae60;
        font-weight: bold;
        font-size: 1.2em;
        margin-bottom: 15px;
    }
    
    .no-results {
        text-align: center;
        padding: 40px;
        background: #f8f9fa;
        border-radius: 10px;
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
        <a href="mercado.php">
          <img src="imagenes/Mercado/logo del negocio.png" alt="Logo Autoservicio Lily" class="logo">
        </a>
        <div class="titles">
          <h1>AUTOSERVICIO LILY</h1>
          <h2>NEGOCIO FAMILIAR</h2>
        </div>
      </div>
      
      <div class="search-bar">
        <form id="searchForm" method="GET" action="buscar.php">
          <input type="text" name="q" placeholder="¿Qué estás buscando?" value="<?php echo htmlspecialchars($searchQuery); ?>">
          <button type="submit"><i class="fas fa-search"></i></button>
        </form>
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

  <!-- Resultados de búsqueda -->
  <main class="main-content">
    <section class="search-results">
      <h2>Resultados de búsqueda</h2>
      
      <?php if (!empty($searchQuery)): ?>
        <p>
          <?php if (count($resultados) > 0): ?>
            Se encontraron <strong><?php echo count($resultados); ?></strong> resultados para "<strong><?php echo htmlspecialchars($searchQuery); ?></strong>"
          <?php else: ?>
            No se encontraron resultados para "<strong><?php echo htmlspecialchars($searchQuery); ?></strong>"
          <?php endif; ?>
        </p>

        <?php if (count($resultados) > 0): ?>
          <div class="results-grid">
            <?php foreach ($resultados as $producto): ?>
              <div class="result-card">
                <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                <div class="price">$<?php echo number_format($producto['precio'], 0, ',', '.'); ?></div>
                <a href="<?php echo $producto['categoria']; ?>.php" class="btn">Ver en categoría</a>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="no-results">
            <i class="fas fa-search fa-3x"></i>
            <p>Intenta con otras palabras clave o explora nuestras categorías:</p>
            <div style="margin-top: 20px;">
              <a href="verduras.php" class="btn">Verduras</a>
              <a href="frutas.php" class="btn">Frutas</a>
              <a href="lacteos.php" class="btn">Lácteos</a>
            </div>
          </div>
        <?php endif; ?>
      
      <?php else: ?>
        <div class="no-results">
          <i class="fas fa-exclamation-circle fa-3x"></i>
          <p>Por favor, ingresa un término de búsqueda.</p>
        </div>
      <?php endif; ?>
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
  </script>
  <script>
// Búsqueda con sugerencias en tiempo real
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const suggestionsContainer = document.getElementById('searchSuggestions');
    
    // Lista de productos para sugerencias (puedes expandir esta lista)
    const productos = [
        'Tomate perita', 'Morron verde', 'Cebolla morada', 'Zapallito', 'Zuchinni',
        'Batata', 'Berenjena', 'Brocoli', 'Coliflor', 'Lechugas', 'Rucula',
        'Achicoria', 'Cilantro', 'Manzana', 'Banana', 'Naranja', 'Pera', 'Durazno',
        'Mandarina', 'Frutilla', 'Kiwi', 'Uva', 'Leche bebible', 'Queso rallado',
        'Manteca chica', 'Manteca grande', 'Queso crema', 'Yogur firme', 'Yogur bebible',
        'Flan', 'Filandia', 'Yogur con cereal', 'Postre con rocklet', 'Arroz con leche',
        'Palito bombón', 'Palito limón', 'Palito crema', 'Helado en pote 1L', 'Helado en pote 1/2L',
        'Cono simple', 'Cono doble', 'Jamón cocido', 'Salame', 'Queso tybo', 'Queso cremoso',
        'Mortadela', 'Panceta', 'Jamón crudo', 'Queso parmesano'
    ];
    
    if (searchInput && suggestionsContainer) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            suggestionsContainer.innerHTML = '';
            
            if (query.length > 1) {
                const filtered = productos.filter(producto => 
                    producto.toLowerCase().includes(query)
                ).slice(0, 5); // Mostrar máximo 5 sugerencias
                
                if (filtered.length > 0) {
                    filtered.forEach(producto => {
                        const div = document.createElement('div');
                        div.className = 'suggestion-item';
                        div.textContent = producto;
                        div.addEventListener('click', () => {
                            searchInput.value = producto;
                            suggestionsContainer.style.display = 'none';
                            document.getElementById('searchForm').submit();
                        });
                        suggestionsContainer.appendChild(div);
                    });
                    suggestionsContainer.style.display = 'block';
                } else {
                    suggestionsContainer.style.display = 'none';
                }
            } else {
                suggestionsContainer.style.display = 'none';
            }
        });
        
        // Ocultar sugerencias al hacer clic fuera
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
                suggestionsContainer.style.display = 'none';
            }
        });
        
        // Ocultar sugerencias al presionar Enter
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                suggestionsContainer.style.display = 'none';
            }
        });
    }
});
</script>
</body>
</html>