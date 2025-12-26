<?php

use ThemeAtelier\Darkify\Admin\Framework\Classes\Darkify;

 if ( ! defined( 'ABSPATH' ) ) {
	die; } // Cannot access directly.
/**
 *
 * Field: repeater
 *
 * @since 1.0.0
 * @version 1.0.0
 */
if ( ! class_exists( 'DarkifyField_repeater' ) ) {
	class DarkifyField_repeater extends DarkifyFields {

		public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
			parent::__construct( $field, $value, $unique, $where, $parent );
		}

		public function render() {

			$args = wp_parse_args(
				$this->field,
				array(
					'max'          => 0,
					'min'          => 0,
					'button_title' => '<i class="icofont-plus-circle"></i>',
				)
			);

			if ( preg_match( '/' . preg_quote( '[' . $this->field['id'] . ']' ) . '/', $this->unique ) ) {

				echo '<div class="darkify-notice darkify-notice-danger">' . esc_html__( 'Error: Field ID conflict.', 'darkify' ) . '</div>';

			} else {

				echo wp_kses_post( $this->field_before() );

				echo '<div class="darkify-repeater-item darkify-repeater-hidden" data-depend-id="' . esc_attr( $this->field['id'] ) . '">';
				echo '<div class="darkify-repeater-content">';
				foreach ( $this->field['fields'] as $field ) {

					$field_default = ( isset( $field['default'] ) ) ? $field['default'] : '';
					$field_unique  = ( ! empty( $this->unique ) ) ? $this->unique . '[' . $this->field['id'] . '][0]' : $this->field['id'] . '[0]';

					Darkify::field( $field, $field_default, '___' . $field_unique, 'field/repeater' );

				}
				echo '</div>';
				echo '<div class="darkify-repeater-helper">';
				echo '<div class="darkify-repeater-helper-inner">';
				echo '<i class="darkify-repeater-sort icofont-expand"></i>';
				echo '<i class="darkify-repeater-clone icofont-copy-invert"></i>';
				echo '<i class="darkify-repeater-remove darkify-confirm icofont-close" data-confirm="' . esc_html__( 'Are you sure to delete this item?', 'darkify' ) . '"></i>';
				echo '</div>';
				echo '</div>';
				echo '</div>';

				echo '<div class="darkify-repeater-wrapper darkify-data-wrapper" data-field-id="[' . esc_attr( $this->field['id'] ) . ']" data-max="' . esc_attr( $args['max'] ) . '" data-min="' . esc_attr( $args['min'] ) . '">';

				if ( ! empty( $this->value ) && is_array( $this->value ) ) {

					$num = 0;

					foreach ( $this->value as $key => $value ) {

						echo '<div class="darkify-repeater-item">';
						echo '<div class="darkify-repeater-content">';
						foreach ( $this->field['fields'] as $field ) {

								$field_unique = ( ! empty( $this->unique ) ) ? $this->unique . '[' . $this->field['id'] . '][' . $num . ']' : $this->field['id'] . '[' . $num . ']';
								$field_value  = ( isset( $field['id'] ) && isset( $this->value[ $key ][ $field['id'] ] ) ) ? $this->value[ $key ][ $field['id'] ] : '';

								Darkify::field( $field, $field_value, $field_unique, 'field/repeater' );

						}
						echo '</div>';
						echo '<div class="darkify-repeater-helper">';
						echo '<div class="darkify-repeater-helper-inner">';
						echo '<i class="darkify-repeater-sort icofont-expand"></i>';
						echo '<i class="darkify-repeater-clone icofont-copy-invert"></i>';
						echo '<i class="darkify-repeater-remove darkify-confirm icofont-close" data-confirm="' . esc_html__( 'Are you sure to delete this item?', 'darkify' ) . '"></i>';
						echo '</div>';
						echo '</div>';
						echo '</div>';

						++$num;

					}
				}

				echo '</div>';

				echo '<div class="darkify-repeater-alert darkify-repeater-max">' . esc_html__( 'You cannot add more.', 'darkify' ) . '</div>';
				echo '<div class="darkify-repeater-alert darkify-repeater-min">' . esc_html__( 'You cannot remove more.', 'darkify' ) . '</div>';
				echo '<a href="#" class="button button-primary darkify-repeater-add">' . wp_kses_post( $args['button_title'] ) . '</a>';

				echo wp_kses_post( $this->field_after() );

			}
		}

		public function enqueue() {

			if ( ! wp_script_is( 'jquery-ui-sortable' ) ) {
				wp_enqueue_script( 'jquery-ui-sortable' );
			}
		}
	}
}
