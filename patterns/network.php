<?php
/**
 * Title: Charging network locator
 * Slug: voltgo/network
 * Categories: featured
 * Description: Charging station locator UI with search and map artwork.
 */
$map_url = esc_url( get_theme_file_uri( 'assets/images/network-map.jpg' ) );
?>
<!-- wp:group {"align":"full","anchor":"network","className":"voltgo-section","backgroundColor":"mist","layout":{"type":"constrained"}} -->
<div id="network" class="wp-block-group alignfull voltgo-section has-mist-background-color has-background">
  <!-- wp:group {"align":"wide","className":"voltgo-network-card","style":{"spacing":{"padding":{"top":"34px","right":"34px","bottom":"34px","left":"34px"}}},"layout":{"type":"constrained"}} -->
  <div class="wp-block-group alignwide voltgo-network-card" style="padding-top:34px;padding-right:34px;padding-bottom:34px;padding-left:34px">
    <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"42px"}}}} -->
    <div class="wp-block-columns are-vertically-aligned-center">
      <!-- wp:column {"verticalAlignment":"center","width":"34%"} -->
      <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:34%">
        <!-- wp:paragraph {"className":"voltgo-eyebrow","textColor":"green"} --><p class="voltgo-eyebrow has-green-color has-text-color">Our Network</p><!-- /wp:paragraph -->
        <!-- wp:heading {"fontSize":"x-large"} --><h2 class="wp-block-heading has-x-large-font-size">Charging Stations Near You</h2><!-- /wp:heading -->
        <!-- wp:paragraph {"textColor":"slate"} --><p class="has-slate-color has-text-color">We’re expanding rapidly to bring clean energy closer to you. Find a charging station in your city or on your route.</p><!-- /wp:paragraph -->
        <!-- wp:search {"label":"Search","showLabel":false,"placeholder":"Enter a location","buttonText":"Find","buttonUseIcon":false,"className":"voltgo-search"} /-->
        <!-- wp:paragraph {"textColor":"slate","style":{"typography":{"fontSize":"0.78rem"}}} --><p class="has-slate-color has-text-color" style="font-size:0.78rem">Demo UI: connect this search to your charger-location service or plugin for production.</p><!-- /wp:paragraph -->
      </div>
      <!-- /wp:column -->
      <!-- wp:column {"verticalAlignment":"center","width":"66%"} -->
      <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:66%">
        <!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"voltgo-rounded-image"} -->
        <figure class="wp-block-image size-full voltgo-rounded-image"><img src="<?php echo $map_url; ?>" alt="VoltGo charging network map concept"/></figure>
        <!-- /wp:image -->
      </div>
      <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
  </div>
  <!-- /wp:group -->
</div>
<!-- /wp:group -->
