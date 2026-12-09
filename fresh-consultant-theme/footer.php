<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fresh_consultant_footer_fallback_menu() {
	$home = esc_url( home_url( '/' ) );
	echo '<ul class="footer-nav-list">';
	echo '<li><a href="' . $home . '">Beranda</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/tentang-kami/' ) ) . '">Tentang Kami</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/kontak/' ) ) . '">Kontak</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/artikel/' ) ) . '">Artikel</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/aktivitas/' ) ) . '">Aktivitas</a></li>';
	echo '</ul>';
}

$theme_uri = get_template_directory_uri();
$alpk3_img = get_stylesheet_directory() . '/assets/images/logo-alpk3.png';
$iso1_img  = get_stylesheet_directory() . '/assets/images/logo-iso-1.png';
$iso2_img  = get_stylesheet_directory() . '/assets/images/logo-iso-2.png';
?>

<footer class="site-footer" id="colophon">
	<div class="container">
		<div class="footer-top-brand">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo-link" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<span class="footer-brand-mark">
					<span class="footer-brand-top">FRESH</span>
					<span class="footer-brand-bottom">Consultant</span>
					<span class="footer-brand-swoosh" aria-hidden="true"></span>
				</span>
			</a>
		</div>

		<div class="footer-main-grid">
			<!-- Kolom Kiri: Profil Perusahaan & Badge -->
			<div class="footer-company-col">
				<h2 class="footer-company-name">PT FRESH GALANG MANDIRI</h2>
				<hr class="footer-divider">
				<p class="footer-address">
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
				</p>
				<hr class="footer-divider">

				<div class="footer-badges-row">
					<div class="footer-badge-group">
						<span class="footer-badge-label">Terdaftar di</span>
						<div class="footer-badge-box">
							<?php if ( file_exists( $alpk3_img ) ) : ?>
								<img src="<?php echo esc_url( $theme_uri . '/assets/images/logo-alpk3.png' ); ?>" alt="ALPK3 Indonesia">
							<?php else : ?>
								<span class="badge-pill-alpk3">ALPK3 INDONESIA</span>
							<?php endif; ?>
						</div>
					</div>

					<div class="footer-badge-group">
						<span class="footer-badge-label">Tersertifikasi</span>
						<div class="footer-badge-box footer-iso-group">
							<?php if ( file_exists( $iso1_img ) ) : ?>
								<img src="<?php echo esc_url( $theme_uri . '/assets/images/logo-iso-1.png' ); ?>" alt="Sertifikasi ISO 1">
							<?php else : ?>
								<span class="badge-circle-iso">ISO</span>
							<?php endif; ?>

							<?php if ( file_exists( $iso2_img ) ) : ?>
								<img src="<?php echo esc_url( $theme_uri . '/assets/images/logo-iso-2.png' ); ?>" alt="Sertifikasi ISO 2">
							<?php else : ?>
								<span class="badge-circle-iso">ISO</span>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>

			<!-- Kolom Tengah: Navigasi -->
			<div class="footer-nav-col">
				<h3 class="footer-col-heading">Navigasi</h3>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'footer-nav-list',
						'fallback_cb'    => 'fresh_consultant_footer_fallback_menu',
						'depth'          => 1,
					)
				);
				?>
			</div>

			<!-- Kolom Kanan: Butuh Bantuan -->
			<div class="footer-help-col">
				<h3 class="footer-col-heading">Butuh bantuan?</h3>

				<div class="footer-contact-item">
					<span class="footer-contact-icon" aria-hidden="true">&#9742;</span>
					<div class="footer-contact-info">
						<span class="footer-contact-title">Kontak</span>
						<a href="tel:02744221986" class="footer-contact-value">(0274) 422-1986</a>
					</div>
				</div>

				<div class="footer-contact-item">
					<span class="footer-contact-icon" aria-hidden="true">&#9993;</span>
					<div class="footer-contact-info">
						<span class="footer-contact-title">Email</span>
						<a href="mailto:fresh_consultant@yahoo.com" class="footer-contact-value">fresh_consultant@yahoo.com</a>
					</div>
				</div>
			</div>
		</div>

		<hr class="footer-bottom-rule">

		<div class="footer-bottom-bar">
			<p class="footer-copyright">Copyright 2026. PT FRESH GALANG MANDIRI</p>

			<div class="footer-socials" aria-label="Media Sosial">
				<a href="https://linkedin.com" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="LinkedIn">in</a>
				<a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="Instagram">&#9678;</a>
				<a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="Facebook">f</a>
				<a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="YouTube">&#9654;</a>
				<a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="footer-social-btn" aria-label="TikTok">&#9835;</a>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>