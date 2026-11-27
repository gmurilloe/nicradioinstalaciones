<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$slides = array(
	array(
		'img'    => '/img/slides/slitslider/nic-radio-instalaciones-2.jpg',
		'kicker' => 'Infraestructura de telecomunicaciones',
		'titulo' => 'NIC <span>Radioinstalaciones</span>',
		'texto'  => 'Ofrecemos infraestructura de redes de transmisión de señal y comunicaciones inalámbricas.',
	),
	array(
		'img'    => '/img/slides/slitslider/nic-radio-instalaciones-3.jpg',
		'kicker' => 'Radioenlaces',
		'titulo' => 'Enlaces de <span>Microondas</span>',
		'texto'  => 'Nuestros ingenieros estructurales y de radiofrecuencia están disponibles para ayudarle a diseñar su sitio.',
	),
	array(
		'img'    => '/img/slides/slitslider/nic-radio-instalaciones.jpg',
		'kicker' => 'Obra civil y estructura',
		'titulo' => 'Construcción de <span>Torres</span>',
		'texto'  => 'Un proceso de colocación optimizado para que comience a transmitir de manera más rápida y más fácil.',
	),
	array(
		'img'    => '/img/slides/slitslider/nic-radio-instalaciones-4.jpg',
		'kicker' => 'Cobertura interior y exterior',
		'titulo' => 'Somos más que una <span>Torre</span>',
		'texto'  => 'Donde hay necesidad de conectividad y no hay torres disponibles, ofrecemos soluciones alternas de cobertura.',
	),
);

$servicios = array(
	array('dish',   'Enlaces de microondas',     'Diseño, instalación y orientación de radioenlaces para conectar oficinas, sucursales y edificios.'),
	array('tower',  'Construcción de torres',    'Torres autosoportadas y autosostenidas, anclas y cimentaciones con procesos de construcción seguros.'),
	array('wifi',   'Soluciones de cobertura',   'Alternativas para cobertura en interiores y exteriores donde no existe disponibilidad de torres.'),
	array('globe',  'Internet empresarial',      'Conectividad para su empresa a través de enlaces inalámbricos dedicados.'),
	array('ruler',  'Ingeniería de sitio',       'Ingenieros estructurales y de radiofrecuencia que diseñan su sitio desde el levantamiento.'),
	array('shield', 'Normatividad y calidad',    'Instalaciones apegadas a la normatividad aérea y torres con altos estándares de calidad.'),
);

$valores = array(
	array('link',   'Establecemos conexiones',          'Unimos sus sitios con enlaces estables y bien orientados.'),
	array('layers', 'Somos más que torres',              'Infraestructura completa: estructura, radio y conectividad.'),
	array('users',  'Socios a largo plazo',              'Acompañamos a nuestros clientes antes, durante y después de la obra.'),
	array('check',  'Hacemos las cosas correctamente',   'Seguridad, normatividad y calidad en cada instalación.'),
);

$proceso = array(
	array('Levantamiento',      'Visitamos el sitio y entendemos su necesidad de conectividad.'),
	array('Ingeniería',         'Diseñamos la estructura y el enlace con cálculo estructural y de RF.'),
	array('Construcción',       'Cimentamos, levantamos la torre e instalamos los equipos.'),
	array('Puesta en marcha',   'Orientamos los enlaces y entregamos su sitio transmitiendo.'),
);

$trabajos = array(
	'img1'  => 'Torres de comunicación',
	'img2'  => 'Conecta tus oficinas',
	'img3'  => 'Instalaciones profesionales',
	'img4'  => 'Anclas',
	'img5'  => 'Construcciones seguras',
	'img6'  => 'Conectamos edificios',
	'img7'  => 'Orientación de enlaces',
	'img8'  => 'Normatividad aérea',
	'img11' => 'Calidad de torres',
	'img12' => 'Enlaces',
	'img13' => 'Torres autosostenidas',
	'img14' => 'Torres autosoportadas',
);

