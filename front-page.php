<?php
/**
 * Homepage template.
 *
 * @package MigraPro
 */

get_header();

$theme_uri       = get_template_directory_uri();
$hero_image      = (int) migrapro_get_field( 'hero_image', 0 );
$hero_title      = migrapro_get_field( 'hero_title', 'Миграционные услуги в Москве и Московской области' );
$hero_description = migrapro_get_field( 'hero_description', 'РВП, ВНЖ, гражданство РФ: собираем полный пакет документов и ведём дело до результата. Компаниям — легальное оформление иностранных сотрудников.' );
$hero_prompt     = migrapro_get_field( 'hero_prompt', 'Выберите свой путь.' );

$citizens_label          = migrapro_get_field( 'citizens_label', 'Иностранным гражданам' );
$citizens_title          = migrapro_get_field( 'citizens_title', 'Оформляю статус себе или семье' );
$citizens_text           = migrapro_get_field( 'citizens_text', 'РВП, ВНЖ, гражданство РФ. Проверим основание, соберём документы, подадим без ошибок. Не знаете, с чего начать — начните с консультации.' );
$citizens_primary_text   = migrapro_get_field( 'citizens_primary_text', 'Бесплатная консультация' );
$citizens_primary_url    = migrapro_get_field( 'citizens_primary_url', '#consultation' );
$citizens_secondary_text = migrapro_get_field( 'citizens_secondary_text', 'Смотреть услуги и цены' );
$citizens_secondary_url  = migrapro_get_field( 'citizens_secondary_url', '#prices' );

$employers_label         = migrapro_get_field( 'employers_label', 'Работодателям' );
$employers_title         = migrapro_get_field( 'employers_title', 'Оформляю иностранных сотрудников' );
$employers_text          = migrapro_get_field( 'employers_text', 'Разрешения на работу, ВКС, кадровые уведомления в МВД. Более 10 лет в миграционном праве, работаем с компаниями Москвы и области.' );
$employers_solution_text = migrapro_get_field( 'employers_solution_text', 'Решение для работодателей' );
$employers_solution_url  = migrapro_get_field( 'employers_solution_url', '#employer-solutions' );

$office_primary   = migrapro_get_field( 'office_primary', 'ОФИСЫ В ПОДОЛЬСКЕ И ОДИНЦОВО' );
$office_secondary = migrapro_get_field( 'office_secondary', 'РАБОТАЕМ ПО МОСКВЕ И МОСКОВСКОЙ ОБЛАСТИ' );

$has_hero_intro         = migrapro_has_text( $hero_title ) || migrapro_has_text( $hero_description ) || migrapro_has_text( $hero_prompt );
$has_citizens_primary   = migrapro_has_text( $citizens_primary_text ) && migrapro_has_text( $citizens_primary_url );
$has_citizens_secondary = migrapro_has_text( $citizens_secondary_text ) && migrapro_has_text( $citizens_secondary_url );
$has_citizens_content   = migrapro_has_text( $citizens_label ) || migrapro_has_text( $citizens_title ) || migrapro_has_text( $citizens_text );
$has_citizens_card      = $has_citizens_content || $has_citizens_primary || $has_citizens_secondary;
$has_employers_action   = migrapro_has_text( $employers_solution_text ) && migrapro_has_text( $employers_solution_url );
$has_employers_content  = migrapro_has_text( $employers_label ) || migrapro_has_text( $employers_title ) || migrapro_has_text( $employers_text );
$has_employers_card     = $has_employers_content || $has_employers_action;
$has_office_card        = migrapro_has_text( $office_primary ) || migrapro_has_text( $office_secondary );

$metrics = migrapro_get_field(
	'hero_metrics',
	array(
		array(
			'value' => 'Более 10 лет',
			'label' => 'помогаем с миграционными документами',
		),
		array(
			'value' => '6 000+',
			'label' => 'оформлений по РВП, ВНЖ и гражданству',
		),
		array(
			'value' => '2 офиса',
			'label' => 'Подольск и Одинцово: приём рядом с домом, без поездки в центр',
		),
		array(
			'value' => '4,8',
			'label' => 'рейтинг на Яндекс.Картах и 2ГИС',
		),
	)
);

if ( is_array( $metrics ) ) {
	$metrics = array_filter(
		array_slice( $metrics, 0, 4 ),
		function ( $metric ) {
			return is_array( $metric )
				&& ( migrapro_has_text( isset( $metric['value'] ) ? $metric['value'] : '' )
					|| migrapro_has_text( isset( $metric['label'] ) ? $metric['label'] : '' ) );
		}
	);
}

$metric_icons = array( 'badge-check.svg', 'clipboard-check.svg', 'building.svg', 'star.svg' );
?>

