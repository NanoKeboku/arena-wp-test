<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$fct_split_lines = static function ( $raw, $fallback_lines ) {
	$source = ( '' !== trim( (string) $raw ) ) ? $raw : implode( "\n", $fallback_lines );
	$lines  = preg_split( '/\r\n|\r|\n/', trim( (string) $source ) );
	$items  = array();

	foreach ( $lines as $line ) {
		$line = trim( ltrim( $line, "-*• \t" ) );
		if ( '' !== $line ) {
			$items[] = $line;
		}
	}

	return $items;
};

while ( have_posts() ) :
	the_post();

	$post_id      = get_the_ID();
	$post_type    = get_post_type( $post_id );
	$is_non_sert  = ( 'non_sertifikasi' === $post_type );
	$program_nama = get_the_title();

	$metode_terms = get_the_terms( $post_id, 'metode_pelatihan' );
	$metode_label = ( ! is_wp_error( $metode_terms ) && ! empty( $metode_terms ) ) ? $metode_terms[0]->name : 'Tatap Muka (Offline)';

	$lokasi_terms = get_the_terms( $post_id, 'lokasi_pelatihan' );
	$lokasi_label = ( ! is_wp_error( $lokasi_terms ) && ! empty( $lokasi_terms ) ) ? $lokasi_terms[0]->name : 'Yogyakarta';

	$tanggal_meta  = get_post_meta( $post_id, 'tanggal_pelatihan', true );
	$tanggal_label = $tanggal_meta ? $tanggal_meta : '2 - 4 September 2026';

	$badge_meta = get_post_meta( $post_id, '_info_sertifikat', true );
	if ( '' === trim( (string) $badge_meta ) ) {
		$badge_meta = $is_non_sert
			? 'Program Pelatihan Non Sertifikasi (Sertifikat Kehadiran Resmi)'
			: 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)';
	}

	$modul_raw = get_post_meta( $post_id, '_modul_pelatihan', true );
	if ( '' === trim( (string) $modul_raw ) ) {
		$modul_raw = "Kelompok Dasar | Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2 JP)\n"
			. "Kelompok Dasar | Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1 JP)\n"
			. "Kelompok Dasar | Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1 JP)\n"
			. "Kelompok Dasar | Prinsip Penerapan Faktor Jatuh (2 JP)\n"
			. "Kelompok Dasar | Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4 JP)\n"
			. "Kelompok Dasar | Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1 JP)\n"
			. "Kelompok Dasar | Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1 JP)\n"
			. "Kelompok Penunjang | Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2 JP)";
	}

	$groups = array();
	$lines  = preg_split( '/\r\n|\r|\n/', trim( (string) $modul_raw ) );
	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line ) {
			continue;
		}
		$parts     = explode( '|', $line, 2 );
		$group_key = isset( $parts[1] ) ? trim( $parts[0] ) : 'Kelompok Dasar';
		$item_text = isset( $parts[1] ) ? trim( $parts[1] ) : trim( $parts[0] );

		if ( ! isset( $groups[ $group_key ] ) ) {
			$groups[ $group_key ] = array();
		}
		$groups[ $group_key ][] = $item_text;
	}

	$raw_content = trim( get_the_content() );
	$persyaratan = get_post_meta( $post_id, '_persyaratan_pelatihan', true );
	$fasilitas   = get_post_meta( $post_id, '_fasilitas_pelatihan', true );
	$metode_ajar = get_post_meta( $post_id, '_metode_ajar_pelatihan', true );
	$jadwal_info = get_post_meta( $post_id, '_jadwal_pelatihan_detail', true );

	$persyaratan_items = $fct_split_lines(
		$persyaratan,
		array(
			'Berpendidikan sekurang-kurangnya berpendidikan SLTA',
			'Berbadan sehat',
			'Berkelakuan baik',
			'Bekerja penuh di instansi yang bersangkutan',
		)
	);

	$fasilitas_items = $fct_split_lines(
		$fasilitas,
		array(
			'Training Kit',
			'Handout',
			'Sertifikat',
			'1x Makan Siang & 2x Coffee Break',
			'Souvenir',
		)
	);

	$method_items = $fct_split_lines(
		$metode_ajar,
		array(
			'Pre Test',
			'Presentation',
			'Discussion',
			'Case Study',
			'Post Test',
			'Evaluation',
		)
	);

	/* Format jadwal: "Tanggal | Tempat | Kota" per baris (opsional di meta _jadwal_pelatihan_detail) */
	$jadwal_rows = array();
	if ( '' !== trim( (string) $jadwal_info ) ) {
		$j_lines = preg_split( '/\r\n|\r|\n/', trim( (string) $jadwal_info ) );
		foreach ( $j_lines as $j_line ) {
			$j_line = trim( $j_line );
			if ( '' === $j_line ) {
				continue;
			}
			$cols          = explode( '|', $j_line );
			$jadwal_rows[] = array(
				'tanggal' => isset( $cols[0] ) && '' !== trim( $cols[0] ) ? trim( $cols[0] ) : $tanggal_label,
				'tempat'  => isset( $cols[1] ) && '' !== trim( $cols[1] ) ? trim( $cols[1] ) : '-',
				'kota'    => isset( $cols[2] ) && '' !== trim( $cols[2] ) ? trim( $cols[2] ) : $lokasi_label,
			);
		}
	}
	if ( empty( $jadwal_rows ) ) {
		$jadwal_rows[] = array(
			'tanggal' => $tanggal_label,
			'tempat'  => '-',
			'kota'    => $lokasi_label,
		);
	}

	/* Rekomendasi 3 program terkait */
	$related_query = new WP_Query(
		array(
			'post_type'      => $post_type,
			'post_status'    => 'publish',
			'posts_per_page' => 3,
			'post__not_in'   => array( $post_id ),
		)
	);
	?>

	<main class="detail-pelatihan-page">
		<section class="detail-hero-section">
			<div class="container detail-hero-grid">
				<div class="detail-hero-content">
					<h1 class="detail-hero-title"><?php echo esc_html( $program_nama ); ?></h1>

					<div class="detail-cert-badge">
						<span class="detail-cert-icon" aria-hidden="true">&#10003;</span>
						<span><?php echo esc_html( $badge_meta ); ?></span>
					</div>

					<div class="detail-hero-cta">
						<a href="#form-pendaftaran-pelatihan" class="btn-daftar-primary">Daftar Pelatihan Sekarang</a>
					</div>
				</div>

				<div class="detail-hero-media">
					<div class="detail-hero-photo-wrap">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large', array( 'class' => 'detail-hero-photo' ) ); ?>
						<?php else : ?>
							<img
								src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/banner-hero.webp' ); ?>"
								alt="<?php echo esc_attr( $program_nama ); ?>"
								class="detail-hero-photo"
							>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<div class="detail-meta-strip">
			<div class="container detail-meta-strip-grid">
				<div class="detail-meta-item">
					<span class="detail-meta-icon" aria-hidden="true">&#128197;</span>
					<span class="detail-meta-text"><?php echo esc_html( $tanggal_label ); ?></span>
				</div>

				<div class="detail-meta-item">
					<span class="detail-meta-icon" aria-hidden="true">&#128187;</span>
					<span class="detail-meta-text"><?php echo esc_html( $metode_label ); ?></span>
				</div>

				<div class="detail-meta-item">
					<span class="detail-meta-icon" aria-hidden="true">&#128205;</span>
					<span class="detail-meta-text"><?php echo esc_html( $lokasi_label ); ?></span>
				</div>
			</div>
		</div>

		<nav class="detail-tabs-nav" aria-label="Navigasi Informasi Program">
			<div class="container">
				<ul class="detail-tabs-list" role="tablist">
					<li>
						<button type="button" class="detail-tab-btn is-active" role="tab" aria-selected="true" data-tab="tab-overview">
							Overview
						</button>
					</li>
					<li>
						<button type="button" class="detail-tab-btn" role="tab" aria-selected="false" data-tab="tab-kurikulum">
							Kurikulum
						</button>
					</li>
					<li>
						<button type="button" class="detail-tab-btn" role="tab" aria-selected="false" data-tab="tab-persyaratan">
							Persyaratan
						</button>
					</li>
					<li>
						<button type="button" class="detail-tab-btn" role="tab" aria-selected="false" data-tab="tab-fasilitas">
							Fasilitas
						</button>
					</li>
					<li>
						<button type="button" class="detail-tab-btn" role="tab" aria-selected="false" data-tab="tab-method">
							Training Method
						</button>
					</li>
					<li>
						<button type="button" class="detail-tab-btn" role="tab" aria-selected="false" data-tab="tab-jadwal">
							Jadwal
						</button>
					</li>
				</ul>
			</div>
		</nav>

		<section class="detail-main-section">
			<div class="container detail-main-grid">
				<div class="detail-content-col">
					<div id="tab-overview" class="detail-tab-panel is-active" role="tabpanel">
						<h2 class="detail-section-heading">Tentang Pelatihan</h2>
						<div class="detail-rich-text">
							<?php
							if ( '' !== $raw_content ) {
								the_content();
							} else {
								echo '<p>Program <strong>' . esc_html( $program_nama ) . '</strong> dirancang untuk membekali peserta dan tenaga kerja dengan pemahaman konsep serta keterampilan praktis sesuai standar operasional dan keselamatan kerja di lapangan.</p>';
							}
							?>
						</div>

						<?php if ( ! empty( $groups ) ) : ?>
							<h2 class="detail-section-heading detail-section-gap">Modul yang Dipelajari</h2>
							<div class="modul-accordion-list">
								<?php foreach ( $groups as $group_name => $items ) : ?>
									<div class="modul-accordion-card is-open">
										<button type="button" class="modul-accordion-header" aria-expanded="true">
											<span class="modul-group-title"><?php echo esc_html( $group_name ); ?></span>
											<span class="modul-chevron" aria-hidden="true">&#94;</span>
										</button>
										<div class="modul-accordion-body">
											<ul class="modul-checklist">
												<?php foreach ( $items as $item_label ) : ?>
													<li class="modul-checklist-item">
														<span class="modul-check-icon" aria-hidden="true">&#10003;</span>
														<span><?php echo esc_html( $item_label ); ?></span>
													</li>
												<?php endforeach; ?>
											</ul>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $persyaratan_items ) ) : ?>
							<h2 class="detail-section-heading detail-section-gap">Persyaratan Peserta</h2>
							<div class="detail-checklist-card">
								<ul class="modul-checklist">
									<?php foreach ( $persyaratan_items as $req_item ) : ?>
										<li class="modul-checklist-item">
											<span class="modul-check-icon" aria-hidden="true">&#10003;</span>
											<span><?php echo esc_html( $req_item ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $fasilitas_items ) ) : ?>
							<h2 class="detail-section-heading detail-section-gap">Fasilitas</h2>
							<div class="detail-checklist-card">
								<ul class="modul-checklist">
									<?php foreach ( $fasilitas_items as $fas_item ) : ?>
										<li class="modul-checklist-item">
											<span class="modul-check-icon" aria-hidden="true">&#10003;</span>
											<span><?php echo esc_html( $fas_item ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $method_items ) ) : ?>
							<h2 class="detail-section-heading detail-section-gap">Training Method</h2>
							<div class="detail-checklist-card">
								<ul class="modul-checklist">
									<?php foreach ( $method_items as $m_item ) : ?>
										<li class="modul-checklist-item">
											<span class="modul-check-icon" aria-hidden="true">&#10003;</span>
											<span><?php echo esc_html( $m_item ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<h2 class="detail-section-heading detail-section-gap">Jadwal Pelatihan Tersedia</h2>
						<div class="jadwal-table-wrap">
							<table class="jadwal-table">
								<thead>
									<tr>
										<th>Tanggal</th>
										<th>Tempat</th>
										<th>Kota</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $jadwal_rows as $row ) : ?>
										<tr>
											<td class="jadwal-col-tanggal"><?php echo esc_html( $row['tanggal'] ); ?></td>
											<td><?php echo esc_html( $row['tempat'] ); ?></td>
											<td><?php echo esc_html( $row['kota'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>

					<div id="tab-kurikulum" class="detail-tab-panel" role="tabpanel">
						<h2 class="detail-section-heading">Kurikulum &amp; Modul</h2>
						<div class="modul-accordion-list">
							<?php foreach ( $groups as $group_name => $items ) : ?>
								<div class="modul-accordion-card is-open">
									<button type="button" class="modul-accordion-header" aria-expanded="true">
										<span class="modul-group-title"><?php echo esc_html( $group_name ); ?></span>
										<span class="modul-chevron" aria-hidden="true">&#94;</span>
									</button>
									<div class="modul-accordion-body">
										<ul class="modul-checklist">
											<?php foreach ( $items as $item_label ) : ?>
												<li class="modul-checklist-item">
													<span class="modul-check-icon" aria-hidden="true">&#10003;</span>
													<span><?php echo esc_html( $item_label ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>

					<div id="tab-persyaratan" class="detail-tab-panel" role="tabpanel">
						<h2 class="detail-section-heading">Persyaratan Peserta</h2>
						<div class="detail-checklist-card">
							<ul class="modul-checklist">
								<?php foreach ( $persyaratan_items as $req_item ) : ?>
									<li class="modul-checklist-item">
										<span class="modul-check-icon" aria-hidden="true">&#10003;</span>
										<span><?php echo esc_html( $req_item ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>

					<div id="tab-fasilitas" class="detail-tab-panel" role="tabpanel">
						<h2 class="detail-section-heading">Fasilitas</h2>
						<div class="detail-checklist-card">
							<ul class="modul-checklist">
								<?php foreach ( $fasilitas_items as $fas_item ) : ?>
									<li class="modul-checklist-item">
										<span class="modul-check-icon" aria-hidden="true">&#10003;</span>
										<span><?php echo esc_html( $fas_item ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>

					<div id="tab-method" class="detail-tab-panel" role="tabpanel">
						<h2 class="detail-section-heading">Training Method</h2>
						<div class="detail-checklist-card">
							<ul class="modul-checklist">
								<?php foreach ( $method_items as $m_item ) : ?>
									<li class="modul-checklist-item">
										<span class="modul-check-icon" aria-hidden="true">&#10003;</span>
										<span><?php echo esc_html( $m_item ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>

					<div id="tab-jadwal" class="detail-tab-panel" role="tabpanel">
						<h2 class="detail-section-heading">Jadwal Pelatihan Tersedia</h2>
						<div class="jadwal-table-wrap">
							<table class="jadwal-table">
								<thead>
									<tr>
										<th>Tanggal</th>
										<th>Tempat</th>
										<th>Kota</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $jadwal_rows as $row ) : ?>
										<tr>
											<td class="jadwal-col-tanggal"><?php echo esc_html( $row['tanggal'] ); ?></td>
											<td><?php echo esc_html( $row['tempat'] ); ?></td>
											<td><?php echo esc_html( $row['kota'] ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<aside class="detail-sidebar-col" id="form-pendaftaran-pelatihan" aria-label="Form Pendaftaran Pelatihan">
					<div class="registration-card">
						<?php if ( isset( $_GET['daftar_status'] ) && 'sukses' === $_GET['daftar_status'] ) : ?>
							<div class="reg-alert-success">
								Pendaftaran berhasil dikirim dan tercatat. Tim kami akan segera menghubungi Anda.
							</div>
						<?php endif; ?>

						<form class="registration-form" method="post" action="#form-pendaftaran-pelatihan">
							<?php wp_nonce_field( 'fct_submit_pendaftaran_pelatihan', 'fct_pendaftaran_nonce' ); ?>
							<input type="hidden" name="reg_program_id" value="<?php echo esc_attr( $post_id ); ?>">

							<div class="reg-field">
								<label for="reg_nama_lengkap">Nama Lengkap <span class="reg-required">*</span></label>
								<input type="text" id="reg_nama_lengkap" name="reg_nama_lengkap" placeholder="Masukkan nama lengkap Anda" required>
							</div>

							<div class="reg-field">
								<label for="reg_nama_perusahaan">Nama Perusahaan <span class="reg-required">*</span></label>
								<input type="text" id="reg_nama_perusahaan" name="reg_nama_perusahaan" placeholder="Masukkan nama perusahaan Anda" required>
							</div>

							<div class="reg-field">
								<label for="reg_email">Email <span class="reg-required">*</span></label>
								<input type="email" id="reg_email" name="reg_email" placeholder="Masukkan email Anda" required>
							</div>

							<div class="reg-field">
								<label for="reg_no_hp">No Hp <span class="reg-required">*</span></label>
								<input type="tel" id="reg_no_hp" name="reg_no_hp" placeholder="Masukkan nomor HP Anda" required>
							</div>

							<div class="reg-field">
								<label for="reg_judul_pelatihan">Judul Pelatihan <span class="reg-required">*</span></label>
								<input type="text" id="reg_judul_pelatihan" name="reg_judul_pelatihan" value="<?php echo esc_attr( $program_nama ); ?>" required>
							</div>

							<div class="reg-field">
								<label for="reg_pesan">Pesan <span class="reg-required">*</span></label>
								<textarea id="reg_pesan" name="reg_pesan" rows="2" placeholder="Tulis pesan Anda" required></textarea>
							</div>

							<button type="submit" class="btn-daftar-submit">Daftar Pelatihan Sekarang</button>
						</form>
					</div>
				</aside>
			</div>
		</section>

		<section class="related-pelatihan-section" aria-label="Pelatihan yang Mungkin Anda Butuhkan">
			<div class="container">
				<h2 class="related-section-heading">Pelatihan yang Mungkin Anda Butuhkan</h2>

				<?php if ( $related_query->have_posts() ) : ?>
					<div class="related-pelatihan-grid">
						<?php
						while ( $related_query->have_posts() ) :
							$related_query->the_post();
							$rel_id      = get_the_ID();
							$rel_metode  = get_the_terms( $rel_id, 'metode_pelatihan' );
							$rel_badge   = ( ! is_wp_error( $rel_metode ) && ! empty( $rel_metode ) ) ? $rel_metode[0]->name : 'Online';
							$rel_kat     = get_the_terms( $rel_id, 'kategori_pelatihan' );
							$rel_kat_txt = ( ! is_wp_error( $rel_kat ) && ! empty( $rel_kat ) ) ? $rel_kat[0]->name : 'K3 & Safety';
							$rel_lok     = get_the_terms( $rel_id, 'lokasi_pelatihan' );
							$rel_lok_txt = ( ! is_wp_error( $rel_lok ) && ! empty( $rel_lok ) ) ? $rel_lok[0]->name : 'Yogyakarta';
							$rel_tgl_raw = get_post_meta( $rel_id, 'tanggal_pelatihan', true );
							$rel_tgl_txt = $rel_tgl_raw ? $rel_tgl_raw : '12 September 2026';
							?>
							<a href="<?php the_permalink(); ?>" class="related-card">
								<div class="related-card-thumb">
									<span class="related-card-badge"><?php echo esc_html( $rel_badge ); ?></span>
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'medium', array( 'class' => 'related-card-img' ) ); ?>
									<?php else : ?>
										<img
											src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/banner-hero.webp' ); ?>"
											alt="<?php echo esc_attr( get_the_title() ); ?>"
											class="related-card-img"
										>
									<?php endif; ?>
								</div>

								<div class="related-card-body">
									<h3 class="related-card-title"><?php the_title(); ?></h3>
									<p class="related-card-meta">
										<span><?php echo esc_html( $rel_kat_txt ); ?></span>
										<span>|</span>
										<span><?php echo esc_html( $rel_lok_txt ); ?></span>
									</p>
									<p class="related-card-date">
										<span aria-hidden="true">&#128197;</span>
										<span><?php echo esc_html( $rel_tgl_txt ); ?></span>
									</p>
								</div>
							</a>
							<?php
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				<?php else : ?>
					<p class="detail-muted-text">Belum ada rekomendasi pelatihan lainnya.</p>
				<?php endif; ?>
			</div>
		</section>
		<!-- SUBMIT MENU -->
		 <div class="pendaftaran-modal-backdrop" id="pendaftaranWizardModal" aria-hidden="true">
		<div class="pendaftaran-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="wizardModalTitle">
			<button type="button" class="wizard-close-btn" id="closeWizardModal" aria-label="Tutup Modal">&times;</button>

			<div class="wizard-left-panel">
				<div class="wizard-left-copy">
					<h2 class="wizard-left-title" id="wizardModalTitle">Pendaftaran Pelatihan</h2>
					<p class="wizard-left-subtitle">Lengkapi data secara bertahap</p>
				</div>
				<div class="wizard-left-visual">
					<img
						src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/banner-hero.webp' ); ?>"
						alt="Petugas K3 mengisi data pendaftaran pelatihan"
						class="wizard-left-img"
					>
				</div>
			</div>

			<div class="wizard-right-panel">
				<h3 class="wizard-heading">Daftarkan kebutuhan pelatihan Anda</h3>

				<div class="wizard-progress-wrap">
					<div class="wizard-progress-bars">
						<span class="wizard-bar is-done" data-bar="1"></span>
						<span class="wizard-bar" data-bar="2"></span>
						<span class="wizard-bar" data-bar="3"></span>
					</div>
					<div class="wizard-step-meta">
						<span class="wizard-step-counter" id="wizardStepCounter">Langkah 1 dari 3</span>
						<span class="wizard-step-label" id="wizardStepLabel">Kebutuhan Pelatihan</span>
					</div>
				</div>

				<form class="wizard-form" id="wizardPendaftaranForm" method="post" action="">
					<?php wp_nonce_field( 'fct_submit_pendaftaran_pelatihan', 'fct_pendaftaran_nonce' ); ?>
					<input type="hidden" name="reg_program_id" value="<?php echo esc_attr( $post_id ); ?>">

					<!-- LANGKAH 1 -->
					<div class="wizard-step-panel is-active" data-step="1">
						<h4 class="wizard-section-title">Informasi Pelatihan</h4>

						<div class="wizard-two-col">
							<div class="wizard-field">
								<label for="wiz_judul_pelatihan">Judul Pelatihan</label>
								<input
									type="text"
									id="wiz_judul_pelatihan"
									name="reg_judul_pelatihan"
									value="<?php echo esc_attr( $program_nama ); ?>"
									placeholder="Masukan judul pelatihan"
								>
							</div>

							<div class="wizard-field">
								<label for="wiz_jumlah_peserta">Jumlah Peserta</label>
								<input
									type="text"
									id="wiz_jumlah_peserta"
									name="reg_jumlah_peserta"
									placeholder="Contoh : 10 Peserta"
								>
							</div>
						</div>

						<div class="wizard-field">
							<label for="wiz_nama_perusahaan">Nama Perusahaan <span class="reg-required">*</span></label>
							<input
								type="text"
								id="wiz_nama_perusahaan"
								name="reg_nama_perusahaan"
								placeholder="Masukan nama perusahaan"
								required
							>
						</div>

						<div class="wizard-actions wizard-actions-end">
							<button type="button" class="btn-wizard-next" data-next="2">Selanjutnya &rsaquo;</button>
						</div>
					</div>

					<!-- LANGKAH 2 -->
					<div class="wizard-step-panel" data-step="2">
						<h4 class="wizard-section-title">Informasi Kontak Peserta / PIC</h4>

						<div class="wizard-two-col">
							<div class="wizard-field">
								<label for="wiz_nama_lengkap">Nama Lengkap <span class="reg-required">*</span></label>
								<input
									type="text"
									id="wiz_nama_lengkap"
									name="reg_nama_lengkap"
									placeholder="Masukan nama lengkap Anda"
									required
								>
							</div>

							<div class="wizard-field">
								<label for="wiz_no_hp">No Hp / WhatsApp <span class="reg-required">*</span></label>
								<input
									type="tel"
									id="wiz_no_hp"
									name="reg_no_hp"
									placeholder="Contoh : 081234567890"
									required
								>
							</div>
						</div>

						<div class="wizard-field">
							<label for="wiz_email">Email <span class="reg-required">*</span></label>
							<input
								type="email"
								id="wiz_email"
								name="reg_email"
								placeholder="Masukan email aktif Anda"
								required
							>
						</div>

						<div class="wizard-actions wizard-actions-between">
							<button type="button" class="btn-wizard-prev" data-prev="1">&lsaquo; Sebelumnya</button>
							<button type="button" class="btn-wizard-next" data-next="3">Selanjutnya &rsaquo;</button>
						</div>
					</div>

					<!-- LANGKAH 3 -->
					<div class="wizard-step-panel" data-step="3">
						<h4 class="wizard-section-title">Catatan &amp; Konfirmasi Kebutuhan</h4>

						<div class="wizard-field">
							<label for="wiz_pesan">Pesan / Catatan Tambahan <span class="reg-required">*</span></label>
							<textarea
								id="wiz_pesan"
								name="reg_pesan"
								rows="3"
								placeholder="Tuliskan rencana jadwal, lokasi, atau kebutuhan khusus pelatihan"
								required
							></textarea>
						</div>

						<div class="wizard-actions wizard-actions-between">
							<button type="button" class="btn-wizard-prev" data-prev="2">&lsaquo; Sebelumnya</button>
							<button type="submit" class="btn-wizard-submit">Kirim Pendaftaran</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	</main>

	<?php
endwhile;

get_footer();