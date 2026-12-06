<?php
/**
 * WordPress Admin Dashboard for Sarpras Manager (with Media Library Photo Upload).
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Sarpras_Admin {

    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'register_menu' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_media' ) );
    }

    public static function register_menu() {
        add_menu_page(
            'Sarpras Sekolah',
            'Sarpras Sekolah',
            'manage_options',
            'sarpras-manager',
            array( __CLASS__, 'render_dashboard' ),
            'dashicons-building',
            26
        );
    }

    public static function enqueue_media( $hook ) {
        if ( $hook === 'toplevel_page_sarpras-manager' ) {
            wp_enqueue_media();
        }
    }

    private static function render_media_picker( $name, $value = '', $label = 'Foto' ) {
        $id = 'sp-media-' . sanitize_key( $name );
        ?>
        <div class="sp-media-field" style="display:inline-flex;align-items:center;gap:8px;vertical-align:middle;">
            <input type="hidden" name="<?php echo esc_attr( $name ); ?>" id="<?php echo esc_attr( $id ); ?>" value="<?php echo esc_url( $value ); ?>">
            <img id="<?php echo esc_attr( $id ); ?>-preview" src="<?php echo esc_url( $value ); ?>" style="width:44px;height:44px;object-fit:cover;border-radius:6px;border:1px solid #ccd0d4;<?php echo empty( $value ) ? 'display:none;' : ''; ?>">
            <button type="button" class="button sp-upload-btn" data-target="<?php echo esc_attr( $id ); ?>">📷 Pilih / Upload <?php echo esc_html( $label ); ?></button>
            <button type="button" class="button sp-clear-btn" data-target="<?php echo esc_attr( $id ); ?>" style="<?php echo empty( $value ) ? 'display:none;' : ''; ?>">✕</button>
        </div>
        <?php
    }

    public static function render_dashboard() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        // Auto-upgrade DB schema if needed (adds foto_url column)
        if ( get_option( 'sarpras_db_version' ) !== '1.1' ) {
            Sarpras_DB::create_tables();
            update_option( 'sarpras_db_version', '1.1' );
        }

        global $wpdb;
        $tab = sanitize_key( $_GET['tab'] ?? 'ringkasan' );

        // Handle POST actions
        if ( isset( $_POST['sarpras_admin_nonce'] ) && wp_verify_nonce( $_POST['sarpras_admin_nonce'], 'sarpras_admin_action' ) ) {
            $act = sanitize_key( $_POST['sarpras_action'] ?? '' );

            if ( $act === 'add_prasarana' ) {
                $wpdb->insert( Sarpras_DB::table( 'prasarana' ), array(
                    'kode'       => sanitize_text_field( $_POST['kode'] ),
                    'nama_ruang' => sanitize_text_field( $_POST['nama_ruang'] ),
                    'gedung'     => sanitize_text_field( $_POST['gedung'] ),
                    'luas'       => sanitize_text_field( $_POST['luas'] ),
                    'kapasitas'  => intval( $_POST['kapasitas'] ),
                    'kondisi'    => sanitize_text_field( $_POST['kondisi'] ),
                    'foto_url'   => esc_url_raw( $_POST['foto_url'] ?? '' ),
                ) );
                echo '<div class="notice notice-success"><p>Data Prasarana berhasil ditambahkan.</p></div>';
            } elseif ( $act === 'add_sarana' ) {
                $wpdb->insert( Sarpras_DB::table( 'sarana' ), array(
                    'kode'        => sanitize_text_field( $_POST['kode'] ),
                    'nama_barang' => sanitize_text_field( $_POST['nama_barang'] ),
                    'kategori'    => sanitize_text_field( $_POST['kategori'] ),
                    'jumlah'      => intval( $_POST['jumlah'] ),
                    'tahun'       => intval( $_POST['tahun'] ),
                    'kondisi'     => sanitize_text_field( $_POST['kondisi'] ),
                    'lokasi'      => sanitize_text_field( $_POST['lokasi'] ),
                    'foto_url'    => esc_url_raw( $_POST['foto_url'] ?? '' ),
                ) );
                echo '<div class="notice notice-success"><p>Data Sarana berhasil ditambahkan.</p></div>';
            } elseif ( $act === 'save_media_settings' ) {
                $media = array(
                    'hero_photo'    => esc_url_raw( $_POST['hero_photo'] ?? '' ),
                    'fasilitas_1'   => esc_url_raw( $_POST['fasilitas_1'] ?? '' ),
                    'fasilitas_2'   => esc_url_raw( $_POST['fasilitas_2'] ?? '' ),
                    'fasilitas_3'   => esc_url_raw( $_POST['fasilitas_3'] ?? '' ),
                    'fasilitas_4'   => esc_url_raw( $_POST['fasilitas_4'] ?? '' ),
                );
                update_option( 'sarpras_media_settings', $media );
                echo '<div class="notice notice-success"><p>Pengaturan Foto Website berhasil disimpan!</p></div>';
            } elseif ( $act === 'update_peminjaman' ) {
                $wpdb->update(
                    Sarpras_DB::table( 'peminjaman' ),
                    array( 'status' => sanitize_text_field( $_POST['status'] ) ),
                    array( 'id' => intval( $_POST['id'] ) )
                );
                echo '<div class="notice notice-success"><p>Status peminjaman diperbarui.</p></div>';
            } elseif ( $act === 'update_kerusakan' ) {
                $wpdb->update(
                    Sarpras_DB::table( 'kerusakan' ),
                    array(
                        'status'              => sanitize_text_field( $_POST['status'] ),
                        'jadwal_pemeliharaan' => ! empty( $_POST['jadwal_pemeliharaan'] ) ? sanitize_text_field( $_POST['jadwal_pemeliharaan'] ) : null,
                    ),
                    array( 'id' => intval( $_POST['id'] ) )
                );
                echo '<div class="notice notice-success"><p>Status laporan kerusakan diperbarui.</p></div>';
            } elseif ( $act === 'setup_pages' ) {
                Sarpras_Manager::create_default_pages();
                echo '<div class="notice notice-success"><p>8 Halaman Sarpras &amp; Menu Utama berhasil dibuat/diperbarui!</p></div>';
            }
        }

        $stats = Sarpras_DB::get_stats();
        $media = get_option( 'sarpras_media_settings', array() );
        $tabs = array(
            'ringkasan'  => 'Ringkasan',
            'foto'       => '📷 Pengaturan Foto',
            'prasarana'  => 'Data Prasarana',
            'sarana'     => 'Data Sarana',
            'peminjaman' => 'Peminjaman',
            'kerusakan'  => 'Lapor Kerusakan',
        );
        ?>
        <div class="wrap">
            <h1>🏫 Manajemen Sarana &amp; Prasarana Sekolah</h1>
            <h2 class="nav-tab-wrapper">
                <?php foreach ( $tabs as $key => $label ) : ?>
                    <a href="?page=sarpras-manager&tab=<?php echo esc_attr( $key ); ?>" class="nav-tab <?php echo $tab === $key ? 'nav-tab-active' : ''; ?>">
                        <?php echo esc_html( $label ); ?>
                    </a>
                <?php endforeach; ?>
            </h2>

            <?php if ( $tab === 'ringkasan' ) : ?>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin:20px 0;">
                    <div class="card"><h3>Total Ruang</h3><p style="font-size:24px;font-weight:700;"><?php echo esc_html( $stats['total_ruang'] ); ?></p></div>
                    <div class="card"><h3>Total Unit Barang</h3><p style="font-size:24px;font-weight:700;"><?php echo esc_html( $stats['total_barang'] ); ?></p></div>
                    <div class="card"><h3>Peminjaman Aktif</h3><p style="font-size:24px;font-weight:700;"><?php echo esc_html( $stats['peminjaman_aktif'] ); ?></p></div>
                    <div class="card"><h3>Perbaikan Selesai</h3><p style="font-size:24px;font-weight:700;"><?php echo esc_html( $stats['laporan_selesai'] ); ?></p></div>
                </div>
                <form method="post">
                    <?php wp_nonce_field( 'sarpras_admin_action', 'sarpras_admin_nonce' ); ?>
                    <input type="hidden" name="sarpras_action" value="setup_pages">
                    <button type="submit" class="button button-primary">Buat / Perbarui 8 Halaman &amp; Menu Utama Otomatis</button>
                </form>

            <?php elseif ( $tab === 'foto' ) : ?>
                <h3>Pengelola Foto Beranda &amp; Fasilitas Sekolah</h3>
                <p>Upload atau pilih foto dari Media Library WordPress untuk ditampilkan di halaman Beranda dan Profil Sekolah.</p>
                <form method="post" style="background:#fff;padding:20px;border:1px solid #ccd0d4;max-width:720px;">
                    <?php wp_nonce_field( 'sarpras_admin_action', 'sarpras_admin_nonce' ); ?>
                    <input type="hidden" name="sarpras_action" value="save_media_settings">
                    <table class="form-table">
                        <tr><th>Foto Banner Beranda (Hero)</th><td><?php self::render_media_picker( 'hero_photo', $media['hero_photo'] ?? '', 'Foto Hero' ); ?></td></tr>
                        <tr><th>Foto Fasilitas 1 (Lab Komputer)</th><td><?php self::render_media_picker( 'fasilitas_1', $media['fasilitas_1'] ?? '', 'Foto Lab' ); ?></td></tr>
                        <tr><th>Foto Fasilitas 2 (Perpustakaan)</th><td><?php self::render_media_picker( 'fasilitas_2', $media['fasilitas_2'] ?? '', 'Foto Perpus' ); ?></td></tr>
                        <tr><th>Foto Fasilitas 3 (Lab IPA)</th><td><?php self::render_media_picker( 'fasilitas_3', $media['fasilitas_3'] ?? '', 'Foto Lab IPA' ); ?></td></tr>
                        <tr><th>Foto Fasilitas 4 (Aula Serbaguna)</th><td><?php self::render_media_picker( 'fasilitas_4', $media['fasilitas_4'] ?? '', 'Foto Aula' ); ?></td></tr>
                    </table>
                    <button type="submit" class="button button-primary">Simpan Pengaturan Foto</button>
                </form>

            <?php elseif ( $tab === 'prasarana' ) : ?>
                <h3>Tambah Prasarana (Gedung / Ruang)</h3>
                <form method="post" style="background:#fff;padding:16px;border:1px solid #ccd0d4;margin-bottom:20px;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                    <?php wp_nonce_field( 'sarpras_admin_action', 'sarpras_admin_nonce' ); ?>
                    <input type="hidden" name="sarpras_action" value="add_prasarana">
                    <input type="text" name="kode" placeholder="Kode (PRS-007)" required>
                    <input type="text" name="nama_ruang" placeholder="Nama Ruang" required>
                    <input type="text" name="gedung" placeholder="Gedung" required>
                    <input type="text" name="luas" placeholder="Luas (64 m²)" required>
                    <input type="number" name="kapasitas" placeholder="Kapasitas" required>
                    <select name="kondisi">
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                    <?php self::render_media_picker( 'foto_url', '', 'Foto' ); ?>
                    <button type="submit" class="button button-primary">Simpan</button>
                </form>
                <table class="wp-list-table widefat fixed striped">
                    <thead><tr><th>Foto</th><th>Kode</th><th>Nama Ruang</th><th>Gedung</th><th>Luas</th><th>Kapasitas</th><th>Kondisi</th></tr></thead>
                    <tbody>
                        <?php foreach ( Sarpras_DB::get_all( 'prasarana', 'kode ASC' ) as $r ) : ?>
                            <tr>
                                <td><?php echo ! empty( $r->foto_url ) ? '<img src="' . esc_url( $r->foto_url ) . '" style="width:44px;height:44px;object-fit:cover;border-radius:6px;">' : '—'; ?></td>
                                <td><?php echo esc_html( $r->kode ); ?></td>
                                <td><?php echo esc_html( $r->nama_ruang ); ?></td>
                                <td><?php echo esc_html( $r->gedung ); ?></td>
                                <td><?php echo esc_html( $r->luas ); ?></td>
                                <td><?php echo esc_html( $r->kapasitas ); ?></td>
                                <td><?php echo esc_html( $r->kondisi ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php elseif ( $tab === 'sarana' ) : ?>
                <h3>Tambah Sarana (Barang Inventaris)</h3>
                <form method="post" style="background:#fff;padding:16px;border:1px solid #ccd0d4;margin-bottom:20px;display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                    <?php wp_nonce_field( 'sarpras_admin_action', 'sarpras_admin_nonce' ); ?>
                    <input type="hidden" name="sarpras_action" value="add_sarana">
                    <input type="text" name="kode" placeholder="Kode (SRN-008)" required>
                    <input type="text" name="nama_barang" placeholder="Nama Barang" required>
                    <input type="text" name="kategori" placeholder="Kategori" required>
                    <input type="number" name="jumlah" placeholder="Jumlah" required>
                    <input type="number" name="tahun" placeholder="Tahun" value="2025" required>
                    <select name="kondisi">
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                    <input type="text" name="lokasi" placeholder="Lokasi" required>
                    <?php self::render_media_picker( 'foto_url', '', 'Foto' ); ?>
                    <button type="submit" class="button button-primary">Simpan</button>
                </form>
                <table class="wp-list-table widefat fixed striped">
                    <thead><tr><th>Foto</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Jumlah</th><th>Tahun</th><th>Kondisi</th><th>Lokasi</th></tr></thead>
                    <tbody>
                        <?php foreach ( Sarpras_DB::get_all( 'sarana', 'kode ASC' ) as $r ) : ?>
                            <tr>
                                <td><?php echo ! empty( $r->foto_url ) ? '<img src="' . esc_url( $r->foto_url ) . '" style="width:44px;height:44px;object-fit:cover;border-radius:6px;">' : '—'; ?></td>
                                <td><?php echo esc_html( $r->kode ); ?></td>
                                <td><?php echo esc_html( $r->nama_barang ); ?></td>
                                <td><?php echo esc_html( $r->kategori ); ?></td>
                                <td><?php echo esc_html( $r->jumlah ); ?></td>
                                <td><?php echo esc_html( $r->tahun ); ?></td>
                                <td><?php echo esc_html( $r->kondisi ); ?></td>
                                <td><?php echo esc_html( $r->lokasi ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php elseif ( $tab === 'peminjaman' ) : ?>
                <h3>Daftar Pengajuan Peminjaman</h3>
                <table class="wp-list-table widefat fixed striped">
                    <thead><tr><th>Peminjam</th><th>Unit</th><th>Item</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ( Sarpras_DB::get_all( 'peminjaman' ) as $pm ) : ?>
                            <tr>
                                <td><?php echo esc_html( $pm->nama_peminjam ); ?></td>
                                <td><?php echo esc_html( $pm->unit_kelas ); ?></td>
                                <td><?php echo esc_html( $pm->item_dipinjam ); ?> (<?php echo esc_html( $pm->jumlah ); ?>)</td>
                                <td><?php echo esc_html( $pm->tgl_pinjam ); ?> s/d <?php echo esc_html( $pm->tgl_kembali ); ?></td>
                                <td><strong><?php echo esc_html( $pm->status ); ?></strong></td>
                                <td>
                                    <form method="post" style="display:flex;gap:6px;">
                                        <?php wp_nonce_field( 'sarpras_admin_action', 'sarpras_admin_nonce' ); ?>
                                        <input type="hidden" name="sarpras_action" value="update_peminjaman">
                                        <input type="hidden" name="id" value="<?php echo esc_attr( $pm->id ); ?>">
                                        <select name="status">
                                            <?php foreach ( array( 'Menunggu', 'Disetujui', 'Dikembalikan', 'Ditolak' ) as $st ) : ?>
                                                <option value="<?php echo esc_attr( $st ); ?>" <?php selected( $pm->status, $st ); ?>><?php echo esc_html( $st ); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="button">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php elseif ( $tab === 'kerusakan' ) : ?>
                <h3>Daftar Laporan Kerusakan &amp; Jadwal Pemeliharaan</h3>
                <table class="wp-list-table widefat fixed striped">
                    <thead><tr><th>Pelapor</th><th>Objek Rusak</th><th>Lokasi</th><th>Tingkat</th><th>Status &amp; Jadwal</th></tr></thead>
                    <tbody>
                        <?php foreach ( Sarpras_DB::get_all( 'kerusakan' ) as $k ) : ?>
                            <tr>
                                <td><?php echo esc_html( $k->pelapor ); ?></td>
                                <td><strong><?php echo esc_html( $k->objek_rusak ); ?></strong><br><small><?php echo esc_html( $k->deskripsi ); ?></small></td>
                                <td><?php echo esc_html( $k->lokasi ); ?></td>
                                <td><?php echo esc_html( $k->tingkat ); ?></td>
                                <td>
                                    <form method="post" style="display:flex;gap:6px;flex-wrap:wrap;">
                                        <?php wp_nonce_field( 'sarpras_admin_action', 'sarpras_admin_nonce' ); ?>
                                        <input type="hidden" name="sarpras_action" value="update_kerusakan">
                                        <input type="hidden" name="id" value="<?php echo esc_attr( $k->id ); ?>">
                                        <input type="date" name="jadwal_pemeliharaan" value="<?php echo esc_attr( $k->jadwal_pemeliharaan ); ?>">
                                        <select name="status">
                                            <?php foreach ( array( 'Menunggu', 'Diproses', 'Selesai' ) as $st ) : ?>
                                                <option value="<?php echo esc_attr( $st ); ?>" <?php selected( $k->status, $st ); ?>><?php echo esc_html( $st ); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="button">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <script>
        jQuery(function($){
            $('.sp-upload-btn').on('click', function(e){
                e.preventDefault();
                var target = $(this).data('target');
                var frame = wp.media({ title: 'Pilih atau Upload Foto', button: { text: 'Gunakan Foto Ini' }, multiple: false });
                frame.on('select', function(){
                    var url = frame.state().get('selection').first().toJSON().url;
                    $('#' + target).val(url);
                    $('#' + target + '-preview').attr('src', url).show();
                    $('.sp-clear-btn[data-target="' + target + '"]').show();
                });
                frame.open();
            });
            $('.sp-clear-btn').on('click', function(){
                var target = $(this).data('target');
                $('#' + target).val('');
                $('#' + target + '-preview').hide().attr('src', '');
                $(this).hide();
            });
        });
        </script>
        <?php
    }
}
