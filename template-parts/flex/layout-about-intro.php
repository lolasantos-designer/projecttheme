<?php
$label = get_sub_field('ai_label');
$title = get_sub_field('ai_title');

// Comillas rectas ("") en el texto: se apaga la conversión automática de WordPress (en alemán las pone como „ “)
remove_filter('acf_the_content', 'wptexturize');
$text = get_sub_field('ai_text');
add_filter('acf_the_content', 'wptexturize');
if ($text) {
  $text = str_replace(['&#8222;', '&#8220;', '&#8221;', '&#8218;', '&#8217;', '&#8216;'], ['&quot;', '&quot;', '&quot;', '&#039;', '&#039;', '&#039;'], $text);
}
$img_l = get_sub_field('ai_image_left');
$img_r = get_sub_field('ai_image_right');
$st_l  = get_sub_field('ai_sticker_left');
$st_r  = get_sub_field('ai_sticker_right');
?>
<div class="bn-ai">

  <!-- Primer pantallazo: solo About + ByNature + degradado -->
  <div class="bn-ai__hero">
    <?php if ($label) : ?>
      <p class="bn-ai__label" data-fade><?php echo esc_html($label); ?></p>
    <?php endif; ?>

    <div class="bn-ai__blob" data-fade aria-hidden="true"></div>
    <div class="bn-ai__grain" aria-hidden="true"></div>

    <?php if ($title) : ?>
      <div class="bn-ai__titlebox" data-fade>
        <div class="bn-ai__title" role="heading" aria-level="1"><?php echo esc_html($title); ?></div>
      </div>
    <?php endif; ?>
  </div>

  <!-- Al scrollear: explicación, imágenes y stickers -->
  <div class="bn-ai__body">
    <?php if ($text) : ?>
      <div class="bn-ai__text" data-fade><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>

    <?php if ($img_l) : ?>
      <div class="bn-ai__pic bn-ai__pic--left" data-fade>
        <?php echo wp_get_attachment_image($img_l, 'full', false, ['alt' => '', 'loading' => 'lazy']); ?>
      </div>
    <?php endif; ?>

    <?php if ($img_r) : ?>
      <div class="bn-ai__pic bn-ai__pic--right" data-fade>
        <?php echo wp_get_attachment_image($img_r, 'full', false, ['alt' => '', 'loading' => 'lazy']); ?>
      </div>
    <?php endif; ?>

    <?php if ($st_l) : ?>
      <span class="bn-ai__sticker bn-ai__sticker--left" data-fade><?php echo esc_html($st_l); ?></span>
    <?php endif; ?>
    <?php if ($st_r) : ?>
      <span class="bn-ai__sticker bn-ai__sticker--right" data-fade><?php echo esc_html($st_r); ?></span>
    <?php endif; ?>
  </div>

  <script>
    (function () {
      var root = document.currentScript.closest('.bn-ai');
      if (!root) return;
      var items = root.querySelectorAll('[data-fade]');
      items.forEach(function (el, i) {
        el.style.setProperty('--c', i);
        el.classList.add('is-armed');
      });
      if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            if (e.isIntersecting) e.target.classList.add('is-visible');
            else e.target.classList.remove('is-visible');
          });
        }, { threshold: 0.15 });
        items.forEach(function (el) { io.observe(el); });
      } else {
        items.forEach(function (el) { el.classList.add('is-visible'); });
      }
    })();
  </script>
</div>