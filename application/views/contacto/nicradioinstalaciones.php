<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- ===== Encabezado de página ===== -->
<section class="nic-pagehead">
  <div class="container">
    <ul class="nic-crumbs">
      <li><a href="/nicradioinstalaciones/inicio.html">Inicio</a></li>
      <li>Contacto</li>
    </ul>
    <h1>Contáctenos</h1>
    <p>Cuéntenos qué necesita: torre, enlace de microondas, cobertura o internet. Le respondemos con un presupuesto.</p>
  </div>
</section>

<section class="nic-section nic-contact">
  <div class="container">
    <div class="row">

      <!-- Formulario (compatible con /contactform/contactform.js) -->
      <div class="span7">
        <div class="nic-form-card">
          <h2>Solicite un presupuesto</h2>
          <p class="nic-muted">Complete el formulario y nos pondremos en contacto con usted.</p>

          <form action="" method="post" role="form" class="contactForm nic-form">
            <div id="sendmessage">Su mensaje ha sido enviado. ¡Gracias!</div>
            <div id="errormessage"></div>

            <div class="nic-form-grid">
              <div class="form-group">
                <label for="name">Nombre</label>
                <input type="text" name="name" id="name" placeholder="Su nombre" data-rule="minlen:4" data-msg="Escriba al menos 4 caracteres" />
                <div class="validation"></div>
              </div>
              <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" name="email" id="email" placeholder="correo@empresa.com" data-rule="email" data-msg="Escriba un correo electrónico válido" />
                <div class="validation"></div>
              </div>
            </div>
            <div class="form-group">
              <label for="subject">Asunto</label>
              <input type="text" name="subject" id="subject" placeholder="Ej. Enlace de microondas entre dos sucursales" data-rule="minlen:4" data-msg="Escriba al menos 4 caracteres en el asunto" />
              <div class="validation"></div>
            </div>
            <div class="form-group">
              <label for="message">Mensaje</label>
              <textarea name="message" id="message" rows="7" data-rule="required" data-msg="Por favor escriba un mensaje para nosotros" placeholder="Ubicación, distancia entre sitios, altura de torre, fecha estimada…"></textarea>
              <div class="validation"></div>
            </div>
            <button class="nic-btn nic-btn-red nic-btn-lg" type="submit">Enviar mensaje <?php echo nic_icon('send'); ?></button>
          </form>
        </div>
      </div>

      <!-- Datos de contacto -->
      <div class="span5">
        <div class="nic-info">
          <a class="nic-info-item" href="tel:+529994816523">
            <span class="nic-info-ico"><?php echo nic_icon('phone'); ?></span>
            <span><small>Teléfonos</small>(999) 1 99 75 46<br />(999) 949 48 12</span>
          </a>
          <a class="nic-info-item" href="mailto:ezequiel.castro@nicradioinstalaciones.com">
            <span class="nic-info-ico"><?php echo nic_icon('mail'); ?></span>
            <span><small>Correo electrónico</small>ezequiel.castro@nicradioinstalaciones.com</span>
          </a>
          <div class="nic-info-item">
            <span class="nic-info-ico"><?php echo nic_icon('pin'); ?></span>
            <span><small>Oficina principal</small>Calle 135 No. 568 por 68 y 70<br />Col. San Antonio Xluch<br />Mérida, Yucatán, México</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Mapa -->
<div class="nic-map">
  <iframe src="https://www.google.com/maps/embed?pb=!1m26!1m12!1m3!1d931.6773526457796!2d-89.63578097083415!3d20.924007649128463!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m11!3e6!4m5!1s0x8f567217985c8c43%3A0xf884049cbeeb8932!2sCalle+135+589%2C+San+Antonio+Xluch+I%2C+97290+M%C3%A9rida%2C+Yuc.!3m2!1d20.9240915!2d-89.6356158!4m3!3m2!1d20.9240614!2d-89.6350794!5e0!3m2!1ses-419!2smx!4v1548726058592" width="100%" height="380" frameborder="0" style="border:0" allowfullscreen loading="lazy" title="Ubicación de NIC Radioinstalaciones"></iframe>
</div>
