<?php
/**
 * MigraPro theme configuration.
 *
 * @package MigraPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MIGRAPRO_VERSION', '1.0.0' );

/**
 * Register theme supports and navigation locations.
 */
function migrapro_setup() {
	load_theme_textdomain( 'migrapro', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 64,
			'width'       => 305,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Основное меню', 'migrapro' ),
		)
	);
}
add_action( 'after_setup_theme', 'migrapro_setup' );

/**
 * Render the top level of the primary WordPress menu using the approved BEM
 * structure. The services children are rendered in a shared panel separately.
 */
class Migrapro_Primary_Menu_Walker extends Walker_Nav_Menu {

	/**
	 * ID of the menu item that opens the services panel.
	 *
	 * @var int
	 */
	private $services_parent_id = 0;

	/**
	 * Set the services parent item.
	 *
	 * @param int $services_parent_id Services parent menu item ID.
	 */
	public function __construct( $services_parent_id = 0 ) {
		$this->services_parent_id = (int) $services_parent_id;
	}

	/**
	 * Start an individual menu item.
	 *
	 * @param string   $output Menu HTML passed by reference.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Menu depth.
	 * @param stdClass $args   Menu arguments.
	 * @param int      $id     Current object ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
		$is_current   = in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-ancestor', $classes, true );
		$is_services  = $this->services_parent_id === (int) $item->ID;
		$title        = apply_filters( 'the_title', $item->title, $item->ID );
		$title        = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );
		$item_classes = array( 'navigation__item' );

		if ( $is_services ) {
			$item_classes[] = 'navigation__item--parent';
		}

		if ( $is_current ) {
			$item_classes[] = 'navigation__item--current';
		}

		$output .= '<li class="' . esc_attr( implode( ' ', $item_classes ) ) . '">';

		$attributes = array(
			'class'        => 'navigation__link',
			'href'         => $item->url,
			'title'        => $item->attr_title,
			'target'       => $item->target,
			'rel'          => $item->xfn,
			'aria-current' => $is_current ? 'page' : '',
		);

		if ( $is_services ) {
			$attributes['aria-expanded']    = 'false';
			$attributes['aria-controls']    = 'services-menu';
			$attributes['aria-haspopup']     = 'true';
			$attributes['data-menu-toggle'] = 'true';
		}

		$attributes = apply_filters( 'nav_menu_link_attributes', $attributes, $item, $args, $depth );
		$output    .= '<a' . $this->render_attributes( $attributes ) . '>' . esc_html( $title ) . '</a>';
	}

	/**
	 * End an individual menu item.
	 *
	 * @param string   $output Menu HTML passed by reference.
	 * @param WP_Post  $item   Menu item.
	 * @param int      $depth  Menu depth.
	 * @param stdClass $args   Menu arguments.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}

	/**
	 * Convert an attribute array to escaped HTML.
	 *
	 * @param array $attributes Attributes to render.
	 * @return string
	 */
	private function render_attributes( $attributes ) {
		$html = '';

		foreach ( $attributes as $name => $value ) {
			if ( '' === $value || false === $value || null === $value ) {
				continue;
			}

			$escaped_value = 'href' === $name ? esc_url( $value ) : esc_attr( $value );
			$html         .= ' ' . esc_attr( $name ) . '="' . $escaped_value . '"';
		}

		return $html;
	}
}

/**
 * Get the services parent and its direct children from the assigned WP menu.
 *
 * @return array{parent: WP_Post|null, items: WP_Post[]}
 */
function migrapro_get_services_menu_data() {
	$data = array(
		'parent' => null,
		'items'  => array(),
	);

	$locations = get_nav_menu_locations();

	if ( empty( $locations['primary'] ) ) {
		return $data;
	}

	$menu_items = wp_get_nav_menu_items( $locations['primary'] );

	if ( ! is_array( $menu_items ) ) {
		return $data;
	}

	$children = array();

	foreach ( $menu_items as $menu_item ) {
		$parent_id = (int) $menu_item->menu_item_parent;

		if ( $parent_id ) {
			$children[ $parent_id ][] = $menu_item;
		}
	}

	foreach ( $menu_items as $menu_item ) {
		if ( 0 === (int) $menu_item->menu_item_parent && ! empty( $children[ $menu_item->ID ] ) ) {
			$data['parent'] = $menu_item;
			$data['items']  = $children[ $menu_item->ID ];
			break;
		}
	}

	return $data;
}

