<?php
/**
 * AJAX handlers for Peminjaman, Lapor Kerusakan, and CSV Export.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Sarpras_Ajax {

    public static function init() {
        add_action( 'wp_ajax_sarpras_submit_peminjaman', array( __CLASS__, 'submit_peminjaman' ) );
        add_action( 'wp_ajax_nopriv_sarpras_submit_peminjaman', array( __CLASS__, 'submit_peminjaman' ) );

        add_action( 'wp_ajax_sarpras_submit_kerusakan', array( __CLASS__, 'submit_kerusakan' ) );
        add_action( 'wp_ajax_nopriv_sarpras_submit_kerusakan', array( __CLASS__, 'submit_kerusakan' ) );

        add_action( 'admin_post_sarpras_export_csv', array( __CLASS__, 'export_csv' ) );
        add_action( 'admin_post_nopriv_sarpras_export_csv', array( __CLASS__, 'export_csv' ) );
    }

    public static function submit_peminjaman() {
        check_ajax_referer( 'sarpras_nonce', 'nonce' );

        $nama   = sanitize_text_field( $_POST['nama_peminjam'] ?? '' );
        $unit   = sanitize_text_field( $_POST['unit_kelas'] ?? '' );
        $jenis  = in_array( $_POST['jenis'] ?? '', array( 'Sarana', 'Prasarana' ), true ) ? $_POST['jenis'] : 'Sarana';
        $item   = sanitize_text_field( $_POST['item_dipinjam'] ?? '' );
        $jumlah = max( 1, intval( $_POST['jumlah'] ?? 1 ) );
        $tgl_p  = sanitize_text_field( $_POST['tgl_pinjam'] ?? '' );
        $tgl_k  = sanitize_text_field( $_POST['tgl_kembali'] ?? '' );
        $keperluan = sanitize_textarea_field( $_POST['keperluan'] ?? '' );

        if ( empty( $nama ) || empty( $unit ) || empty( $item ) || empty( $tgl_p ) || empty( $tgl_k ) ) {
            wp_send_json_error( array( 'message' => 'Mohon lengkapi seluruh kolom wajib pada formulir peminjaman.' ) );
        }

        global $wpdb;
        $inserted = $wpdb->insert( Sarpras_DB::table( 'peminjaman' ), array(
            'nama_peminjam' => $nama,
            'unit_kelas'    => $unit,
            'jenis'         => $jenis,
            'item_dipinjam' => $item,
            'jumlah'        => $jumlah,
            'tgl_pinjam'    => $tgl_p,
            'tgl_kembali'   => $tgl_k,
            'keperluan'     => $keperluan,
            'status'        => 'Menunggu',
        ) );

        if ( $inserted ) {
            wp_send_json_success( array( 'message' => 'Pengajuan peminjaman berhasil dikirim! Status saat ini: Menunggu persetujuan admin.' ) );
        }
        wp_send_json_error( array( 'message' => 'Gagal menyimpan data peminjaman.' ) );
    }

    public static function submit_kerusakan() {
        check_ajax_referer( 'sarpras_nonce', 'nonce' );

        $pelapor   = sanitize_text_field( $_POST['pelapor'] ?? '' );
        $objek     = sanitize_text_field( $_POST['objek_rusak'] ?? '' );
        $lokasi    = sanitize_text_field( $_POST['lokasi'] ?? '' );
        $tingkat   = in_array( $_POST['tingkat'] ?? '', array( 'Ringan', 'Sedang', 'Berat' ), true ) ? $_POST['tingkat'] : 'Ringan';
        $deskripsi = sanitize_textarea_field( $_POST['deskripsi'] ?? '' );

        if ( empty( $pelapor ) || empty( $objek ) || empty( $lokasi ) || empty( $deskripsi ) ) {
            wp_send_json_error( array( 'message' => 'Mohon lengkapi seluruh kolom laporan kerusakan.' ) );
        }

        global $wpdb;
        $inserted = $wpdb->insert( Sarpras_DB::table( 'kerusakan' ), array(
            'pelapor'     => $pelapor,
            'objek_rusak' => $objek,
            'lokasi'      => $lokasi,
            'tingkat'     => $tingkat,
            'deskripsi'   => $deskripsi,
            'status'      => 'Menunggu',
        ) );

        if ( $inserted ) {
            wp_send_json_success( array( 'message' => 'Laporan kerusakan berhasil dikirim! Tim sarpras akan segera menindaklanjuti.' ) );
        }
        wp_send_json_error( array( 'message' => 'Gagal menyimpan laporan kerusakan.' ) );
    }

    public static function export_csv() {
        $type = sanitize_key( $_GET['type'] ?? 'sarana' );
        $filename = 'laporan-' . $type . '-sarpras-' . date( 'Y-m-d' ) . '.csv';

        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=' . $filename );

        $output = fopen( 'php://output', 'w' );
        // UTF-8 BOM for clean Excel opening
        fprintf( $output, chr(0xEF) . chr(0xBB) . chr(0xBF) );

        if ( $type === 'prasarana' ) {
            fputcsv( $output, array( 'Kode', 'Nama Ruang', 'Gedung', 'Luas', 'Kapasitas', 'Kondisi' ) );
            foreach ( Sarpras_DB::get_all( 'prasarana', 'kode ASC' ) as $row ) {
                fputcsv( $output, array( $row->kode, $row->nama_ruang, $row->gedung, $row->luas, $row->kapasitas, $row->kondisi ) );
            }
        } else {
            fputcsv( $output, array( 'Kode', 'Nama Barang', 'Kategori', 'Jumlah', 'Tahun', 'Kondisi', 'Lokasi' ) );
            foreach ( Sarpras_DB::get_all( 'sarana', 'kode ASC' ) as $row ) {
                fputcsv( $output, array( $row->kode, $row->nama_barang, $row->kategori, $row->jumlah, $row->tahun, $row->kondisi, $row->lokasi ) );
            }
        }
        fclose( $output );
        exit;
    }
}
