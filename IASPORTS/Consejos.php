<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IA SPORTS - Consejos</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <header class="encabezado">
    <div class="menu-icon" onclick="toggleMenu()">☰</div>
    <img src="imagenes/logo.jpg" alt="Logo IA SPORTS" class="logo">
    <h1>IA SPORTS</h1>
    <p>Consejos para mejorar tu rendimiento/p>
  </header>

  <nav class="menu-lateral" id="menuLateral">
    <a href="IaSports.php">🏠 Inicio</a>
    <a href="Entrenamientos.php">🏃🏼 Entrenamientos</a>
    <a href="Estiramientos.php">🤸🏼 Estiramientos</a>
    <a href="Nosotros.php">👥 Nosotros</a>
    <a href="Consejos.php">💡 Consejos</a>
    <a href="Nutricion.php">🍎 Nutrición</a>
    <a href="Contactos.php">📱 Contactos</a>
    <hr>
    <a href="#">⚙️ Configuración</a>
    <a href="#">❓ Ayuda</a>
    <a href="../view/logout.php">🚪 Cerrar sesión</a>
  </nav>

  <main class="contenido">
    <section class="principal">
      <h2>Tips esenciales</h2>
        <ul>
          <li>Hidrátate constantemente.</li>
          <li>Descansa lo suficiente entre sesiones.</li>
          <li>Aliméntate con proteínas y frutas frescas.</li>
          <li>Realiza estiramientos antes y después del ejercicio.</li>
          <li>Mantén una postura correcta al entrenar.</li>
        </ul>
    </section>

    <aside class="lateral">
        <img src="imagenes/consejo.jpeg" alt="consejo">
    </aside>
  </main>


  <footer class="pie">
    <p>© 2025 IA SPORTS | Innovación y rendimiento</p>
  </footer>

  
  <script>
    function toggleMenu() {
      const menu = document.getElementById('menuLateral');
      menu.classList.toggle('visible');
    }
  </script>
</body>
</html>