/**
 * Render the shared services panel from child items of the primary WP menu.
 *
 * @param array $menu_data Data returned by migrapro_get_services_menu_data().
 */
function migrapro_render_services_menu( $menu_data ) {
	if ( empty( $menu_data['parent'] ) || empty( $menu_data['items'] ) ) {
		return;
	}

	$parent = $menu_data['parent'];
	?>
	<nav class="services-menu" id="services-menu" aria-label="<?php esc_attr_e( 'Услуги', 'migrapro' ); ?>" hidden>
		<div class="services-menu__panel">
			<ul class="services-menu__list">
				<?php foreach ( $menu_data['items'] as $menu_item ) : ?>
					<?php
					$item_title = apply_filters( 'the_title', $menu_item->title, $menu_item->ID );
					$item_title = apply_filters( 'nav_menu_item_title', $item_title, $menu_item, null, 1 );
					?>
					<li class="services-menu__item">
						<a
							class="services-menu__link"
							href="<?php echo esc_url( $menu_item->url ); ?>"
							<?php if ( $menu_item->target ) : ?>target="<?php echo esc_attr( $menu_item->target ); ?>"<?php endif; ?>
							<?php if ( $menu_item->xfn ) : ?>rel="<?php echo esc_attr( $menu_item->xfn ); ?>"<?php endif; ?>
						>
							<span class="services-menu__title"><?php echo esc_html( $item_title ); ?></span>
							<?php if ( '' !== trim( (string) $menu_item->description ) ) : ?>
								<span class="services-menu__description"><?php echo esc_html( wp_strip_all_tags( $menu_item->description ) ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<a class="services-menu__all-link" href="<?php echo esc_url( $parent->url ); ?>">
				<span><?php esc_html_e( 'Все услуги и цены', 'migrapro' ); ?></span>
				<span class="button__arrow" aria-hidden="true"></span>
			</a>
		</div>
	</nav>
	<?php
}

/**
 * Enqueue the theme assets.
 */
function migrapro_enqueue_assets() {
	$css_path    = get_template_directory() . '/assets/css/main.css';
	$js_path     = get_template_directory() . '/assets/js/main.js';
	$css_version = file_exists( $css_path ) ? (string) filemtime( $css_path ) : MIGRAPRO_VERSION;
	$js_version  = file_exists( $js_path ) ? (string) filemtime( $js_path ) : MIGRAPRO_VERSION;

	wp_enqueue_style(
		'migrapro-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'migrapro-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'migrapro-fonts' ),
		$css_version
	);

	wp_enqueue_script(
		'migrapro-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		$js_version,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'migrapro_enqueue_assets' );

/**
 * Return an ACF field value or a safe fallback when ACF is unavailable.
 *
 * @param string $field_name Field name.
 * @param mixed  $fallback   Default value.
 * @return mixed
 */
function migrapro_get_field( $field_name, $fallback = '' ) {
	if ( function_exists( 'get_field' ) ) {
		$post_id = get_queried_object_id();
		$value   = get_field( $field_name, $post_id ?: false );

		if ( $post_id && metadata_exists( 'post', $post_id, $field_name ) ) {
			return $value;
		}

		if ( false !== $value && null !== $value && '' !== $value && array() !== $value ) {
			return $value;
		}
	}

	return $fallback;
}

/**
 * Check whether an editable scalar value contains visible text.
 *
 * @param mixed $value Value to check.
 * @return bool
 */
function migrapro_has_text( $value ) {
	return is_scalar( $value ) && '' !== trim( (string) $value );
}

/**
 * Add editable header settings to the WordPress Customizer.
 *
 * @param WP_Customize_Manager $customizer Customizer instance.
 */
function migrapro_customize_register( $customizer ) {
	$customizer->add_section(
		'migrapro_header',
		array(
			'title'    => __( 'Шапка MigraPro', 'migrapro' ),
			'priority' => 30,
		)
	);

	$settings = array(
		'phone' => array(
			'label'    => __( 'Телефон', 'migrapro' ),
			'default'  => '+7 (495) 859-00-51',
			'sanitize' => 'sanitize_text_field',
		),
		'hours' => array(
			'label'    => __( 'Время работы', 'migrapro' ),
			'default'  => 'Пн–Пт: 09:00–18:00',
			'sanitize' => 'sanitize_text_field',
		),
		'consultation_text' => array(
			'label'    => __( 'Текст кнопки консультации', 'migrapro' ),
			'default'  => 'Бесплатная консультация',
			'sanitize' => 'sanitize_text_field',
		),
		'consultation_url' => array(
			'label'    => __( 'Ссылка кнопки консультации', 'migrapro' ),
			'default'  => '#consultation',
			'sanitize' => 'esc_url_raw',
		),
		'whatsapp_url' => array(
			'label'    => __( 'Ссылка WhatsApp', 'migrapro' ),
			'default'  => '#',
			'sanitize' => 'esc_url_raw',
		),
		'telegram_url' => array(
			'label'    => __( 'Ссылка Telegram', 'migrapro' ),
			'default'  => '#',
			'sanitize' => 'esc_url_raw',
		),
		'rating' => array(
			'label'    => __( 'Текст рейтинга', 'migrapro' ),
			'default'  => '4,8 на Яндекс.Картах и 2ГИС',
			'sanitize' => 'sanitize_text_field',
		),
	);

	foreach ( $settings as $key => $setting ) {
		$setting_id = 'migrapro_' . $key;

		$customizer->add_setting(
			$setting_id,
			array(
				'default'           => $setting['default'],
				'sanitize_callback' => $setting['sanitize'],
			)
		);

		$customizer->add_control(
			$setting_id,
			array(
				'label'   => $setting['label'],
				'section' => 'migrapro_header',
				'type'    => 'text',
			)
		);
	}
}
add_action( 'customize_register', 'migrapro_customize_register' );

/**
 * Register the homepage fields in code so the theme is portable.
 */
function migrapro_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_migrapro_hero',
			'title'    => __( 'Главный экран', 'migrapro' ),
			'fields'   => array(
				array(
					'key'   => 'field_migrapro_tab_main',
					'label' => __( 'Основное', 'migrapro' ),
					'name'  => '',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_migrapro_hero_title',
					'label'         => __( 'Заголовок', 'migrapro' ),
					'name'          => 'hero_title',
					'type'          => 'text',
					'default_value' => 'Миграционные услуги в Москве и Московской области',
					'required'      => 1,
				),
				array(
					'key'           => 'field_migrapro_hero_description',
					'label'         => __( 'Описание', 'migrapro' ),
					'name'          => 'hero_description',
					'type'          => 'textarea',
					'rows'          => 4,
					'new_lines'     => '',
					'default_value' => 'РВП, ВНЖ, гражданство РФ: собираем полный пакет документов и ведём дело до результата. Компаниям — легальное оформление иностранных сотрудников.',
				),
				array(
					'key'           => 'field_migrapro_hero_prompt',
					'label'         => __( 'Подводка к карточкам', 'migrapro' ),
					'name'          => 'hero_prompt',
					'type'          => 'text',
					'default_value' => 'Выберите свой путь.',
				),
				array(
					'key'           => 'field_migrapro_hero_image',
					'label'         => __( 'Изображение', 'migrapro' ),
					'name'          => 'hero_image',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'library'       => 'all',
				),
				array(
					'key'   => 'field_migrapro_tab_citizens',
					'label' => __( 'Иностранным гражданам', 'migrapro' ),
					'name'  => '',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_migrapro_citizens_label',
					'label'         => __( 'Метка', 'migrapro' ),
					'name'          => 'citizens_label',
					'type'          => 'text',
					'default_value' => 'Иностранным гражданам',
				),
				array(
					'key'           => 'field_migrapro_citizens_title',
					'label'         => __( 'Заголовок карточки', 'migrapro' ),
					'name'          => 'citizens_title',
					'type'          => 'text',
					'default_value' => 'Оформляю статус себе или семье',
				),
				array(
					'key'           => 'field_migrapro_citizens_text',
					'label'         => __( 'Описание карточки', 'migrapro' ),
					'name'          => 'citizens_text',
					'type'          => 'textarea',
					'rows'          => 4,
					'new_lines'     => '',
					'default_value' => 'РВП, ВНЖ, гражданство РФ. Проверим основание, соберём документы, подадим без ошибок. Не знаете, с чего начать — начните с консультации.',
				),
				array(
					'key'           => 'field_migrapro_citizens_primary_text',
					'label'         => __( 'Основная кнопка — текст', 'migrapro' ),
					'name'          => 'citizens_primary_text',
					'type'          => 'text',
					'default_value' => 'Бесплатная консультация',
				),
				array(
					'key'           => 'field_migrapro_citizens_primary_url',
					'label'         => __( 'Основная кнопка — ссылка', 'migrapro' ),
					'name'          => 'citizens_primary_url',
					'type'          => 'text',
					'instructions'  => __( 'Укажите полный URL, относительный путь или якорь вида #consultation.', 'migrapro' ),
					'default_value' => '#consultation',
				),
				array(
					'key'           => 'field_migrapro_citizens_secondary_text',
					'label'         => __( 'Вторая кнопка — текст', 'migrapro' ),
					'name'          => 'citizens_secondary_text',
					'type'          => 'text',
					'default_value' => 'Смотреть услуги и цены',
				),
				array(
					'key'           => 'field_migrapro_citizens_secondary_url',
					'label'         => __( 'Вторая кнопка — ссылка', 'migrapro' ),
					'name'          => 'citizens_secondary_url',
					'type'          => 'text',
					'instructions'  => __( 'Укажите полный URL, относительный путь или якорь вида #prices.', 'migrapro' ),
					'default_value' => '#prices',
				),
				array(
					'key'   => 'field_migrapro_tab_employers',
					'label' => __( 'Работодателям', 'migrapro' ),
					'name'  => '',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_migrapro_employers_label',
					'label'         => __( 'Метка', 'migrapro' ),
					'name'          => 'employers_label',
					'type'          => 'text',
					'default_value' => 'Работодателям',
				),
				array(
					'key'           => 'field_migrapro_employers_title',
					'label'         => __( 'Заголовок карточки', 'migrapro' ),
					'name'          => 'employers_title',
					'type'          => 'text',
					'default_value' => 'Оформляю иностранных сотрудников',
				),
				array(
					'key'           => 'field_migrapro_employers_text',
					'label'         => __( 'Описание карточки', 'migrapro' ),
					'name'          => 'employers_text',
					'type'          => 'textarea',
					'rows'          => 4,
					'new_lines'     => '',
					'default_value' => 'Разрешения на работу, ВКС, кадровые уведомления в МВД. Более 10 лет в миграционном праве, работаем с компаниями Москвы и области.',
				),
				array(
					'key'           => 'field_migrapro_employers_solution_text',
					'label'         => __( 'Кнопка решения — текст', 'migrapro' ),
					'name'          => 'employers_solution_text',
					'type'          => 'text',
					'default_value' => 'Решение для работодателей',
				),
				array(
					'key'           => 'field_migrapro_employers_solution_url',
					'label'         => __( 'Кнопка решения — ссылка', 'migrapro' ),
					'name'          => 'employers_solution_url',
					'type'          => 'text',
					'instructions'  => __( 'Укажите полный URL, относительный путь или якорь вида #employer-solutions.', 'migrapro' ),
					'default_value' => '#employer-solutions',
				),
				array(
					'key'   => 'field_migrapro_tab_details',
					'label' => __( 'Офисы и показатели', 'migrapro' ),
					'name'  => '',
					'type'  => 'tab',
				),
				array(
					'key'           => 'field_migrapro_office_primary',
					'label'         => __( 'Первая строка об офисах', 'migrapro' ),
					'name'          => 'office_primary',
					'type'          => 'text',
					'default_value' => 'ОФИСЫ В ПОДОЛЬСКЕ И ОДИНЦОВО',
				),
				array(
					'key'           => 'field_migrapro_office_secondary',
					'label'         => __( 'Вторая строка об офисах', 'migrapro' ),
					'name'          => 'office_secondary',
					'type'          => 'text',
					'default_value' => 'РАБОТАЕМ ПО МОСКВЕ И МОСКОВСКОЙ ОБЛАСТИ',
				),
				array(
					'key'        => 'field_migrapro_metrics',
					'label'      => __( 'Показатели', 'migrapro' ),
					'name'       => 'hero_metrics',
					'type'       => 'repeater',
					'layout'     => 'table',
					'min'        => 4,
					'max'        => 4,
					'button_label' => __( 'Добавить показатель', 'migrapro' ),
					'sub_fields' => array(
						array(
							'key'      => 'field_migrapro_metric_value',
							'label'    => __( 'Значение', 'migrapro' ),
							'name'     => 'value',
							'type'     => 'text',
							'required' => 1,
						),
						array(
							'key'      => 'field_migrapro_metric_label',
							'label'    => __( 'Подпись', 'migrapro' ),
							'name'     => 'label',
							'type'     => 'textarea',
							'rows'     => 2,
							'new_lines' => '',
							'required' => 1,
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'page_type',
						'operator' => '==',
						'value'    => 'front_page',
					),
				),
			),
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'active'                => true,
		)
	);
}
add_action( 'acf/init', 'migrapro_register_acf_fields' );
