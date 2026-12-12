<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

  <header id="masthead" class="site-header">
    <div class="site-branding">
      <?php get_template_part( 'template-parts/components/logo' ); ?>

    </div><!-- .site-branding -->

    <nav id="site-navigation" class="main-navigation">
        <button
          class="menu-toggle"
          type="button"
          aria-controls="menu-main"
          aria-expanded="false"
        >
          <span class="menu-toggle-label"><?php esc_html_e( 'Menu', 'textdomaintomodify' ); ?></span>
          <span class="menu-toggle-icon" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </span>
        </button>
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-main',
            'menu_id'        => 'menu-main',
            'menu_class'     => 'main-menu',
            'container_class' => 'main-menu-container',
          )
        );
        ?>
        <!-- Botón "Close ×" (solo se ve en celular con el menú abierto) -->
        <button type="button" class="menu-close">
          <?php esc_html_e( 'Close', 'textdomaintomodify' ); ?> <span aria-hidden="true">×</span>
        </button>
    </nav><!-- #site-navigation -->

    <script>
      (function () {
        var nav = document.getElementById('site-navigation');
        if (!nav) return;
        var root   = document.documentElement;
        var toggle = nav.querySelector('.menu-toggle');
        var close  = nav.querySelector('.menu-close');

        // Botón "Close ×": hace lo mismo que el botón de arriba
        if (close && toggle) {
          close.addEventListener('click', function () { toggle.click(); });
        }

        // Al tocar un link, el menú desaparece al instante (sin esperar a que cargue la otra página)
        nav.querySelectorAll('.main-menu-container a').forEach(function (a) {
          a.addEventListener('click', function () { nav.classList.add('is-leaving'); });
        });

        // Si volvés a la página con el botón "atrás", el menú vuelve cerrado y normal
        function reset() {
          nav.classList.remove('is-leaving', 'is-open');
          if (toggle) toggle.setAttribute('aria-expanded', 'false');
          root.classList.remove('bn-menu-open');
        }
        window.addEventListener('pageshow', reset);

        // Mientras el menú está abierto, la pantalla de atrás no se desplaza
        new MutationObserver(function () {
          root.classList.toggle('bn-menu-open', nav.classList.contains('is-open'));
        }).observe(nav, { attributes: true, attributeFilter: ['class'] });
      })();
    </script>
  </header><!-- #masthead -->

  <div id="content" class="site-content">