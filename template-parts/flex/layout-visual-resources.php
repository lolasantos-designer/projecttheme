<?php
$title = trim((string) get_sub_field('vr_title'));
if ($title === '') { $title = 'Visual Resources'; }

// Convierte un texto con códigos hex en una lista limpia
$parse_hex = function ($raw) {
  $out = [];
  foreach (preg_split('/[\s,;]+/', (string) $raw, -1, PREG_SPLIT_NO_EMPTY) as $token) {
    $c = sanitize_hex_color('#' . ltrim($token, '#'));
    if ($c) { $out[] = strtoupper($c); }
  }
  return $out;
};

// Busca una página por su slug y devuelve las especies de su bloque "Species Viewer"
$get_specimens = function (array $slugs) {
  $pid = 0;
  foreach ($slugs as $slug) {
    $p = get_page_by_path($slug);
    if ($p) { $pid = $p->ID; break; }
  }
  if (!$pid) { return []; }
  $mods = get_field('page_modules', $pid);
  if (!is_array($mods)) { return []; }
  foreach ($mods as $m) {
    if (($m['acf_fc_layout'] ?? '') === 'species_viewer' && !empty($m['specimens'])) {
      return $m['specimens'];
    }
  }
  return [];
};

// Orden: una especie de cada página, y así sucesivamente (mezcla colores y texturas)
$groups = [
  $get_specimens(['terrestrial', 'terrestrial-species', 'species/terrestrial']),
  $get_specimens(['aerial', 'aerial-species', 'species/aerial']),
  $get_specimens(['aquatic', 'aquatic-species', 'species/aquatic']),
];

$max = 0;
foreach ($groups as $g) { $max = max($max, count($g)); }

$colors   = [];
$textures = [];
for ($k = 0; $k < $max; $k++) {
  foreach ($groups as $g) {
    if (!isset($g[$k])) { continue; }
    $sp = $g[$k];
    foreach ($parse_hex($sp['sp_primary'] ?? '') as $h) { $colors[] = $h; }
    foreach ($parse_hex($sp['sp_secondary'] ?? '') as $h) { $colors[] = $h; }
    foreach ((array) ($sp['sp_textures'] ?? []) as $tid) {
      if ($tid) { $textures[] = $tid; }
    }
  }
}

