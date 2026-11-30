<?php $pageTitle = 'Bardial Inmobiliaria | Política de Privacidad'; $activePage = ''; $pageCss = 'legal'; $legalPage = 'privacy'; ?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="flex-grow">
  <div class="container-bardial pt-32 pb-24 md:pb-32">
    <nav class="legal-breadcrumb reveal" aria-label="Ruta de navegación">
      <a href="index.php">Inicio</a>
      <span aria-hidden="true">›</span>
      <span>Información legal</span>
      <span aria-hidden="true">›</span>
      <span aria-current="page">Política de Privacidad</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
      <article class="lg:col-span-8">
        <p class="eyebrow reveal">Información legal</p>
        <h1 class="legal-title reveal mt-6">Política de Privacidad</h1>
        <div class="legal-rule reveal reveal--line"></div>

        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">01</span>
          <div>
            <h2>1. Información que Recopilamos</h2>
            <p>Recopilamos información personal que usted nos proporciona voluntariamente, como nombre, dirección de correo electrónico, número de teléfono y cualquier otra información que nos envíe a través de formularios de contacto o consultas de propiedades.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">02</span>
          <div>
            <h2>2. Uso de su Información</h2>
            <p>Utilizamos su información personal para responder a sus consultas, proporcionarle información sobre propiedades que puedan ser de su interés, mejorar nuestros servicios y cumplir con obligaciones legales.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">03</span>
          <div>
            <h2>3. Protección de Datos</h2>
            <p>Implementamos medidas de seguridad técnicas y organizativas para proteger su información personal contra el acceso no autorizado, la alteración, divulgación o destrucción.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">04</span>
          <div>
            <h2>4. Compartición de Datos</h2>
            <p>No vendemos ni compartimos su información personal con terceros, excepto cuando sea necesario para proporcionar nuestros servicios (por ejemplo, compartir información con propietarios de propiedades) o cuando la ley lo requiera.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">05</span>
          <div>
            <h2>5. Sus Derechos</h2>
            <p>Usted tiene derecho a acceder, rectificar, eliminar y oponerse al procesamiento de sus datos personales. Para ejercer estos derechos, contáctenos en <?php echo BARDIAL_EMAIL; ?>.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">06</span>
          <div>
            <h2>6. Cookies</h2>
            <p>Utilizamos cookies para mejorar su experiencia en nuestro sitio web. Consulte nuestra <a class="legal-inline-link" href="cookies.php">Política de Cookies</a> para obtener más información sobre cómo utilizamos las cookies.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">07</span>
          <div>
            <h2>7. Contacto</h2>
            <p>Para cualquier consulta sobre nuestra política de privacidad, puede contactarnos en <strong><?php echo BARDIAL_EMAIL; ?></strong> o llamando al <strong><?php echo BARDIAL_PHONE; ?></strong>.</p>
          </div>
        </section>
      </article>

      <aside class="lg:col-span-4">
        <div class="legal-aside reveal">
          <h2 class="legal-aside-title">Documentos legales</h2>
          <nav class="legal-nav" aria-label="Documentos legales">
            <a href="terms.php" class="legal-nav-link">Términos de Servicio</a>
            <a href="privacy.php" class="legal-nav-link active" aria-current="page">Política de Privacidad</a>
            <a href="cookies.php" class="legal-nav-link">Política de Cookies</a>
          </nav>
          <div class="legal-aside-contact">
            <p>¿Necesita más información?</p>
            <a href="contacto.php">Contactar con Bardial <span aria-hidden="true">↗</span></a>
          </div>
        </div>
      </aside>
    </div>
  </div>
</main>

<?php include 'includes/footer.php'; ?>
