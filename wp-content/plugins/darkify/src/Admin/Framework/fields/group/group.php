<?php

use ThemeAtelier\Darkify\Admin\Framework\Classes\Darkify;

 if ( ! defined( 'ABSPATH' ) ) {
	die; } // Cannot access directly.
/**
 *
 * Field: group
 *
 * @since 1.0.0
 * @version 1.0.0
 */
if ( ! class_exists( 'DarkifyField_group' ) ) {
	class DarkifyField_group extends DarkifyFields {

		public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
			parent::__construct( $field, $value, $unique, $where, $parent );
		}

		public function render() {

			$args = wp_parse_args(
				$this->field,
				array(
					'max'                       => 0,
					'min'                       => 0,
					'fields'                    => array(),
					'button_title'              => esc_html__( 'Add New', 'darkify' ),
					'accordion_title_prefix'    => '',
					'accordion_title_number'    => false,
					'accordion_title_auto'      => true,
					'add_more_text'             => esc_html__('You cannot add more.', 'darkify'),
        			'remove_more_text'          => esc_html__('You cannot remove more.', 'darkify'),
					'accordion_title_by'        => array(),
					'accordion_title_by_prefix' => ' ',
				)
			);

			$title_prefix    = ( ! empty( $args['accordion_title_prefix'] ) ) ? $args['accordion_title_prefix'] : '';
			$title_number    = ( ! empty( $args['accordion_title_number'] ) ) ? true : false;
			$title_auto      = ( ! empty( $args['accordion_title_auto'] ) ) ? true : false;
			$title_first     = ( isset( $this->field['fields'][0]['id'] ) ) ? $this->field['fields'][0]['id'] : $this->field['fields'][1]['id'];
			$title_by        = ( is_array( $args['accordion_title_by'] ) ) ? $args['accordion_title_by'] : (array) $args['accordion_title_by'];
			$title_by        = ( empty( $title_by ) ) ? array( $title_first ) : $title_by;
			$title_by_prefix = ( ! empty( $args['accordion_title_by_prefix'] ) ) ? $args['accordion_title_by_prefix'] : '';

			if ( preg_match( '/' . preg_quote( '[' . $this->field['id'] . ']' ) . '/', $this->unique ) ) {

				echo '<div class="darkify-notice darkify-notice-danger">' . esc_html__( 'Error: Field ID conflict.', 'darkify' ) . '</div>';

			} else {

				echo wp_kses_post( $this->field_before() );

				echo '<div class="darkify-cloneable-item darkify-cloneable-hidden" data-depend-id="' . esc_attr( $this->field['id'] ) . '">';

				echo '<div class="darkify-cloneable-helper">';
				echo '<i class="darkify-cloneable-sort icofont-expand"></i>';
				echo '<i class="darkify-cloneable-clone icofont-copy-invert"></i>';
				echo '<i class="darkify-cloneable-remove darkify-confirm icofont-close" data-confirm="' . esc_html__( 'Are you sure to delete this item?', 'darkify' ) . '"></i>';
				echo '</div>';

				echo '<h4 class="darkify-cloneable-title">';
				echo '<span class="darkify-cloneable-text">';
				echo ( $title_number ) ? '<span class="darkify-cloneable-title-number"></span>' : '';
				echo ( $title_prefix ) ? '<span class="darkify-cloneable-title-prefix">' . esc_attr( $title_prefix ) . '</span>' : '';
				echo ( $title_auto ) ? '<span class="darkify-cloneable-value"><span class="darkify-cloneable-placeholder"></span></span>' : '';
				echo '</span>';
				echo '</h4>';

				echo '<div class="darkify-cloneable-content">';
				foreach ( $this->field['fields'] as $field ) {

					$field_default = ( isset( $field['default'] ) ) ? $field['default'] : '';
					$field_unique  = ( ! empty( $this->unique ) ) ? $this->unique . '[' . $this->field['id'] . '][0]' : $this->field['id'] . '[0]';

					Darkify::field( $field, $field_default, '___' . $field_unique, 'field/group' );

				}
				echo '</div>';

				echo '</div>';

				echo '<div class="darkify-cloneable-wrapper darkify-data-wrapper" data-title-by="' . esc_attr( wp_json_encode( $title_by ) ) . '" data-title-by-prefix="' . esc_attr( $title_by_prefix ) . '" data-title-number="' . esc_attr( $title_number ) . '" data-field-id="[' . esc_attr( $this->field['id'] ) . ']" data-max="' . esc_attr( $args['max'] ) . '" data-min="' . esc_attr( $args['min'] ) . '">';

				if ( ! empty( $this->value ) ) {

					$num = 0;

					foreach ( $this->value as $value ) {

						$title = '';

						if ( ! empty( $title_by ) ) {

							$titles = array();

							foreach ( $title_by as $title_key ) {
								if ( isset( $value[ $title_key ] ) ) {
									$titles[] = $value[ $title_key ];
								}
							}

							$title = join( $title_by_prefix, $titles );

						}

						$title = ( is_array( $title ) ) ? reset( $title ) : $title;

						echo '<div class="darkify-cloneable-item">';

						echo '<div class="darkify-cloneable-helper">';
						echo '<i class="darkify-cloneable-sort icofont-expand"></i>';
						echo '<i class="darkify-cloneable-clone icofont-copy-invert"></i>';
						echo '<i class="darkify-cloneable-remove darkify-confirm icofont-close" data-confirm="' . esc_html__( 'Are you sure to delete this item?', 'darkify' ) . '"></i>';
						echo '</div>';

						echo '<h4 class="darkify-cloneable-title">';
						echo '<span class="darkify-cloneable-text">';
						echo ( $title_number ) ? '<span class="darkify-cloneable-title-number">' . esc_attr( $num + 1 ) . '.</span>' : '';
						echo ( $title_prefix ) ? '<span class="darkify-cloneable-title-prefix">' . esc_attr( $title_prefix ) . '</span>' : '';
						echo ( $title_auto ) ? '<span class="darkify-cloneable-value">' . esc_attr( $title ) . '</span>' : '';
						echo '</span>';
						echo '</h4>';

						echo '<div class="darkify-cloneable-content">';

						foreach ( $this->field['fields'] as $field ) {

							$field_unique = ( ! empty( $this->unique ) ) ? $this->unique . '[' . $this->field['id'] . '][' . $num . ']' : $this->field['id'] . '[' . $num . ']';
							$field_value  = ( isset( $field['id'] ) && isset( $value[ $field['id'] ] ) ) ? $value[ $field['id'] ] : '';

							Darkify::field( $field, $field_value, $field_unique, 'field/group' );

						}

						echo '</div>';

						echo '</div>';

						++$num;

					}
				}

				echo '</div>';

				echo '<div class="darkify-cloneable-alert darkify-cloneable-max">'. wp_kses_post($args['add_more_text']) .'</div>';
				echo '<div class="darkify-cloneable-alert darkify-cloneable-min">'. esc_html($args['remove_more_text']) .'</div>';
				echo '<a href="#" class="button button-primary darkify-cloneable-add">' . esc_html( $args['button_title'] ) . '</a>';

				echo wp_kses_post( $this->field_after() );

			}
		}

		public function enqueue() {

			if ( ! wp_script_is( 'jquery-ui-accordion' ) ) {
				wp_enqueue_script( 'jquery-ui-accordion' );
			}

			if ( ! wp_script_is( 'jquery-ui-sortable' ) ) {
				wp_enqueue_script( 'jquery-ui-sortable' );
			}
		}
	}
}
