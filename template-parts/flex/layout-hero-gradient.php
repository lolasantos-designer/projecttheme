<?php
/**
 * Hero con gradiente
 * Campos: headline (text), subheadline (text), etiquetas (repeater), imagen (ID)
 */
$headline    = get_sub_field('headline');
$subheadline = get_sub_field('subheadline');
$etiquetas   = get_sub_field('etiquetas');
$img_id      = get_sub_field('imagen');
?>

<section class="bn-hero-gradient">
  <?php if ($etiquetas) : ?>
    <ul class="bn-hero-gradient__tags">
      <?php foreach ($etiquetas as $item) : ?>
        <li><?php echo esc_html($item['texto']); ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <div class="bn-hero-gradient__center">
    <?php if ($headline) : ?>
      <h1 class="bn-hero-gradient__title"><?php echo esc_html($headline); ?></h1>
    <?php endif; ?>
    <span class="bn-hero-gradient__badge">TinyEdition</span>
  </div>

  <?php if ($img_id) : ?>
    <div class="bn-hero-gradient__media">
      <?php echo wp_get_attachment_image($img_id, 'full', false, [
        'class'   => 'img-fluid',
        'loading' => 'eager',
      ]); ?>
    </div>
  <?php endif; ?>
</section>
