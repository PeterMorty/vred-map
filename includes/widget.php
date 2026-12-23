<?php

if (! defined('ABSPATH')) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

class VRED_Map_Standalone_Widget extends Widget_Base {

	public function get_name() : string {
		return 'vred-map-standalone';
	}

	public function get_title() : string {
		return __('VRED Map', 'vred-map');
	}

	public function get_icon() : string {
		return 'eicon-google-maps';
	}

	public function get_categories() : array {
		return ['general'];
	}

	public function get_keywords() : array {
		return ['map', 'mapa', 'leaflet', 'openstreetmap', 'vred'];
	}

	public function get_style_depends() : array {
		wp_register_style('vred-map-leaflet', VRED_MAP_URL . 'assets/vendor/leaflet/leaflet.css', [], '1.9.4');
		wp_register_style('vred-map-standalone', VRED_MAP_URL . 'assets/css/map.css', ['vred-map-leaflet'], VRED_MAP_VERSION);

		return ['vred-map-standalone'];
	}

	public function get_script_depends() : array {
		wp_register_script('vred-map-leaflet', VRED_MAP_URL . 'assets/vendor/leaflet/leaflet.js', [], '1.9.4', true);
		wp_register_script('vred-map-standalone', VRED_MAP_URL . 'assets/js/map.js', ['vred-map-leaflet'], VRED_MAP_VERSION, true);

		return ['vred-map-standalone'];
	}

	protected function register_controls() : void {
		$this->start_controls_section('location', [
			'label' => __('Location', 'vred-map')
		]);

		$this->add_control('label', [
			'label' => __('Location name', 'vred-map'),
			'type' => Controls_Manager::TEXT,
			'default' => __('Location map', 'vred-map'),
			'label_block' => true
		]);

		$this->add_control('latitude', [
			'label' => __('Latitude', 'vred-map'),
			'type' => Controls_Manager::TEXT,
			'default' => '',
			'placeholder' => '40.4168',
			'label_block' => true
		]);

		$this->add_control('longitude', [
			'label' => __('Longitude', 'vred-map'),
			'type' => Controls_Manager::TEXT,
			'default' => '',
			'placeholder' => '-3.7038',
			'label_block' => true
		]);

		$this->add_control('zoom', [
			'label' => __('Zoom', 'vred-map'),
			'type' => Controls_Manager::NUMBER,
			'min' => 1,
			'max' => 19,
			'step' => 1,
			'default' => 15
		]);

		$this->add_control('map_appearance', [
			'label' => __('Appearance', 'vred-map'),
			'type' => Controls_Manager::SELECT,
			'default' => 'default',
			'options' => [
				'default' => __('Default', 'vred-map'),
				'grayscale' => __('Grayscale', 'vred-map'),
				'soft' => __('Soft', 'vred-map'),
				'dark' => __('Dark', 'vred-map'),
				'contrast' => __('Contrast', 'vred-map'),
				'muted' => __('Muted', 'vred-map'),
				'warm' => __('Warm', 'vred-map'),
				'cool' => __('Cool', 'vred-map'),
				'sepia' => __('Sepia', 'vred-map'),
				'blueprint' => __('Blueprint', 'vred-map')
			]
		]);

		$this->add_control('scroll_wheel_zoom', [
			'label' => __('Mouse wheel zoom', 'vred-map'),
			'type' => Controls_Manager::SWITCHER,
			'return_value' => 'yes',
			'default' => ''
		]);

		$this->add_responsive_control('height', [
			'label' => __('Height', 'vred-map'),
			'type' => Controls_Manager::SLIDER,
			'size_units' => ['px', 'vh'],
			'range' => [
				'px' => ['min' => 150, 'max' => 1200],
				'vh' => ['min' => 20, 'max' => 100]
			],
			'default' => ['unit' => 'px', 'size' => 400],
			'tablet_default' => ['unit' => 'px', 'size' => 350],
			'mobile_default' => ['unit' => 'px', 'size' => 300],
			'selectors' => [
				'{{WRAPPER}} .vred-map__canvas' => 'height: {{SIZE}}{{UNIT}};'
			]
		]);

		$this->end_controls_section();

		$this->start_controls_section('marker', [
			'label' => __('Marker', 'vred-map')
		]);

		$this->add_control('marker_image', [
			'label' => __('Custom marker image', 'vred-map'),
			'type' => Controls_Manager::MEDIA,
			'description' => __('Leave empty to use the built-in pin.', 'vred-map'),
			'default' => ['url' => '', 'id' => '']
		]);

		$this->add_control('marker_effect', [
			'label' => __('Marker animation', 'vred-map'),
			'type' => Controls_Manager::SELECT,
			'default' => 'bounce',
			'options' => [
				'bounce' => __('Bounce', 'vred-map'),
				'static' => __('Static', 'vred-map')
			]
		]);

		$this->add_control('marker_link', [
			'label' => __('Marker link (optional)', 'vred-map'),
			'type' => Controls_Manager::URL,
			'default' => ['url' => '', 'is_external' => true, 'nofollow' => false],
			'placeholder' => 'https://example.com'
		]);

		$this->end_controls_section();

		$this->start_controls_section('style_marker', [
			'label' => __('Marker', 'vred-map'),
			'tab' => Controls_Manager::TAB_STYLE
		]);

		$this->add_control('marker_color', [
			'label' => __('Pin color', 'vred-map'),
			'type' => Controls_Manager::COLOR,
			'default' => '#968D86',
			'selectors' => [
				'{{WRAPPER}} .vred-map' => '--vred-map-pin-color: {{VALUE}};'
			]
		]);

		$this->add_responsive_control('marker_size', [
			'label' => __('Pin size', 'vred-map'),
			'type' => Controls_Manager::SLIDER,
			'size_units' => ['px'],
			'range' => ['px' => ['min' => 20, 'max' => 120]],
			'default' => ['unit' => 'px', 'size' => 40],
			'selectors' => [
				'{{WRAPPER}} .vred-map' => '--vred-map-pin-size: {{SIZE}}{{UNIT}};'
			]
		]);

		$this->end_controls_section();
	}

