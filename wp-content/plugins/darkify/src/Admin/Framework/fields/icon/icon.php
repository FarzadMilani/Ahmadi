<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: icon
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'DarkifyField_icon' ) ) {
  class DarkifyField_icon extends DarkifyFields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $args = wp_parse_args( $this->field, array(
        'button_title' => esc_html__( 'Add Icon', 'darkify' ),
        'remove_title' => esc_html__( 'Remove Icon', 'darkify' ),
      ) );

      echo wp_kses_post($this->field_before());

      $nonce  = wp_create_nonce( 'darkify_icon_nonce' );
      $hidden = ( empty( $this->value ) ) ? ' hidden' : '';

      echo '<div class="darkify-icon-select">';
      echo '<span class="darkify-icon-preview'. esc_attr( $hidden ) .'"><i class="'. esc_attr( $this->value ) .'"></i></span>';
      echo '<a href="#" class="button button-primary darkify-icon-add" data-nonce="'. esc_attr( $nonce ) .'">'. wp_kses_post($args['button_title']) .'</a>';
      echo '<a href="#" class="button darkify-warning-primary darkify-icon-remove'. esc_attr( $hidden ) .'">'. wp_kses_post($args['remove_title']) .'</a>';
      echo '<input type="hidden" name="'. esc_attr( $this->field_name() ) .'" value="'. esc_attr( $this->value ) .'" class="darkify-icon-value"'. wp_kses_post($this->field_attributes()) .' />';
      echo '</div>';

      echo wp_kses_post($this->field_after());

    }

    public function enqueue() {
      add_action( 'admin_footer', array( 'DarkifyField_icon', 'add_footer_modal_icon' ) );
      add_action( 'customize_controls_print_footer_scripts', array( 'DarkifyField_icon', 'add_footer_modal_icon' ) );
    }

    public static function add_footer_modal_icon() {
    ?>
      <div id="darkify-modal-icon" class="darkify-modal darkify-modal-icon hidden">
        <div class="darkify-modal-table">
          <div class="darkify-modal-table-cell">
            <div class="darkify-modal-overlay"></div>
            <div class="darkify-modal-inner">
              <div class="darkify-modal-title">
                <?php esc_html_e( 'Add Icon', 'darkify' ); ?>
                <div class="darkify-modal-close darkify-icon-close"></div>
              </div>
              <div class="darkify-modal-header">
                <input type="text" placeholder="<?php esc_html_e( 'Search...', 'darkify' ); ?>" class="darkify-icon-search" />
              </div>
              <div class="darkify-modal-content">
                <div class="darkify-modal-loading"><div class="darkify-loading"></div></div>
                <div class="darkify-modal-load"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php
    }

  }
}
