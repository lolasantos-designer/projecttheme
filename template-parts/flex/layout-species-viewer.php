<?php
$specs = get_sub_field('specimens');
if (!$specs) { return; }

// Convierte un texto con códigos hex (uno por línea o separados por comas) en una lista limpia
$parse_hex = function ($raw) {
  $out = [];
  foreach (preg_split('/[\s,;]+/', (string) $raw, -1, PREG_SPLIT_NO_EMPTY) as $token) {
    $c = sanitize_hex_color('#' . ltrim($token, '#'));
    if ($c) { $out[] = strtoupper($c); }
  }
  return $out;
};

$icon_copy = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><rect x="5" y="5" width="8.5" height="8.5" rx="1.5"/><path d="M3 10.5V4.5A1.5 1.5 0 0 1 4.5 3H10.5"/></svg>';
$icon_dl   = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M8 2v8M4.5 7 8 10.5 11.5 7M3 13.5h10"/></svg>';

// Tarjeta de paleta (sirve para la primaria y la secundaria)
$render_palette = function ($colors, $label, $class) use ($icon_copy) {
  if (!$colors) { return; } ?>
  <div class="bn-sp__card bn-sp__palette <?php echo esc_attr($class); ?>">
    <div class="bn-sp__swatches">
      <?php foreach (array_chunk($colors, 5) as $group) : ?>
        <div class="bn-sp__group">
          <?php foreach ($group as $hex) : ?>
            <div class="bn-sp__swatch" data-hex="<?php echo esc_attr($hex); ?>">
              <span class="bn-sp__dot" style="background: <?php echo esc_attr($hex); ?>"></span>
              <span class="bn-sp__hex"><?php echo esc_html($hex); ?></span>
              <button type="button" class="bn-sp__copy" aria-label="Copy <?php echo esc_attr($hex); ?>"><?php echo $icon_copy; ?></button>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <p class="bn-sp__label"><?php echo esc_html($label); ?></p>
  </div>
<?php };
?>
<div class="bn-sp">

  <!-- Carrusel + barra de control -->
  <div class="bn-sp__stage">
    <div class="bn-sp__carousel" tabindex="0" aria-label="Species viewer">
      <?php foreach ($specs as $i => $sp) :
        $state = $i === 0 ? ' is-active' : ($i === 1 ? ' is-next' : ''); ?>
        <div class="bn-sp__slide<?php echo $state; ?>" <?php echo $i === 0 ? '' : 'aria-hidden="true"'; ?>>
          <?php echo wp_get_attachment_image($sp['sp_image'] ?? 0, 'full', false, ['class' => 'bn-sp__img', 'alt' => $sp['sp_name'] ?? '', 'draggable' => 'false']); ?>
        </div>
      <?php endforeach; ?>
      <p class="bn-sp__hint">
        <?php if (count($specs) > 1) : ?><span class="bn-sp__hint-d">scroll for more!</span><?php endif; ?>
        <span class="bn-sp__hint-m"><?php echo count($specs) > 1 ? 'swipe for more · pinch to zoom' : 'pinch to zoom'; ?></span>
      </p>
    </div>

    <div class="bn-sp__tools" role="group" aria-label="Viewer controls">
      <div class="bn-sp__tgroup">
        <span class="bn-sp__tlabel">Zoom</span>
        <button type="button" class="bn-sp__btn" data-sp="zoom-in" aria-label="Zoom in">
          <svg viewBox="0 0 16 16" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M8 3v10M3 8h10"/></svg>
        </button>
        <span class="bn-sp__level" data-sp="level">100%</span>
        <button type="button" class="bn-sp__btn" data-sp="zoom-out" aria-label="Zoom out">
          <svg viewBox="0 0 16 16" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M3 8h10"/></svg>
        </button>
      </div>

      <span class="bn-sp__tdivider"></span>

      <div class="bn-sp__tgroup">
        <button type="button" class="bn-sp__btn" data-sp="prev" aria-label="Previous species">
          <svg viewBox="0 0 16 16" width="10" height="10" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>
        </button>
        <span class="bn-sp__count" data-sp="count">1 / <?php echo count($specs); ?></span>
        <button type="button" class="bn-sp__btn" data-sp="next" aria-label="Next species">
          <svg viewBox="0 0 16 16" width="10" height="10" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M6 3l5 5-5 5"/></svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Una "ficha" por especie: solo se ve la activa -->
  <?php foreach ($specs as $i => $sp) :
    $primary   = $parse_hex($sp['sp_primary'] ?? '');
    $secondary = $parse_hex($sp['sp_secondary'] ?? '');
    $textures  = !empty($sp['sp_textures']) ? $sp['sp_textures'] : [];
  ?>
    <div class="bn-sp__panel<?php echo $i === 0 ? ' is-active' : ''; ?>">

      <div class="bn-sp__info">
        <div class="bn-sp__card bn-sp__text">
          <h2 class="bn-sp__name"><?php echo esc_html($sp['sp_name'] ?? ''); ?></h2>
          <p class="bn-sp__latin"><?php echo esc_html($sp['sp_latin'] ?? ''); ?></p>
          <p class="bn-sp__desc"><?php echo nl2br(esc_html($sp['sp_text'] ?? '')); ?></p>
        </div>
        <?php $render_palette($primary, 'Primary Color Palette', 'bn-sp__palette--primary'); ?>
      </div>

      <div class="bn-sp__rest">
        <?php $render_palette($secondary, 'Secondary Color Palettes', 'bn-sp__palette--secondary'); ?>

        <?php if ($textures) : ?>
          <div class="bn-sp__card bn-sp__textures">
            <div class="bn-sp__tex-grid">
              <?php foreach ($textures as $tid) :
                $url = wp_get_attachment_url($tid);
                if (!$url) { continue; } ?>
                <figure class="bn-sp__tex" data-full="<?php echo esc_url($url); ?>">
                  <?php echo wp_get_attachment_image($tid, 'large', false, ['class' => 'bn-sp__tex-img', 'loading' => 'lazy', 'alt' => '']); ?>
                  <button type="button" class="bn-sp__tex-open" aria-label="View image larger"></button>
                  <a class="bn-sp__dl" href="<?php echo esc_url($url); ?>" download aria-label="Download image"><?php echo $icon_dl; ?></a>
                </figure>
              <?php endforeach; ?>
            </div>
            <p class="bn-sp__label">Textures &amp; Patterns</p>
          </div>
        <?php endif; ?>
      </div>

    </div>
  <?php endforeach; ?>

  <!-- Script 1: carrusel, zoom, copiar hex -->
  <script>
    (function () {
      var root = document.currentScript.closest('.bn-sp');
      if (!root) return;

      var carousel = root.querySelector('.bn-sp__carousel');
      var slides = root.querySelectorAll('.bn-sp__slide');
      var panels = root.querySelectorAll('.bn-sp__panel');
      var hintD = root.querySelector('.bn-sp__hint-d');
      var q = function (n) { return root.querySelector('[data-sp="' + n + '"]'); };
      var prev = q('prev'), next = q('next'), zin = q('zoom-in'), zout = q('zoom-out');
      var level = q('level'), count = q('count');

      var n = slides.length, i = 0;
      var z = 1, x = 0, y = 0;
      var STEP = 0.5, CAP = 3;            // cuánto sube cada clic, y el tope absoluto (300 %)

      function img() { return slides[i].querySelector('.bn-sp__img'); }
      function lim(v, m) { return Math.max(-m, Math.min(m, v)); }

      // Zoom máximo fijo: 300 %
      function maxZoom() { return CAP; }

      function limits() {
        var el = img();
        return el ? { mx: el.offsetWidth * (z - 1) / 2, my: el.offsetHeight * (z - 1) / 2 } : { mx: 0, my: 0 };
      }

      function applyZoom() {
        var l = limits();
        x = lim(x, l.mx);
        y = lim(y, l.my);
        var el = img();
        if (el) el.style.transform = 'translate(' + x + 'px,' + y + 'px) scale(' + z + ')';
        level.textContent = Math.round(z * 100) + '%';
        zin.disabled = z >= maxZoom();
        zout.disabled = z <= 1;
        carousel.classList.toggle('is-zoomed', z > 1);
      }
      function setZoom(v) {
        z = Math.max(1, Math.min(maxZoom(), Math.round(v * 100) / 100));
        if (z === 1) { x = 0; y = 0; }
        applyZoom();
      }

      function render() {
        slides.forEach(function (s, k) {
          var d = k - i;
          s.classList.toggle('is-active', d === 0);
          s.classList.toggle('is-next', d === 1);
          s.classList.toggle('is-prev', d === -1);
          s.classList.toggle('is-before', d < -1);
          s.setAttribute('aria-hidden', d === 0 ? 'false' : 'true');
        });
        panels.forEach(function (p, k) { p.classList.toggle('is-active', k === i); });
        prev.disabled = i === 0;
        next.disabled = i === n - 1;
        count.textContent = (i + 1) + ' / ' + n;
        if (hintD) hintD.classList.toggle('is-hidden', i === n - 1);
        applyZoom();
      }
      function go(k) {
        if (k < 0 || k >= n || k === i) return;
        var old = img();
        if (old) old.style.transform = '';
        i = k; z = 1; x = 0; y = 0;
        render();
      }

      // Botones
      prev.addEventListener('click', function () { go(i - 1); });
      next.addEventListener('click', function () { go(i + 1); });
      zin.addEventListener('click', function () { setZoom(z + STEP); });
      zout.addEventListener('click', function () { setZoom(z - STEP); });

      // Clic en la especie chiquita del costado: te lleva a ella
      slides.forEach(function (s, k) {
        s.addEventListener('click', function () { if (k !== i) go(k); });
      });

      // Doble clic: acerca / vuelve
      var lastTouch = 0;
      carousel.addEventListener('dblclick', function (e) {
        if (Date.now() - lastTouch < 700) return;     // el dedo ya lo resolvió con el doble toque
        if (e.target.closest('.is-next, .is-prev')) return;
        setZoom(z > 1 ? 1 : 2);
      });

      // Rueda: pellizco del trackpad (o Cmd + rueda) = zoom. Scroll horizontal = cambiar de especie.
      var wheelLock = false;
      carousel.addEventListener('wheel', function (e) {
        if (e.ctrlKey || e.metaKey) {
          e.preventDefault();
          setZoom(z - e.deltaY * 0.01);
          return;
        }
        if (z === 1 && Math.abs(e.deltaX) > Math.abs(e.deltaY) && Math.abs(e.deltaX) > 4) {
          e.preventDefault();
          if (wheelLock || Math.abs(e.deltaX) < 20) return;
          wheelLock = true;
          go(i + (e.deltaX > 0 ? 1 : -1));
          setTimeout(function () { wheelLock = false; }, 800);
        }
      }, { passive: false });

      // Con zoom, mover el mouse por la tarjeta desplaza la zona acercada
      var drag = null;
      carousel.addEventListener('pointermove', function (e) {
        if (z <= 1) return;
        var l = limits();
        if (e.pointerType === 'mouse') {
          var r = carousel.getBoundingClientRect();
          x = (0.5 - (e.clientX - r.left) / r.width) * 2 * l.mx;
          y = (0.5 - (e.clientY - r.top) / r.height) * 2 * l.my;
          applyZoom();
        } else if (drag) {
          x = drag.ox + (e.clientX - drag.sx);
          y = drag.oy + (e.clientY - drag.sy);
          applyZoom();
        }
      });

      // Celular: arrastrar con el dedo (con zoom mueve la imagen; sin zoom cambia de especie)
      carousel.addEventListener('pointerdown', function (e) {
        if (e.pointerType === 'mouse' || e.target.closest('.is-next, .is-prev')) return;
        drag = { sx: e.clientX, sy: e.clientY, ox: x, oy: y };
        carousel.setPointerCapture(e.pointerId);
        carousel.classList.add('is-dragging');
      });
      carousel.addEventListener('pointerup', function (e) {
        if (!drag) return;
        var dx = e.clientX - drag.sx;
        drag = null;
        carousel.classList.remove('is-dragging');
        if (z === 1 && Math.abs(dx) > 50) go(i + (dx < 0 ? 1 : -1));
      });
      carousel.addEventListener('pointercancel', function () {
        drag = null;
        carousel.classList.remove('is-dragging');
      });

      // Celular: pellizcar con dos dedos = zoom, doble toque = acerca / vuelve
      var pts = {}, pinch = null, tapT = 0, tapX = 0, tapY = 0, down = null;
      function twoPts() {
        var k = Object.keys(pts);
        return k.length === 2 ? [pts[k[0]], pts[k[1]]] : null;
      }
      carousel.addEventListener('pointerdown', function (e) {
        if (e.pointerType !== 'touch') return;
        pts[e.pointerId] = { x: e.clientX, y: e.clientY };
        down = { x: e.clientX, y: e.clientY, t: Date.now() };
        var p = twoPts();
        if (p) {
          pinch = { d: Math.hypot(p[0].x - p[1].x, p[0].y - p[1].y), z: z };
          drag = null;
          down = null;
          carousel.classList.add('is-dragging');
        }
      });
      carousel.addEventListener('pointermove', function (e) {
        if (e.pointerType !== 'touch' || !pts[e.pointerId]) return;
        pts[e.pointerId] = { x: e.clientX, y: e.clientY };
        var p = twoPts();
        if (pinch && p) {
          var d = Math.hypot(p[0].x - p[1].x, p[0].y - p[1].y);
          setZoom(pinch.z * d / pinch.d);
        }
      });
      function endTouch(e) {
        if (e.pointerType !== 'touch') return;
        delete pts[e.pointerId];
        if (Object.keys(pts).length < 2) pinch = null;
        if (!Object.keys(pts).length) carousel.classList.remove('is-dragging');
      }
      carousel.addEventListener('pointerup', function (e) {
        if (e.pointerType === 'touch' && down && !pinch) {
          var moved = Math.hypot(e.clientX - down.x, e.clientY - down.y);
          if (moved < 12 && Date.now() - down.t < 300 && !e.target.closest('.is-next, .is-prev')) {
            var now = Date.now();
            if (now - tapT < 350 && Math.hypot(e.clientX - tapX, e.clientY - tapY) < 40) {
              lastTouch = now;
              setZoom(z > 1 ? 1 : 2);
              tapT = 0;
            } else {
              tapT = now; tapX = e.clientX; tapY = e.clientY;
            }
          }
        }
        down = null;
        endTouch(e);
      });
      carousel.addEventListener('pointercancel', endTouch);
      // Que el navegador no haga zoom de página al pellizcar sobre la especie
      carousel.addEventListener('touchmove', function (e) {
        if (e.touches.length > 1) e.preventDefault();
      }, { passive: false });
      carousel.addEventListener('gesturestart', function (e) { e.preventDefault(); });

      // Teclado
      carousel.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowRight') go(i + 1);
        else if (e.key === 'ArrowLeft') go(i - 1);
        else if (e.key === '+' || e.key === '=') setZoom(z + STEP);
        else if (e.key === '-') setZoom(z - STEP);
        else if (e.key === '0') setZoom(1);
      });

      // Copiar el hex con el botoncito de cada color
      root.querySelectorAll('.bn-sp__copy').forEach(function (b) {
        b.addEventListener('click', function () {
          var sw = b.closest('.bn-sp__swatch');
          var hex = sw.getAttribute('data-hex');
          var label = sw.querySelector('.bn-sp__hex');
          function done() {
            label.textContent = 'Copied';
            setTimeout(function () { label.textContent = hex; }, 1200);
          }
          if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(hex).then(done);
          } else {
            var t = document.createElement('textarea');
            t.value = hex; document.body.appendChild(t); t.select();
            try { document.execCommand('copy'); } catch (err) {}
            document.body.removeChild(t); done();
          }
        });
      });

      render();
    })();
  </script>

  <!-- Script 2: visor a pantalla completa para las texturas -->
  <script>
    (function () {
      var root = document.currentScript.closest('.bn-sp');
      if (!root) return;

      var ICON_DL = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M8 2v8M4.5 7 8 10.5 11.5 7M3 13.5h10"/></svg>';
      var ICON_X  = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M3.5 3.5l9 9M12.5 3.5l-9 9"/></svg>';
      var ICON_L  = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M10 3 5 8l5 5"/></svg>';
      var ICON_R  = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M6 3l5 5-5 5"/></svg>';

      var lb = null, track, countEl, dlEl, prevBtn, nextBtn;
      var urls = [], idx = 0, lastFocus = null, wheelLock = false, x0 = null;

      function build() {
        lb = document.createElement('div');
        lb.className = 'bn-lb';
        lb.setAttribute('role', 'dialog');
        lb.setAttribute('aria-modal', 'true');
        lb.setAttribute('aria-label', 'Image viewer');
        lb.innerHTML =
          '<div class="bn-lb__bar">' +
            '<span class="bn-lb__count"></span>' +
            '<div class="bn-lb__actions">' +
              '<a class="bn-lb__dl" href="#" download>' + ICON_DL + '<span>Download</span></a>' +
              '<button type="button" class="bn-lb__close" aria-label="Close">' + ICON_X + '</button>' +
            '</div>' +
          '</div>' +
          '<div class="bn-lb__viewport"><div class="bn-lb__track"></div></div>' +
          '<button type="button" class="bn-lb__nav bn-lb__nav--prev" aria-label="Previous image">' + ICON_L + '</button>' +
          '<button type="button" class="bn-lb__nav bn-lb__nav--next" aria-label="Next image">' + ICON_R + '</button>';
        document.body.appendChild(lb);

        track   = lb.querySelector('.bn-lb__track');
        countEl = lb.querySelector('.bn-lb__count');
        dlEl    = lb.querySelector('.bn-lb__dl');
        prevBtn = lb.querySelector('.bn-lb__nav--prev');
        nextBtn = lb.querySelector('.bn-lb__nav--next');

        lb.querySelector('.bn-lb__close').addEventListener('click', close);
        prevBtn.addEventListener('click', function () { show(idx - 1); });
        nextBtn.addEventListener('click', function () { show(idx + 1); });

        // Clic en el fondo (fuera de la foto) cierra
        lb.querySelector('.bn-lb__viewport').addEventListener('click', function (e) {
          if (e.target.tagName !== 'IMG') { close(); return; }
          var j = Array.prototype.indexOf.call(track.children, e.target.parentNode);
          if (j > -1 && j !== idx) show(j);          // tocar una de al lado la trae al frente
        });

        // Scroll (rueda o trackpad) para pasar de una foto a otra
        lb.addEventListener('wheel', function (e) {
          e.preventDefault();
          var d = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
          if (wheelLock || Math.abs(d) < 12) return;
          wheelLock = true;
          show(idx + (d > 0 ? 1 : -1));
          setTimeout(function () { wheelLock = false; }, 450);
        }, { passive: false });

        // Deslizar con el dedo
        lb.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
        lb.addEventListener('touchend', function (e) {
          if (x0 === null) return;
          var dx = e.changedTouches[0].clientX - x0;
          x0 = null;
          if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
        }, { passive: true });

        // Teclado
        document.addEventListener('keydown', function (e) {
          if (!lb.classList.contains('is-open')) return;
          if (e.key === 'Escape') close();
          else if (e.key === 'ArrowRight') show(idx + 1);
          else if (e.key === 'ArrowLeft') show(idx - 1);
        });
      }

      function show(k) {
        idx = Math.max(0, Math.min(urls.length - 1, k));
        var imgs = track.querySelectorAll('img');
        [idx - 1, idx, idx + 1].forEach(function (j) {   // la actual y las vecinas: miniatura ya visible, la grande entra al terminar de cargar
          var im = imgs[j];
          if (!im || im.getAttribute('data-ready')) return;
          im.setAttribute('data-ready', '1');
          var full = im.getAttribute('data-src');
          if (!im.getAttribute('src')) { im.src = full; return; }
          var pre = new Image();
          pre.onload = function () { im.src = full; };
          pre.src = full;
        });
        for (var q = 0; q < track.children.length; q++) {
          track.children[q].classList.toggle('is-active', q === idx);
        }
        track.style.transform = 'translateX(' + (-idx * 100) + '%)';
        countEl.textContent = (idx + 1) + ' / ' + urls.length;
        dlEl.href = urls[idx];
        prevBtn.disabled = idx === 0;
        nextBtn.disabled = idx === urls.length - 1;
      }

      function open(list, start, thumbs) {
        if (!lb) build();
        urls = list;
        track.innerHTML = '';
        urls.forEach(function (u, n) {
          var s = document.createElement('div');
          s.className = 'bn-lb__slide';
          var im = document.createElement('img');
          im.alt = ''; im.draggable = false; im.setAttribute('data-src', u);
          if (thumbs && thumbs[n]) im.src = thumbs[n];
          s.appendChild(im);
          track.appendChild(s);
        });
        lastFocus = document.activeElement;
        document.documentElement.classList.add('bn-lb-open');
        track.style.transition = 'none';
        show(start);
        track.offsetWidth;                       // fuerza el cálculo para que no se anime la apertura
        track.style.transition = '';
        lb.classList.add('is-open');
        lb.querySelector('.bn-lb__close').focus();
      }

      function close() {
        lb.classList.remove('is-open');
        document.documentElement.classList.remove('bn-lb-open');
        if (lastFocus && lastFocus.focus) lastFocus.focus();
      }

      root.addEventListener('click', function (e) {
        var b = e.target.closest('.bn-sp__tex-open');
        if (!b) return;
        var fig = b.closest('.bn-sp__tex');
        var figs = [].slice.call(fig.parentNode.children);
        open(
          figs.map(function (f) { return f.getAttribute('data-full'); }),
          figs.indexOf(fig),
          figs.map(function (f) { var i = f.querySelector('img'); return i ? (i.currentSrc || i.src) : ''; })
        );
      });
    })();
  </script>
</div>