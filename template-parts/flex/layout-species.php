<?php
$title = get_sub_field('species_title') ?: 'Species';
$items = get_sub_field('species_items');
if (!$items) { return; }
?>
<div class="bn-species">

  <div class="bn-species__head">
    <h2 class="bn-species__title"><?php echo esc_html($title); ?></h2>
    <img class="bn-species__badge"
         src="<?php echo esc_url(get_theme_file_uri('assets/images/tinyedition.svg')); ?>"
         alt="TinyEdition">
  </div>

  <div class="bn-species__grid">
    <?php foreach ($items as $item) :
      $img_id = $item['species_image'] ?? 0;
      $label  = $item['species_label'] ?? '';
      $link   = $item['species_link'] ?? null;
      $url    = !empty($link['url']) ? $link['url'] : '#';
      $target = !empty($link['target']) ? $link['target'] : '_self';
    ?>
      <a class="bn-species__item"
         href="<?php echo esc_url($url); ?>"
         target="<?php echo esc_attr($target); ?>"
         <?php echo $target === '_blank' ? 'rel="noopener"' : ''; ?>>
        <span class="bn-species__card">
          <?php echo wp_get_attachment_image($img_id, 'large', false, ['class' => 'bn-species__img', 'alt' => '']); ?>
        </span>
        <span class="bn-species__btn"><?php echo esc_html($label); ?></span>
      </a>
    <?php endforeach; ?>
  </div>

</div>