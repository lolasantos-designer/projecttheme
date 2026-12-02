<?php
$icon = get_sub_field('page_title_icon');
$text = trim((string) get_sub_field('page_title_text'));
if ($text === '') { return; }

// La última palabra ("Species") lleva el óvalo alrededor
$words = explode(' ', $text);
$last  = array_pop($words);
$first = implode(' ', $words);
?>
<div class="bn-sptitle">
  <h1 class="bn-sptitle__text">
    <?php if ($icon) {
      echo wp_get_attachment_image($icon, 'medium', false, ['class' => 'bn-sptitle__icon', 'alt' => '']);
    } ?>
    <?php echo $first !== '' ? esc_html($first) . ' ' : ''; ?><span class="bn-sptitle__oval"><?php echo esc_html($last); ?></span>
  </h1>
</div>