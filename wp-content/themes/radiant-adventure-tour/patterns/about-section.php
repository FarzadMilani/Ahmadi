<?php
/**
 * About Section
 * 
 * slug: radiant-adventure-tour/about-section
 * title: About Section
 * categories: radiant-adventure-tour
 */

    return array(
        'title'      =>__( 'About Section', 'radiant-adventure-tour' ),
        'categories' => array( 'radiant-adventure-tour' ),
        'content'    => '<!-- wp:group {"className":"about-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"80%"}} -->
         <div class="wp-block-group about-section" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:columns {"className":"about-cols"} -->
         <div class="wp-block-columns about-cols"><!-- wp:column {"verticalAlignment":"center","width":"48%","className":"about-left wow bounceInDown center"} -->
         <div class="wp-block-column is-vertically-aligned-center about-left wow bounceInDown center" style="flex-basis:48%"><!-- wp:group {"className":"review-about-grp","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}},"border":{"radius":"11px"}},"backgroundColor":"background","layout":{"type":"constrained","justifyContent":"right"}} -->
         <div class="wp-block-group review-about-grp has-background-background-color has-background" style="border-radius:11px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)"><!-- wp:columns {"verticalAlignment":"center","className":"review-box"} -->
         <div class="wp-block-columns are-vertically-aligned-center review-box"><!-- wp:column {"verticalAlignment":"center","width":"25%","className":"review-text"} -->
         <div class="wp-block-column is-vertically-aligned-center review-text" style="flex-basis:25%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"16px","fontStyle":"normal","fontWeight":"600"}},"fontFamily":"poppins"} -->
         <p class="has-poppins-font-family" style="font-size:16px;font-style:normal;font-weight:600">'. esc_html__('Reviews','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:column -->

         <!-- wp:column {"verticalAlignment":"center","width":"75%","className":"review-img","layout":{"type":"default"}} -->
         <div class="wp-block-column is-vertically-aligned-center review-img" style="flex-basis:75%"><!-- wp:image {"id":123,"scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
         <figure class="wp-block-image size-full"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/review-image.png" alt="" class="wp-image-123" style="object-fit:cover"/></figure>
         <!-- /wp:image --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns --></div>
         <!-- /wp:group -->

         <!-- wp:image {"id":128,"sizeSlug":"full","linkDestination":"none","align":"center","className":"about-girl"} -->
         <figure class="wp-block-image aligncenter size-full about-girl"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/about.png" alt="" class="wp-image-128"/></figure>
         <!-- /wp:image -->

         <!-- wp:group {"className":"experience-box","layout":{"type":"constrained","justifyContent":"left"}} -->
         <div class="wp-block-group experience-box"><!-- wp:columns {"verticalAlignment":"top"} -->
         <div class="wp-block-columns are-vertically-aligned-top"><!-- wp:column {"verticalAlignment":"top","style":{"spacing":{"blockGap":"0","padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"10px"}},"backgroundColor":"accent"} -->
         <div class="wp-block-column is-vertically-aligned-top has-accent-background-color has-background" style="border-radius:10px;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"39px","fontStyle":"normal","fontWeight":"700"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="has-text-align-center has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:39px;font-style:normal;font-weight:700">'. esc_html__('30+','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|background"}}}},"textColor":"background","fontFamily":"poppins"} -->
         <p class="has-text-align-center has-background-color has-text-color has-link-color has-poppins-font-family" style="font-size:14px;font-style:normal;font-weight:400">'. esc_html__('Year Experience','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column -->

         <!-- wp:column {"width":"52%","className":"about-right wow bounceInUp center","style":{"spacing":{"padding":{"right":"0"}}}} -->
         <div class="wp-block-column about-right wow bounceInUp center" style="padding-right:0;flex-basis:52%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"600"},"elements":{"link":{"color":{"text":"var:preset|color|accent"}}}},"textColor":"accent","fontFamily":"poppins"} -->
         <p class="has-accent-color has-text-color has-link-color has-poppins-font-family" style="font-size:18px;font-style:normal;font-weight:600">'. esc_html__('About Us','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:heading {"style":{"typography":{"fontSize":"40px","fontStyle":"normal","fontWeight":"600","lineHeight":"1.2"},"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20","left":"0","right":"0"},"margin":{"top":"0","bottom":"0","left":"0","right":"0"}}},"fontFamily":"teko"} -->
         <h2 class="wp-block-heading has-teko-font-family" style="margin-top:0;margin-right:0;margin-bottom:0;margin-left:0;padding-top:var(--wp--preset--spacing--20);padding-right:0;padding-bottom:var(--wp--preset--spacing--20);padding-left:0;font-size:40px;font-style:normal;font-weight:600;line-height:1.2">'. esc_html__('Great Opportunity For Adventure Tour','radiant-adventure-tour').'</h2>
         <!-- /wp:heading -->

         <!-- wp:paragraph {"style":{"typography":{"fontSize":"17px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.6"},"elements":{"link":{"color":{"text":"var:preset|color|tertiary"}}},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"margin":{"top":"0","bottom":"0","left":"0","right":"0"}}},"textColor":"tertiary","fontFamily":"poppins"} -->
         <p class="has-tertiary-color has-text-color has-link-color has-poppins-font-family" style="margin-top:0;margin-right:0;margin-bottom:0;margin-left:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;font-size:17px;font-style:normal;font-weight:400;line-height:1.6">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s standard dummy text','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:columns {"className":"about-row","style":{"spacing":{"padding":{"right":"0"}}}} -->
         <div class="wp-block-columns about-row" style="padding-right:0"><!-- wp:column {"width":"35%","className":"about-row-icon"} -->
         <div class="wp-block-column about-row-icon" style="flex-basis:35%"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
         <div class="wp-block-group"><!-- wp:columns -->
         <div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"50px"}},"backgroundColor":"accent"} -->
         <div class="wp-block-column has-accent-background-color has-background" style="border-radius:50px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:image {"id":47,"width":"38px","height":"38px","scale":"contain","sizeSlug":"full","linkDestination":"none"} -->
         <figure class="wp-block-image size-full is-resized"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/security.png" alt="" class="wp-image-47" style="object-fit:contain;width:38px;height:38px"/></figure>
         <!-- /wp:image --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns -->

         <!-- wp:heading {"level":5,"style":{"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"700"}},"fontFamily":"poppins"} -->
         <h5 class="wp-block-heading has-poppins-font-family" style="font-size:18px;font-style:normal;font-weight:700">'. esc_html__('Safety First Always','radiant-adventure-tour').'</h5>
         <!-- /wp:heading --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column -->

         <!-- wp:column {"verticalAlignment":"center","width":"55%","className":"about-row-text"} -->
         <div class="wp-block-column is-vertically-aligned-center about-row-text" style="flex-basis:55%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.7"}},"fontFamily":"poppins"} -->
         <p class="has-poppins-font-family" style="font-size:14px;font-style:normal;font-weight:400;line-height:1.7">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns -->

         <!-- wp:columns {"className":"about-row"} -->
         <div class="wp-block-columns about-row"><!-- wp:column {"width":"35%","className":"about-row-icon"} -->
         <div class="wp-block-column about-row-icon" style="flex-basis:35%"><!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
         <div class="wp-block-group"><!-- wp:columns -->
         <div class="wp-block-columns"><!-- wp:column {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}},"border":{"radius":"50px"}},"backgroundColor":"accent"} -->
         <div class="wp-block-column has-accent-background-color has-background" style="border-radius:50px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:image {"id":228,"width":"38px","height":"38px","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
         <figure class="wp-block-image size-full is-resized"><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/realtor.png" alt="" class="wp-image-228" style="object-fit:cover;width:38px;height:38px"/></figure>
         <!-- /wp:image --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns -->

         <!-- wp:heading {"level":5,"style":{"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"700"}},"fontFamily":"poppins"} -->
         <h5 class="wp-block-heading has-poppins-font-family" style="font-size:18px;font-style:normal;font-weight:700">'. esc_html__('Best Travel Agents','radiant-adventure-tour').'</h5>
         <!-- /wp:heading --></div>
         <!-- /wp:group --></div>
         <!-- /wp:column -->

         <!-- wp:column {"verticalAlignment":"center","width":"55%","className":"about-row-text"} -->
         <div class="wp-block-column is-vertically-aligned-center about-row-text" style="flex-basis:55%"><!-- wp:paragraph {"style":{"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.7"}},"fontFamily":"poppins"} -->
         <p class="has-poppins-font-family" style="font-size:14px;font-style:normal;font-weight:400;line-height:1.7">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns -->

         <!-- wp:paragraph {"className":"about-row-text-below","style":{"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"500","lineHeight":"1.6"},"spacing":{"padding":{"left":"var:preset|spacing|50"}}},"fontFamily":"poppins"} -->
         <p class="about-row-text-below has-poppins-font-family" style="padding-left:var(--wp--preset--spacing--50);font-size:18px;font-style:normal;font-weight:500;line-height:1.6">'. esc_html__('Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry’s.','radiant-adventure-tour').'</p>
         <!-- /wp:paragraph -->

         <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
         <div class="wp-block-buttons"><!-- wp:button {"textAlign":"right","backgroundColor":"primary","className":"activity-button","style":{"border":{"radius":"4px"},"typography":{"fontStyle":"normal","fontWeight":"500"},"spacing":{"padding":{"left":"var:preset|spacing|50","right":"var:preset|spacing|50","top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}}} -->
         <div class="wp-block-button activity-button"><a class="wp-block-button__link has-primary-background-color has-background has-text-align-right wp-element-button" href="#" style="border-radius:4px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50);font-style:normal;font-weight:500">'. esc_html__('Explore More','radiant-adventure-tour').'</a></div>
         <!-- /wp:button --></div>
         <!-- /wp:buttons --></div>
         <!-- /wp:column --></div>
         <!-- /wp:columns --></div>
         <!-- /wp:group -->

         <!-- wp:spacer {"height":"30px"} -->
         <div style="height:30px" aria-hidden="true" class="wp-block-spacer"></div>
         <!-- /wp:spacer -->',
);