/* Logos de clientes: mismas imágenes, enlaces y orden que el sitio original. */
$clientes = array(
	array('http://www.alestra.mx/',              'alestra.jpg',             'Alestra'),
	array('http://www.arosistemas.com.mx/',      'aro_sistemas.jpg',        'Aro Sistemas'),
	array('http://www.bravo.com.mx',             'bravo.png',               'Bravo'),
	array('http://www.galletasdonde.com/',       'donde.jpg',               'Galletas Dondé'),
	array('http://www.gova-net.com/',            'gova_comunicaciones.jpg', 'Gova Comunicaciones'),
	array('https://www.facebook.com/greennmex/', 'green_networks.jpg',      'Green Networks'),
	array('http://www.autotab.mx/',              'grupo_dg.jpg',            'Grupo DG'),
	array('http://www.accesscom.com.mx/',        'accesscom.jpg',           'Accesscom'),
	array('https://www.anahuacmayab.mx/',        'anahuac_mayab.png',       'Universidad Anáhuac Mayab'),
	array('http://www.megamedia.com.mx/',        'megamedia.png',           'Megamedia'),
	array('http://www.optivosa.com/',            'optivosa.png',            'Optivosa'),
	array('http://www.polpusa.com',              'polpusa.png',             'Polpusa'),
	array('http://www.redesmayab.com/',          'ram.png',                 'RAM Redes Mayab'),
);
?>

<!-- ===== Portada ===== -->
<section class="nic-hero flexslider" id="inicio">
  <ul class="slides">
    <?php foreach ($slides as $s): ?>
    <li style="background-image:url('<?php echo $s['img']; ?>');">
      <div class="nic-hero-shade"></div>
      <div class="container nic-hero-in">
        <p class="nic-kicker"><?php echo $s['kicker']; ?></p>
        <h2 class="nic-hero-title"><?php echo $s['titulo']; ?></h2>
        <p class="nic-hero-text"><?php echo $s['texto']; ?></p>
        <div class="nic-hero-actions">
          <a class="nic-btn nic-btn-red nic-btn-lg" href="/nicradioinstalaciones/contacto.html">Solicita un presupuesto <?php echo nic_icon('arrow'); ?></a>
          <a class="nic-btn nic-btn-ghost nic-btn-lg" href="#proyectos">Ver proyectos</a>
        </div>
      </div>
    </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- ===== Cifras ===== -->
<section class="nic-stats">
  <div class="container">
    <div class="nic-stats-box">
      <div class="nic-stat">
        <strong>+1000</strong>
        <span>torres y enlaces construidos</span>
      </div>
      <div class="nic-stat">
        <strong><?php echo nic_icon('ruler'); ?></strong>
        <span>Ingeniería estructural y de radiofrecuencia</span>
      </div>
      <div class="nic-stat">
        <strong><?php echo nic_icon('shield'); ?></strong>
        <span>Apego a la normatividad aérea</span>
      </div>
      <div class="nic-stat">
        <strong><?php echo nic_icon('users'); ?></strong>
        <span>Socios de nuestros clientes a largo plazo</span>
      </div>
    </div>
  </div>
</section>

<!-- ===== Servicios ===== -->
<section class="nic-section" id="servicios">
  <div class="container">
    <div class="nic-head nic-reveal">
      <p class="nic-kicker">Servicios</p>
      <h2>Infraestructura para que su señal llegue lejos</h2>
      <p>Desde el diseño del sitio hasta la orientación final del enlace: un solo proveedor para torres, microondas y conectividad.</p>
    </div>
    <div class="row nic-cards">
      <?php foreach ($servicios as $sv): ?>
      <div class="span4">
        <article class="nic-card nic-reveal">
          <div class="nic-card-ico"><?php echo nic_icon($sv[0]); ?></div>
          <h3><?php echo $sv[1]; ?></h3>
          <p><?php echo $sv[2]; ?></p>
          <a class="nic-card-link" href="/nicradioinstalaciones/contacto.html">Cotizar <?php echo nic_icon('arrow'); ?></a>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== Por qué NIC ===== -->
