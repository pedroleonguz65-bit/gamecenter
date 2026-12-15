<?php
$page_title = "Game Center Salitre | El Mejor Salón de Juegos en Bogotá | AV Caracas 65-88";
$page_description = "Game Center Salitre: el salón de juegos más completo de Bogotá en AV Caracas 65-88. Arcade, videojuegos y diversión. Menores de edad necesitan el AVAL de sus padres. WhatsApp 3215263122";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $page_title; ?></title>
  <meta name="description" content="<?php echo $page_description; ?>">
  <meta name="keywords" content="salón de juegos Bogotá, Game Center Salitre, arcade Bogotá, juegos Salitre, videojuegos Bogotá, AV Caracas 65-88, AVAL menores">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://gamecenter.fly.dev/">
  <meta property="og:title" content="<?php echo $page_title; ?>">
  <meta property="og:description" content="<?php echo $page_description; ?>">
  <meta property="og:image" content="hero.jpg">
  <meta property="og:type" content="website">
  <link rel="stylesheet" href="style.css">
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "Game Center Salitre",
    "image": "hero.jpg",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "AV Caracas 65-88",
      "addressLocality": "Bogotá",
      "addressRegion": "Cundinamarca",
      "addressCountry": "CO"
    },
    "telephone": "+573215263122",
    "url": "https://gamecenter.fly.dev",
    "description": "Salón de juegos en el sector Salitre de Bogotá. Menores de edad requieren AVAL de sus padres."
  }
  </script>
</head>
<body>
  <div class="aval-banner">
    ⚠️ IMPORTANTE: Los menores de edad necesitan el <strong>AVAL</strong> de sus padres o acudientes para ingresar a Game Center Salitre.
  </div>

  <header>
    <div class="container nav">
      <div class="logo">
        <img src="logo.jpg" alt="Logo Game Center Salitre">
        Game Center Salitre
      </div>
      <nav>
        <a href="#inicio">Inicio</a>
        <a href="#juegos">Juegos</a>
        <a href="#reglas">Reglas</a>
        <a href="#ubicacion">Ubicación</a>
        <a href="#contacto">Contacto</a>
      </nav>
    </div>
  </header>

  <section id="inicio" class="hero">
    <div class="container">
      <h1>Game Center Salitre</h1>
      <p>El salón de juegos más divertido de Bogotá. Arcade, consolas y entretenimiento para toda la familia en AV Caracas 65-88.</p>
      <p class="aval-highlight">Recuerda: menores de edad requieren <strong>AVAL</strong> de sus padres.</p>
      <a href="https://wa.me/573215263122" class="btn" target="_blank">Escríbenos por WhatsApp</a>
    </div>
  </section>

  <section id="juegos" class="section">
    <div class="container">
      <h2>Nuestros Juegos</h2>
      <div class="grid">
        <div class="card">
          <img src="arcade.jpg" alt="Máquinas arcade en Game Center Salitre">
          <h3>Arcade Clásico</h3>
          <p>Máquinas de arcade, pinball y juegos retro para revivir la nostalgia o descubrirla por primera vez.</p>
        </div>
        <div class="card">
          <img src="hero.jpg" alt="Interior del Game Center Salitre">
          <h3>Videojuegos Modernos</h3>
          <p>Consolas de última generación, juegos multijugador y torneos ocasionales.</p>
        </div>
        <div class="card">
          <img src="friends.jpg" alt="Amigos disfrutando en Game Center Salitre">
          <h3>Diversión en Grupo</h3>
          <p>El lugar perfecto para salir con amigos o celebrar cumpleaños. ¡Menores con AVAL son bienvenidos!</p>
        </div>
      </div>
    </div>
  </section>

  <section id="reglas" class="section rules">
    <div class="container">
      <h2>Reglas Importantes</h2>
      <ul>
        <li>Los <strong>menores de edad necesitan el AVAL</strong> de sus padres o acudientes para ingresar.</li>
        <li>Sin el <strong>AVAL</strong> correspondiente, no se permite el acceso a menores.</li>
        <li>Respetar a los demás jugadores y el espacio.</li>
        <li>Prohibido el consumo de alcohol y sustancias dentro del local.</li>
        <li>El <strong>AVAL</strong> debe presentarse al momento de la entrada.</li>
      </ul>
      <p class="aval-note">En Game Center Salitre priorizamos la seguridad. Por eso exigimos el <strong>AVAL</strong> de los padres para todos los menores de edad.</p>
    </div>
  </section>

  <section id="ubicacion" class="section">
    <div class="container">
      <h2>Ubicación</h2>
      <p><strong>Dirección:</strong> AV Caracas 65-88, Bogotá (sector Salitre)</p>
      <img src="exterior.jpg" alt="Fachada Game Center Salitre AV Caracas 65-88">
      <p>Fácil acceso y en una zona céntrica de Bogotá. Pregunta por horarios y disponibilidad por WhatsApp.</p>
    </div>
  </section>

  <section id="contacto" class="section contact">
    <div class="container">
      <h2>Contacto</h2>
      <p>WhatsApp: <strong>321 526 3122</strong></p>
      <a href="https://wa.me/573215263122" class="btn" target="_blank">Chatear por WhatsApp</a>
      <p>¿Tienes dudas sobre el <strong>AVAL</strong> para menores? Escríbenos y te explicamos.</p>
    </div>
  </section>

  <footer>
    <div class="container">
      <p>&copy; <?php echo date('Y'); ?> Game Center Salitre - Bogotá. Todos los derechos reservados.</p>
      <p>Menores de edad requieren <strong>AVAL</strong> de sus padres.</p>
    </div>
  </footer>
</body>
</html>
