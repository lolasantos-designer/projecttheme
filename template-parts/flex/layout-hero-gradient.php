<?php
/**
 * Hero con gradiente animado (video en loop exportado de Figma)
 * Campos: textos_superiores (repeater → texto), textos_inferiores (repeater → texto)
 */
$superiores = get_sub_field('textos_superiores');
$inferiores = get_sub_field('textos_inferiores');
$img_uri    = get_theme_file_uri('assets/images');
?>

<div class="bn-hero">

  <div class="bn-hero__bg" aria-hidden="true">
    <video class="bn-hero__video" autoplay muted loop playsinline preload="auto"
           poster="<?php echo esc_url($img_uri . '/hero-gradient-poster.jpg'); ?>">
      <source src="<?php echo esc_url($img_uri . '/hero-gradient.mp4'); ?>" type="video/mp4">
    </video>
  </div>

  <?php if ($superiores) : ?>
    <ul class="bn-hero__top">
      <?php foreach ($superiores as $item) : ?>
        <li><?php echo esc_html($item['texto']); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <div class="bn-hero__bottom">
    <div class="bn-hero__brand">
      <h1 class="bn-hero__title">
        <img class="bn-hero__wordmark"
             src="<?php echo esc_url($img_uri . '/logo.svg'); ?>"
             alt="ByNature">
      </h1>
      <img class="bn-hero__badge"
           src="<?php echo esc_url($img_uri . '/tinyedition.svg'); ?>"
           alt="Tiny Edition">
    </div>

    <?php if ($inferiores) : ?>
      <ul class="bn-hero__list">
        <?php foreach ($inferiores as $item) : ?>
          <li><?php echo esc_html($item['texto']); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>

  <script>
    // Si la persona pidió "reducir movimiento", el video queda quieto
    (function () {
      var v = document.currentScript.closest('.bn-hero').querySelector('.bn-hero__video');
      if (v && window.matchMedia('(prefers-reduced-motion: reduce)').matches) { v.pause(); }
    })();
  </script>

</div>