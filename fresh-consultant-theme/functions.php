<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fresh_consultant_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	register_nav_menus(
		array(
			'primary' => 'Menu Utama Header',
		)
	);
}
add_action( 'after_setup_theme', 'fresh_consultant_theme_setup' );

function fresh_consultant_theme_enqueue_styles() {
	$style_path = get_stylesheet_directory() . '/style.css';
	$version    = file_exists( $style_path ) ? filemtime( $style_path ) : wp_get_theme()->get( 'Version' );

	wp_enqueue_style(
		'fresh-consultant-theme',
		get_stylesheet_uri(),
		array(),
		$version
	);

	$header_js_path = get_stylesheet_directory() . '/assets/js/header.js';
	if ( file_exists( $header_js_path ) ) {
		wp_enqueue_script(
			'fresh-consultant-header',
			get_stylesheet_directory_uri() . '/assets/js/header.js',
			array(),
			filemtime( $header_js_path ),
			true
		);
	}

	if ( is_singular( array( 'pelatihan', 'non_sertifikasi' ) ) ) {
		$single_js_path = get_stylesheet_directory() . '/assets/js/single-pelatihan.js';
		if ( file_exists( $single_js_path ) ) {
			wp_enqueue_script(
				'fresh-consultant-single-pelatihan',
				get_stylesheet_directory_uri() . '/assets/js/single-pelatihan.js',
				array(),
				filemtime( $single_js_path ),
				true
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'fresh_consultant_theme_enqueue_styles' );

function fresh_consultant_register_pelatihan_cpts_and_tax() {
	$post_types = array( 'pelatihan', 'non_sertifikasi' );

	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'               => 'Pelatihan',
				'singular_name'      => 'Pelatihan',
				'menu_name'          => 'Pelatihan',
				'add_new'            => 'Tambah Baru',
				'add_new_item'       => 'Tambah Program Sertifikasi',
				'edit_item'          => 'Edit Program Sertifikasi',
				'new_item'           => 'Program Sertifikasi Baru',
				'view_item'          => 'Lihat Program Sertifikasi',
				'search_items'       => 'Cari Program Sertifikasi',
				'not_found'          => 'Belum ada data pelatihan sertifikasi.',
				'not_found_in_trash' => 'Tidak ada data di trash.',
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'non_sertifikasi',
		array(
			'labels'       => array(
				'name'               => 'Non Sertifikasi',
				'singular_name'      => 'Non Sertifikasi',
				'menu_name'          => 'Non Sertifikasi',
				'add_new'            => 'Tambah Baru',
				'add_new_item'       => 'Tambah Program Non Sertifikasi',
				'edit_item'          => 'Edit Program Non Sertifikasi',
				'new_item'           => 'Program Non Sertifikasi Baru',
				'view_item'          => 'Lihat Program Non Sertifikasi',
				'search_items'       => 'Cari Program Non Sertifikasi',
				'not_found'          => 'Belum ada data pelatihan non sertifikasi.',
				'not_found_in_trash' => 'Tidak ada data di trash.',
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-clipboard',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'pendaftaran_pelatihan',
		array(
			'labels'          => array(
				'name'          => 'Pendaftaran',
				'singular_name' => 'Pendaftaran',
				'menu_name'     => 'Pendaftaran',
				'edit_item'     => 'Detail Pendaftar',
				'not_found'     => 'Belum ada pendaftar masuk.',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-groups',
			'capability_type' => 'post',
			'supports'        => array( 'title', 'custom-fields' ),
		)
	);

	$taxonomies = array(
		'kategori_pelatihan' => 'Kategori',
		'metode_pelatihan'   => 'Metode',
		'jenis_sertifikasi'  => 'Jenis Sertifikasi',
		'lokasi_pelatihan'   => 'Lokasi',
	);

	foreach ( $taxonomies as $slug => $label ) {
		register_taxonomy(
			$slug,
			$post_types,
			array(
				'labels'       => array(
					'name'          => $label,
					'singular_name' => $label,
				),
				'public'       => true,
				'hierarchical' => true,
				'show_in_rest' => true,
			)
		);
	}
}
add_action( 'init', 'fresh_consultant_register_pelatihan_cpts_and_tax' );

function fresh_consultant_register_custom_query_vars( $vars ) {
	if ( is_array( $vars ) ) {
		$vars[] = 'paged_non';
	}
	return $vars;
}
add_filter( 'query_vars', 'fresh_consultant_register_custom_query_vars' );

function fresh_consultant_add_pelatihan_meta_boxes() {
	$screens = array( 'pelatihan', 'non_sertifikasi' );
	foreach ( $screens as $screen ) {
		add_meta_box(
			'fresh_consultant_tanggal_pelatihan',
			'Jadwal Singkat (Info Bar)',
			'fresh_consultant_render_tanggal_pelatihan_meta_box',
			$screen,
			'side',
			'default'
		);

		add_meta_box(
			'fresh_consultant_template_program',
			'Pengaturan Template Halaman Program',
			'fresh_consultant_render_template_program_meta_box',
			$screen,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'fresh_consultant_add_pelatihan_meta_boxes' );

function fresh_consultant_render_tanggal_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fresh_consultant_save_tanggal_pelatihan', 'fresh_consultant_tanggal_pelatihan_nonce' );
	$value = get_post_meta( $post->ID, 'tanggal_pelatihan', true );
	?>
	<p>
		<label for="tanggal_pelatihan_field"><strong>Tanggal / Periode Pelaksanaan</strong></label>
	</p>
	<input
		type="text"
		id="tanggal_pelatihan_field"
		name="tanggal_pelatihan_field"
		value="<?php echo esc_attr( $value ); ?>"
		placeholder="Contoh: 2 - 4 September 2026"
		style="width: 100%;"
	>
	<p class="description">Ditampilkan di kartu katalog dan strip info atas halaman program.</p>
	<?php
}

function fresh_consultant_save_tanggal_pelatihan_meta_box( $post_id ) {
	if (
		! isset( $_POST['fresh_consultant_tanggal_pelatihan_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fresh_consultant_tanggal_pelatihan_nonce'] ) ), 'fresh_consultant_save_tanggal_pelatihan' )
	) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['tanggal_pelatihan_field'] ) ) {
		$sanitized_date = sanitize_text_field( wp_unslash( $_POST['tanggal_pelatihan_field'] ) );
		if ( '' !== $sanitized_date ) {
			update_post_meta( $post_id, 'tanggal_pelatihan', $sanitized_date );
		} else {
			delete_post_meta( $post_id, 'tanggal_pelatihan' );
		}
	}
}
add_action( 'save_post_pelatihan', 'fresh_consultant_save_tanggal_pelatihan_meta_box' );
add_action( 'save_post_non_sertifikasi', 'fresh_consultant_save_tanggal_pelatihan_meta_box' );

function fresh_consultant_render_template_program_meta_box( $post ) {
	wp_nonce_field( 'fresh_consultant_save_template_program', 'fresh_consultant_template_program_nonce' );

	$is_non_sert = ( 'non_sertifikasi' === $post->post_type );
	$default_badge = $is_non_sert
		? 'Program Pelatihan Non Sertifikasi (Sertifikat Kehadiran Resmi)'
		: 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)';

	$badge_text  = get_post_meta( $post->ID, '_info_sertifikat', true );
	$modul_raw   = get_post_meta( $post->ID, '_modul_pelatihan', true );
	$persyaratan = get_post_meta( $post->ID, '_persyaratan_pelatihan', true );
	$fasilitas   = get_post_meta( $post->ID, '_fasilitas_pelatihan', true );
	$metode_ajar = get_post_meta( $post->ID, '_metode_ajar_pelatihan', true );
	$jadwal_info = get_post_meta( $post->ID, '_jadwal_pelatihan_detail', true );
	?>
	<p>
		<label for="info_sertifikat_field"><strong>Badge Keterangan di Hero</strong></label>
		<input
			type="text"
			id="info_sertifikat_field"
			name="info_sertifikat_field"
			value="<?php echo esc_attr( $badge_text ? $badge_text : $default_badge ); ?>"
			style="width: 100%; margin-top: 4px;"
		>
	</p>

	<p>
		<label for="modul_pelatihan_field"><strong>Modul yang Dipelajari (Format: Nama Kelompok | Judul Modul per baris)</strong></label>
		<textarea
			id="modul_pelatihan_field"
			name="modul_pelatihan_field"
			rows="7"
			placeholder="Kelompok Dasar | Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2 JP)&#10;Kelompok Dasar | Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1 JP)&#10;Kelompok Penunjang | Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2 JP)"
			style="width: 100%; margin-top: 4px;"
		><?php echo esc_textarea( $modul_raw ); ?></textarea>
		<span class="description">Kosongkan bila ingin memakai susunan modul template standar otomatis.</span>
	</p>

	<p>
		<label for="persyaratan_pelatihan_field"><strong>Tab Persyaratan</strong></label>
		<textarea
			id="persyaratan_pelatihan_field"
			name="persyaratan_pelatihan_field"
			rows="3"
			style="width: 100%; margin-top: 4px;"
		><?php echo esc_textarea( $persyaratan ); ?></textarea>
	</p>

	<p>
		<label for="fasilitas_pelatihan_field"><strong>Tab Fasilitas</strong></label>
		<textarea
			id="fasilitas_pelatihan_field"
			name="fasilitas_pelatihan_field"
			rows="3"
			style="width: 100%; margin-top: 4px;"
		><?php echo esc_textarea( $fasilitas ); ?></textarea>
	</p>

	<p>
		<label for="metode_ajar_pelatihan_field"><strong>Tab Training Method</strong></label>
		<textarea
			id="metode_ajar_pelatihan_field"
			name="metode_ajar_pelatihan_field"
			rows="3"
			style="width: 100%; margin-top: 4px;"
		><?php echo esc_textarea( $metode_ajar ); ?></textarea>
	</p>

	<p>
		<label for="jadwal_pelatihan_detail_field"><strong>Tab Jadwal</strong></label>
		<textarea
			id="jadwal_pelatihan_detail_field"
			name="jadwal_pelatihan_detail_field"
			rows="3"
			style="width: 100%; margin-top: 4px;"
		><?php echo esc_textarea( $jadwal_info ); ?></textarea>
	</p>
	<?php
}

function fresh_consultant_save_template_program_meta_box( $post_id ) {
	if (
		! isset( $_POST['fresh_consultant_template_program_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fresh_consultant_template_program_nonce'] ) ), 'fresh_consultant_save_template_program' )
	) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['info_sertifikat_field'] ) ) {
		$badge = sanitize_text_field( wp_unslash( $_POST['info_sertifikat_field'] ) );
		if ( '' !== $badge ) {
			update_post_meta( $post_id, '_info_sertifikat', $badge );
		} else {
			delete_post_meta( $post_id, '_info_sertifikat' );
		}
	}

	$textareas = array(
		'modul_pelatihan_field'         => '_modul_pelatihan',
		'persyaratan_pelatihan_field'   => '_persyaratan_pelatihan',
		'fasilitas_pelatihan_field'     => '_fasilitas_pelatihan',
		'metode_ajar_pelatihan_field'  => '_metode_ajar_pelatihan',
		'jadwal_pelatihan_detail_field' => '_jadwal_pelatihan_detail',
	);

	foreach ( $textareas as $field => $meta_key ) {
		if ( isset( $_POST[ $field ] ) ) {
			$val = sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) );
			if ( '' !== $val ) {
				update_post_meta( $post_id, $meta_key, $val );
			} else {
				delete_post_meta( $post_id, $meta_key );
			}
		}
	}
}
add_action( 'save_post_pelatihan', 'fresh_consultant_save_template_program_meta_box' );
add_action( 'save_post_non_sertifikasi', 'fresh_consultant_save_template_program_meta_box' );

