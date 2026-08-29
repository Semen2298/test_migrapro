<?php
/**
 * Site header.
 *
 * @package MigraPro
 */

$phone            = get_theme_mod( 'migrapro_phone', '+7 (495) 859-00-51' );
$phone_href       = preg_replace( '/[^+\d]/', '', $phone );
$hours            = get_theme_mod( 'migrapro_hours', 'Пн–Пт: 09:00–18:00' );
$consultation     = get_theme_mod( 'migrapro_consultation_text', 'Бесплатная консультация' );
$consultation_url = get_theme_mod( 'migrapro_consultation_url', '#consultation' );
$whatsapp_url     = get_theme_mod( 'migrapro_whatsapp_url', '#' );
$telegram_url     = get_theme_mod( 'migrapro_telegram_url', '#' );
$rating           = get_theme_mod( 'migrapro_rating', '4,8 на Яндекс.Картах и 2ГИС' );
$rating_value     = $rating;
$rating_text      = '';
$logo_id          = (int) get_theme_mod( 'custom_logo' );
$services_menu    = migrapro_get_services_menu_data();
$services_parent  = ! empty( $services_menu['parent'] ) ? (int) $services_menu['parent']->ID : 0;
$has_phone        = '' !== trim( (string) $phone );
$has_hours        = '' !== trim( (string) $hours );
$has_whatsapp     = '' !== trim( (string) $whatsapp_url );
$has_telegram     = '' !== trim( (string) $telegram_url );
$has_consultation = '' !== trim( (string) $consultation ) && '' !== trim( (string) $consultation_url );
$has_contacts     = $has_phone || $has_hours || $has_whatsapp || $has_telegram || $has_consultation;
$has_mobile       = $has_phone || $services_parent;

if ( preg_match( '/^(\S+)\s+(.+)$/u', $rating, $rating_parts ) ) {
	$rating_value = $rating_parts[1];
	$rating_text  = $rating_parts[2];
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header">
	<div class="header__container">
		<div class="header__top">
			<a class="header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php if ( $logo_id ) : ?>
					<?php
					echo wp_get_attachment_image(
						$logo_id,
						'full',
						false,
						array(
							'class' => 'header__logo-image',
							'alt'   => get_bloginfo( 'name' ),
						)
					);
					?>
				<?php else : ?>
					<img class="header__logo-image" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo.png' ); ?>" width="168" height="35" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php endif; ?>
			</a>

			<?php if ( $has_contacts ) : ?>
				<div class="header__contacts">
					<?php if ( $has_whatsapp || $has_telegram ) : ?>
						<div class="header__socials" aria-label="<?php esc_attr_e( 'Мессенджеры', 'migrapro' ); ?>">
							<?php if ( $has_whatsapp ) : ?>
								<a class="header__social-link" href="<?php echo esc_url( $whatsapp_url ); ?>" aria-label="<?php esc_attr_e( 'Написать в WhatsApp', 'migrapro' ); ?>">
									<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/whatsapp.svg' ); ?>" width="24" height="24" alt="">
								</a>
							<?php endif; ?>
							<?php if ( $has_telegram ) : ?>
								<a class="header__social-link" href="<?php echo esc_url( $telegram_url ); ?>" aria-label="<?php esc_attr_e( 'Написать в Telegram', 'migrapro' ); ?>">
									<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/telegram.svg' ); ?>" width="24" height="24" alt="">
								</a>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $has_phone || $has_hours ) : ?>
						<div class="header__phone-group">
							<?php if ( $has_phone ) : ?>
								<a class="header__phone" href="tel:<?php echo esc_attr( $phone_href ); ?>"><?php echo esc_html( $phone ); ?></a>
							<?php endif; ?>
							<?php if ( $has_hours ) : ?>
								<span class="header__schedule"><?php echo esc_html( $hours ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $has_consultation ) : ?>
						<a class="button button--consultation" href="<?php echo esc_url( $consultation_url ); ?>">
							<?php echo esc_html( $consultation ); ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $has_mobile ) : ?>
				<div class="header__mobile-controls">
					<?php if ( $has_phone ) : ?>
						<a class="header__mobile-button" href="tel:<?php echo esc_attr( $phone_href ); ?>" aria-label="<?php esc_attr_e( 'Позвонить', 'migrapro' ); ?>">
							<img class="header__mobile-icon" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/phone-mob.svg' ); ?>" width="30" height="30" alt="">
						</a>
					<?php endif; ?>
					<?php if ( $services_parent ) : ?>
						<button class="header__mobile-button" type="button" aria-expanded="false" aria-controls="services-menu" data-menu-toggle>
							<img class="header__mobile-icon" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/burgermenu.svg' ); ?>" width="30" height="30" alt="">
							<span class="visually-hidden"><?php esc_html_e( 'Открыть меню', 'migrapro' ); ?></span>
						</button>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="header__bottom">
			<?php
			wp_nav_menu(
				array(
					'theme_location'       => 'primary',
					'container'            => 'nav',
					'container_class'      => 'navigation',
					'container_aria_label' => __( 'Основная навигация', 'migrapro' ),
					'menu_class'           => 'navigation__list',
					'menu_id'              => 'primary-navigation',
					'depth'                => 1,
					'fallback_cb'          => false,
					'item_spacing'         => 'discard',
					'walker'               => new Migrapro_Primary_Menu_Walker( $services_parent ),
				)
			);
			?>

			<?php if ( '' !== trim( (string) $rating ) ) : ?>
				<div class="rating" aria-label="<?php echo esc_attr( $rating ); ?>">
					<span class="rating__stars" aria-hidden="true">★★★★★</span>
					<span class="rating__text"><span><?php echo esc_html( $rating_value ); ?></span><?php echo $rating_text ? ' ' . esc_html( $rating_text ) : ''; ?></span>
				</div>
			<?php endif; ?>
		</div>

		<?php migrapro_render_services_menu( $services_menu ); ?>
	</div>
</header>
