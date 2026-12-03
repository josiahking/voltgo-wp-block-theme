<?php
/**
 * Title: EV charging hero
 * Slug: voltgo/hero
 * Categories: featured, banner
 * Description: Full-width EV charging hero with calls to action and trust points.
 */
$hero_url = esc_url( get_theme_file_uri( 'assets/images/ev-charging-hero.jpg' ) );
?>
<!-- wp:cover {"url":"<?php echo $hero_url; ?>","dimRatio":70,"overlayColor":"forest","isUserOverlayColor":true,"minHeight":650,"minHeightUnit":"px","align":"full","anchor":"home","className":"voltgo-hero","style":{"spacing":{"padding":{"top":"72px","bottom":"62px"}}}} -->
<div id="home" class="wp-block-cover alignfull voltgo-hero" style="padding-top:72px;padding-bottom:62px;min-height:650px"><span aria-hidden="true" class="wp-block-cover__background has-forest-background-color has-background-dim-70 has-background-dim"></span><img class="wp-block-cover__image-background" alt="Electric vehicle charging at a VoltGo station" src="<?php echo $hero_url; ?>" data-object-fit="cover"/><div class="wp-block-cover__inner-container">
  <!-- wp:group {"align":"wide","className":"voltgo-hero-copy","layout":{"type":"constrained","justifyContent":"left"}} -->
  <div class="wp-block-group alignwide voltgo-hero-copy">
    <!-- wp:paragraph {"className":"voltgo-eyebrow","textColor":"lime"} --><p class="voltgo-eyebrow has-lime-color has-text-color">Powering a cleaner, greener tomorrow</p><!-- /wp:paragraph -->
    <!-- wp:heading {"level":1,"fontSize":"xx-large","textColor":"white"} -->
    <h1 class="wp-block-heading has-white-color has-text-color has-xx-large-font-size">Charge Today.<br>Drive a Better <mark style="background-color:rgba(0, 0, 0, 0);color:#58EE7A" class="has-inline-color">Tomorrow.</mark></h1>
    <!-- /wp:heading -->
    <!-- wp:paragraph {"textColor":"white","style":{"typography":{"fontSize":"1.12rem"},"spacing":{"margin":{"top":"20px"}}}} --><p class="has-white-color has-text-color" style="margin-top:20px;font-size:1.12rem">Reliable. Fast. Sustainable. EV charging for everyone, everywhere.</p><!-- /wp:paragraph -->
    <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"28px"},"blockGap":"14px"}}} -->
    <div class="wp-block-buttons" style="margin-top:28px">
      <!-- wp:button {"className":"voltgo-button-primary","backgroundColor":"lime","textColor":"ink"} --><div class="wp-block-button voltgo-button-primary"><a class="wp-block-button__link has-ink-color has-lime-background-color has-text-color has-background wp-element-button" href="#network">Find a Charging Station →</a></div><!-- /wp:button -->
      <!-- wp:button {"className":"is-style-outline voltgo-button-secondary","textColor":"white","style":{"border":{"color":"#58EE7A"}}} --><div class="wp-block-button is-style-outline voltgo-button-secondary"><a class="wp-block-button__link has-white-color has-text-color has-border-color wp-element-button" href="#solutions" style="border-color:#58EE7A">Learn More</a></div><!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->
  </div>
  <!-- /wp:group -->

  <!-- wp:columns {"align":"wide","className":"voltgo-hero-features","style":{"spacing":{"blockGap":{"left":"28px"}}}} -->
  <div class="wp-block-columns alignwide voltgo-hero-features">
    <!-- wp:column {"className":"voltgo-feature-chip"} --><div class="wp-block-column voltgo-feature-chip"><!-- wp:paragraph {"textColor":"lime","style":{"typography":{"fontSize":"1.5rem"}}} --><p class="has-lime-color has-text-color" style="font-size:1.5rem">◒</p><!-- /wp:paragraph --><!-- wp:paragraph {"textColor":"white","style":{"typography":{"fontWeight":"700","fontSize":"0.92rem"}}} --><p class="has-white-color has-text-color" style="font-size:0.92rem;font-weight:700">100% Renewable Energy</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column {"className":"voltgo-feature-chip"} --><div class="wp-block-column voltgo-feature-chip"><!-- wp:paragraph {"textColor":"lime","style":{"typography":{"fontSize":"1.5rem"}}} --><p class="has-lime-color has-text-color" style="font-size:1.5rem">↯</p><!-- /wp:paragraph --><!-- wp:paragraph {"textColor":"white","style":{"typography":{"fontWeight":"700","fontSize":"0.92rem"}}} --><p class="has-white-color has-text-color" style="font-size:0.92rem;font-weight:700">Fast &amp; Reliable Charging</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column {"className":"voltgo-feature-chip"} --><div class="wp-block-column voltgo-feature-chip"><!-- wp:paragraph {"textColor":"lime","style":{"typography":{"fontSize":"1.5rem"}}} --><p class="has-lime-color has-text-color" style="font-size:1.5rem">⌖</p><!-- /wp:paragraph --><!-- wp:paragraph {"textColor":"white","style":{"typography":{"fontWeight":"700","fontSize":"0.92rem"}}} --><p class="has-white-color has-text-color" style="font-size:0.92rem;font-weight:700">Wide Network Across Cities</p><!-- /wp:paragraph --></div><!-- /wp:column -->
    <!-- wp:column {"className":"voltgo-feature-chip"} --><div class="wp-block-column voltgo-feature-chip"><!-- wp:paragraph {"textColor":"lime","style":{"typography":{"fontSize":"1.5rem"}}} --><p class="has-lime-color has-text-color" style="font-size:1.5rem">◎</p><!-- /wp:paragraph --><!-- wp:paragraph {"textColor":"white","style":{"typography":{"fontWeight":"700","fontSize":"0.92rem"}}} --><p class="has-white-color has-text-color" style="font-size:0.92rem;font-weight:700">For Individuals &amp; Businesses</p><!-- /wp:paragraph --></div><!-- /wp:column -->
  </div>
  <!-- /wp:columns -->
</div></div>
<!-- /wp:cover -->