function fresh_consultant_handle_pendaftaran_submit() {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
		return;
	}
	if ( ! isset( $_POST['fct_pendaftaran_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['fct_pendaftaran_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'fct_submit_pendaftaran_pelatihan' ) ) {
		return;
	}

	$nama           = isset( $_POST['reg_nama_lengkap'] ) ? sanitize_text_field( wp_unslash( $_POST['reg_nama_lengkap'] ) ) : '';
	$perusahaan     = isset( $_POST['reg_nama_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['reg_nama_perusahaan'] ) ) : '';
	$email          = isset( $_POST['reg_email'] ) ? sanitize_email( wp_unslash( $_POST['reg_email'] ) ) : '';
	$no_hp          = isset( $_POST['reg_no_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['reg_no_hp'] ) ) : '';
	$judul          = isset( $_POST['reg_judul_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['reg_judul_pelatihan'] ) ) : '';
	$jumlah_peserta = isset( $_POST['reg_jumlah_peserta'] ) ? sanitize_text_field( wp_unslash( $_POST['reg_jumlah_peserta'] ) ) : '';
	$pesan          = isset( $_POST['reg_pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['reg_pesan'] ) ) : '';
	$program_id     = isset( $_POST['reg_program_id'] ) ? absint( $_POST['reg_program_id'] ) : 0;

	if ( '' === $perusahaan && '' === $nama ) {
		return;
	}

	$label_utama = $nama ? $nama : $perusahaan;
	$pendaftar_id = wp_insert_post(
		array(
			'post_type'   => 'pendaftaran_pelatihan',
			'post_status' => 'publish',
			'post_title'  => $label_utama . ' - ' . ( $judul ? $judul : 'Program Pelatihan' ),
		)
	);

	if ( ! is_wp_error( $pendaftar_id ) && $pendaftar_id ) {
		update_post_meta( $pendaftar_id, 'nama_lengkap', $nama );
		update_post_meta( $pendaftar_id, 'nama_perusahaan', $perusahaan );
		update_post_meta( $pendaftar_id, 'email', $email );
		update_post_meta( $pendaftar_id, 'no_hp', $no_hp );
		update_post_meta( $pendaftar_id, 'judul_pelatihan', $judul );
		update_post_meta( $pendaftar_id, 'jumlah_peserta', $jumlah_peserta );
		update_post_meta( $pendaftar_id, 'pesan', $pesan );
		if ( $program_id ) {
			update_post_meta( $pendaftar_id, 'program_id', $program_id );
		}

		$base_target = $program_id ? get_permalink( $program_id ) : ( wp_get_referer() ? wp_get_referer() : home_url( '/' ) );
		$redirect    = add_query_arg( 'daftar_status', 'sukses', $base_target ) . '#form-pendaftaran-pelatihan';

		wp_safe_redirect( $redirect );
		exit;
	}
}
add_action( 'template_redirect', 'fresh_consultant_handle_pendaftaran_submit' );

$pelatihan_query_file = get_template_directory() . '/inc/pelatihan-query.php';
if ( file_exists( $pelatihan_query_file ) ) {
	require_once $pelatihan_query_file;
}	