<?php
namespace Saponine\Studio;

defined( 'ABSPATH' ) || exit;
$brands = Portal::brands();
?>
<article class="sn-profile" lang="fa" dir="rtl">
	<header class="sn-profile-hero">
		<?php if ( $profile['hero_image'] ) : ?>
			<img class="sn-profile-portrait" src="<?php echo esc_url( $profile['hero_image'] ); ?>" alt="" fetchpriority="high">
		<?php endif; ?>
		<div>
			<?php if ( $profile['logo_image'] ) : ?>
				<img class="sn-profile-logo" src="<?php echo esc_url( $profile['logo_image'] ); ?>" alt="ساپونین">
			<?php endif; ?>
			<h1>دربارهٔ داروسازی ساپونین</h1>
			<p lang="en" dir="ltr"><?php echo esc_html( $profile['slogan_en'] ); ?></p>
		</div>
	</header>

	<section class="sn-story sn-page-width">
		<div>
			<h2><?php echo esc_html( $profile['headline'] ); ?></h2>
			<?php echo wpautop( esc_html( $profile['intro'] ) ); ?>
			<?php echo wpautop( esc_html( $profile['story'] ) ); ?>
		</div>
		<?php if ( $profile['story_image'] ) : ?>
			<img src="<?php echo esc_url( $profile['story_image'] ); ?>" alt="" loading="lazy">
		<?php endif; ?>
	</section>

	<div class="sn-profile-purpose sn-page-width">
		<?php foreach ( array( 'vision' => array( 'چشم‌انداز', 'Vision' ), 'mission' => array( 'رسالت', 'Mission' ) ) as $key => $label ) : ?>
			<section class="sn-purpose-card">
				<span class="sn-section-en" lang="en" dir="ltr"><?php echo esc_html( $label[1] ); ?></span>
				<h2><?php echo esc_html( $label[0] ); ?></h2>
				<?php echo wpautop( esc_html( $profile[ $key ] ) ); ?>
			</section>
		<?php endforeach; ?>
	</div>

	<section class="sn-values-block" aria-labelledby="sn-values-title">
		<div class="sn-page-width">
			<span class="sn-section-en" lang="en" dir="ltr">Core Values</span>
			<h2 id="sn-values-title">ارزش‌های بنیادین</h2>
			<?php if ( $profile['values'] ) { echo wpautop( esc_html( $profile['values'] ) ); } ?>
			<ul class="sn-values-list">
				<?php foreach ( Company_Profile::PRINCIPLES as $key => $label ) : ?>
					<li>
						<span class="sn-value-icon" aria-hidden="true">
							<svg width="30" height="30" viewBox="0 0 24 24" focusable="false"><use href="<?php echo esc_url( SAPONINE_STUDIO_URL . 'assets/icons/profile-values.svg#' . $key ); ?>"></use></svg>
						</span>
						<h3><?php echo esc_html( $label[0] ); ?></h3>
						<small lang="en" dir="ltr"><?php echo esc_html( $label[1] ); ?></small>
						<p><?php echo esc_html( $profile[ $key ] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="sn-future sn-page-width">
		<div>
			<span class="sn-section-en" lang="en" dir="ltr">Our Future Direction</span>
			<h2>افق پیش روی ما</h2>
			<p><?php echo esc_html( $profile['future'] ); ?></p>
			<dl>
				<?php foreach ( Company_Profile::DIRECTIONS as $key => $title ) : ?>
					<dt><?php echo esc_html( $title ); ?></dt>
					<dd><?php echo esc_html( $profile[ $key ] ); ?></dd>
				<?php endforeach; ?>
			</dl>
		</div>
		<?php if ( $profile['pharmacy_image'] ) : ?>
			<img src="<?php echo esc_url( $profile['pharmacy_image'] ); ?>" alt="" loading="lazy">
		<?php endif; ?>
	</section>

	<section class="sn-brand-slogan">
		<div class="sn-page-width">
			<h2><?php echo esc_html( $profile['slogan_fa'] ); ?></h2>
			<p lang="en" dir="ltr"><?php echo esc_html( $profile['slogan_en'] ); ?></p>
			<p><?php echo esc_html( $profile['slogan_note'] ); ?></p>
		</div>
	</section>

	<section class="sn-portfolio" id="sn-portfolio">
		<div class="sn-page-width">
			<div><h2>خانوادهٔ برندهای ساپونین</h2><p><?php echo esc_html( $profile['portfolio'] ); ?></p><a class="sn-light-link" href="<?php echo esc_url( Portal::url( 'products' ) ); ?>">مشاهدهٔ محصولات</a></div>
			<div class="sn-portfolio-cards">
				<?php foreach ( $brands as $brand ) : ?>
					<a href="<?php echo esc_url( Portal::url( 'brand', $brand['slug'] ) ); ?>"><img src="<?php echo esc_url( $brand['banner_image'] ?: $brand['image'] ); ?>" alt="" loading="lazy"><strong><?php echo esc_html( $brand['title'] ); ?></strong></a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<div class="sn-company-figures sn-page-width">
		<a href="<?php echo esc_url( Portal::url( 'products' ) ); ?>"><b><?php echo esc_html( number_format_i18n( count( Portal::products() ) ) ); ?></b> محصول در کاتالوگ</a>
		<a href="#sn-portfolio"><b><?php echo esc_html( number_format_i18n( count( $brands ) ) ); ?></b> خانوادهٔ برند</a>
		<a href="<?php echo esc_url( Portal::url( 'careers' ) ); ?>">فرصت همکاری با ساپونین</a>
		<a href="<?php echo esc_url( Portal::url( 'contact' ) ); ?>">تماس با دفتر مرکزی</a>
	</div>
</article>
