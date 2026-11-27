<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

  <!-- Pie de página -->
  <footer class="nic-footer">
    <div class="container">
      <div class="row">
        <div class="span4">
          <p class="nic-footer-brand">NIC <span>Radioinstalaciones</span></p>
          <p>Somos proveedores de torres inalámbricas y de transmisión. Infraestructura de redes de transmisión de señal y comunicaciones inalámbricas.</p>
          <p class="nic-footer-lema">Torres &nbsp;|&nbsp; Microondas &nbsp;|&nbsp; Enlaces</p>
        </div>
        <div class="span4">
          <h4>Servicios</h4>
          <ul class="nic-footer-links">
            <li><a href="/nicradioinstalaciones/inicio.html#servicios">Enlaces de microondas</a></li>
            <li><a href="/nicradioinstalaciones/inicio.html#servicios">Construcción de torres</a></li>
            <li><a href="/nicradioinstalaciones/inicio.html#servicios">Soluciones de cobertura</a></li>
            <li><a href="/nicradioinstalaciones/inicio.html#servicios">Internet empresarial</a></li>
            <li><a href="/nicradioinstalaciones/inicio.html#proyectos">Proyectos</a></li>
          </ul>
        </div>
        <div class="span4">
          <h4>Contáctenos</h4>
          <ul class="nic-footer-contact">
            <li><?php echo nic_icon('pin'); ?><span>Calle 135 No. 568 por 68 y 70, Col. San Antonio Xluch, Mérida, Yucatán, México.</span></li>
            <li><?php echo nic_icon('phone'); ?><span><a href="tel:+529991997546">(999) 1 99 75 46</a> · <a href="tel:+529999494812">(999) 949 48 12</a></span></li>
            <li><?php echo nic_icon('mail'); ?><span><a href="mailto:ezequiel.castro@nicradioinstalaciones.com">ezequiel.castro@nicradioinstalaciones.com</a></span></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="nic-subfooter">
      <div class="container">
        <span>&copy; <?php echo date('Y'); ?> nicradioinstalaciones.com — Todos los derechos reservados.</span>
      </div>
    </div>
  </footer>

  <!-- Botón de llamada (móvil) y volver arriba -->
  <a class="nic-callfab" href="tel:+529994816523" aria-label="Llamar a NIC Radioinstalaciones"><?php echo nic_icon('phone'); ?> Llamar</a>
  <a href="#" class="nic-totop" id="nic-totop" aria-label="Volver arriba"><?php echo nic_icon('up'); ?></a>

  <!-- Librerías del sitio -->
  <script src="/js/jquery.js"></script>
  <script src="/js/jquery.easing.1.3.js"></script>
  <script src="/js/bootstrap.js"></script>
  <script src="/js/jquery.fancybox.pack.js"></script>
  <script src="/js/jquery.fancybox-media.js"></script>
  <script src="/js/jquery.flexslider.js"></script>
  <script src="/contactform/contactform.js"></script>

  <!-- Comportamiento del tema NIC -->
  <script src="/js/nic-theme.js"></script>
</body>
</html>
