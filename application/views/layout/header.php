<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Iconos SVG en línea (no dependen de fuentes de iconos). */
if ( ! function_exists('nic_icon'))
{
	function nic_icon($nombre, $clase = '')
	{
		$iconos = array(
			'phone'   => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
			'mail'    => '<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>',
			'pin'     => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
			'tower'   => '<circle cx="12" cy="6" r="1.6"/><path d="M8.2 2.8a5 5 0 0 0 0 6.4"/><path d="M15.8 2.8a5 5 0 0 1 0 6.4"/><path d="M8 22l4-14 4 14"/><path d="M9.4 17h5.2"/><path d="M10.3 13h3.4"/>',
			'dish'    => '<path d="M4 10a8 8 0 0 0 10 10L4 10z"/><path d="M9 15l3.5-3.5"/><circle cx="13.5" cy="10.5" r="1"/><path d="M15 3a6 6 0 0 1 6 6"/><path d="M15 6.5a2.5 2.5 0 0 1 2.5 2.5"/><path d="M6 20h6"/>',
			'wifi'    => '<path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>',
			'globe'   => '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
			'shield'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/>',
			'link'    => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
			'layers'  => '<path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>',
			'users'   => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
			'check'   => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
			'target'  => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/><line x1="22" y1="12" x2="18" y2="12"/><line x1="6" y1="12" x2="2" y2="12"/><line x1="12" y1="6" x2="12" y2="2"/><line x1="12" y1="22" x2="12" y2="18"/>',
			'ruler'   => '<path d="M3 21L21 3"/><path d="M7 17l-2-2"/><path d="M11 13l-2-2"/><path d="M15 9l-2-2"/><path d="M19 5l-2-2"/>',
			'arrow'   => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
			'plus'    => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
			'menu'    => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
			'up'      => '<polyline points="18 15 12 9 6 15"/>',
			'send'    => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>',
		);
		$svg = isset($iconos[$nombre]) ? $iconos[$nombre] : '';
		return '<svg class="nic-ico '.$clase.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$svg.'</svg>';
	}
}

$nic_uri       = isset($_SERVER['REQUEST_URI']) ? strtolower($_SERVER['REQUEST_URI']) : '';
$nic_contacto  = (strpos($nic_uri, 'contacto') !== FALSE);
$nic_inicio    = '/nicradioinstalaciones/inicio.html';
$nic_pre       = $nic_contacto ? $nic_inicio : '';
$nic_titulo    = isset($titulo) ? $titulo : 'NIC Radioinstalaciones | Torres, Enlaces de Microondas y Telecomunicaciones';
?><!DOCTYPE html>
<html lang="es">
<head>
  <!-- Global site tag (gtag.js) - Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=UA-34951233-9"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'UA-34951233-9');
  </script>

  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($nic_titulo, ENT_QUOTES, 'UTF-8'); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="NIC Radioinstalaciones: construcción de torres de telecomunicaciones, enlaces de microondas e infraestructura para comunicaciones inalámbricas en Mérida, Yucatán. Más de 1000 torres y enlaces construidos." />
  <meta name="keywords" content="torres de telecomunicaciones, enlaces de microondas, torres autosoportadas, torres autosostenidas, radioenlaces, Mérida, Yucatán, Radioinstalaciones" />
  <meta name="author" content="Gary Rusell Murillo Esquivel" />
  <meta name="theme-color" content="#0c1a2b" />

  <!-- Fuentes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:600,700,800|Open+Sans:400,600,700&display=swap" rel="stylesheet">

  <!-- Librerías del sitio -->
  <link href="/css/bootstrap.css" rel="stylesheet" />
  <link href="/css/bootstrap-responsive.css" rel="stylesheet" />
  <link href="/css/fancybox/jquery.fancybox.css" rel="stylesheet" />
  <link href="/css/flexslider.css" rel="stylesheet" />

  <!-- Tema visual NIC (va al final para tener prioridad) -->
  <link href="/css/nic-theme.css" rel="stylesheet" />

  <!-- Iconos -->
  <link rel="apple-touch-icon-precomposed" sizes="144x144" href="/ico/apple-touch-icon-144-precomposed.png" />
  <link rel="apple-touch-icon-precomposed" sizes="114x114" href="/ico/apple-touch-icon-114-precomposed.png" />
  <link rel="apple-touch-icon-precomposed" sizes="72x72" href="/ico/apple-touch-icon-72-precomposed.png" />
  <link rel="apple-touch-icon-precomposed" href="/ico/apple-touch-icon-57-precomposed.png" />
  <link rel="shortcut icon" href="/ico/favicon.ico" />
</head>

<body class="<?php echo $nic_contacto ? 'pg-contacto' : 'pg-inicio'; ?>">

  <!-- Barra superior -->
  <div class="nic-topbar">
    <div class="container">
      <span class="nic-topbar-lema">Torres &nbsp;|&nbsp; Microondas &nbsp;|&nbsp; Enlaces</span>
      <ul class="nic-topbar-datos">
        <li><?php echo nic_icon('pin'); ?> Mérida, Yucatán</li>
        <li><a href="tel:+529994816523"><?php echo nic_icon('phone'); ?> (999) 1 99 75 46</a></li>
        <li class="nic-hide-sm"><a href="mailto:ezequiel.castro@nicradioinstalaciones.com"><?php echo nic_icon('mail'); ?> ezequiel.castro@nicradioinstalaciones.com</a></li>
      </ul>
    </div>
  </div>

  <!-- Encabezado -->
  <header class="nic-header" id="nic-header">
    <div class="container nic-header-in">
      <a class="nic-logo" href="<?php echo $nic_inicio; ?>" title="NIC Radioinstalaciones - Inicio">
        <img src="/img/logo_nic.png" alt="NIC Radioinstalaciones" />
      </a>

      <button type="button" class="nic-menu-btn" id="nic-menu-btn" aria-label="Abrir menú" aria-expanded="false" aria-controls="nic-nav">
        <?php echo nic_icon('menu'); ?>
      </button>

      <nav class="nic-nav" id="nic-nav">
        <ul>
          <li class="<?php echo $nic_contacto ? '' : 'active'; ?>"><a href="<?php echo $nic_inicio; ?>">Inicio</a></li>
          <li><a href="<?php echo $nic_pre; ?>#servicios">Servicios</a></li>
          <li><a href="<?php echo $nic_pre; ?>#proyectos">Proyectos</a></li>
          <li><a href="<?php echo $nic_pre; ?>#clientes">Clientes</a></li>
          <li class="<?php echo $nic_contacto ? 'active' : ''; ?>"><a href="/nicradioinstalaciones/contacto.html">Contacto</a></li>
          <li class="nic-nav-cta"><a class="nic-btn nic-btn-red" href="/nicradioinstalaciones/contacto.html">Solicita un presupuesto</a></li>
        </ul>
      </nav>
    </div>
  </header>
