<?php
$title   = get_sub_field('ac_title');
$photo   = get_sub_field('ac_photo');
$name    = get_sub_field('ac_name');
$text1   = get_sub_field('ac_text_1');
$text2   = get_sub_field('ac_text_2');
$c_title = get_sub_field('ac_contact_title');
$email   = get_sub_field('ac_email');
$phone   = get_sub_field('ac_phone');
$in_name = get_sub_field('ac_linkedin');
$in_url  = get_sub_field('ac_linkedin_url');
$st1     = get_sub_field('ac_sticker_1');
$st2     = get_sub_field('ac_sticker_2');
$st3     = get_sub_field('ac_sticker_3');
$tel     = $phone ? preg_replace('/[^\d+]/', '', $phone) : '';
?>
<div class="bn-ac">

  <?php if ($title) : ?>
    <div class="bn-ac__title" role="heading" aria-level="2" data-fade><?php echo esc_html($title); ?></div>
  <?php endif; ?>

  <div class="bn-ac__who" data-fade>
    <?php if ($photo) : ?>
      <?php echo wp_get_attachment_image($photo, 'large', false, ['class' => 'bn-ac__photo']); ?>
    <?php endif; ?>
    <?php if ($name) : ?>
      <div class="bn-ac__name"><?php echo esc_html($name); ?></div>
    <?php endif; ?>
  </div>

  <?php if ($text1) : ?>
    <p class="bn-ac__text bn-ac__text--1" data-fade><?php echo wp_kses_post($text1); ?></p>
  <?php endif; ?>
  <?php if ($text2) : ?>
    <p class="bn-ac__text bn-ac__text--2" data-fade><?php echo wp_kses_post($text2); ?></p>
  <?php endif; ?>

  <?php if ($c_title) : ?>
    <div class="bn-ac__ctitle" role="heading" aria-level="2" data-fade><?php echo esc_html($c_title); ?></div>
  <?php endif; ?>

  <div class="bn-ac__card" data-fade>
    <?php if ($email) : ?>
      <a class="bn-ac__row" href="mailto:<?php echo esc_attr($email); ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="M3 6l9 7 9-7"/></svg>
        <span><?php echo esc_html($email); ?></span>
      </a>
    <?php endif; ?>
    <?php if ($phone) : ?>
      <a class="bn-ac__row" href="tel:<?php echo esc_attr($tel); ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg>
        <span><?php echo esc_html($phone); ?></span>
      </a>
    <?php endif; ?>
    <?php if ($in_name) : ?>
      <a class="bn-ac__row" href="<?php echo esc_url($in_url ? $in_url : '#'); ?>" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9.5"/><path d="M8 10.5v5.5M8 7.6v.1M11.5 16v-5.5M11.5 13c0-1.7 1-2.6 2.3-2.6 1.3 0 2.2.9 2.2 2.6v3"/></svg>
        <span><?php echo esc_html($in_name); ?></span>
      </a>
    <?php endif; ?>
  </div>

  <?php if ($st1) : ?><span class="bn-ac__sticker bn-ac__sticker--1" data-fade><?php echo esc_html($st1); ?></span><?php endif; ?>
  <?php if ($st2) : ?><span class="bn-ac__sticker bn-ac__sticker--2" data-fade><?php echo esc_html($st2); ?></span><?php endif; ?>
  <?php if ($st3) : ?><span class="bn-ac__sticker bn-ac__sticker--3" data-fade><?php echo esc_html($st3); ?></span><?php endif; ?>

  <div class="bn-ac__glow" aria-hidden="true"></div>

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