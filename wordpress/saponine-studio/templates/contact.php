<?php
namespace Saponine\Studio;

defined( 'ABSPATH' ) || exit;
?>
<div class="sns-wrap sns-contact" lang="fa" dir="rtl">
	<section class="sns-contact-location" aria-labelledby="sns-office-title">
		<div class="sns-contact-map">
			<?php if ( $office_preview ) : ?>
				<?php if ( $preview_url ) : ?><a class="sns-office-preview" href="<?php echo esc_url( $preview_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="مشاهدهٔ محدودهٔ دفتر مرکزی در نشان"><?php endif; ?>
				<img class="sns-office-map-image" width="880" height="600" src="<?php echo esc_url( SAPONINE_STUDIO_URL . 'assets/images/sohrevardi-map.webp' ); ?>" alt="نقشهٔ محدودهٔ سهروردی شمالی و خیابان محمود قندی در تهران">
				<?php if ( $preview_url ) : ?></a><?php endif; ?>
				<a class="sns-map-attribution" href="https://www.openstreetmap.org/copyright" dir="ltr" lang="en">© OpenStreetMap contributors</a>
				<details class="sns-map-interactive">
					<summary><span>نقشهٔ تعاملی</span><span>بازگشت به نمای محله</span></summary>
					<iframe title="نقشهٔ تعاملی محدودهٔ دفتر مرکزی" loading="lazy" referrerpolicy="no-referrer" src="<?php echo esc_url( $map_url ); ?>"></iframe>
				</details>
			<?php elseif ( $map_url ) : ?>
				<iframe title="<?php echo empty( $contact['area_only'] ) ? 'موقعیت دفتر مرکزی روی نقشه' : 'محدودهٔ دفتر مرکزی روی نقشه'; ?>" loading="lazy" referrerpolicy="no-referrer" src="<?php echo esc_url( $map_url ); ?>"></iframe>
			<?php else : ?>
				<div class="sns-street-grid" aria-hidden="true"></div>
				<?php if ( $located && ! empty( $contact['sample'] ) ) : ?>
					<p class="sns-map-caption">موقعیت نمونه · نقشهٔ شماتیک</p>
				<?php elseif ( ! $directions ) : ?>
					<p class="sns-map-caption">موقعیتی برای نمایش ثبت نشده است.</p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<div class="sns-location-footer">
			<h2 id="sns-office-title">موقعیت دفتر مرکزی</h2>
			<?php if ( $directions ) : ?>
				<nav class="sns-directions" aria-label="مسیریابی دفتر مرکزی">
					<?php foreach ( $directions as $label => $url ) : ?>
						<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>
	<section class="sns-contact-info" aria-labelledby="sns-channels-title">
		<h2 id="sns-channels-title">راه‌های ارتباط با ساپونین</h2>
		<?php Service_Pages::contact_details( $contact ); ?>
	</section>
</div>
