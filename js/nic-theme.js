/* Tema visual NIC Radioinstalaciones. Requiere jQuery 1.9+, FlexSlider 2 y Fancybox 2. */
jQuery(function ($) {
  'use strict';

  var $win = $(window),
      $header = $('#nic-header'),
      $nav = $('#nic-nav'),
      $menuBtn = $('#nic-menu-btn'),
      $toTop = $('#nic-totop');

  // Portada con FlexSlider
  if ($.fn.flexslider && $('.nic-hero').length) {
    $('.nic-hero').flexslider({
      animation: 'fade',
      slideshowSpeed: 6500,
      animationSpeed: 900,
      controlNav: true,
      directionNav: false,
      pauseOnHover: true,
      start: function (slider) { slider.addClass('is-ready'); }
    });
  }

  // Galería de trabajos con Fancybox
  if ($.fn.fancybox) {
    $('.fancybox').fancybox({
      padding: 0,
      openEffect: 'elastic',
      closeEffect: 'elastic',
      nextEffect: 'fade',
      prevEffect: 'fade',
      helpers: { title: { type: 'over' }, overlay: { locked: false } }
    });
  }

  // Menú móvil
  $menuBtn.on('click', function () {
    var abierto = $nav.toggleClass('is-open').hasClass('is-open');
    $menuBtn.attr('aria-expanded', abierto ? 'true' : 'false');
  });
  $nav.on('click', 'a', function () {
    $nav.removeClass('is-open');
    $menuBtn.attr('aria-expanded', 'false');
  });

  // Desplazamiento suave a secciones de la misma página
  $('a[href^="#"]').not('[href="#"]').on('click', function (e) {
    var $dest = $(this.getAttribute('href'));
    if ($dest.length) {
      e.preventDefault();
      $('html, body').animate({ scrollTop: $dest.offset().top - $header.outerHeight() + 1 }, 700, 'easeInOutExpo');
    }
  });

  // Al llegar desde otra página con #seccion, compensar el encabezado fijo
  if (location.hash && $(location.hash).length) {
    setTimeout(function () {
      $('html, body').scrollTop($(location.hash).offset().top - $header.outerHeight() + 1);
    }, 50);
  }

  // Encabezado compacto y botón "volver arriba"
  function onScroll() {
    var y = $win.scrollTop();
    $header.toggleClass('is-scrolled', y > 40);
    $toTop.toggleClass('is-visible', y > 500);
  }
  $win.on('scroll', onScroll);
  onScroll();

  $toTop.on('click', function (e) {
    e.preventDefault();
    $('html, body').animate({ scrollTop: 0 }, 700, 'easeInOutExpo');
  });

  // Aparición suave de elementos al hacer scroll
  var $reveal = $('.nic-reveal');
  if ('IntersectionObserver' in window) {
    $('html').addClass('nic-anim');
    var io = new IntersectionObserver(function (entries) {
      $.each(entries, function (i, en) {
        if (en.isIntersecting) {
          $(en.target).addClass('is-in');
          io.unobserve(en.target);
        }
      });
    }, { rootMargin: '0px 0px -60px 0px' });
    $reveal.each(function () { io.observe(this); });
  }
});
