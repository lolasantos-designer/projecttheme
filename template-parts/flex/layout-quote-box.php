<?php
/**
 * Quote Box
 * Campos: quote_text (textarea), quote_signature (text)
 * Icono fijo: assets/images/bugs.svg
 */
$texto   = get_sub_field('quote_text');
$firma   = get_sub_field('quote_signature');
$img_uri = get_theme_file_uri('assets/images');
?>

<div class="bn-quote">

  <img class="bn-quote__icon"
       src="<?php echo esc_url($img_uri . '/bugs.svg'); ?>"
       alt="">

  <?php if ($texto) : ?>
    <div class="bn-quote__box">
      <p class="bn-quote__text"><?php echo nl2br(esc_html($texto)); ?></p>
    </div>
  <?php endif; ?>

  <?php if ($firma) : ?>
    <p class="bn-quote__sign"><?php echo esc_html($firma); ?></p>
  <?php endif; ?>

</div>