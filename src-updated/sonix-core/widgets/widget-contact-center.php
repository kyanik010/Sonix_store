<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class SONIX_Widget_Contact_Center extends \Elementor\Widget_Base {
	public function get_name() {
		return 'sonix-contact-center';
	}
	public function get_title() {
		return __( 'مركز التواصل والدعم SONIX', 'sonix-core' );
	}
	public function get_icon() {
		return 'eicon-form-horizontal';
	}
	public function get_categories() {
		return array( 'sonix-elements' );
	}
	public function get_style_depends() {
		return array( 'sonix-page-contact' );
	}
	public function get_script_depends() {
		return array( 'sonix-store-ui' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_header',
			array( 'label' => __( 'مقدمة التواصل', 'sonix-core' ) )
		);
		$this->add_control(
			'badge',
			array(
				'label'   => __( 'الشارة', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'خدمة العملاء والدعم الفني 24/7',
			)
		);
		$this->add_control(
			'title',
			array(
				'label'   => __( 'العنوان', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => 'يسعدنا دائماً تواصلك معنا',
			)
		);
		$this->add_control(
			'subtitle',
			array(
				'label'   => __( 'الوصف', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXTAREA,
				'default' => 'فريق الدعم الفني والمبيعات متواجد على مدار الساعة للإجابة على استفساراتك، وتقديم المساعدة في التفعيل الفوري وضبط اشتراكاتك.',
			)
		);
		$this->end_controls_section();

		$this->start_controls_section(
			'section_channels',
			array( 'label' => __( 'قنوات الدعم', 'sonix-core' ) )
		);
		$this->add_control(
			'whatsapp_number',
			array(
				'label'   => __( 'رقم الواتساب', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => function_exists( 'sonix_get_wa_number' ) ? sonix_get_wa_number() : '966548295936',
			)
		);
		$this->add_control(
			'channel_url',
			array(
				'label'   => __( 'رابط قناة الواتساب الرسمية', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => '',
			)
		);
		$this->add_control(
			'support_email',
			array(
				'label'   => __( 'بريد الدعم الفني', 'sonix-core' ),
				'type'    => \Elementor\Controls_Manager::TEXT,
				'default' => get_option( 'admin_email' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$settings    = $this->get_settings_for_display();
		$wa_clean    = preg_replace( '/[^0-9]/', '', (string) $settings['whatsapp_number'] ) ?: '966548295936';
		$channel_url = trim( (string) $settings['channel_url'] );
		$email       = sanitize_email( $settings['support_email'] ) ?: get_option( 'admin_email' );
		$faq_url     = function_exists( 'sonix_get_page_url_by_slug' ) ? sonix_get_page_url_by_slug( 'faq', '/faq/' ) : home_url( '/faq/' );
		?>
		<div class="container contact-page-wrapper">
			<div class="contact-header" data-aos="fade-down">
				<div class="contact-badge-pill"><i class="fas fa-headset"></i> <span><?php echo esc_html( $settings['badge'] ); ?></span></div>
				<h1 class="contact-title"><?php echo esc_html( $settings['title'] ); ?></h1>
				<p class="contact-subtitle"><?php echo esc_html( $settings['subtitle'] ); ?></p>
			</div>

			<div class="contact-cards-grid" data-aos="fade-up" data-aos-delay="100">
				<div class="contact-channel-card">
					<div class="channel-icon-wrap icon-wrap-wa"><i class="fab fa-whatsapp"></i></div>
					<div class="channel-status-tag status-tag-online"><i class="fas fa-circle" style="font-size:8px;"></i><span>رد فوري وتفعيل آلي</span></div>
					<h3 class="channel-title">واتساب المبيعات والدعم</h3>
					<p class="channel-desc">مساعدة فورية في اختيار الباقة والتفعيل السريع</p>
					<div class="channel-contact-val"></div>
					<a href="<?php echo esc_url( 'https://wa.me/' . $wa_clean ); ?>" target="_blank" rel="noopener" class="btn-channel-action btn-action-wa">
						<i class="fab fa-whatsapp"></i> <span>مراسلة عبر الواتساب</span>
					</a>
				</div>

				<div class="contact-channel-card">
					<div class="channel-icon-wrap icon-wrap-channel"><i class="fas fa-bullhorn"></i></div>
					<div class="channel-status-tag status-tag-channel"><i class="fas fa-bolt"></i><span>عروض وأخبار حصرية</span></div>
					<h3 class="channel-title">قناة الواتساب الرسمية</h3>
					<p class="channel-desc">تابع أحدث كوبونات الخصم ومواعيد المباريات الكبرى</p>
					<div class="channel-contact-val"></div>
					<?php if ( '' !== $channel_url ) : ?>
						<a href="<?php echo esc_url( $channel_url ); ?>" target="_blank" rel="noopener" class="btn-channel-action btn-action-channel">
							<i class="fas fa-arrow-left"></i> <span>انضم للقناة الرسمية</span>
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( 'https://wa.me/' . $wa_clean ); ?>" target="_blank" rel="noopener" class="btn-channel-action btn-action-channel">
							<i class="fas fa-arrow-left"></i> <span>اطلب رابط القناة</span>
						</a>
					<?php endif; ?>
				</div>

				<div class="contact-channel-card">
					<div class="channel-icon-wrap icon-wrap-mail"><i class="fas fa-envelope"></i></div>
					<div class="channel-status-tag status-tag-mail"><i class="fas fa-clock"></i><span>رد خلال أقل من 24 ساعة</span></div>
					<h3 class="channel-title">البريد الإلكتروني</h3>
					<p class="channel-desc">للاستفسارات الرسمية وطلبات الشراكة والشكاوى</p>
					<div class="channel-contact-val"></div>
					<a href="mailto:<?php echo esc_attr( $email ); ?>" class="btn-channel-action btn-action-mail">
						<i class="fas fa-paper-plane"></i> <span>إرسال بريد إلكتروني</span>
					</a>
				</div>
			</div>

			<div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">
				<div class="contact-form-header">
					<h2>💬 أرسل لنا رسالة أو استفساراً مباشراً</h2>
					<p>املأ البيانات أدناه وسيقوم فريق الدعم الفني بالرد عليك في أسرع وقت ممكن.</p>
				</div>

				<form action="#" method="POST" onsubmit="if(typeof window.handleContactFormSubmit==='function'){return window.handleContactFormSubmit(this, event);} event.preventDefault(); var fb=this.querySelector('.sonix-contact-feedback'); if(fb){fb.style.display='block'; fb.style.background='#fef2f2'; fb.style.color='#b91c1c'; fb.style.border='1px solid #fecaca'; fb.textContent='تعذر تحميل نظام الإرسال حالياً، يرجى التواصل معنا مباشرة عبر الواتساب.';} return false;">
					<div class="form-grid-row">
						<div class="form-field-group">
							<label><i class="fas fa-user" style="color:var(--contact-maroon);"></i> الاسم الكامل</label>
							<input type="text" name="contact_name" placeholder="مثال: محمد عبدالله" class="form-input-modern" required>
						</div>
						<div class="form-field-group">
							<label><i class="fas fa-envelope" style="color:var(--contact-maroon);"></i> البريد الإلكتروني</label>
							<input type="email" name="contact_email" placeholder="example@domain.com" class="form-input-modern" required>
						</div>
					</div>
					<div class="form-grid-row">
						<div class="form-field-group">
							<label><i class="fab fa-whatsapp" style="color:#22C55E;"></i> رقم الواتساب (اختياري)</label>
							<input type="text" name="contact_whatsapp" placeholder="05XXXXXXXX" class="form-input-modern" dir="ltr">
						</div>
						<div class="form-field-group">
							<label><i class="fas fa-tag" style="color:var(--contact-maroon);"></i> نوع الاستفسار</label>
							<select name="contact_type" class="form-input-modern">
								<option value="subscription">استفسار عن باقات وسيرفرات البث</option>
								<option value="activation">مساعدة في التفعيل وضبط التطبيقات</option>
								<option value="renewal">تجديد اشتراك حالي</option>
								<option value="other">استفسار عام أو اقتراح</option>
							</select>
						</div>
					</div>
					<div class="form-field-group" style="margin-bottom: 18px;">
						<label><i class="fas fa-pen" style="color:var(--contact-maroon);"></i> نص الرسالة أو الاستفسار</label>
						<textarea name="contact_message" placeholder="أكتب تفاصيل استفسارك أو طلبك هنا..." class="form-input-modern" required></textarea>
					</div>
					<button type="submit" class="btn-form-submit">
						<span>إرسال الرسالة الآن</span>
						<i class="fas fa-paper-plane"></i>
					</button>
					<div class="sonix-contact-feedback" role="status" aria-live="polite" style="display:none; margin-top:12px; padding:12px 14px; border-radius:10px; font-size:13.5px; font-weight:700;"></div>
				</form>

				<div class="contact-quick-help">
					<span>لديك سؤال متكرر؟</span>
					<a href="<?php echo esc_url( $faq_url ); ?>">
						<span>تصفح قسم الأسئلة الشائعة (FAQ)</span>
						<i class="fas fa-arrow-left"></i>
					</a>
				</div>
			</div>
		</div>
		<?php
	}
}
