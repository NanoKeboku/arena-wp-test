<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fresh_consultant_fallback_menu() {
	$home = esc_url( home_url( '/' ) );
	echo '<ul class="site-nav-list">';
	echo '<li><a href="' . $home . '">Beranda</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/tentang-kami/' ) ) . '">Tentang Kami</a></li>';
	echo '<li class="menu-item-has-children">';
	echo '<a href="' . $home . '#katalog-pelatihan">Pelatihan <span class="nav-chevron" aria-hidden="true">&#709;</span></a>';
	echo '<ul class="sub-menu">';
	echo '<li><a href="' . $home . '#katalog-pelatihan">Sertifikasi</a></li>';
	echo '<li><a href="' . $home . '#non-sertifikasi">Non Sertifikasi</a></li>';
	echo '</ul>';
	echo '</li>';
	echo '<li><a href="' . esc_url( home_url( '/artikel/' ) ) . '">Artikel</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/aktivitas/' ) ) . '">Aktivitas</a></li>';
	echo '<li><a href="' . esc_url( home_url( '/kontak/' ) ) . '">Kontak</a></li>';
	echo '</ul>';
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="masthead">
	<div class="container site-header-inner">
		<div class="site-branding">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo-link" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<span class="brand-mark">
						<span class="brand-mark-top">FRESH</span>
						<span class="brand-mark-bottom">Consultant</span>
						<span class="brand-mark-swoosh" aria-hidden="true"></span>
					</span>
				<?php endif; ?>
			</a>
		</div>

		<nav class="site-nav" id="site-navigation" aria-label="Navigasi Utama">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'site-nav-list',
					'fallback_cb'    => 'fresh_consultant_fallback_menu',
				)
			);
			?>
		</nav>

		<div class="site-header-actions">
			<button type="button" class="header-search-btn" id="headerSearchToggle" aria-expanded="false" aria-controls="headerSearchBar" aria-label="Buka Pencarian">
				<span aria-hidden="true">&#128269;</span>
			</button>

			<a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>" class="btn-hubungi-kami">
				Hubungi Kami
			</a>

			<button type="button" class="mobile-menu-btn" id="mobileMenuToggle" aria-expanded="false" aria-controls="site-navigation" aria-label="Buka Menu">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</div>

	<div class="header-search-drawer" id="headerSearchBar" hidden>
		<div class="container">
			<form class="header-search-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input
					type="search"
					name="s_pelatihan"
					placeholder="Cari pelatihan, sertifikasi, atau kompetensi..."
					aria-label="Cari pelatihan"
				>
				<button type="submit" class="btn-cari">Cari</button>
			</form>
		</div>
	</div>
</header>