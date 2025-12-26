<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: image_select
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if ( ! class_exists( 'DarkifyField_image_select' ) ) {
  class DarkifyField_image_select extends DarkifyFields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $args = wp_parse_args( $this->field, array(
        'multiple' => false,
        'inline'   => false,
        'options'  => array(),
      ) );

      $inline = ( $args['inline'] ) ? ' darkify--inline-list' : '';

      $value = ( is_array( $this->value ) ) ? $this->value : array_filter( (array) $this->value );

      echo wp_kses_post($this->field_before());

      if ( ! empty( $args['options'] ) ) {

        echo '<div class="darkify-siblings darkify--image-group'. esc_attr( $inline ) .'" data-multiple="'. esc_attr( $args['multiple'] ) .'">';

        $num = 1;

        foreach ( $args['options'] as $key => $option ) {

          $type    = ( $args['multiple'] ) ? 'checkbox' : 'radio';
          $extra   = ( $args['multiple'] ) ? '[]' : '';
          $active  = ( in_array( $key, $value ) ) ? ' darkify--active' : '';
          $checked = ( in_array( $key, $value ) ) ? ' checked' : '';
          $pro_only           = isset($option['pro_only']) ? ' disabled' : '';
					$darkify_pro_only_class = isset($option['pro_only']) ? ' darkify-pro-only' : '';

          echo '<div class="darkify--sibling darkify--image' . esc_attr($active) . esc_attr($darkify_pro_only_class) . '">';
          echo '<figure>';
          echo '<img src="' . esc_url($option['image']) . '" alt="' . esc_attr($option['text']) . '" />';
          echo '</figure>';
					echo '<input ' . esc_attr($pro_only) . ' type="' . esc_attr($type) . '" name="' . esc_attr($this->field_name($extra)) . '" value="' . esc_attr($key) . '"' . wp_kses_post($this->field_attributes()) . esc_attr($checked) . '/>';

					echo '<p class="darkify-image-title">' . esc_html($option['text']);

					if (! empty($option['option_demo_url'])) {
						echo ' <a href="' . esc_url($option['option_demo_url']) . '" tooltip="' . esc_html__('Demo', 'darkify') . '" class="darkify-live-demo-icon" target="_blank"><i class="icofont-external-link"></i></a>';
					}
					echo '</p>';

					echo '</div>';

        }

        echo '</div>';

      }
      echo '<div class="clear"></div>';
      echo wp_kses_post($this->field_after());

    }

    public function output() {

      $output    = '';
      $bg_image  = array();
      $important = ( ! empty( $this->field['output_important'] ) ) ? '!important' : '';
      $elements  = ( is_array( $this->field['output'] ) ) ? join( ',', $this->field['output'] ) : $this->field['output'];

      if ( ! empty( $elements ) && isset( $this->value ) && $this->value !== '' ) {
        $output = $elements .'{background-image:url('. wp_kses_post($this->value) .')'. $important .';}';
      }

      $this->parent->output_css .= $output;

      return $output;

    }

  }
}
