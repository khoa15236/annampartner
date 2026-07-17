<?php
/**
 * Theme Footer Template
 *
 * @package Annam_Partners
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * ── CHAT / SOCIAL WIDGET CONFIG ─────────────────────────────────────────
 * Điền thông tin của bạn vào đây. Để trống ('') thì widget tương ứng sẽ
 * không được nhúng vào trang.
 *
 *  - annam_fb_page_id      : Page ID số của Fanpage Facebook (không phải username).
 *                            Lấy tại: Trang FB > Giới thiệu > ID Trang, hoặc
 *                            https://www.facebook.com/<ten-trang>/about
 *  - annam_fb_username     : Username/slug của Fanpage, dùng để tạo link m.me
 *                            (VD: facebook.com/annampartners -> "annampartners")
 *  - annam_zalo_oaid       : OA ID của Zalo Official Account (lấy trong Zalo OA Admin
 *                            > Kênh của tôi > ID Official Account)
 *
 * LƯU Ý QUAN TRỌNG cho Facebook Customer Chat Plugin:
 * Vào trang Facebook > Cài đặt > Nhắn tin > Plugin chat trên trang web,
 * thêm domain của website vào danh sách "Tên miền được cho phép" — nếu
 * không thêm domain, khung chat sẽ không hiện ra ngoài website.
 */
$annam_fb_page_id  = '100024826712523';
$annam_fb_username = 'khoa74112';
$annam_zalo_oaid   = ''; // để sau
?>

</main><!-- #primary -->

