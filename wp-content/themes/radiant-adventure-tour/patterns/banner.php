<?php
/**
 * Banner Section
 * 
 * slug: radiant-adventure-tour/banner
 * title: Banner
 * categories: radiant-adventure-tour
 */

return array(
    'title'      =>__( 'Banner', 'radiant-adventure-tour' ),
    'categories' => array( 'radiant-adventure-tour' ),
    'content'    => '<!-- wp:group {"className":"slider-main-box radiant-adventure-tour-banner-section","style":{"spacing":{"blockGap":"0","padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"backgroundColor":"secaccent","layout":{"type":"constrained","contentSize":"100%","wideSize":"100%"}} -->
    <div class="wp-block-group slider-main-box radiant-adventure-tour-banner-section has-secaccent-background-color has-background" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:cover {"url":"'.esc_url(get_template_directory_uri()) .'/assets/images/banner.png","id":94,"dimRatio":20,"isUserOverlayColor":true,"minHeight":700,"minHeightUnit":"px","contentPosition":"center center","className":"banner-section wow bounceInDown center","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0","margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained","contentSize":"80%","wideSize":"80%"}} -->
    <div class="wp-block-cover banner-section wow bounceInDown center" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;min-height:700px"><img class="wp-block-cover__image-background wp-image-94" alt="" src="'.esc_url(get_template_directory_uri()) .'/assets/images/banner.png" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-20 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"verticalAlignment":"center","className":"banner-col01","style":{"layout":{"selfStretch":"fit","flexSize":null},"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"0","right":"0"}},"border":{"radius":"0px"}}} -->
    <div class="wp-block-columns are-vertically-aligned-center banner-col01" style="border-radius:0px;margin-top:var(--wp--preset--spacing--50);margin-bottom:var(--wp--preset--spacing--50);padding-top:var(--wp--preset--spacing--30);padding-right:0;padding-bottom:var(--wp--preset--spacing--30);padding-left:0"><!-- wp:column {"verticalAlignment":"center","className":"banner-inner-col","style":{"spacing":{"padding":{"right":"0","left":"0","top":"0","bottom":"0"}}}} -->
    <div class="wp-block-column is-vertically-aligned-center banner-inner-col" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"align":"center","className":"banner-sub-heading wow zoomIn","style":{"elements":{"link":{"color":{"text":"var:preset|color|background"}}},"typography":{"fontStyle":"normal","fontWeight":"500"}},"textColor":"background","fontSize":"small","fontFamily":"poppins"} -->
    <p class="has-text-align-center banner-sub-heading wow zoomIn has-background-color has-text-color has-link-color has-poppins-font-family has-small-font-size" style="font-style:normal;font-weight:500">'. esc_html__('Make Your Tours Awesome','radiant-adventure-tour').'</p>
    <!-- /wp:paragraph -->

    <!-- wp:heading {"textAlign":"center","level":1,"className":"banner-heading wow zoomIn","style":{"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"53px","lineHeight":"1.2"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"teko"} -->
    <h1 class="wp-block-heading has-text-align-center banner-heading wow zoomIn has-background-color has-text-color has-link-color has-teko-font-family" style="font-size:53px;font-style:normal;font-weight:600;line-height:1.2">'. esc_html__('Aware of Recent Events World Tour Travel And Tourism','radiant-adventure-tour').'</h1>
    <!-- /wp:heading --></div>
    <!-- /wp:column --></div>
    <!-- /wp:columns --></div></div>
    <!-- /wp:cover --></div>
    <!-- /wp:group -->',

    );