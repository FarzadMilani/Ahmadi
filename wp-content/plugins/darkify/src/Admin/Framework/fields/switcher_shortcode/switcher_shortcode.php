<?php if (!defined('ABSPATH')) {
  die;
} // Cannot access directly.
/**
 *
 * Field: switcher_shortcode
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
if (!class_exists('DarkifyField_switcher_shortcode')) {
  class DarkifyField_switcher_shortcode extends DarkifyFields
  {

    public function __construct($field, $value = '', $unique = '', $where = '', $parent = '')
    {
      parent::__construct($field, $value, $unique, $where, $parent);
    }

    public function render()
    {
    echo wp_kses_post($this->field_before());
?>
      <textarea type='text' id='switcher_shortcode' class='switcher_shortcode_input' id='switcher_shortcode_after_copy' onClick='this.select();' readonly='readonly'>[darkify switch="1" width="60px" height="60px" icon_size="40px"  light_mode_bg="#121116" dark_mode_bg="#ffffff" light_mode_color="#ffffff" dark_mode_color="#121116" border="0px" border_light_color="#121119" border_dark_color="#ffffff" border_radius="7px"]</textarea>

      <button id="switcher_shortcode_copy" class="button button-primary"><?php echo esc_html('Copy Shortcode', 'darkify') ?></button>

      <div class='switcher_shortcode_after_copy'><i class='icofont-check-circled'></i><?php echo esc_html('Shortcode Copied to Clipboard!', 'darkify') ?></div>
<?php


      echo (!empty($this->field['label'])) ? '<span class="darkify--label">' . esc_attr($this->field['label']) . '</span>' : '';

      echo wp_kses_post($this->field_after());
    }
  }
}
