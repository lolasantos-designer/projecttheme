<?php
$title = get_sub_field('strip_title');
$items = get_sub_field('strip_items');
$link  = get_sub_field('strip_button');
if (!$items) { return; }

$count = count($items);
$url   = !empty($link['url']) ? $link['url'] : '';
$tgt   = !empty($link['target']) ? $link['target'] : '_self';
?>
<div class="bn-strip" style="--n: <?php echo (int) $count; ?>">

  <div class="bn-strip__inner">
    <div class="bn-strip__track">
      <?php foreach ([false, true] as $is_clone) : ?>
        <div class="bn-strip__group"<?php echo $is_clone ? ' aria-hidden="true"' : ''; ?>>
          <?php foreach ($items as $item) :
            $img_id = $item['item_image'] ?? 0;
            $hex    = !empty($item['item_color']) ? sanitize_hex_color($item['item_color']) : '';
            if (!$img_id && !$hex) { continue; }

            // ¿Color claro? Entonces el texto del hex va en negro
            $light = false;
            if ($hex) {
              $h = ltrim($hex, '#');
              if (strlen($h) === 3) { $h = $h[0].$h[0].$h[1].$h[1].$h[2].$h[2]; }
              $lum = (0.2126 * hexdec(substr($h, 0, 2)) + 0.7152 * hexdec(substr($h, 2, 2)) + 0.0722 * hexdec(substr($h, 4, 2))) / 255;
              $light = $lum > 0.6;
            }
          ?>
            <div class="bn-strip__item<?php echo $light ? ' is-light' : ''; ?>"
                 <?php echo (!$img_id && $hex) ? 'style="background:' . esc_attr($hex) . '"' : ''; ?>>
              <?php if ($img_id) :
                echo wp_get_attachment_image($img_id, 'large', false, ['class' => 'bn-strip__img', 'loading' => 'lazy', 'alt' => '']);
              else : ?>
                <span class="bn-strip__hex"><?php echo esc_html(strtoupper($hex)); ?></span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($title) : ?>
    <?php if ($url) : ?>
      <a class="bn-strip__chip" href="<?php echo esc_url($url); ?>"
         target="<?php echo esc_attr($tgt); ?>"<?php echo $tgt === '_blank' ? ' rel="noopener"' : ''; ?>>
        <?php echo esc_html($title); ?>
      </a>
    <?php else : ?>
      <span class="bn-strip__chip"><?php echo esc_html($title); ?></span>
    <?php endif; ?>
  <?php endif; ?>

  <script>
    (function () {
      var el = document.currentScript.closest('.bn-strip');
      if (!el) return;

      // Numera los ítems para escalonar el fade (los primeros 8 son los visibles)
      el.querySelectorAll('.bn-strip__group').forEach(function (g) {
        g.querySelectorAll('.bn-strip__item').forEach(function (it, i) {
          it.style.setProperty('--c', Math.min(i, 7));
        });
      });

      if (!('IntersectionObserver' in window)) return;
      el.classList.add('is-armed');

      // Entra en pantalla: fade y movimiento. Sale: se reinicia.
      new IntersectionObserver(function (entries) {
        var e = entries[0];
        if (e.isIntersecting && e.intersectionRatio >= 0.2) {
          el.classList.add('is-visible');
        } else if (!e.isIntersecting) {
          el.classList.remove('is-visible');
        }
      }, { threshold: [0, 0.2] }).observe(el);
    })();
  </script>
</div>