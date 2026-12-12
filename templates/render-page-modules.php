<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

while (have_rows('page_modules')) : the_row();

  // Section-Optionen 
  $opts = [
    'name'       => get_row_layout(),
    'container'  => get_sub_field('container') ?: 'container-lg',
    'padding_y'  => get_sub_field('padding_y') ?: 'py-5',
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];
  // El hero va a ancho completo, sin contenedor ni padding
  if (get_row_layout() === 'hero_gradient') {
    $opts['container'] = 'none';
    $opts['padding_y'] = 'py-0';
  }
  // Las páginas legales también van a ancho completo (el layout trae su propio margen)
  if (get_row_layout() === 'legal_text') {
    $opts['container'] = 'none';
    $opts['padding_y'] = 'py-0';
  }
  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (function_exists('section_open')) {
    section_open($opts);
  } else {
    $name = $opts['name'];
    $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
    $cont = $opts['container'];
    $py   = $opts['padding_y'];
    echo '<section'.$id.' class="'.$name.' '.$py.'">';
    if ($cont !== 'none') echo '<div class="'.$cont.'">';
  }

  switch (get_row_layout()) {
    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'project_highlight':
      get_template_part('template-parts/flex/layout', 'project-highlight'); break;

    case 'hero_gradient':
      get_template_part('template-parts/flex/layout', 'hero-gradient'); break;

    case 'quote_box':
      get_template_part('template-parts/flex/layout', 'quote-box'); break;

    case 'tile_mosaic':
      get_template_part('template-parts/flex/layout', 'tile-mosaic'); break;

    case 'species':
      get_template_part('template-parts/flex/layout', 'species'); break;

    case 'swatch_strip':
      get_template_part('template-parts/flex/layout', 'swatch-strip'); break;

    case 'species_page_title':
      get_template_part('template-parts/flex/layout', 'species-page-title'); break;

    case 'species_viewer':
      get_template_part('template-parts/flex/layout', 'species-viewer'); break;

    case 'visual_resources':
      get_template_part('template-parts/flex/layout', 'visual-resources'); break;

    case 'about_intro':
      get_template_part('template-parts/flex/layout', 'about-intro'); break;

    case 'about_why':
      get_template_part('template-parts/flex/layout', 'about-why'); break;

    case 'about_creator':
      get_template_part('template-parts/flex/layout', 'about-creator'); break;

    case 'legal_text':
      get_template_part('template-parts/flex/layout', 'legal-text'); break;

  }

  if (function_exists('section_close')) {
    section_close($opts);
  } else {
    if ($opts['container'] !== 'none') echo '</div>';
    echo '</section>';
  }

    // Hero y Tile Mosaic van a ancho completo, sin contenedor ni padding
if (in_array(get_row_layout(), ['hero_gradient', 'tile_mosaic', 'species', 'swatch_strip', 'species_page_title', 'species_viewer', 'visual_resources', 'about_intro', 'about_why', 'about_creator', 'legal_text'], true)) { $opts['container']='none'; $opts['padding_y']='py-0'; }
    $opts['padding_y'] = 'py-0';
endwhile;