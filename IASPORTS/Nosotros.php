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
  <title>IA SPORTS - Nosotros</title>
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <header class="encabezado">
    <div class="menu-icon" onclick="toggleMenu()">☰</div>
    <img src="imagenes/logo.jpg" alt="Logo IA SPORTS" class="logo">
    <h1>IA SPORTS</h1>
    <p>Conoce más sobre nosotros</p>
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
      <h2>¿Quiénes somos?</h2>
          <p>
            IA SPORTS nació como un proyecto innovador para combinar tecnología e inteligencia artificial 
            con el entrenamiento deportivo. Nuestro objetivo es ayudarte a mejorar tu rendimiento físico 
            mediante el análisis inteligente de tus movimientos y rutinas.
          </p>
          <h3>Nuestra misión</h3>
          <p>
            Promover el bienestar físico a través de herramientas tecnológicas accesibles para todos.
          </p>
          <h3>Nuestra visión</h3>
          <p>
            Ser líderes en aplicaciones deportivas inteligentes que impulsen un estilo de vida saludable.
          </p>
    </section>

    <aside class="lateral">
      <img src="imagenes/logo.jpg" alt="Logo IA SPORTS" style="width:180px; border-radius:10px;">
    <p>Tu entrenador inteligente</p>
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

