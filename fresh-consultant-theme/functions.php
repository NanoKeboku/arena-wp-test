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
}
add_action( 'after_setup_theme', 'fresh_consultant_theme_setup' );

function fresh_consultant_theme_enqueue_styles() {
	wp_enqueue_style(
		'fresh-consultant-theme',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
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
				'add_new_item'       => 'Tambah Pelatihan Sertifikasi',
				'edit_item'          => 'Edit Pelatihan Sertifikasi',
				'new_item'           => 'Pelatihan Baru',
				'view_item'          => 'Lihat Pelatihan',
				'search_items'       => 'Cari Pelatihan',
				'not_found'          => 'Belum ada data pelatihan.',
				'not_found_in_trash' => 'Tidak ada data pelatihan di trash.',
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
				'add_new_item'       => 'Tambah Pelatihan Non Sertifikasi',
				'edit_item'          => 'Edit Pelatihan Non Sertifikasi',
				'new_item'           => 'Non Sertifikasi Baru',
				'view_item'          => 'Lihat Non Sertifikasi',
				'search_items'       => 'Cari Non Sertifikasi',
				'not_found'          => 'Belum ada data non sertifikasi.',
				'not_found_in_trash' => 'Tidak ada data non sertifikasi di trash.',
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-clipboard',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'custom-fields' ),
			'show_in_rest' => true,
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

function fresh_consultant_add_tanggal_pelatihan_meta_box() {
	$screens = array( 'pelatihan', 'non_sertifikasi' );
	foreach ( $screens as $screen ) {
		add_meta_box(
			'fresh_consultant_tanggal_pelatihan',
			'Tanggal Pelatihan',
			'fresh_consultant_render_tanggal_pelatihan_meta_box',
			$screen,
			'side',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'fresh_consultant_add_tanggal_pelatihan_meta_box' );

function fresh_consultant_render_tanggal_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fresh_consultant_save_tanggal_pelatihan', 'fresh_consultant_tanggal_pelatihan_nonce' );
	$value = get_post_meta( $post->ID, 'tanggal_pelatihan', true );
	?>
	<p>
		<label for="tanggal_pelatihan_field"><strong>Tanggal Pelaksanaan</strong></label>
	</p>
	<input
		type="text"
		id="tanggal_pelatihan_field"
		name="tanggal_pelatihan_field"
		value="<?php echo esc_attr( $value ); ?>"
		placeholder="Contoh: 12 September 2026"
		style="width: 100%;"
	>
	<p class="description">Jika dikosongkan, kartu akan memakai tanggal publish post.</p>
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

$pelatihan_query_file = get_template_directory() . '/inc/pelatihan-query.php';
if ( file_exists( $pelatihan_query_file ) ) {
	require_once $pelatihan_query_file;
}