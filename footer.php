<footer class="bn-footer">

  <div class="bn-footer__left">
    <a class="bn-footer__logo" href="<?php echo esc_url(home_url('/')); ?>">
      <img src="<?php echo esc_url(get_theme_file_uri('assets/images/logo.svg')); ?>" alt="ByNature">
    </a>

    <nav class="bn-footer__nav" aria-label="Footer">
      <a href="<?php echo esc_url(home_url('/terrestrial/')); ?>">Terrestrial Species</a>
      <a href="<?php echo esc_url(home_url('/aquatic/')); ?>">Aquatic Species</a>
      <a href="<?php echo esc_url(home_url('/aerial/')); ?>">Aerial Species</a>
      <a href="<?php echo esc_url(home_url('/visual-resources/')); ?>">Visual Resources</a>
      <a href="<?php echo esc_url(home_url('/about/')); ?>">About</a>
    </nav>
  </div>

  <div class="bn-footer__right">
    <a class="bn-footer__mail" href="mailto:lolasantosaz@icloud.com">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
        <rect x="3" y="5" width="18" height="14" rx="1.5"/>
        <path d="M3.5 6.5l8.5 7 8.5-7"/>
      </svg>
      lolasantosaz@icloud.com
    </a>
    <p class="bn-footer__credits">
      All images belong to their respective owners and creators.<br>
      Credits and copyrights remain with the original authors.
    </p>
  </div>

</footer>

<script>
  // Guarda el texto de cada link del menú para reservar su ancho (evita el "salto" al cambiar de peso)
  document.querySelectorAll('#site-navigation .main-menu a').forEach(function (a) {
    a.setAttribute('data-text', a.textContent.trim());
  });
</script>

<?php wp_footer(); ?>

</body>
</html>
