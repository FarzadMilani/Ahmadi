<?php

use ThemeAtelier\Darkify\Admin\Framework\Classes\Darkify;

if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access directly.
/**
 *
 * Field: section_inner_tab
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */

if ( ! class_exists( 'DarkifyField_section_inner_tab' ) ) {
  class DarkifyField_section_inner_tab extends DarkifyFields {

    public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
      parent::__construct( $field, $value, $unique, $where, $parent );
    }

    public function render() {

      $unallows = array( 'section_inner_tab' );

      echo wp_kses_post($this->field_before());

      echo '<div class="darkify-section_inner_tab-nav">';
      foreach ( $this->field['tabs'] as $key => $tab ) {
        $section_inner_tab_icon   = ( ! empty( $tab['icon'] ) ) ? '<i class="darkify--icon '. esc_attr( $tab['icon'] ) .'"></i>' : '';
        $section_inner_tab_active = ( empty( $key ) ) ? 'darkify-section_inner_tab-active' : '';

        echo '<a href="#" class="'. esc_attr( $section_inner_tab_active ) .'">'. wp_kses_post($section_inner_tab_icon) . esc_attr( $tab['title'] ) .'</a>';

      }
      echo '</div>';

      echo '<div class="darkify-section_inner_tab-sections">';
      foreach ( $this->field['tabs'] as $key => $tab ) {

        $section_inner_tab_hidden = ( ! empty( $key ) ) ? ' hidden' : '';

        echo '<div class="darkify-section_inner_tab-content'. esc_attr( $section_inner_tab_hidden ) .'">';

        foreach ( $tab['fields'] as $field ) {

          if ( in_array( $field['type'], $unallows ) ) { $field['_notice'] = true; }

          $field_id      = ( isset( $field['id'] ) ) ? $field['id'] : '';
          $field_default = ( isset( $field['default'] ) ) ? $field['default'] : '';
          $field_value   = ( isset( $this->value[$field_id] ) ) ? $this->value[$field_id] : $field_default;
          $unique_id     = ( ! empty( $this->unique ) ) ? $this->unique : '';

          Darkify::field( $field, $field_value, $unique_id, 'field/section_inner_tab' );

        }

        echo '</div>';

      }
      echo '</div>';

      echo wp_kses_post($this->field_after());

    }

  }
}
