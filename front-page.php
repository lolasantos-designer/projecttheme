<?php get_header(); ?>

<section class="hero-gradient">
  <div class="hero-gradient__bg"></div>
  <div class="hero-gradient__grain"></div>

  <div class="hero-gradient__top">
    <span>Tiny Species Edition</span>
    <span>Inhance your visuals</span>
    <span>Inspire yourself</span>
  </div>

  <div class="hero-gradient__bottom">
    <div class="hero-gradient__title-wrap">
      <img class="hero-gradient__logo"
           src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>"
           alt="ByNature">
      <img class="hero-gradient__badge"
           src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/tinyedition.svg' ); ?>"
           alt="TinyEdition">
    </div>

    <ul class="hero-gradient__list">
      <li>Colors</li>
      <li>Patterns</li>
      <li>Textures</li>
    </ul>
  </div>
</section>

<?php get_footer(); ?>