$icon_copy = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true"><rect x="5" y="5" width="8.5" height="8.5" rx="1.5"/><path d="M3 10.5V4.5A1.5 1.5 0 0 1 4.5 3H10.5"/></svg>';
$icon_dl   = '<svg viewBox="0 0 16 16" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true"><path d="M8 2v8M4.5 7 8 10.5 11.5 7M3 13.5h10"/></svg>';
?>
<div class="bn-vr">

  <div class="bn-vr__head">
    <h1 class="bn-vr__title"><?php echo esc_html($title); ?></h1>
    <div class="bn-vr__index" role="navigation" aria-label="Page sections">
      <a href="#bn-colors">Colors</a>
      <a href="#bn-textures">Textures</a>
      <a href="#bn-textures">Patterns</a>
    </div>
  </div>

  <?php if (!$colors && !$textures && current_user_can('edit_pages')) : ?>
    <p class="bn-vr__notice">Visual Resources: no species data found. Check that the pages Terrestrial, Aerial and Aquatic exist (slugs: terrestrial, aerial, aquatic) and have a Species Viewer with species loaded. (Only admins see this message.)</p>
  <?php endif; ?>

  <?php if ($colors) : ?>
    <div class="bn-vr__card" id="bn-colors">
      <h2 class="bn-vr__h2">Colors</h2>
      <?php foreach (array_chunk($colors, 10) as $row) : ?>
        <div class="bn-vr__row" data-fade>
          <?php foreach (array_chunk($row, 5) as $group) : ?>
            <div class="bn-vr__group">
              <?php foreach ($group as $hex) : ?>
                <div class="bn-vr__swatch" data-hex="<?php echo esc_attr($hex); ?>">
                  <span class="bn-vr__dot" style="background: <?php echo esc_attr($hex); ?>"></span>
                  <span class="bn-vr__hex"><?php echo esc_html($hex); ?></span>
                  <button type="button" class="bn-vr__copy" aria-label="Copy <?php echo esc_attr($hex); ?>"><?php echo $icon_copy; ?></button>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <?php if ($textures) : ?>
    <div class="bn-vr__card" id="bn-textures">
      <h2 class="bn-vr__h2">Textures and Patterns</h2>
      <div class="bn-vr__tex-grid">
        <?php foreach ($textures as $tid) :
          $url = wp_get_attachment_url($tid);
          if (!$url) { continue; } ?>
          <figure class="bn-vr__tex" data-fade data-full="<?php echo esc_url($url); ?>">
            <?php echo wp_get_attachment_image($tid, 'medium_large', false, ['class' => 'bn-vr__tex-img', 'loading' => 'lazy', 'alt' => '']); ?>
            <button type="button" class="bn-vr__tex-open" aria-label="View image larger"></button>
            <a class="bn-vr__dl" href="<?php echo esc_url($url); ?>" download aria-label="Download image"><?php echo $icon_dl; ?></a>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <script>
    (function () {
      var root = document.currentScript.closest('.bn-vr');
      if (!root) return;

      /* ---------- Aparición con el scroll (se repite al volver a entrar) ---------- */
      var items = root.querySelectorAll('[data-fade]');
      var grid = root.querySelector('.bn-vr__tex-grid');
      items.forEach(function (el, i) {
        el.style.setProperty('--c', el.classList.contains('bn-vr__tex') ? (i % 4) : 0);
        el.classList.add('is-armed');
      });
      if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
          entries.forEach(function (e) {
            if (e.isIntersecting) e.target.classList.add('is-visible');
            else e.target.classList.remove('is-visible');
          });
        }, { threshold: 0.12 });
        items.forEach(function (el) { io.observe(el); });
      } else {
        items.forEach(function (el) { el.classList.add('is-visible'); });
      }

      /* ---------- Links del índice con scroll suave ---------- */
      root.querySelectorAll('.bn-vr__index a').forEach(function (a) {
        a.addEventListener('click', function (e) {
          var t = document.querySelector(a.getAttribute('href'));
          if (!t) return;
          e.preventDefault();
          t.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
      });

      /* ---------- Copiar hex ---------- */
      root.querySelectorAll('.bn-vr__copy').forEach(function (b) {
        b.addEventListener('click', function () {
          var sw = b.closest('.bn-vr__swatch');
          var hex = sw.getAttribute('data-hex');
          var label = sw.querySelector('.bn-vr__hex');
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

      /* ---------- Visor de texturas (mismo que en las especies) ---------- */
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

        lb.querySelector('.bn-lb__viewport').addEventListener('click', function (e) {
          if (e.target.tagName !== 'IMG') { close(); return; }
          var j = Array.prototype.indexOf.call(track.children, e.target.parentNode);
          if (j > -1 && j !== idx) show(j);          // tocar una de al lado la trae al frente
        });

        lb.addEventListener('wheel', function (e) {
          e.preventDefault();
          var d = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
          if (wheelLock || Math.abs(d) < 12) return;
          wheelLock = true;
          show(idx + (d > 0 ? 1 : -1));
          setTimeout(function () { wheelLock = false; }, 450);
        }, { passive: false });

        lb.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
        lb.addEventListener('touchend', function (e) {
          if (x0 === null) return;
          var dx = e.changedTouches[0].clientX - x0;
          x0 = null;
          if (Math.abs(dx) > 50) show(idx + (dx < 0 ? 1 : -1));
        }, { passive: true });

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
        track.offsetWidth;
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
        var b = e.target.closest('.bn-vr__tex-open');
        if (!b) return;
        var fig = b.closest('.bn-vr__tex');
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