<?php
/**
 * Activity Section
 * 
 * slug: radiant-adventure-tour/activity-section
 * title: Activity Section
 * categories: radiant-adventure-tour
 */

    return array(
        'title'      =>__( 'Activity Section', 'radiant-adventure-tour' ),
        'categories' => array( 'radiant-adventure-tour' ),
        'content'    => '<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
      <div class="wp-block-columns are-vertically-aligned-center" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:column {"verticalAlignment":"center","width":"","className":"activity-info01","style":{"spacing":{"blockGap":"0"}}} -->
      <div class="wp-block-column is-vertically-aligned-center activity-info01"><!-- wp:paragraph {"align":"left","style":{"elements":{"link":{"color":{"text":"var:preset|color|accent"}}},"typography":{"fontStyle":"normal","fontWeight":"600"}},"textColor":"accent","fontSize":"medium"} -->
      <p class="has-text-align-left has-accent-color has-text-color has-link-color has-medium-font-size" style="font-style:normal;font-weight:600">'. esc_html__('About Us','radiant-adventure-tour').'</p>
      <!-- /wp:paragraph -->

      <!-- wp:heading {"textAlign":"left","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontSize":"32px","fontStyle":"normal","fontWeight":"600","textTransform":"capitalize"}},"textColor":"primary","fontFamily":"teko"} -->
      <h2 class="wp-block-heading has-text-align-left has-primary-color has-text-color has-link-color has-teko-font-family" style="font-size:32px;font-style:normal;font-weight:600;text-transform:capitalize">'. esc_html__('Adventure Activity','radiant-adventure-tour').'</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"align":"left","className":"product-sec-short-heading","style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}},"typography":{"fontStyle":"normal","fontWeight":"400"}},"textColor":"tertiary","fontSize":"small","fontFamily":"poppins"} -->
      <p class="has-text-align-left product-sec-short-heading has-tertiary-color has-text-color has-link-color has-poppins-font-family has-small-font-size" style="font-style:normal;font-weight:400">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry.','radiant-adventure-tour').'</p>
      <!-- /wp:paragraph --></div>
      <!-- /wp:column -->

      <!-- wp:column {"verticalAlignment":"center","width":"200px","className":"activity-info02","style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
      <div class="wp-block-column is-vertically-aligned-center activity-info02" style="flex-basis:200px"><!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
      <div class="wp-block-buttons"><!-- wp:button {"textAlign":"right","backgroundColor":"primary","className":"activity-button","style":{"border":{"radius":"4px"},"typography":{"fontStyle":"normal","fontWeight":"500"},"spacing":{"padding":{"left":"var:preset|spacing|50","right":"var:preset|spacing|50","top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}}} -->
      <div class="wp-block-button activity-button"><a class="wp-block-button__link has-primary-background-color has-background has-text-align-right wp-element-button" href="#" style="border-radius:4px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50);font-style:normal;font-weight:500">'. esc_html__('Explore More','radiant-adventure-tour').'</a></div>
      <!-- /wp:button --></div>
      <!-- /wp:buttons --></div>
      <!-- /wp:column --></div>
      <!-- /wp:columns -->

      <!-- wp:columns {"className":"activity-inner-col wow rollIn","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|80"},"padding":{"bottom":"var:preset|spacing|50","top":"var:preset|spacing|50"}}}} -->
      <div class="wp-block-columns activity-inner-col wow rollIn" style="margin-bottom:var(--wp--preset--spacing--80);padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:column {"className":"activity-col","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"background"} -->
      <div class="wp-block-column activity-col has-background-background-color has-background" style="border-radius:10px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"className":"activity-image","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-group activity-image"><!-- wp:image {"id":90,"scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
      <figure class="wp-block-image size-full"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/activity01.png" alt="" class="wp-image-90" style="object-fit:contain"/></figure>
      <!-- /wp:image --></div>
      <!-- /wp:group -->

      <!-- wp:heading {"textAlign":"center","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"700"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"fontSize":"upper-heading","fontFamily":"poppins"} -->
      <h2 class="wp-block-heading has-text-align-center activity-heading has-poppins-font-family has-upper-heading-font-size" style="margin-top:var(--wp--preset--spacing--40);font-style:normal;font-weight:700">'. esc_html__('Mountain Trekking','radiant-adventure-tour').'</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":1.4}},"textColor":"primary","fontSize":"tiny","fontFamily":"poppins"} -->
      <p class="has-text-align-center has-primary-color has-text-color has-link-color has-poppins-font-family has-tiny-font-size" style="font-style:normal;font-weight:400;line-height:1.4">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry.','radiant-adventure-tour').'</p>
      <!-- /wp:paragraph --></div>
      <!-- /wp:column -->

      <!-- wp:column {"className":"activity-col","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"background"} -->
      <div class="wp-block-column activity-col has-background-background-color has-background" style="border-radius:10px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"className":"activity-image","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-group activity-image"><!-- wp:image {"id":91,"scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
      <figure class="wp-block-image size-full"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/activity02.png" alt="" class="wp-image-91" style="object-fit:contain"/></figure>
      <!-- /wp:image --></div>
      <!-- /wp:group -->

      <!-- wp:heading {"textAlign":"center","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"700"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"fontSize":"upper-heading","fontFamily":"poppins"} -->
      <h2 class="wp-block-heading has-text-align-center activity-heading has-poppins-font-family has-upper-heading-font-size" style="margin-top:var(--wp--preset--spacing--40);font-style:normal;font-weight:700">'. esc_html__('Camping','radiant-adventure-tour').'</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":1.4}},"textColor":"primary","fontSize":"tiny","fontFamily":"poppins"} -->
      <p class="has-text-align-center has-primary-color has-text-color has-link-color has-poppins-font-family has-tiny-font-size" style="font-style:normal;font-weight:400;line-height:1.4">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry.','radiant-adventure-tour').'</p>
      <!-- /wp:paragraph --></div>
      <!-- /wp:column -->

      <!-- wp:column {"className":"activity-col","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"background"} -->
      <div class="wp-block-column activity-col has-background-background-color has-background" style="border-radius:10px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"className":"activity-image","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-group activity-image"><!-- wp:image {"id":92,"scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
      <figure class="wp-block-image size-full"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/activity03.png" alt="" class="wp-image-92" style="object-fit:contain"/></figure>
      <!-- /wp:image --></div>
      <!-- /wp:group -->

      <!-- wp:heading {"textAlign":"center","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"700"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"fontSize":"upper-heading","fontFamily":"poppins"} -->
      <h2 class="wp-block-heading has-text-align-center activity-heading has-poppins-font-family has-upper-heading-font-size" style="margin-top:var(--wp--preset--spacing--40);font-style:normal;font-weight:700">'. esc_html__('White-Water Rafting','radiant-adventure-tour').'</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":1.4}},"textColor":"primary","fontSize":"tiny","fontFamily":"poppins"} -->
      <p class="has-text-align-center has-primary-color has-text-color has-link-color has-poppins-font-family has-tiny-font-size" style="font-style:normal;font-weight:400;line-height:1.4">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry.','radiant-adventure-tour').'</p>
      <!-- /wp:paragraph --></div>
      <!-- /wp:column -->

      <!-- wp:column {"className":"activity-col","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"backgroundColor":"background"} -->
      <div class="wp-block-column activity-col has-background-background-color has-background" style="border-radius:10px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)"><!-- wp:group {"className":"activity-image","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
      <div class="wp-block-group activity-image"><!-- wp:image {"id":93,"scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
      <figure class="wp-block-image size-full"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/activity04.png" alt="" class="wp-image-93" style="object-fit:contain"/></figure>
      <!-- /wp:image --></div>
      <!-- /wp:group -->

      <!-- wp:heading {"textAlign":"center","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"700"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"fontSize":"upper-heading","fontFamily":"poppins"} -->
      <h2 class="wp-block-heading has-text-align-center activity-heading has-poppins-font-family has-upper-heading-font-size" style="margin-top:var(--wp--preset--spacing--40);font-style:normal;font-weight:700">'. esc_html__('Jungle Safari','radiant-adventure-tour').'</h2>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontStyle":"normal","fontWeight":"400","lineHeight":1.4}},"textColor":"primary","fontSize":"tiny","fontFamily":"poppins"} -->
      <p class="has-text-align-center has-primary-color has-text-color has-link-color has-poppins-font-family has-tiny-font-size" style="font-style:normal;font-weight:400;line-height:1.4">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry.','radiant-adventure-tour').'</p>
      <!-- /wp:paragraph --></div>
      <!-- /wp:column --></div>
      <!-- /wp:columns -->

      <!-- wp:spacer {"height":"70px"} -->
      <div style="height:70px" aria-hidden="true" class="wp-block-spacer"></div>
      <!-- /wp:spacer -->',
);