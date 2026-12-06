<?php
$term  = get_sub_field('aw_term');
$ety   = get_sub_field('aw_etymology');
$def   = get_sub_field('aw_definition');
$head  = get_sub_field('aw_heading');

remove_filter('acf_the_content', 'wptexturize');
$text = get_sub_field('aw_text');
add_filter('acf_the_content', 'wptexturize');
if ($text) {
    $text = str_replace(
        ['&#8222;','&#8220;','&#8221;','&#8218;','&#8217;','&#8216;'],
        ['&quot;','&quot;','&quot;','&#039;','&#039;','&#039;'],
        $text
    );
}

$img = get_sub_field('aw_image');
?>
<div class="bn-aw">
  <div class="bn-aw__inner">

    <div class="bn-aw__col">
      <div class="bn-aw__card" data-fade>
        <?php if ($term) : ?>
          <div class="bn-aw__term" role="heading" aria-level="2"><?php echo esc_html($term); ?></div>
        <?php endif; ?>
        <?php if ($ety) : ?>
          <p class="bn-aw__ety"><?php echo esc_html($ety); ?></p>
        <?php endif; ?>
        <?php if ($def) : ?>
          <p class="bn-aw__def"><?php echo wp_kses_post($def); ?></p>
        <?php endif; ?>
      </div>

      <?php if ($head) : ?>
        <div class="bn-aw__head" role="heading" aria-level="2" data-fade><?php echo esc_html($head); ?></div>
      <?php endif; ?>

      <?php if ($text) : ?>
        <div class="bn-aw__text" data-fade><?php echo $text; ?></div>
      <?php endif; ?>
    </div>

    <?php if ($img) : ?>
      <div class="bn-aw__pic" data-fade>
        <?php echo wp_get_attachment_image($img, 'full'); ?>
      </div>
    <?php endif; ?>

  </div>

  <script>
  (function () {
    var root = document.currentScript.parentElement;
    var els = root.querySelectorAll('[data-fade]');
    els.forEach(function (el, i) {
      el.style.setProperty('--c', i);
      el.classList.add('is-armed');
    });
    if (!('IntersectionObserver' in window)) {
      els.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        e.target.classList.toggle('is-visible', e.isIntersecting);
      });
    }, { threshold: 0.15 });
    els.forEach(function (el) { io.observe(el); });
  })();
  </script>
</div>