<footer class="site-footer">
	<!-- Hexagonal pattern vector background -->
	<div class="hexagon-bg" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/image/hexagon-pattern.svg' ); ?>');"></div>
	
	<div class="container">
		<div class="footer-top">
			<!-- Column 1: Brand details -->
			<div class="footer-col branding-col">
				<div class="footer-logo" style="margin-bottom: 20px;">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/image/logo.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" style="height: 48px; width: auto;" />
				</div>
				<p style="font-size: 0.9rem; line-height: 1.6; opacity: 0.85; margin-bottom: 15px;">
					<?php echo esc_html( annam_t( 'ANNAM PARTNERS - Tổ chức tư vấn đầu tư chuyên nghiệp hàng đầu. Kiến tạo giá trị gia tăng bền vững từ định hướng tầm nhìn chiến lược.' ) ); ?>
				</p>
				<span class="eyebrow" style="margin-bottom: 0; font-size: 0.65rem; color: var(--color-gold);"><?php echo esc_html( annam_t( 'FROM VISION TO VALUE' ) ); ?></span>
			</div>

			<!-- Column 2: Navigation Links -->
			<div class="footer-col">
				<h4 class="footer-widget-title"><?php echo esc_html( annam_t( 'Liên kết' ) ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'menu_class'     => 'footer-links',
						'container'      => false,
					) );
				} else {
					?>
					<ul class="footer-links">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( annam_t( 'Trang chủ' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/gioi-thieu' ) ); ?>"><?php echo esc_html( annam_t( 'Giới thiệu' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/nang-luc' ) ); ?>"><?php echo esc_html( annam_t( 'Năng lực' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/du-an' ) ); ?>"><?php echo esc_html( annam_t( 'Dự án' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/lien-he' ) ); ?>"><?php echo esc_html( annam_t( 'Liên hệ' ) ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<!-- Column 3: Corporate Services Links -->
			<div class="footer-col">
				<h4 class="footer-widget-title"><?php echo esc_html( annam_t( 'Dịch vụ' ) ); ?></h4>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/dich-vu#structuring' ) ); ?>"><?php echo esc_html( annam_t( 'Cấu trúc tài chính' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/dich-vu#ma' ) ); ?>"><?php echo esc_html( annam_t( 'Tư vấn M&A chuyên sâu' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/dich-vu#fundraising' ) ); ?>"><?php echo esc_html( annam_t( 'Thu hút nguồn vốn ngoại' ) ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/dich-vu#joint-venture' ) ); ?>"><?php echo esc_html( annam_t( 'Hợp tác liên doanh lâu dài' ) ); ?></a></li>
				</ul>
			</div>

			<!-- Column 4: Address Details -->
			<div class="footer-col">
				<h4 class="footer-widget-title"><?php echo esc_html( annam_t( 'Trụ sở chính' ) ); ?></h4>
				<ul class="footer-links" style="list-style: none; padding-left: 0;">
					<li style="font-size: 0.9rem; opacity: 0.85; margin-bottom: 12px; display: flex; gap: 8px;">
						<span style="color: var(--color-gold); font-weight: bold;">&#128205;</span>
						<span><?php echo esc_html( annam_t( 'Tầng 18, Toà nhà Bitexco Office, Quận 1, TP. Hồ Chí Minh, Việt Nam' ) ); ?></span>
					</li>
					<li style="font-size: 0.9rem; opacity: 0.85; margin-bottom: 12px; display: flex; gap: 8px;">
						<span style="color: var(--color-gold); font-weight: bold;">&#128222;</span>
						<span><a href="tel:+842838210000" style="opacity: 1; color: inherit;">+84 28 3821 0000</a></span>
					</li>
					<li style="font-size: 0.9rem; opacity: 0.85; margin-bottom: 12px; display: flex; gap: 8px;">
						<span style="color: var(--color-gold); font-weight: bold;">&#9993;</span>
						<span><a href="mailto:info@annampartners.vn" style="opacity: 1; color: inherit;">info@annampartners.vn</a></span>
					</li>
				</ul>
			</div>
		</div>

		<!-- Footer Bottom Copyright Credits -->
		<div class="footer-bottom">
			<div class="footer-copyright">
				&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved. Registered Investment Consultant.
			</div>
			<div class="footer-author" style="font-family: var(--font-eyebrow); font-size: 0.7rem; letter-spacing: 0.1em;">
				DESIGNED BY <a href="https://gomedia.vn/" target="_blank" rel="noopener noreferrer" style="color: var(--color-gold-light); font-weight: 600;">GO MEDIA</a>
			</div>
		</div>
	</div>
</footer>

<!-- Floating Contact Dock (hover to reveal) -->
<div class="floating-dock" id="floating-dock">
	<div class="dock-items" id="dock-items">
		<a href="tel:+842838210000" class="dock-item" aria-label="Gọi ngay">
			<span class="dock-item-label">Gọi ngay</span>
			<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
				<path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/>
			</svg>
		</a>
		<a href="https://zalo.me/0382100000" target="_blank" rel="noopener noreferrer" class="dock-item" aria-label="Chat Zalo">
			<span class="dock-item-label">Chat Zalo</span>
			<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
				<path d="M12 2C6.48 2 2 5.92 2 10.5c0 2.68 1.5 5.07 3.8 6.5-.17.63-.6 2.18-.69 2.5-.11.39.16.39.33.28.14-.09 2.23-1.52 3.13-2.13.75.11 1.53.17 2.33.17 5.52 0 10-3.92 10-8.5S17.52 2 12 2zm5.5 7.5c-.28 0-.5-.22-.5-.5s.22-.5.5-.5.5.22.5.5-.22.5-.5.5zm-3.5 0c-.28 0-.5-.22-.5-.5s.22-.5.5-.5.5.22.5.5-.22.5-.5.5zm-3.5 0c-.28 0-.5-.22-.5-.5s.22-.5.5-.5.5.22.5.5-.22.5-.5.5z"/>
			</svg>
		</a>
		<a href="mailto:info@annampartners.vn" class="dock-item" aria-label="Gửi Email">
			<span class="dock-item-label">Gửi Email</span>
			<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
				<path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
			</svg>
		</a>
		<?php if ( ! empty( $annam_fb_username ) ) : ?>
		<!-- m.me mở thẳng app Messenger trên điện thoại, hoặc web Messenger trên máy tính -->
		<a href="https://m.me/<?php echo esc_attr( $annam_fb_username ); ?>" target="_blank" rel="noopener noreferrer" class="dock-item" aria-label="Chat Messenger">
			<span class="dock-item-label">Chat Messenger</span>
			<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
				<path d="M12 2C6.48 2 2 6.13 2 11.7c0 3.19 1.5 6.03 3.85 7.89.2.16.32.4.33.66l.07 2.16a.87.87 0 0 0 1.22.77l2.4-1.06c.2-.09.44-.11.66-.05.79.22 1.63.34 2.47.34 5.52 0 10-4.13 10-9.71C23 6.13 18.52 2 12 2zm.99 12.86-2.55-2.72-4.98 2.72 5.48-5.82 2.61 2.72 4.9-2.72-5.46 5.82z"/>
			</svg>
		</a>
		<?php endif; ?>
	</div>

	<div class="dock-trigger" id="dock-trigger" role="button" tabindex="0" aria-label="Liên hệ">
		<span class="dock-trigger-label">Liên hệ</span>
		<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
			<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
		</svg>
	</div>
</div>

<?php if ( ! empty( $annam_fb_page_id ) ) : ?>
<!-- Facebook Messenger Customer Chat Plugin — nhớ thêm domain vào
     "Tên miền được cho phép" trong Cài đặt Nhắn tin của Fanpage. -->
<div id="fb-root"></div>
<div id="fb-customer-chat" class="fb-customerchat"
	 data-page_id="<?php echo esc_attr( $annam_fb_page_id ); ?>"
	 data-attribution="biz_inbox"></div>
<script>
	window.fbAsyncInit = function () {
		FB.init( { xfbml: true, version: 'v19.0' } );
	};
	( function ( d, s, id ) {
		var js, fjs = d.getElementsByTagName( s )[ 0 ];
		if ( d.getElementById( id ) ) return;
		js = d.createElement( s ); js.id = id;
		js.src = 'https://connect.facebook.net/vi_VN/sdk/xfbml.customerchat.js';
		fjs.parentNode.insertBefore( js, fjs );
	} ( document, 'script', 'facebook-jssdk' ) );
</script>
<?php endif; ?>

<?php if ( ! empty( $annam_zalo_oaid ) ) : ?>
<!-- Zalo Chat Widget -->
<div class="zalo-chat-widget"
	 data-oaid="<?php echo esc_attr( $annam_zalo_oaid ); ?>"
	 data-welcome-message="Xin chào! Annam Partners có thể hỗ trợ gì cho bạn?"
	 data-autopopup="0"
	 data-width=""
	 data-height=""></div>
<script src="https://sp.zalo.me/plugins/sdk.js"></script>
<?php endif; ?>

<!-- GTranslate widget — must NOT use display:none; Google Translate iframe
     needs to be in a rendered (even if invisible) container to initialise.
     We push it off-screen instead. -->
<div id="annam-gt-widget"
     style="position:absolute;left:-9999px;top:-9999px;width:1px;height:1px;overflow:hidden;pointer-events:none;"
     aria-hidden="true">
	<?php if ( shortcode_exists( 'gtranslate' ) ) { echo do_shortcode( '[gtranslate]' ); } ?>
</div>

<?php wp_footer(); ?>
</body>
</html>
