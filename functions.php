<?php

// CPT TAXONOMY

include( 'configure/cpt-taxonomy.php' );

// Utilities

include( 'configure/utilities.php' );

// CONFIG

include( 'configure/configure.php' );

// EDITOR

include( 'configure/editor.php' );

// JAVASCRIPT & CSS

include( 'configure/js-css.php' );

// SHORTCODES

include( 'configure/shortcodes.php' );

// ACF

include( 'configure/acf.php' );

// PLUGIN SETUP

include( 'configure/plugins.php' );

// HOOKS ADMIN

if(is_admin()) {
	include( 'configure/admin.php' );
}

/* Contraste automático del texto hex sobre los colores (accesibilidad) */
add_action('wp_footer', function () { ?>
<script>
(function () {
  function lin(c) {
    c = c / 255;
    return c <= 0.03928 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
  }
  function lum(rgb) {
    return 0.2126 * lin(rgb[0]) + 0.7152 * lin(rgb[1]) + 0.0722 * lin(rgb[2]);
  }
  function parse(str) {
    var m = str.match(/[\d.]+/g);
    if (!m || m.length < 3) return null;
    return [+m[0], +m[1], +m[2], m.length > 3 ? +m[3] : 1];
  }
  function bgOf(el) {
    while (el && el.nodeType === 1) {
      var rgb = parse(getComputedStyle(el).backgroundColor);
      if (rgb && rgb[3] > 0.5) return rgb;
      el = el.parentElement;
    }
    return [255, 255, 255, 1];
  }
  var HEX = /^#[0-9a-f]{3,8}$/i;
  function apply() {
    document.querySelectorAll('body *:not(script):not(style)').forEach(function (el) {
      if (el.children.length) return;
      var t = (el.textContent || '').trim();
      if (!HEX.test(t)) return;
      var L = lum(bgOf(el));
      var onWhite = 1.05 / (L + 0.05);
      var onBlack = (L + 0.05) / 0.05;
      el.style.setProperty('color', onBlack >= onWhite ? '#000' : '#fff', 'important');
    });
  }
  apply();
  window.addEventListener('load', apply);
})();
</script>
<?php }, 99);