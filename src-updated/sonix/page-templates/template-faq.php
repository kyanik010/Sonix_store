<?php
/**
 * Template Name: الأسئلة الشائعة (SONIX)
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div class="sonix-page">
	<section class="sonix-page-hero">
		<h1><?php esc_html_e( 'الأسئلة الشائعة والمتكررة', 'sonix' ); ?></h1>
		<p><?php esc_html_e( 'إجابات واضحة وشاملة على أكثر الأسئلة تكراراً من قبل عملائنا', 'sonix' ); ?></p>
	</section>

	<section class="sonix-page-content sonix-faq">
		<details open>
			<summary>كيف استلم اشتراكي بعد عملية الدفع؟</summary>
			<p>تتم عملية التفعيل آلياً وفورياً بمجرد تأكيد الدفع. ستظهر لك بيانات الاشتراك والتفعيل مباشرة على الشاشة، وتصلك نسخة فورية إلى بريدك الإلكتروني ورقم الواتساب المسجل.</p>
		</details>

		<details>
			<summary>ما هي الأجهزة التي يعمل عليها اشتراك IPTV؟</summary>
			<p>يعمل الاشتراك على كافة الأجهزة الذكية: الشاشات الذكية (سامسونج، إل جي)، أجهزة أندرويد بوكس، شاومي، الآيفون، الآيباد، أبل تي في، والكمبيوتر وأجهزة الرسيفر التي تدعم خاصية Xtream / M3U.</p>
		</details>

		<details>
			<summary>هل يتوفر ضمان على الاشتراكات في SONIX؟</summary>
			<p>نعم بكل تأكيد! جميع اشتراكاتنا مشمولة بضمان ذهبي وشامل طوال مدة اشتراكك، مع وجود فريق دعم فني متخصص لمعالجة أي مشكلة قد تواجهك بشكل فوري.</p>
		</details>

		<details>
			<summary>ما هي طرق الدفع المتاحة في المتجر؟</summary>
			<p>تتوفر طرق دفع متعددة تشمل بطاقات مدى، فيزا، ماستركارد، Apple Pay، STC Pay، بالإضافة للتحويل البنكي المباشر.</p>
		</details>

		<details>
			<summary>ماذا أفعل إذا احتجت مساعدة في تشغيل الاشتراك؟</summary>
			<p>يمكنك التواصل مباشرة مع فريق الدعم الفني عبر الواتساب وسيقوم الفني بمساعدتك خطوة بخطوة حتى يعمل البث لديك بنجاح.</p>
		</details>

		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				$is_el_preview = function_exists( 'sonix_is_elementor_preview_or_edit' ) && sonix_is_elementor_preview_or_edit( get_the_ID() );
				if ( $is_el_preview || '' !== trim( get_the_content() ) ) :
					?>
					<div class="sonix-gutenberg-content" style="margin-top:24px;">
						<?php the_content(); ?>
					</div>
					<?php
				endif;
			endwhile;
		endif;
		?>
	</section>
</div>

<?php
get_footer();
