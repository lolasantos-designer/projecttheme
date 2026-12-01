<?php
/**
 * Tile Mosaic: carrusel infinito de fotos y colores (derecha → izquierda)
 * Campos: mosaic_items (repeater → item_image, item_color)
 * Los elementos se acomodan de a 3 por columna. Las columnas pares bajan un poco.
 */
$items = get_sub_field('mosaic_items');
if (!$items) { return; }
$cols = max(1, (int) ceil(count($items) / 3));
?>

<div class="bn-mosaic" style="--cols: <?php echo $cols; ?>">
  <div class="bn-mosaic__inner">
    <div class="bn-mosaic__track">

      <?php foreach ([false, true] as $is_clone) : // el 2º grupo es una copia para el loop ?>
        <div class="bn-mosaic__group"<?php echo $is_clone ? ' aria-hidden="true"' : ''; ?>>

          <?php foreach ($items as $item) :
            $img_id = $item['item_image'];
            $color  = sanitize_hex_color($item['item_color']);
            $light  = false;

            if (!$img_id && $color) {
              $h = ltrim($color, '#');
              if (strlen($h) === 3) { $h = $h[0].$h[0].$h[1].$h[1].$h[2].$h[2]; }
              $lum   = (0.299 * hexdec(substr($h, 0, 2)) + 0.587 * hexdec(substr($h, 2, 2)) + 0.114 * hexdec(substr($h, 4, 2))) / 255;
              $light = $lum > 0.6;   // color claro → texto oscuro
            }

            $classes = 'bn-mosaic__item' . ($light ? ' is-light' : '');
            $style   = (!$img_id && $color) ? ' style="background-color:' . esc_attr($color) . '"' : '';
            $attr    = ['class' => 'bn-mosaic__img', 'loading' => 'lazy'];
            if ($is_clone) { $attr['alt'] = ''; }
          ?>
            <div class="<?php echo esc_attr($classes); ?>"<?php echo $style; ?>>
              <?php if ($img_id) : ?>
                <?php echo wp_get_attachment_image($img_id, 'large', false, $attr); ?>
              <?php elseif ($color) : ?>
                <span class="bn-mosaic__hex"><?php echo esc_html(strtoupper($color)); ?></span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>

        </div>
      <?php endforeach; ?>

    </div>
  </div>
    <script>
    (function () {
      var el = document.currentScript.closest('.bn-mosaic');
      if (!el) return;

      // Numera las columnas para escalonar el fade (las primeras 8 son las visibles)
      el.querySelectorAll('.bn-mosaic__group').forEach(function (g) {
        g.querySelectorAll('.bn-mosaic__item').forEach(function (it, i) {
          it.style.setProperty('--c', Math.min(Math.floor(i / 3), 7));
        });
      });

      if (!('IntersectionObserver' in window)) return;
      el.classList.add('is-armed');

      // Entra en pantalla: activa el fade y el movimiento. Sale: se reinicia.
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