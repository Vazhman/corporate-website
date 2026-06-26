<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="site-header">
  <nav class="nav-inner">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-logo">
      Accord<span>Group</span>
    </a>

    <div class="nav-links">
      <a href="/services/">Services</a>
      <a href="/case-studies/">Case Studies</a>
      <a href="/about/">About</a>
      <a href="/careers/">Careers</a>
    </div>

    <div class="nav-actions">
      <div class="lang-switcher" aria-label="Language">
        <a href="#" class="active" hreflang="en">EN</a>
        <span>|</span>
        <a href="#" hreflang="ka">KA</a>
        <span>|</span>
        <a href="#" hreflang="ru">RU</a>
      </div>
      <a href="/contact/" class="btn btn-primary" style="padding:10px 22px;font-size:.875rem;">
        Contact Us
      </a>
    </div>

    <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </nav>
</header>

<div class="mobile-menu" id="mobile-menu" aria-hidden="true">
  <a href="/services/">Services</a>
  <a href="/case-studies/">Case Studies</a>
  <a href="/about/">About</a>
  <a href="/careers/">Careers</a>
  <a href="/contact/" class="btn btn-primary" style="margin-top:.5rem;justify-content:center;">Contact Us</a>
  <div class="lang-switcher" style="justify-content:center;margin-top:.5rem;">
    <a href="#" class="active">EN</a><span>|</span>
    <a href="#">KA</a><span>|</span>
    <a href="#">RU</a>
  </div>
</div>
