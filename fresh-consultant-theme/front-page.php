<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$pelatihan_query_file = get_template_directory() . '/inc/pelatihan-query.php';
if ( file_exists( $pelatihan_query_file ) ) {
	require_once $pelatihan_query_file;
}

$catalog_data    = function_exists( 'fct_get_pelatihan_catalog_data' ) ? fct_get_pelatihan_catalog_data() : array();
$pelatihan_query = isset( $catalog_data['query'] ) ? $catalog_data['query'] : null;
$search_query    = isset( $catalog_data['search_query'] ) ? $catalog_data['search_query'] : '';
$kategori        = isset( $catalog_data['kategori'] ) ? $catalog_data['kategori'] : '';
$metode          = isset( $catalog_data['metode'] ) ? $catalog_data['metode'] : '';
$sertifikasi     = isset( $catalog_data['sertifikasi'] ) ? $catalog_data['sertifikasi'] : '';
$lokasi          = isset( $catalog_data['lokasi'] ) ? $catalog_data['lokasi'] : '';
$urutkan         = isset( $catalog_data['urutkan'] ) ? $catalog_data['urutkan'] : 'terbaru';
$paged           = isset( $catalog_data['paged'] ) ? absint( $catalog_data['paged'] ) : ( get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : ( get_query_var( 'page' ) ? absint( get_query_var( 'page' ) ) : 1 ) );

$non_sert_data  = function_exists( 'fct_get_non_sertifikasi_catalog_data' ) ? fct_get_non_sertifikasi_catalog_data() : array();
$non_sert_query = isset( $non_sert_data['query'] ) ? $non_sert_data['query'] : null;
$paged_non      = isset( $non_sert_data['paged_non'] ) ? max( 1, absint( $non_sert_data['paged_non'] ) ) : 1;
?>