<main>
	<section class="hero"<?php echo migrapro_has_text( $hero_title ) ? ' aria-labelledby="hero-title"' : ' aria-label="' . esc_attr__( 'Главный экран', 'migrapro' ) . '"'; ?>>
		<div class="hero__container">
			<figure class="hero__media">
				<?php if ( $hero_image ) : ?>
					<?php
					echo wp_get_attachment_image(
						$hero_image,
						'full',
						false,
						array(
							'class'         => 'hero__image',
							'loading'       => 'eager',
							'fetchpriority' => 'high',
							'decoding'      => 'async',
						)
					);
					?>
				<?php else : ?>
					<img class="hero__image" src="<?php echo esc_url( $theme_uri . '/assets/img/hero-img.png' ); ?>" width="1536" height="1024" alt="<?php esc_attr_e( 'Паспорт Российской Федерации, государственные символы и флаг России', 'migrapro' ); ?>" loading="eager" fetchpriority="high" decoding="async">
				<?php endif; ?>
			</figure>

			<?php if ( $has_hero_intro ) : ?>
				<div class="hero__intro">
					<?php if ( migrapro_has_text( $hero_title ) ) : ?>
						<h1 class="hero__title" id="hero-title"><?php echo esc_html( $hero_title ); ?></h1>
					<?php endif; ?>
					<?php if ( migrapro_has_text( $hero_description ) ) : ?>
						<p class="hero__description"><?php echo esc_html( $hero_description ); ?></p>
					<?php endif; ?>
					<?php if ( migrapro_has_text( $hero_prompt ) ) : ?>
						<p class="hero__prompt"><?php echo esc_html( $hero_prompt ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $has_citizens_card || $has_employers_card || $has_office_card ) : ?>
				<div class="hero__body">
					<?php if ( $has_citizens_card || $has_employers_card ) : ?>
						<div class="hero__cards">
							<?php if ( $has_citizens_card ) : ?>
								<article class="service-card" id="services">
									<?php if ( $has_citizens_content ) : ?>
										<div class="service-card__content">
											<?php if ( migrapro_has_text( $citizens_label ) ) : ?>
												<p class="service-card__label"><?php echo esc_html( $citizens_label ); ?></p>
											<?php endif; ?>
											<?php if ( migrapro_has_text( $citizens_title ) ) : ?>
												<h2 class="service-card__title"><?php echo esc_html( $citizens_title ); ?></h2>
											<?php endif; ?>
											<?php if ( migrapro_has_text( $citizens_text ) ) : ?>
												<p class="service-card__description"><?php echo esc_html( $citizens_text ); ?></p>
											<?php endif; ?>
										</div>
									<?php endif; ?>
									<?php if ( $has_citizens_primary || $has_citizens_secondary ) : ?>
										<div class="service-card__actions">
											<?php if ( $has_citizens_primary ) : ?>
												<a class="button button--primary" href="<?php echo esc_url( $citizens_primary_url ); ?>"><?php echo esc_html( $citizens_primary_text ); ?></a>
											<?php endif; ?>
											<?php if ( $has_citizens_secondary ) : ?>
												<a class="button button--secondary" href="<?php echo esc_url( $citizens_secondary_url ); ?>"><?php echo esc_html( $citizens_secondary_text ); ?></a>
											<?php endif; ?>
										</div>
									<?php endif; ?>
								</article>
							<?php endif; ?>

							<?php if ( $has_employers_card ) : ?>
								<article class="service-card" id="employers">
									<?php if ( $has_employers_content ) : ?>
										<div class="service-card__content">
											<?php if ( migrapro_has_text( $employers_label ) ) : ?>
												<p class="service-card__label"><?php echo esc_html( $employers_label ); ?></p>
											<?php endif; ?>
											<?php if ( migrapro_has_text( $employers_title ) ) : ?>
												<h2 class="service-card__title"><?php echo esc_html( $employers_title ); ?></h2>
											<?php endif; ?>
											<?php if ( migrapro_has_text( $employers_text ) ) : ?>
												<p class="service-card__description"><?php echo esc_html( $employers_text ); ?></p>
											<?php endif; ?>
										</div>
									<?php endif; ?>
									<?php if ( $has_employers_action ) : ?>
										<div class="service-card__actions service-card__actions--single">
											<a class="button button--primary" href="<?php echo esc_url( $employers_solution_url ); ?>">
												<span><?php echo esc_html( $employers_solution_text ); ?></span>
												<span class="button__arrow" aria-hidden="true"></span>
											</a>
										</div>
									<?php endif; ?>
								</article>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( $has_office_card ) : ?>
						<aside class="office-card" aria-label="<?php esc_attr_e( 'География работы', 'migrapro' ); ?>">
							<?php if ( migrapro_has_text( $office_primary ) ) : ?>
								<p class="office-card__text"><?php echo esc_html( $office_primary ); ?></p>
							<?php endif; ?>
							<?php if ( migrapro_has_text( $office_secondary ) ) : ?>
								<p class="office-card__text"><?php echo esc_html( $office_secondary ); ?></p>
							<?php endif; ?>
						</aside>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( is_array( $metrics ) && $metrics ) : ?>
				<section class="stats" aria-labelledby="stats-title">
					<h2 class="visually-hidden" id="stats-title"><?php esc_html_e( 'Показатели компании', 'migrapro' ); ?></h2>
					<?php foreach ( $metrics as $index => $metric ) : ?>
						<?php $metric_icon = isset( $metric_icons[ $index ] ) ? $metric_icons[ $index ] : 'star.svg'; ?>
						<article class="stats__item">
							<span class="stats__icon" aria-hidden="true">
								<img src="<?php echo esc_url( $theme_uri . '/assets/img/' . $metric_icon ); ?>" width="24" height="24" alt="">
							</span>
							<div class="stats__content">
								<?php if ( migrapro_has_text( isset( $metric['value'] ) ? $metric['value'] : '' ) ) : ?>
									<h3 class="stats__value"><?php echo esc_html( $metric['value'] ); ?></h3>
								<?php endif; ?>
								<?php if ( migrapro_has_text( isset( $metric['label'] ) ? $metric['label'] : '' ) ) : ?>
									<p class="stats__description"><?php echo esc_html( $metric['label'] ); ?></p>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</section>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
