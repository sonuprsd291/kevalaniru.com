<?php
/** Elementor widget "DBS Easy Form". Loaded only when Elementor is active. */

defined( 'ABSPATH' ) || exit;

class DBSEF_Elementor_Widget extends \Elementor\Widget_Base {

	public function get_name() {
		return 'dbs_easy_form';
	}

	public function get_title() {
		return __( 'DBS Easy Form', 'dbs-easy-forms' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	public function get_categories() {
		return array( 'general' );
	}

	public function get_keywords() {
		return array( 'form', 'lead', 'crm', 'contact' );
	}

	protected function register_controls() {
		$options = array( '0' => __( '— Choose a form —', 'dbs-easy-forms' ) );
		foreach ( DBSEF_Forms::all() as $f ) {
			$options[ (string) $f['id'] ] = $f['title'];
		}
		$this->start_controls_section( 'form', array( 'label' => __( 'Form', 'dbs-easy-forms' ) ) );
		$this->add_control( 'form_id', array(
			'label'   => __( 'Form', 'dbs-easy-forms' ),
			'type'    => \Elementor\Controls_Manager::SELECT,
			'options' => $options,
			'default' => '0',
		) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo DBSEF_Render::render( isset( $s['form_id'] ) ? (int) $s['form_id'] : 0 ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
