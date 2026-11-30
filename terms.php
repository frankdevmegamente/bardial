<?php $pageTitle = 'Bardial Inmobiliaria | Términos de Servicio'; $activePage = ''; $pageCss = 'legal'; $legalPage = 'terms'; ?>
<?php include 'includes/head.php'; ?>
<?php include 'includes/header.php'; ?>

<main class="flex-grow">
  <div class="container-bardial pt-32 pb-24 md:pb-32">
    <nav class="legal-breadcrumb reveal" aria-label="Ruta de navegación">
      <a href="index.php">Inicio</a>
      <span aria-hidden="true">›</span>
      <span>Información legal</span>
      <span aria-hidden="true">›</span>
      <span aria-current="page">Términos de Servicio</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
      <article class="lg:col-span-8">
        <p class="eyebrow reveal">Información legal</p>
        <h1 class="legal-title reveal mt-6">Términos de Servicio</h1>
        <div class="legal-rule reveal reveal--line"></div>

        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">01</span>
          <div>
            <h2>1. Aceptación de los Términos</h2>
            <p>Al acceder y utilizar el sitio web de Bardial Inmobiliaria, usted acepta cumplir con estos términos de servicio. Si no está de acuerdo con alguna parte de estos términos, no debe utilizar nuestro sitio web.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">02</span>
          <div>
            <h2>2. Servicios Inmobiliarios</h2>
            <p>Bardial Inmobiliaria actúa como agente intermediario en la compra, venta y alquiler de propiedades de lujo. Todos los listados de propiedades se proporcionan con fines informativos y pueden estar sujetos a cambios sin previo aviso.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">03</span>
          <div>
            <h2>3. Propiedad Intelectual</h2>
            <p>Todo el contenido presente en este sitio web, incluyendo textos, imágenes, logotipos y material gráfico, es propiedad exclusiva de Bardial Inmobiliaria o se utiliza con licencia. Queda prohibida la reproducción total o parcial sin autorización expresa.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">04</span>
          <div>
            <h2>4. Limitación de Responsabilidad</h2>
            <p>Bardial Inmobiliaria no será responsable por daños directos, indirectos, incidentales o consecuentes derivados del uso o la imposibilidad de usar este sitio web. La información proporcionada no constituye asesoramiento legal o financiero.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">05</span>
          <div>
            <h2>5. Enlaces a Terceros</h2>
            <p>Nuestro sitio web puede contener enlaces a sitios web de terceros. No tenemos control sobre el contenido ni las prácticas de privacidad de dichos sitios y no asumimos responsabilidad alguna por ellos.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">06</span>
          <div>
            <h2>6. Modificaciones</h2>
            <p>Nos reservamos el derecho de modificar estos términos en cualquier momento. Los cambios entrarán en vigor inmediatamente después de su publicación en el sitio web. Le recomendamos revisar esta página periódicamente.</p>
          </div>
        </section>
        <section class="legal-section reveal">
          <span class="legal-num" aria-hidden="true">07</span>
          <div>
            <h2>7. Contacto</h2>
            <p>Para cualquier consulta sobre estos términos, puede contactarnos en <strong><?php echo BARDIAL_EMAIL; ?></strong> o mediante el teléfono <strong><?php echo BARDIAL_PHONE; ?></strong>.</p>
          </div>
        </section>
      </article>

      <aside class="lg:col-span-4">
        <div class="legal-aside reveal">
          <h2 class="legal-aside-title">Documentos legales</h2>
          <nav class="legal-nav" aria-label="Documentos legales">
            <a href="terms.php" class="legal-nav-link active" aria-current="page">Términos de Servicio</a>
            <a href="privacy.php" class="legal-nav-link">Política de Privacidad</a>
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
