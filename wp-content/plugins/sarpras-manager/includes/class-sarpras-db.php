<?php
/**
 * Database setup, seeding, and query helpers for Sarpras Manager.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Sarpras_DB {

    public static function table( $name ) {
        global $wpdb;
        return $wpdb->prefix . 'sarpras_' . $name;
    }

    public static function create_tables() {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset = $wpdb->get_charset_collate();

        $sql_prasarana = "CREATE TABLE " . self::table( 'prasarana' ) . " (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            kode VARCHAR(30) NOT NULL,
            nama_ruang VARCHAR(150) NOT NULL,
            gedung VARCHAR(100) NOT NULL DEFAULT 'Gedung Utama',
            luas VARCHAR(40) NOT NULL DEFAULT '-',
            kapasitas INT NOT NULL DEFAULT 0,
            kondisi ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
            foto_url VARCHAR(255) NULL,
            keterangan TEXT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset;";

        $sql_sarana = "CREATE TABLE " . self::table( 'sarana' ) . " (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            kode VARCHAR(30) NOT NULL,
            nama_barang VARCHAR(150) NOT NULL,
            kategori VARCHAR(80) NOT NULL DEFAULT 'Umum',
            jumlah INT NOT NULL DEFAULT 1,
            tahun INT NOT NULL DEFAULT 2024,
            kondisi ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
            lokasi VARCHAR(120) NOT NULL DEFAULT '-',
            foto_url VARCHAR(255) NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset;";

        $sql_peminjaman = "CREATE TABLE " . self::table( 'peminjaman' ) . " (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            nama_peminjam VARCHAR(120) NOT NULL,
            unit_kelas VARCHAR(80) NOT NULL,
            jenis ENUM('Sarana','Prasarana') NOT NULL DEFAULT 'Sarana',
            item_dipinjam VARCHAR(150) NOT NULL,
            jumlah INT NOT NULL DEFAULT 1,
            tgl_pinjam DATE NOT NULL,
            tgl_kembali DATE NOT NULL,
            keperluan TEXT NULL,
            status ENUM('Menunggu','Disetujui','Dikembalikan','Ditolak') NOT NULL DEFAULT 'Menunggu',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset;";

        $sql_kerusakan = "CREATE TABLE " . self::table( 'kerusakan' ) . " (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            pelapor VARCHAR(120) NOT NULL,
            objek_rusak VARCHAR(150) NOT NULL,
            lokasi VARCHAR(120) NOT NULL,
            tingkat ENUM('Ringan','Sedang','Berat') NOT NULL DEFAULT 'Ringan',
            deskripsi TEXT NOT NULL,
            status ENUM('Menunggu','Diproses','Selesai') NOT NULL DEFAULT 'Menunggu',
            jadwal_pemeliharaan DATE NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        ) $charset;";

        $sql_pengumuman = "CREATE TABLE " . self::table( 'pengumuman' ) . " (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            judul VARCHAR(180) NOT NULL,
            isi TEXT NOT NULL,
            kategori VARCHAR(60) NOT NULL DEFAULT 'Informasi',
            tanggal DATE NOT NULL,
            PRIMARY KEY (id)
        ) $charset;";

        dbDelta( $sql_prasarana );
        dbDelta( $sql_sarana );
        dbDelta( $sql_peminjaman );
        dbDelta( $sql_kerusakan );
        dbDelta( $sql_pengumuman );
    }

    public static function seed_data() {
        global $wpdb;

        $count_p = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . self::table( 'prasarana' ) );
        if ( $count_p === 0 ) {
            $prasarana = array(
                array( 'PRS-001', 'Ruang Kelas X-A', 'Gedung A Lt. 1', '64 m²', 36, 'Baik' ),
                array( 'PRS-002', 'Ruang Kelas XI-B', 'Gedung A Lt. 2', '64 m²', 36, 'Baik' ),
                array( 'PRS-003', 'Laboratorium Komputer 1', 'Gedung B Lt. 1', '80 m²', 40, 'Baik' ),
                array( 'PRS-004', 'Perpustakaan Sekolah', 'Gedung Utama Lt. 1', '120 m²', 50, 'Baik' ),
                array( 'PRS-005', 'Aula Serbaguna', 'Gedung C', '250 m²', 200, 'Rusak Ringan' ),
                array( 'PRS-006', 'Laboratorium IPA', 'Gedung B Lt. 2', '75 m²', 32, 'Baik' ),
            );
            foreach ( $prasarana as $row ) {
                $wpdb->insert( self::table( 'prasarana' ), array(
                    'kode'       => $row[0],
                    'nama_ruang' => $row[1],
                    'gedung'     => $row[2],
                    'luas'       => $row[3],
                    'kapasitas'  => $row[4],
                    'kondisi'    => $row[5],
                ) );
            }
        }

        $count_s = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . self::table( 'sarana' ) );
        if ( $count_s === 0 ) {
            $sarana = array(
                array( 'SRN-001', 'Proyektor LCD Epson EB-X500', 'Elektronik', 12, 2023, 'Baik', 'Ruang Sarpras & Kelas' ),
                array( 'SRN-002', 'Komputer Desktop Lab', 'TIK', 40, 2022, 'Baik', 'Laboratorium Komputer 1' ),
                array( 'SRN-003', 'Meja & Kursi Siswa Kayu Jati', 'Mebelair', 360, 2021, 'Baik', 'Gedung A & B' ),
                array( 'SRN-004', 'Papan Tulis Whiteboard Magnetik', 'Perlengkapan Kelas', 18, 2023, 'Baik', 'Seluruh Ruang Kelas' ),
                array( 'SRN-005', 'Sound System Portable Aula', 'Audio', 2, 2020, 'Rusak Ringan', 'Aula Serbaguna' ),
                array( 'SRN-006', 'Mikroskop Binokuler Siswa', 'Alat Lab', 15, 2022, 'Baik', 'Laboratorium IPA' ),
                array( 'SRN-007', 'AC Split 2 PK', 'Pendingin', 4, 2019, 'Rusak Berat', 'Gudang Sarpras' ),
            );
            foreach ( $sarana as $row ) {
                $wpdb->insert( self::table( 'sarana' ), array(
                    'kode'        => $row[0],
                    'nama_barang' => $row[1],
                    'kategori'    => $row[2],
                    'jumlah'      => $row[3],
                    'tahun'       => $row[4],
                    'kondisi'     => $row[5],
                    'lokasi'      => $row[6],
                ) );
            }
        }

        $count_pm = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . self::table( 'peminjaman' ) );
        if ( $count_pm === 0 ) {
            $wpdb->insert( self::table( 'peminjaman' ), array(
                'nama_peminjam' => 'Budi Santoso, S.Pd',
                'unit_kelas'    => 'Guru Matematika',
                'jenis'         => 'Sarana',
                'item_dipinjam' => 'Proyektor LCD Epson EB-X500',
                'jumlah'        => 1,
                'tgl_pinjam'    => date( 'Y-m-d' ),
                'tgl_kembali'   => date( 'Y-m-d', strtotime( '+2 days' ) ),
                'keperluan'     => 'Pembelajaran Visual Kelas XI',
                'status'        => 'Disetujui',
            ) );
            $wpdb->insert( self::table( 'peminjaman' ), array(
                'nama_peminjam' => 'OSIS Sekolah',
                'unit_kelas'    => 'Ekstrakurikuler',
                'jenis'         => 'Prasarana',
                'item_dipinjam' => 'Aula Serbaguna',
                'jumlah'        => 1,
                'tgl_pinjam'    => date( 'Y-m-d', strtotime( '+3 days' ) ),
                'tgl_kembali'   => date( 'Y-m-d', strtotime( '+3 days' ) ),
                'keperluan'     => 'Rapat Koordinasi Kegiatan Siswa',
                'status'        => 'Menunggu',
            ) );
        }

        $count_k = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . self::table( 'kerusakan' ) );
        if ( $count_k === 0 ) {
            $wpdb->insert( self::table( 'kerusakan' ), array(
                'pelapor'             => 'Siti Aminah, S.Pd',
                'objek_rusak'         => 'Sound System Portable Aula',
                'lokasi'              => 'Aula Serbaguna',
                'tingkat'             => 'Ringan',
                'deskripsi'           => 'Mikrofon wireless mengalami gangguan sinyal saat digunakan.',
                'status'              => 'Diproses',
                'jadwal_pemeliharaan' => date( 'Y-m-d', strtotime( '+4 days' ) ),
            ) );
            $wpdb->insert( self::table( 'kerusakan' ), array(
                'pelapor'             => 'Ahmad Fauzi',
                'objek_rusak'         => 'Kunci Pintu Ruang Kelas X-A',
                'lokasi'              => 'Gedung A Lt. 1',
                'tingkat'             => 'Ringan',
                'deskripsi'           => 'Gagang pintu agak longgar dan perlu pengencangan baut.',
                'status'              => 'Selesai',
                'jadwal_pemeliharaan' => date( 'Y-m-d', strtotime( '-2 days' ) ),
            ) );
        }

        $count_pg = (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . self::table( 'pengumuman' ) );
        if ( $count_pg === 0 ) {
            $wpdb->insert( self::table( 'pengumuman' ), array(
                'judul'    => 'Pendataan Ulang Inventaris Semester Ganjil',
                'isi'      => 'Seluruh wali kelas dan penanggung jawab lab dimohon melakukan pengecekan kesesuaian data sarana di sistem sebelum tanggal 20.',
                'kategori' => 'Inventaris',
                'tanggal'  => date( 'Y-m-d' ),
            ) );
            $wpdb->insert( self::table( 'pengumuman' ), array(
                'judul'    => 'Jadwal Pemeliharaan AC & Proyektor Berkala',
                'isi'      => 'Tim teknisi sarpras akan melakukan servis rutin proyektor dan AC di Gedung A dan B setiap hari Sabtu pukul 08.00 WIB.',
                'kategori' => 'Pemeliharaan',
                'tanggal'  => date( 'Y-m-d', strtotime( '-1 day' ) ),
            ) );
            $wpdb->insert( self::table( 'pengumuman' ), array(
                'judul'    => 'Aturan Baru Peminjaman Aula & Lab Komputer',
                'isi'      => 'Pengajuan peminjaman ruang wajib dilakukan minimal H-2 melalui menu Peminjaman agar jadwal tidak bentrok.',
                'kategori' => 'Peminjaman',
                'tanggal'  => date( 'Y-m-d', strtotime( '-3 days' ) ),
            ) );
        }
    }

    public static function get_stats() {
        $cached = get_transient( 'sarpras_stats_cache' );
        if ( is_array( $cached ) ) {
            return $cached;
        }

        global $wpdb;
        $stats = array(
            'total_ruang'      => (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . self::table( 'prasarana' ) ),
            'total_barang'     => (int) $wpdb->get_var( "SELECT COALESCE(SUM(jumlah), 0) FROM " . self::table( 'sarana' ) ),
            'peminjaman_aktif' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . self::table( 'peminjaman' ) . " WHERE status IN ('Menunggu','Disetujui')" ),
            'laporan_selesai'  => (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . self::table( 'kerusakan' ) . " WHERE status = 'Selesai'" ),
        );

        set_transient( 'sarpras_stats_cache', $stats, 5 * MINUTE_IN_SECONDS );
        return $stats;
    }

    public static function clear_stats_cache() {
        delete_transient( 'sarpras_stats_cache' );
    }

    public static function get_all( $table, $order_by = 'id DESC' ) {
        global $wpdb;
        return $wpdb->get_results( "SELECT * FROM " . self::table( $table ) . " ORDER BY " . $order_by );
    }
}
