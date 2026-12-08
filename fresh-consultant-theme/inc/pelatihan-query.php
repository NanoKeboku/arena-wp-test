<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'fct_get_pelatihan_catalog_data' ) ) {
	function fct_get_pelatihan_catalog_data() {
		$search_query = isset( $_GET['s_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_GET['s_pelatihan'] ) ) : '';
		$kategori     = isset( $_GET['kategori'] ) ? sanitize_text_field( wp_unslash( $_GET['kategori'] ) ) : '';
		$metode       = isset( $_GET['metode'] ) ? sanitize_text_field( wp_unslash( $_GET['metode'] ) ) : '';
		$sertifikasi  = isset( $_GET['sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_GET['sertifikasi'] ) ) : '';
		$lokasi       = isset( $_GET['lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['lokasi'] ) ) : '';
		$urutkan      = isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : 'terbaru';
		$paged        = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : ( get_query_var( 'page' ) ? absint( get_query_var( 'page' ) ) : 1 );

		$tax_query = array();
		if ( $kategori ) {
			$tax_query[] = array(
				'taxonomy' => 'kategori_pelatihan',
				'field'    => 'slug',
				'terms'    => $kategori,
			);
		}
		if ( $metode ) {
			$tax_query[] = array(
				'taxonomy' => 'metode_pelatihan',
				'field'    => 'slug',
				'terms'    => $metode,
			);
		}
		if ( $sertifikasi ) {
			$tax_query[] = array(
				'taxonomy' => 'jenis_sertifikasi',
				'field'    => 'slug',
				'terms'    => $sertifikasi,
			);
		}
		if ( $lokasi ) {
			$tax_query[] = array(
				'taxonomy' => 'lokasi_pelatihan',
				'field'    => 'slug',
				'terms'    => $lokasi,
			);
		}

		$orderby = 'date';
		$order   = 'DESC';
		if ( 'judul_asc' === $urutkan ) {
			$orderby = 'title';
			$order   = 'ASC';
		} elseif ( 'terlama' === $urutkan ) {
			$orderby = 'date';
			$order   = 'ASC';
		}

		$args = array(
			'post_type'      => 'pelatihan',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'paged'          => $paged,
			's'              => $search_query,
			'orderby'        => $orderby,
			'order'          => $order,
		);

		if ( ! empty( $tax_query ) ) {
			$args['relation']  = 'AND';
			$args['tax_query'] = $tax_query;
		}

		return array(
			'query'        => new WP_Query( $args ),
			'search_query' => $search_query,
			'kategori'     => $kategori,
			'metode'       => $metode,
			'sertifikasi'  => $sertifikasi,
			'lokasi'       => $lokasi,
			'urutkan'      => $urutkan,
			'paged'        => $paged,
		);
	}
}

if ( ! function_exists( 'fct_get_non_sertifikasi_catalog_data' ) ) {
	function fct_get_non_sertifikasi_catalog_data() {
		$search_query = isset( $_GET['s_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_GET['s_pelatihan'] ) ) : '';
		$kategori     = isset( $_GET['kategori'] ) ? sanitize_text_field( wp_unslash( $_GET['kategori'] ) ) : '';
		$metode       = isset( $_GET['metode'] ) ? sanitize_text_field( wp_unslash( $_GET['metode'] ) ) : '';
		$sertifikasi  = isset( $_GET['sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_GET['sertifikasi'] ) ) : '';
		$lokasi       = isset( $_GET['lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['lokasi'] ) ) : '';
		$urutkan      = isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : 'terbaru';
		$paged_non    = isset( $_GET['paged_non'] ) ? max( 1, absint( $_GET['paged_non'] ) ) : 1;

		$tax_query = array();
		if ( $kategori ) {
			$tax_query[] = array(
				'taxonomy' => 'kategori_pelatihan',
				'field'    => 'slug',
				'terms'    => $kategori,
			);
		}
		if ( $metode ) {
			$tax_query[] = array(
				'taxonomy' => 'metode_pelatihan',
				'field'    => 'slug',
				'terms'    => $metode,
			);
		}
		if ( $sertifikasi ) {
			$tax_query[] = array(
				'taxonomy' => 'jenis_sertifikasi',
				'field'    => 'slug',
				'terms'    => $sertifikasi,
			);
		}
		if ( $lokasi ) {
			$tax_query[] = array(
				'taxonomy' => 'lokasi_pelatihan',
				'field'    => 'slug',
				'terms'    => $lokasi,
			);
		}

		$orderby = 'date';
		$order   = 'DESC';
		if ( 'judul_asc' === $urutkan ) {
			$orderby = 'title';
			$order   = 'ASC';
		} elseif ( 'terlama' === $urutkan ) {
			$orderby = 'date';
			$order   = 'ASC';
		}

		$args = array(
			'post_type'      => 'non_sertifikasi',
			'post_status'    => 'publish',
			'posts_per_page' => 12,
			'paged'          => $paged_non,
			's'              => $search_query,
			'orderby'        => $orderby,
			'order'          => $order,
		);

		if ( ! empty( $tax_query ) ) {
			$args['relation']  = 'AND';
			$args['tax_query'] = $tax_query;
		}

		return array(
			'query'     => new WP_Query( $args ),
			'paged_non' => $paged_non,
		);
	}
}

if ( ! function_exists( 'fct_render_taxonomy_options' ) ) {
	function fct_render_taxonomy_options( $taxonomy, $selected_slug ) {
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
			)
		);

		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return;
		}

		foreach ( $terms as $term ) {
			printf(
				'<option value="%1$s" %2$s>%3$s</option>',
				esc_attr( $term->slug ),
				selected( $selected_slug, $term->slug, false ),
				esc_html( $term->name )
			);
		}
	}
}