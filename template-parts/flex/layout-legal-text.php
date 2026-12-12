<?php
$content = get_sub_field('lt_content');
if (!$content) { return; }
?>
<div class="bn-legal">
  <div class="bn-legal__inner">
    <h1 class="bn-legal__title"><?php echo esc_html(get_the_title()); ?></h1>
    <?php echo wp_kses_post($content); ?>
  </div>
</div>