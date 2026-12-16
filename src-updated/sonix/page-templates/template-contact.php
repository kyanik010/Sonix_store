<?php
/**
 * Template Name: تواصل معنا (SONIX)
 *
 * @package SONIX
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$wa_number      = preg_replace( '/\D+/', '', get_theme_mod( 'sonix_whatsapp_number', '966548295936' ) );
$wa_url         = sonix_get_whatsapp_url();
$wa_channel_url = get_theme_mod( 'sonix_whatsapp_channel_url', 'https://whatsapp.com/channel/0029Vb8hLijBlHpaYVovPv3J' );
$tg_channel_url = get_theme_mod( 'sonix_telegram_channel_url', '' );
$faq_url        = sonix_get_page_url( 'faq', 'page-templates/template-faq.php' );
$contact_status = isset( $_GET['contact_status'] ) ? sanitize_key( wp_unslash( $_GET['contact_status'] ) ) : '';
?>

<div class="container contact-page-wrapper">

	<?php if ( 'sent' === $contact_status ) : ?>
		<div class="alert-box alert-box-success" style="margin-bottom:24px;">
			<i class="fas fa-check-circle"></i>
			<span><?php esc_html_e( 'تم استلام رسالتك بنجاح! سيتواصل معك فريق الدعم الفني في أقرب وقت.', 'sonix' ); ?></span>
		</div>
	<?php elseif ( 'error' === $contact_status ) : ?>
		<div class="alert-box alert-box-danger" style="margin-bottom:24px;">
			<i class="fas fa-exclamation-triangle"></i>
			<span><?php esc_html_e( 'يرجى التحقق من تعبئة الاسم والبريد الإلكتروني الصحيح ونص الرسالة.', 'sonix' ); ?></span>
		</div>
	<?php endif; ?>

	<div class="contact-header" data-aos="fade-down">
		<div class="contact-badge-pill">
			<i class="fas fa-headset"></i>
			<span>خدمة العملاء والدعم الفني 24/7</span>
		</div>
		<h1 class="contact-title">
			يسعدنا دائماً <span>تواصلك معنا</span>
		</h1>
		<p class="contact-subtitle">
			فريق الدعم الفني والمبيعات متواجد على مدار الساعة للإجابة على استفساراتك، وتقديم المساعدة في التفعيل الفوري وضبط اشتراكاتك.
		</p>
	</div>

	<div class="contact-cards-grid" data-aos="fade-up" data-aos-delay="100">

		<div class="contact-channel-card">
			<div class="channel-icon-wrap icon-wrap-wa">
				<i class="fab fa-whatsapp"></i>
			</div>
			<div class="channel-status-tag status-tag-online">
				<i class="fas fa-circle" style="font-size:8px;"></i>
				<span>رد فوري وتفعيل آلي</span>
			</div>
			<h3 class="channel-title">واتساب المبيعات والدعم</h3>
			<p class="channel-desc">مساعدة فورية في اختيار الباقة والتفعيل السريع</p>
			<div class="channel-contact-val" dir="ltr">+<?php echo esc_html( $wa_number ); ?></div>
			<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" class="btn-channel-action btn-action-wa">
				<i class="fab fa-whatsapp"></i>
				<span>مراسلة عبر الواتساب</span>
			</a>
		</div>

		<div class="contact-channel-card">
			<div class="channel-icon-wrap icon-wrap-channel">
				<i class="fas fa-bullhorn"></i>
			</div>
			<div class="channel-status-tag status-tag-channel">
				<i class="fas fa-bolt"></i>
				<span>عروض وأخبار حصرية</span>
			</div>
			<h3 class="channel-title">قناة الواتساب الرسمية</h3>
			<p class="channel-desc">تابع أحدث كوبونات الخصم ومواعيد المباريات الكبرى</p>
			<div class="channel-contact-val">قناة متجر العز VIP</div>
			<a href="<?php echo esc_url( $wa_channel_url ); ?>" target="_blank" rel="noopener" class="btn-channel-action btn-action-channel">
				<i class="fas fa-arrow-left"></i>
				<span>انضم للقناة الرسمية</span>
			</a>
		</div>

		<div class="contact-channel-card">
			<div class="channel-icon-wrap icon-wrap-telegram">
				<i class="fab fa-telegram-plane"></i>
			</div>
			<div class="channel-status-tag status-tag-telegram">
				<i class="fas fa-bullhorn"></i>
				<span>القناة الرسمية لمتجر SONIX</span>
			</div>
			<h3 class="channel-title">قناة التليجرام الرسمية</h3>
			<p class="channel-desc">تابع أخبار وتحديثات وإعلانات متجر SONIX عبر قناتنا الرسمية</p>
			<div class="channel-contact-val">قناة متجر SONIX الرسمية</div>
			<?php if ( ! empty( $tg_channel_url ) ) : ?>
				<a href="<?php echo esc_url( $tg_channel_url ); ?>" target="_blank" rel="noopener" class="btn-channel-action btn-action-telegram">
					<i class="fab fa-telegram-plane"></i>
					<span>الانضمام لقناة تليجرام</span>
				</a>
			<?php else : ?>
				<span class="btn-channel-action btn-action-telegram" aria-disabled="true" style="opacity:0.75; cursor:default;">
					<i class="fab fa-telegram-plane"></i>
					<span>الانضمام لقناة تليجرام</span>
				</span>
			<?php endif; ?>
		</div>

	</div>

	<div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">
		<div class="contact-form-header">
			<h2>💬 أرسل لنا رسالة أو استفساراً مباشراً</h2>
			<p>املأ البيانات أدناه وسيقوم فريق الدعم الفني بالرد عليك في أسرع وقت ممكن.</p>
		</div>

		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="POST">
			<input type="hidden" name="action" value="sonix_contact_form">
			<input type="hidden" name="redirect_to" value="<?php echo esc_url( get_permalink() ); ?>">
			<?php wp_nonce_field( 'sonix_contact_submit', 'sonix_contact_nonce' ); ?>

			<div class="form-grid-row">
				<div class="form-field-group">
					<label for="sonix_contact_name"><i class="fas fa-user" style="color:var(--contact-maroon);"></i> الاسم الكامل</label>
					<input type="text" id="sonix_contact_name" name="contact_name" placeholder="مثال: محمد عبدالله" class="form-input-modern" required>
				</div>

				<div class="form-field-group">
					<label for="sonix_contact_email"><i class="fas fa-envelope" style="color:var(--contact-maroon);"></i> البريد الإلكتروني</label>
					<input type="email" id="sonix_contact_email" name="contact_email" placeholder="example@domain.com" class="form-input-modern" required>
				</div>
			</div>

			<div class="form-grid-row">
				<div class="form-field-group">
					<label for="sonix_contact_whatsapp"><i class="fab fa-whatsapp" style="color:#22C55E;"></i> رقم الواتساب (اختياري)</label>
					<input type="text" id="sonix_contact_whatsapp" name="contact_whatsapp" placeholder="05XXXXXXXX" class="form-input-modern" dir="ltr">
				</div>

				<div class="form-field-group">
					<label for="sonix_contact_topic"><i class="fas fa-tag" style="color:var(--contact-maroon);"></i> نوع الاستفسار</label>
					<select id="sonix_contact_topic" name="contact_topic" class="form-input-modern">
						<option value="subscription">استفسار عن باقات وسيرفرات البث</option>
						<option value="activation">مساعدة في التفعيل وضبط التطبيقات</option>
						<option value="renewal">تجديد اشتراك حالي</option>
						<option value="other">استفسار عام أو اقتراح</option>
					</select>
				</div>
			</div>

			<div class="form-field-group" style="margin-bottom: 18px;">
				<label for="sonix_contact_message"><i class="fas fa-pen" style="color:var(--contact-maroon);"></i> نص الرسالة أو الاستفسار</label>
				<textarea id="sonix_contact_message" name="contact_message" placeholder="أكتب تفاصيل استفسارك أو طلبك هنا..." class="form-input-modern" required></textarea>
			</div>

			<button type="submit" class="btn-form-submit">
				<span>إرسال الرسالة الآن</span>
				<i class="fas fa-paper-plane"></i>
			</button>
		</form>

		<div class="contact-quick-help">
			<span>لديك سؤال متكرر؟</span>
			<a href="<?php echo esc_url( $faq_url ); ?>">
				<span>تصفح قسم الأسئلة الشائعة (FAQ)</span>
				<i class="fas fa-arrow-left"></i>
			</a>
		</div>
	</div>

	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			$is_el_preview = function_exists( 'sonix_is_elementor_preview_or_edit' ) && sonix_is_elementor_preview_or_edit( get_the_ID() );
			if ( $is_el_preview || '' !== trim( get_the_content() ) ) :
				?>
				<div class="sonix-gutenberg-content card-store" style="margin-top:28px;">
					<?php the_content(); ?>
				</div>
				<?php
			endif;
		endwhile;
	endif;
	?>
</div>

<?php
get_footer();
