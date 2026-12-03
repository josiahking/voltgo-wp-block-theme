<?php
/**
 * Title: How charging works and app promotion
 * Slug: voltgo/how-it-works
 * Categories: featured
 * Description: Three-step charging guide paired with an app callout.
 */
$app_url = esc_url( get_theme_file_uri( 'assets/images/voltgo-app.jpg' ) );
?>
<!-- wp:group {"align":"full","className":"voltgo-section","backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull voltgo-section has-white-background-color has-background">
  <!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"58px"}}}} -->
  <div class="wp-block-columns alignwide are-vertically-aligned-center">
    <!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%">
      <!-- wp:paragraph {"className":"voltgo-eyebrow","textColor":"green"} --><p class="voltgo-eyebrow has-green-color has-text-color">How It Works</p><!-- /wp:paragraph -->
      <!-- wp:heading {"fontSize":"x-large"} --><h2 class="wp-block-heading has-x-large-font-size">Charge in 3 Easy Steps</h2><!-- /wp:heading -->
      <!-- wp:columns {"style":{"spacing":{"margin":{"top":"34px"},"blockGap":{"left":"26px"}}}} -->
      <div class="wp-block-columns" style="margin-top:34px">
        <!-- wp:column {"className":"voltgo-step"} --><div class="wp-block-column voltgo-step"><!-- wp:paragraph {"className":"voltgo-step-number"} --><p class="voltgo-step-number">1</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.05rem"}}} --><h3 class="wp-block-heading" style="font-size:1.05rem">Find a Station</h3><!-- /wp:heading --><!-- wp:paragraph {"textColor":"slate","style":{"typography":{"fontSize":"0.9rem"}}} --><p class="has-slate-color has-text-color" style="font-size:0.9rem">Use our app or map to locate a nearby charging station.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
        <!-- wp:column {"className":"voltgo-step"} --><div class="wp-block-column voltgo-step"><!-- wp:paragraph {"className":"voltgo-step-number"} --><p class="voltgo-step-number">2</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.05rem"}}} --><h3 class="wp-block-heading" style="font-size:1.05rem">Plug In</h3><!-- /wp:heading --><!-- wp:paragraph {"textColor":"slate","style":{"typography":{"fontSize":"0.9rem"}}} --><p class="has-slate-color has-text-color" style="font-size:0.9rem">Connect your vehicle and start charging in seconds.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
        <!-- wp:column {"className":"voltgo-step"} --><div class="wp-block-column voltgo-step"><!-- wp:paragraph {"className":"voltgo-step-number"} --><p class="voltgo-step-number">3</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.05rem"}}} --><h3 class="wp-block-heading" style="font-size:1.05rem">Drive On</h3><!-- /wp:heading --><!-- wp:paragraph {"textColor":"slate","style":{"typography":{"fontSize":"0.9rem"}}} --><p class="has-slate-color has-text-color" style="font-size:0.9rem">Continue your journey with clean, reliable energy.</p><!-- /wp:paragraph --></div><!-- /wp:column -->
      </div>
      <!-- /wp:columns -->
    </div>
    <!-- /wp:column -->

    <!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%">
      <!-- wp:group {"className":"voltgo-app-panel","style":{"spacing":{"padding":{"top":"30px","bottom":"30px","left":"30px","right":"30px"}}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-group voltgo-app-panel" style="padding-top:30px;padding-right:30px;padding-bottom:30px;padding-left:30px">
        <!-- wp:columns {"verticalAlignment":"center"} -->
        <div class="wp-block-columns are-vertically-aligned-center">
          <!-- wp:column {"verticalAlignment":"center","width":"42%"} --><div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="<?php echo $app_url; ?>" alt="VoltGo mobile app preview"/></figure><!-- /wp:image --></div><!-- /wp:column -->
          <!-- wp:column {"verticalAlignment":"center","width":"58%"} --><div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><!-- wp:paragraph {"className":"voltgo-eyebrow","textColor":"green"} --><p class="voltgo-eyebrow has-green-color has-text-color">The VoltGo App</p><!-- /wp:paragraph --><!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.65rem"}}} --><h3 class="wp-block-heading" style="font-size:1.65rem">Your EV Journey in Your Pocket</h3><!-- /wp:heading --><!-- wp:paragraph {"textColor":"slate","style":{"typography":{"fontSize":"0.9rem"}}} --><p class="has-slate-color has-text-color" style="font-size:0.9rem">Find stations, check availability, pay securely, and manage charging in one app.</p><!-- /wp:paragraph --><!-- wp:buttons {"className":"voltgo-store-badge"} --><div class="wp-block-buttons voltgo-store-badge"><!-- wp:button {"backgroundColor":"ink","textColor":"white"} --><div class="wp-block-button"><a class="wp-block-button__link has-white-color has-ink-background-color has-text-color has-background wp-element-button" href="#">App Store</a></div><!-- /wp:button --><!-- wp:button {"backgroundColor":"ink","textColor":"white"} --><div class="wp-block-button"><a class="wp-block-button__link has-white-color has-ink-background-color has-text-color has-background wp-element-button" href="#">Google Play</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
      </div>
      <!-- /wp:group -->
    </div>
    <!-- /wp:column -->
  </div>
  <!-- /wp:columns -->
</div>
<!-- /wp:group -->