<main class="site-main">
	<section class="hero-banner" style="background-image: linear-gradient(rgba(15, 23, 42, 0.7), rgba(30, 58, 138, 0.7)),url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/banner-hero.webp' ); ?>');">
		<div class="container">
			<span class="hero-eyebrow">Program Pelatihan</span>
			<div class="hero-title-group">
				<span class="border-vertical"></span>
				<h1 class="hero-title">Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
			</div>
		</div>
	</section>

	<section class="catalog-page" id="katalog-pelatihan">
		<div class="container">

			<form class="catalog-filter-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<div class="search-row">
					<div class="search-input-wrap">
						<span class="search-icon" aria-hidden="true">&#128269;</span>
						<input
							type="search"
							name="s_pelatihan"
							value="<?php echo esc_attr( $search_query ); ?>"
							placeholder="Cari pelatihan atau kompetensi.."
							aria-label="Cari pelatihan atau kompetensi"
						>
					</div>
					<button type="submit" class="btn-cari">Cari Pelatihan</button>
				</div>

				<div class="filter-pills-row">
					<select name="kategori" class="filter-pill" aria-label="Kategori">
						<option value="">Kategori</option>
						<?php
						if ( function_exists( 'fct_render_taxonomy_options' ) ) {
							fct_render_taxonomy_options( 'kategori_pelatihan', $kategori );
						}
						?>
					</select>

					<select name="metode" class="filter-pill" aria-label="Metode">
						<option value="">Metode</option>
						<?php
						if ( function_exists( 'fct_render_taxonomy_options' ) ) {
							fct_render_taxonomy_options( 'metode_pelatihan', $metode );
						}
						?>
					</select>

					<select name="sertifikasi" class="filter-pill" aria-label="Sertifikasi">
						<option value="">Sertifikasi</option>
						<?php
						if ( function_exists( 'fct_render_taxonomy_options' ) ) {
							fct_render_taxonomy_options( 'jenis_sertifikasi', $sertifikasi );
						}
						?>
					</select>

					<select name="lokasi" class="filter-pill" aria-label="Lokasi">
						<option value="">Lokasi</option>
						<?php
						if ( function_exists( 'fct_render_taxonomy_options' ) ) {
							fct_render_taxonomy_options( 'lokasi_pelatihan', $lokasi );
						}
						?>
					</select>

					<select name="urutkan" class="filter-pill" aria-label="Urutkan">
						<option value="terbaru" <?php selected( $urutkan, 'terbaru' ); ?>>Urutkan</option>
						<option value="terlama" <?php selected( $urutkan, 'terlama' ); ?>>Terlama</option>
						<option value="judul_asc" <?php selected( $urutkan, 'judul_asc' ); ?>>Judul (A-Z)</option>
					</select>
				</div>
			</form>

			<div class="catalog-section" aria-label="Daftar Pelatihan Sertifikasi">
				<h2 class="catalog-heading">
					<?php
					if ( $sertifikasi ) {
						$term_obj = get_term_by( 'slug', $sertifikasi, 'jenis_sertifikasi' );
						echo esc_html( $term_obj ? $term_obj->name : 'Sertifikasi' );
					} else {
						echo 'Sertifikasi';
					}
					?>
				</h2>

				<?php if ( $pelatihan_query instanceof WP_Query && $pelatihan_query->have_posts() ) : ?>
					<div class="pelatihan-grid">
						<?php
						while ( $pelatihan_query->have_posts() ) :
							$pelatihan_query->the_post();

							$metode_terms = get_the_terms( get_the_ID(), 'metode_pelatihan' );
							$badge_metode = ( ! is_wp_error( $metode_terms ) && ! empty( $metode_terms ) ) ? $metode_terms[0]->name : 'Online';

							$kat_terms = get_the_terms( get_the_ID(), 'kategori_pelatihan' );
							$kat_label = ( ! is_wp_error( $kat_terms ) && ! empty( $kat_terms ) ) ? $kat_terms[0]->name : 'K3 & Safety';

							$lok_terms = get_the_terms( get_the_ID(), 'lokasi_pelatihan' );
							$lok_label = ( ! is_wp_error( $lok_terms ) && ! empty( $lok_terms ) ) ? $lok_terms[0]->name : 'Yogyakarta';

							$tanggal_meta   = get_post_meta( get_the_ID(), 'tanggal_pelatihan', true );
							$tanggal_tampil = $tanggal_meta ? $tanggal_meta : get_the_date( 'j F Y' );
							?>
							<article class="pelatihan-card">
								<a href="<?php the_permalink(); ?>" class="pelatihan-card-link">
									<div class="pelatihan-thumb-box">
										<span class="badge-metode"><?php echo esc_html( $badge_metode ); ?></span>
										<?php if ( has_post_thumbnail() ) : ?>
											<?php the_post_thumbnail( 'medium', array( 'class' => 'pelatihan-thumb-img' ) ); ?>
										<?php else : ?>
											<div class="pelatihan-thumb-placeholder">Foto</div>
										<?php endif; ?>
									</div>

									<div class="pelatihan-card-body">
										<h3 class="pelatihan-card-title"><?php the_title(); ?></h3>
										<p class="pelatihan-card-meta-top">
											<span><?php echo esc_html( $kat_label ); ?></span>
											<span class="meta-sep">|</span>
											<span><?php echo esc_html( $lok_label ); ?></span>
										</p>
										<p class="pelatihan-card-date">
											<span aria-hidden="true">&#128197;</span>
											<span><?php echo esc_html( $tanggal_tampil ); ?></span>
										</p>
									</div>
								</a>
							</article>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>

					<?php
					$big         = 999999999;
					$filter_args = array_filter(
						array(
							's_pelatihan' => $search_query,
							'kategori'    => $kategori,
							'metode'      => $metode,
							'sertifikasi' => $sertifikasi,
							'lokasi'      => $lokasi,
							'urutkan'     => ( 'terbaru' !== $urutkan ) ? $urutkan : '',
						)
					);

					$pagination_links = paginate_links(
						array(
							'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
							'format'    => '?paged=%#%',
							'current'   => max( 1, $paged ),
							'total'     => $pelatihan_query->max_num_pages,
							'prev_text' => '&lsaquo;',
							'next_text' => '&rsaquo;',
							'add_args'  => $filter_args,
							'type'      => 'array',
						)
					);

					if ( ! empty( $pagination_links ) ) :
						?>
						<nav class="catalog-pagination" aria-label="Navigasi Halaman Pelatihan">
							<ul class="pagination-list">
								<?php foreach ( $pagination_links as $link ) : ?>
									<li class="pagination-item"><?php echo wp_kses_post( $link ); ?></li>
								<?php endforeach; ?>
							</ul>
						</nav>
					<?php endif; ?>
				<?php else : ?>
					<p class="catalog-empty">Belum ada data pelatihan yang sesuai dengan pencarian atau filter.</p>
				<?php endif; ?>
			</div>

		</div>
	</section>

	<section class="page-content-area">
		<div class="container">
			<?php
			if ( have_posts() ) :
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
			endif;
			?>
		</div>
	</section>

	<section class="catalog-section-non-sertifikasi" id="non-sertifikasi" aria-label="Daftar Pelatihan Non Sertifikasi">
		<div class="container">
			<h2 class="catalog-heading">Non Sertifikasi</h2>

			<?php if ( $non_sert_query instanceof WP_Query && $non_sert_query->have_posts() ) : ?>
				<div class="pelatihan-grid">
					<?php
					while ( $non_sert_query->have_posts() ) :
						$non_sert_query->the_post();

						$metode_terms = get_the_terms( get_the_ID(), 'metode_pelatihan' );
						$badge_metode = ( ! is_wp_error( $metode_terms ) && ! empty( $metode_terms ) ) ? $metode_terms[0]->name : 'Online';

						$kat_terms = get_the_terms( get_the_ID(), 'kategori_pelatihan' );
						$kat_label = ( ! is_wp_error( $kat_terms ) && ! empty( $kat_terms ) ) ? $kat_terms[0]->name : 'K3 & Safety';

						$lok_terms = get_the_terms( get_the_ID(), 'lokasi_pelatihan' );
						$lok_label = ( ! is_wp_error( $lok_terms ) && ! empty( $lok_terms ) ) ? $lok_terms[0]->name : 'Yogyakarta';

						$tanggal_meta   = get_post_meta( get_the_ID(), 'tanggal_pelatihan', true );
						$tanggal_tampil = $tanggal_meta ? $tanggal_meta : get_the_date( 'j F Y' );
						?>
						<article class="pelatihan-card">
							<a href="<?php the_permalink(); ?>" class="pelatihan-card-link">
								<div class="pelatihan-thumb-box">
									<span class="badge-metode"><?php echo esc_html( $badge_metode ); ?></span>
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'medium', array( 'class' => 'pelatihan-thumb-img' ) ); ?>
									<?php else : ?>
										<div class="pelatihan-thumb-placeholder">Foto</div>
									<?php endif; ?>
								</div>

								<div class="pelatihan-card-body">
									<h3 class="pelatihan-card-title"><?php the_title(); ?></h3>
									<p class="pelatihan-card-meta-top">
										<span><?php echo esc_html( $kat_label ); ?></span>
										<span class="meta-sep">|</span>
										<span><?php echo esc_html( $lok_label ); ?></span>
									</p>
									<p class="pelatihan-card-date">
										<span aria-hidden="true">&#128197;</span>
										<span><?php echo esc_html( $tanggal_tampil ); ?></span>
									</p>
								</div>
							</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</div>

				<?php
				$non_big         = 999999999;
				$non_filter_args = array_filter(
					array(
						's_pelatihan' => $search_query,
						'kategori'    => $kategori,
						'metode'      => $metode,
						'sertifikasi' => $sertifikasi,
						'lokasi'      => $lokasi,
						'urutkan'     => ( 'terbaru' !== $urutkan ) ? $urutkan : '',
					)
				);

					$base_url = is_front_page() ? home_url( '/' ) : get_permalink();
						$non_base_url = str_replace(
							$non_big,
							'%#%',
							add_query_arg(
								array_merge(
									$non_filter_args,
									array( 'paged_non' => $non_big )
								),
								$base_url
							)
						);

				$non_pagination = paginate_links(
					array(
						'base'      => $non_base_url,
						'format'    => '',
						'current'   => $paged_non,
						'total'     => $non_sert_query->max_num_pages,
						'prev_text' => '&lsaquo;',
						'next_text' => '&rsaquo;',
						'type'      => 'array',
					)
				);

				if ( ! empty( $non_pagination ) ) :
					?>
					<nav class="catalog-pagination" aria-label="Navigasi Halaman Pelatihan Non Sertifikasi">
						<ul class="pagination-list">
							<?php foreach ( $non_pagination as $link ) : ?>
								<li class="pagination-item"><?php echo wp_kses_post( $link ); ?></li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<p class="catalog-empty">Belum ada data pelatihan non sertifikasi yang sesuai.</p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();