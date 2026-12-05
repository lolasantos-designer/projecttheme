<?php
$icon  = get_sub_field('page_title_icon');
$title = trim((string) get_sub_field('page_title_text'));
if ($title === '') { return; }

// Separa la última palabra (va dentro del óvalo)
$words = preg_split('/\s+/', $title);
$last  = array_pop($words);
$first = implode(' ', $words);

// Ícono: acepta ID, URL o array de ACF
$icon_html = '';
if ($icon) {
  if (is_numeric($icon)) {
    $icon_html = wp_get_attachment_image((int) $icon, 'medium', false, ['class' => 'bn-spt__icon', 'alt' => '']);
  } elseif (is_array($icon) && !empty($icon['url'])) {
    $icon_html = '<img class="bn-spt__icon" src="' . esc_url($icon['url']) . '" alt="">';
  } elseif (is_string($icon)) {
    $icon_html = '<img class="bn-spt__icon" src="' . esc_url($icon) . '" alt="">';
  }
}
?>
<div class="bn-spt">
  <h1 class="bn-spt__title">
    <span class="bn-spt__inner">
      <?php echo $icon_html; ?>
      <?php if ($first !== '') : ?><span class="bn-spt__first"><?php echo esc_html($first); ?></span> <?php endif; ?>
      <span class="bn-spt__oval"><?php echo esc_html($last); ?></span>
    </span>
  </h1>
</div>