<?php
/**
 * Category Section
 * 
 * slug: radiant-adventure-tour/activity-section
 * title: Activity Section
 * categories: radiant-adventure-tour
 */

    return array(
        'title'      =>__( 'Activity Section', 'radiant-adventure-tour' ),
        'categories' => array( 'radiant-adventure-tour' ),
        'content'    => '<!-- wp:group {"className":"destination-section","style":{"spacing":{"padding":{"right":"0","left":"0","top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"}},"backgroundColor":"secaccent","layout":{"type":"constrained","contentSize":"80%"}} -->
         <div class="wp-block-group destination-section has-secaccent-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--80);padding-right:0;padding-bottom:var(--wp--preset--spacing--80);padding-left:0"><!-- wp:spacer {"height":"10px"} -->
         <div style="height:10px" aria-hidden="true" class="wp-block-spacer"></div>
         <!-- /wp:spacer -->

         <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|40"}}}} -->
         <div class="wp-block-columns are-vertically-aligned-center" style="margin-bottom:var(--wp--preset--spacing--40)"><!-- wp:column {"verticalAlignment":"center","width":"","className":"activity-info01","style":{"spacing":{"blockGap":"0"}}} -->
         <div class="wp-block-column is-vertically-aligned-center activity-info01"><!-- wp:paragraph {"align":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|accent"}}},"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"18px"}},"textColor":"accent","fontFamily":"poppins"} -->
         <p class="has-text-align-center has-accent-color has-text-color has-link-color has-poppins-font-family" style="font-size:18px;font-style:normal;font-weight:600">'. esc_html__('Adventure Tours','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:heading {"textAlign":"center","style":{"elements":{"link":{"color":{"text":"var:preset|color|primary"}}},"typography":{"fontSize":"40px","fontStyle":"normal","fontWeight":"600","textTransform":"capitalize"}},"textColor":"primary","fontFamily":"teko"} -->
         <h2 class="wp-block-heading has-text-align-center has-primary-color has-text-color has-link-color has-teko-font-family" style="font-size:40px;font-style:normal;font-weight:600;text-transform:capitalize">'. esc_html__('Our Popular Adventure Tours','radiant-adventure-tour').'</h2>
         <!-- /wp:heading -->

         <!-- wp:paragraph {"align":"center","className":"product-sec-short-heading","style":{"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}},"typography":{"fontStyle":"normal","fontWeight":"400","fontSize":"18px"}},"textColor":"tertiary","fontFamily":"poppins"} -->
         <p class="has-text-align-center product-sec-short-heading has-tertiary-color has-text-color has-link-color has-poppins-font-family" style="font-size:18px;font-style:normal;font-weight:400">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry.','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns -->

         <!-- wp:columns -->
         <div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"padding":{"bottom":"var:preset|spacing|70","top":"var:preset|spacing|40"}}}} -->
         <div class="wp-block-column" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"className":"destination-row1","style":{"spacing":{"margin":{"bottom":"0"},"padding":{"bottom":"var:preset|spacing|50","top":"var:preset|spacing|50"}}}} -->
         <div class="wp-block-columns destination-row1" style="margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:column {"className":"destination-col wow zoomIn","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0"}}} -->
         <div class="wp-block-column destination-col wow zoomIn" style="border-radius:10px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
         <div class="wp-block-group"><!-- wp:image {"id":230,"sizeSlug":"full","linkDestination":"none","align":"full","className":"destination-img","style":{"border":{"radius":"10px"}}} -->
         <figure class="wp-block-image alignfull size-full has-custom-border destination-img"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/destination-1.png" alt="" class="wp-image-230" style="border-radius:10px"/></figure>
         <!-- /wp:image -->

         <!-- wp:columns {"className":"destination-content"} -->
         <div class="wp-block-columns destination-content"><!-- wp:column -->
         <div class="wp-block-column"><!-- wp:heading {"textAlign":"left","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"22px","lineHeight":"1.2"},"spacing":{"margin":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <h2 class="wp-block-heading has-text-align-left activity-heading has-background-color has-text-color has-link-color has-poppins-font-family" style="margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--20);font-size:22px;font-style:normal;font-weight:600;line-height:1.2">'. esc_html__('Hill Valley Mountain','radiant-adventure-tour').'</h2>
         <!-- /wp:heading -->

         <!-- wp:group {"className":"destination-info","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"0","left":"0","top":"0","bottom":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
         <div class="wp-block-group destination-info" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"className":"price","style":{"typography":{"fontSize":"23px","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="price has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:23px;font-style:normal;font-weight:700"><strong>'. esc_html__('$99.00','radiant-adventure-tour').'</strong></p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"days","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="days has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('4 Days Tour','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"city","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="city has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('china','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column -->

         <!-- wp:column {"className":"destination-col wow zoomIn","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0"}}} -->
         <div class="wp-block-column destination-col wow zoomIn" style="border-radius:10px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
         <div class="wp-block-group"><!-- wp:image {"id":296,"sizeSlug":"full","linkDestination":"none","align":"full","className":"destination-img","style":{"border":{"radius":"10px"}}} -->
         <figure class="wp-block-image alignfull size-full has-custom-border destination-img"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/destination-2.png" alt="" class="wp-image-296" style="border-radius:10px"/></figure>
         <!-- /wp:image -->

         <!-- wp:columns {"className":"destination-content"} -->
         <div class="wp-block-columns destination-content"><!-- wp:column -->
         <div class="wp-block-column"><!-- wp:heading {"textAlign":"left","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"22px","lineHeight":"1.2"},"spacing":{"margin":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <h2 class="wp-block-heading has-text-align-left activity-heading has-background-color has-text-color has-link-color has-poppins-font-family" style="margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--20);font-size:22px;font-style:normal;font-weight:600;line-height:1.2">'. esc_html__('Outdoor Wilderness Mountain','radiant-adventure-tour').'</h2>
         <!-- /wp:heading -->

         <!-- wp:group {"className":"destination-info","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"0","left":"0","top":"0","bottom":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
         <div class="wp-block-group destination-info" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"className":"price","style":{"typography":{"fontSize":"23px","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="price has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:23px;font-style:normal;font-weight:700"><strong>'. esc_html__('$99.00','radiant-adventure-tour').'</strong></p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"days","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="days has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('4 Days Tour','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"city","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="city has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('china','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column -->

         <!-- wp:column {"className":"destination-col wow zoomIn","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0"}}} -->
         <div class="wp-block-column destination-col wow zoomIn" style="border-radius:10px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
         <div class="wp-block-group"><!-- wp:image {"id":298,"sizeSlug":"full","linkDestination":"none","align":"full","className":"destination-img","style":{"border":{"radius":"10px"}}} -->
         <figure class="wp-block-image alignfull size-full has-custom-border destination-img"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/destination-3.png" alt="" class="wp-image-298" style="border-radius:10px"/></figure>
         <!-- /wp:image -->

         <!-- wp:columns {"className":"destination-content"} -->
         <div class="wp-block-columns destination-content"><!-- wp:column -->
         <div class="wp-block-column"><!-- wp:heading {"textAlign":"left","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"22px","lineHeight":"1.2"},"spacing":{"margin":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <h2 class="wp-block-heading has-text-align-left activity-heading has-background-color has-text-color has-link-color has-poppins-font-family" style="margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--20);font-size:22px;font-style:normal;font-weight:600;line-height:1.2">'. esc_html__('Hill Adventure Wall','radiant-adventure-tour').'</h2>
         <!-- /wp:heading -->

         <!-- wp:group {"className":"destination-info","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"0","left":"0","top":"0","bottom":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
         <div class="wp-block-group destination-info" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"className":"price","style":{"typography":{"fontSize":"23px","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="price has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:23px;font-style:normal;font-weight:700"><strong>'. esc_html__('$99.00','radiant-adventure-tour').'</strong></p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"days","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="days has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('4 Days Tour','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"city","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="city has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('china','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column -->

         <!-- wp:column {"className":"destination-col wow zoomIn"} -->
         <div class="wp-block-column destination-col wow zoomIn"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
         <div class="wp-block-group"><!-- wp:image {"id":300,"sizeSlug":"full","linkDestination":"none","align":"full","className":"destination-img","style":{"border":{"radius":"10px"}}} -->
         <figure class="wp-block-image alignfull size-full has-custom-border destination-img"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/destination-4.png" alt="" class="wp-image-300" style="border-radius:10px"/></figure>
         <!-- /wp:image -->

         <!-- wp:columns {"className":"destination-content"} -->
         <div class="wp-block-columns destination-content"><!-- wp:column -->
         <div class="wp-block-column"><!-- wp:heading {"textAlign":"left","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"22px","lineHeight":"1.2"},"spacing":{"margin":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <h2 class="wp-block-heading has-text-align-left activity-heading has-background-color has-text-color has-link-color has-poppins-font-family" style="margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--20);font-size:22px;font-style:normal;font-weight:600;line-height:1.2">'. esc_html__('Rock Wilderness Mountain','radiant-adventure-tour').'</h2>
         <!-- /wp:heading -->

         <!-- wp:group {"className":"destination-info","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"0","left":"0","top":"0","bottom":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
         <div class="wp-block-group destination-info" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"className":"price","style":{"typography":{"fontSize":"23px","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="price has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:23px;font-style:normal;font-weight:700"><strong>'. esc_html__('$99.00','radiant-adventure-tour').'</strong></p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"days","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="days has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('4 Days Tour','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"city","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="city has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('North America','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column -->

         <!-- wp:column {"className":"destination-col wow zoomIn"} -->
         <div class="wp-block-column destination-col wow zoomIn"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
         <div class="wp-block-group"><!-- wp:image {"id":301,"sizeSlug":"full","linkDestination":"none","align":"full","className":"destination-img","style":{"border":{"radius":"10px"}}} -->
         <figure class="wp-block-image alignfull size-full has-custom-border destination-img"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/destination-5.png" alt="" class="wp-image-301" style="border-radius:10px"/></figure>
         <!-- /wp:image -->

         <!-- wp:columns {"className":"destination-content"} -->
         <div class="wp-block-columns destination-content"><!-- wp:column -->
         <div class="wp-block-column"><!-- wp:heading {"textAlign":"left","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"22px","lineHeight":"1.2"},"spacing":{"margin":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <h2 class="wp-block-heading has-text-align-left activity-heading has-background-color has-text-color has-link-color has-poppins-font-family" style="margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--20);font-size:22px;font-style:normal;font-weight:600;line-height:1.2">'. esc_html__('Bridge Building Opera House','radiant-adventure-tour').'</h2>
         <!-- /wp:heading -->

         <!-- wp:group {"className":"destination-info","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"0","left":"0","top":"0","bottom":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
         <div class="wp-block-group destination-info" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"className":"price","style":{"typography":{"fontSize":"23px","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="price has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:23px;font-style:normal;font-weight:700"><strong>'. esc_html__('$99.00','radiant-adventure-tour').'</strong></p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"days","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="days has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('4 Days Tour','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"city","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="city has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('Australia','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column -->

         <!-- wp:column {"className":"destination-col wow zoomIn"} -->
         <div class="wp-block-column destination-col wow zoomIn"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
         <div class="wp-block-group"><!-- wp:image {"id":302,"sizeSlug":"full","linkDestination":"none","align":"full","className":"destination-img","style":{"border":{"radius":"10px"}}} -->
         <figure class="wp-block-image alignfull size-full has-custom-border destination-img"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/destination-6.png" alt="" class="wp-image-302" style="border-radius:10px"/></figure>
         <!-- /wp:image -->

         <!-- wp:columns {"className":"destination-content"} -->
         <div class="wp-block-columns destination-content"><!-- wp:column -->
         <div class="wp-block-column"><!-- wp:heading {"textAlign":"left","className":"activity-heading","style":{"typography":{"fontStyle":"normal","fontWeight":"600","fontSize":"22px","lineHeight":"1.2"},"spacing":{"margin":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|20"}},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <h2 class="wp-block-heading has-text-align-left activity-heading has-background-color has-text-color has-link-color has-poppins-font-family" style="margin-top:var(--wp--preset--spacing--80);margin-bottom:var(--wp--preset--spacing--20);font-size:22px;font-style:normal;font-weight:600;line-height:1.2">'. esc_html__('Wing Sky Sunset Sport Air','radiant-adventure-tour').'</h2>
         <!-- /wp:heading -->

         <!-- wp:group {"className":"destination-info","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"right":"0","left":"0","top":"0","bottom":"0"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"left"}} -->
         <div class="wp-block-group destination-info" style="margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:paragraph {"className":"price","style":{"typography":{"fontSize":"23px","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="price has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:23px;font-style:normal;font-weight:700"><strong>'. esc_html__('$99.00','radiant-adventure-tour').'</strong></p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"days","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="days has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('4 Days Tour','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"className":"city","style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="city has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:400">'. esc_html__('Greece','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns -->

         <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
         <div class="wp-block-buttons"><!-- wp:button {"textAlign":"right","backgroundColor":"primary","className":"activity-button","style":{"border":{"radius":"4px"},"typography":{"fontStyle":"normal","fontWeight":"500"},"spacing":{"padding":{"left":"var:preset|spacing|50","right":"var:preset|spacing|50","top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}}} -->
         <div class="wp-block-button activity-button"><a class="wp-block-button__link has-primary-background-color has-background has-text-align-right wp-element-button" href="#" style="border-radius:4px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50);font-style:normal;font-weight:500">'. esc_html__('Explore More','radiant-adventure-tour').'</a></div>
         <!-- /wp:button --></div>
         <!-- /wp:buttons --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns -->

         <!-- wp:spacer {"height":"70px"} -->
         <div style="height:70px" aria-hidden="true" class="wp-block-spacer"></div>
         <!-- /wp:spacer --></div>
         <!-- /wp:group -->',
);