	protected function render() : void {
		$settings = $this->get_settings_for_display();
		$latitude = trim((string) ($settings['latitude'] ?? ''));
		$longitude = trim((string) ($settings['longitude'] ?? ''));

		if (! is_numeric($latitude) || ! is_numeric($longitude) || ! is_finite((float) $latitude)
			|| ! is_finite((float) $longitude) || abs((float) $latitude) > 85.05112878
			|| abs((float) $longitude) > 180) {
			echo '<p>' . esc_html__('Enter valid latitude and longitude in the widget settings.', 'vred-map') . '</p>';
			return;
		}

		$latitude = (float) $latitude;
		$longitude = (float) $longitude;
		$zoom = max(1, min(19, (int) ($settings['zoom'] ?? 15)));
		$appearance = (string) ($settings['map_appearance'] ?? 'default');

		if (! in_array($appearance, ['default', 'grayscale', 'soft', 'dark', 'contrast', 'muted', 'warm', 'cool', 'sepia', 'blueprint'], true)) {
			$appearance = 'default';
		}
		$label = sanitize_text_field($settings['label'] ?? '') ?: __('Location map', 'vred-map');
		$link_settings = is_array($settings['marker_link'] ?? null) ? $settings['marker_link'] : [];
		$link = esc_url_raw($link_settings['url'] ?? '', ['http', 'https']);
		$image_settings = is_array($settings['marker_image'] ?? null) ? $settings['marker_image'] : [];
		$image = esc_url_raw($image_settings['url'] ?? '', ['http', 'https']);
		$config = [
			'latitude' => $latitude,
			'longitude' => $longitude,
			'zoom' => $zoom,
			'label' => $label,
			'scrollWheelZoom' => ($settings['scroll_wheel_zoom'] ?? '') === 'yes',
			'image' => $image,
			'bounce' => ($settings['marker_effect'] ?? 'bounce') === 'bounce',
			'link' => $link,
			'external' => ! empty($link_settings['is_external']),
			'nofollow' => ! empty($link_settings['nofollow'])
		];

		$external_map = sprintf('https://www.openstreetmap.org/?mlat=%1$s&mlon=%2$s#map=%3$d/%1$s/%2$s', $latitude, $longitude, $zoom);
		?>
		<div class="vred-map vred-map--appearance-<?php echo esc_attr($appearance); ?>">
			<div class="vred-map__canvas" role="region" aria-label="<?php echo esc_attr($label); ?>" data-vred-map="<?php echo esc_attr(wp_json_encode($config)); ?>"></div>
			<a class="vred-map__fallback" href="<?php echo esc_url($external_map); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Open map in OpenStreetMap', 'vred-map'); ?></a>
		</div>
		<?php
	}
}
