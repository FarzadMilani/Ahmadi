<?php if ( ! defined( 'ABSPATH' ) ) {
	die; } // Cannot access directly.
/**
 *
 * Field: backup
 *
 * @since 1.0.0
 * @version 1.0.0
 */
if ( ! class_exists( 'DarkifyField_backup' ) ) {
	class DarkifyField_backup extends DarkifyFields {

		public function __construct( $field, $value = '', $unique = '', $where = '', $parent = '' ) {
			parent::__construct( $field, $value, $unique, $where, $parent );
		}

		public function render() {

			$unique = $this->unique;
			$nonce  = wp_create_nonce( 'darkify_backup_nonce' );
			$export = add_query_arg(
				array(
					'action' => 'darkify-export',
					'unique' => $unique,
					'nonce'  => $nonce,
				),
				admin_url( 'admin-ajax.php' )
			);

			echo wp_kses_post( $this->field_before() );

			echo '<textarea name="darkify_import_data" class="darkify-import-data"></textarea>';
			echo '<button type="submit" class="button button-primary darkify-confirm darkify-import" data-unique="' . esc_attr( $unique ) . '" data-nonce="' . esc_attr( $nonce ) . '">' . esc_html__( 'Import', 'darkify' ) . '</button>';
			echo '<hr />';
			echo '<textarea readonly="readonly" class="darkify-export-data">' . esc_attr( wp_json_encode( get_option( $unique ) ) ) . '</textarea>';
			echo '<a href="' . esc_url( $export ) . '" class="button button-primary darkify-export" target="_blank">' . esc_html__( 'Export & Download', 'darkify' ) . '</a>';
			echo '<hr />';
			echo '<button type="submit" name="darkify_transient[reset]" value="reset" class="button darkify-warning-primary darkify-confirm darkify-reset" data-unique="' . esc_attr( $unique ) . '" data-nonce="' . esc_attr( $nonce ) . '">' . esc_html__( 'Reset', 'darkify' ) . '</button>';

			echo wp_kses_post( $this->field_after() );
		}
	}
}