<section class="nic-section nic-dark">
  <div class="container">
    <div class="row">
      <div class="span5">
        <div class="nic-head nic-head-left nic-reveal">
          <p class="nic-kicker">¿Por qué NIC?</p>
          <h2>Más de 1000 torres y enlaces nos respaldan</h2>
          <p>Somos proveedores de torres inalámbricas y de transmisión. Trabajamos con empresas, universidades y operadores de telecomunicaciones que necesitan infraestructura confiable.</p>
          <a class="nic-btn nic-btn-red" href="/nicradioinstalaciones/contacto.html">Hablemos de su proyecto <?php echo nic_icon('arrow'); ?></a>
        </div>
      </div>
      <div class="span7">
        <div class="nic-values">
          <?php foreach ($valores as $v): ?>
          <div class="nic-value nic-reveal">
            <div class="nic-value-ico"><?php echo nic_icon($v[0]); ?></div>
            <div>
              <h3><?php echo $v[1]; ?></h3>
              <p><?php echo $v[2]; ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== Proceso ===== -->
<section class="nic-section nic-soft">
  <div class="container">
    <div class="nic-head nic-reveal">
      <p class="nic-kicker">Cómo trabajamos</p>
      <h2>De la idea al sitio transmitiendo</h2>
    </div>
    <ol class="nic-steps">
      <?php $n = 1; foreach ($proceso as $p): ?>
      <li class="nic-step nic-reveal">
        <span class="nic-step-n"><?php echo sprintf('%02d', $n++); ?></span>
        <h3><?php echo $p[0]; ?></h3>
        <p><?php echo $p[1]; ?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<!-- ===== Proyectos ===== -->
<section class="nic-section" id="proyectos">
  <div class="container">
    <div class="nic-head nic-reveal">
      <p class="nic-kicker">Portafolio</p>
      <h2>Algunos de nuestros trabajos</h2>
      <p>Torres, anclas, instalaciones y enlaces realizados por nuestro equipo.</p>
    </div>
    <ul class="nic-gallery">
      <?php foreach ($trabajos as $img => $titulo_trabajo): ?>
      <li class="nic-reveal">
        <a class="fancybox" data-fancybox-group="trabajos" title="<?php echo $titulo_trabajo; ?>" href="/img/works/full/<?php echo $img; ?>.jpg">
          <img src="/img/works/thumbs/<?php echo $img; ?>.jpg" alt="<?php echo $titulo_trabajo; ?>" loading="lazy" />
          <span class="nic-gallery-cap">
            <span><?php echo $titulo_trabajo; ?></span>
            <i><?php echo nic_icon('plus'); ?></i>
          </span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ===== Clientes ===== -->
<section class="nic-section nic-soft" id="clientes">
  <div class="container">
    <div class="nic-head nic-reveal">
      <p class="nic-kicker">Confianza</p>
      <h2>Clientes satisfechos</h2>
    </div>
    <ul class="nic-clients">
      <?php foreach ($clientes as $c): ?>
      <li>
        <a href="<?php echo $c[0]; ?>" target="_blank" rel="noopener" title="<?php echo $c[2]; ?>">
          <img src="/img/dummies/clients/<?php echo $c[1]; ?>" class="client-logo" alt="<?php echo $c[2]; ?>" loading="lazy" />
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ===== Llamada a la acción ===== -->
<section class="nic-cta">
  <div class="container nic-cta-in">
    <div>
      <h2>¿Necesita enlazar sus sitios o levantar una torre?</h2>
      <p>Cuéntenos su proyecto y le enviamos un presupuesto.</p>
    </div>
    <div class="nic-cta-actions">
      <a class="nic-btn nic-btn-red nic-btn-lg" href="/nicradioinstalaciones/contacto.html">Solicita un presupuesto</a>
      <a class="nic-btn nic-btn-ghost nic-btn-lg" href="tel:+529994816523"><?php echo nic_icon('phone'); ?> (999) 1 99 75 46</a>
    </div>
  </div>
</section>
