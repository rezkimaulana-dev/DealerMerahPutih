<?php 
if (cek_login_status()):
    $data = render_data_transaksi($db);
    date_default_timezone_set('Asia/Makassar');
    $hari_ini = date('Y-m-d');
    $harga_transaksi_raw = (string) ($data['harga_beli'] ?? '0');
    $harga_transaksi_display = number_format((float) $harga_transaksi_raw, 0, ',', '.');
?>

<section class="page-card form-card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Penjualan</span>
            <h1>Form Tambah / Ubah Transaksi</h1>
            <p>Catat unit, sales, tanggal, harga, dan metode pembayaran.</p>
        </div>
    </div>
<?php if(!empty($_GET['id_transaksi'])): ?>
<form action="?page=form_edit_transaksi_apply" method="POST">
<?php else: ?>
<form action="?page=form_tambah_transaksi_apply" method="POST">    
<?php endif; ?>
    <table>
        <tbody>
            <?php if(!empty($_GET['id_transaksi'])): ?>
                <tr>
                    <td>ID Transaksi</td>
                    <td><input type="number" value="<?= $data['id_transaksi'] ?>" name="id_transaksi" readonly></td>
                </tr>
            <?php endif; ?>
            <tr>
                <td>Unit (Tersedia)</td>
                <td><select name="id_unit">
                    <?php ambil_data_unit_option($db, $data['id_unit'] ?? '') ?>
                </select></td>
            </tr>
            <tr>
                <td>Sales</td>
                <td><select name="id_sales">
                    <?php ambil_data_sales_option($db, $data['id_sales'] ?? '') ?>
                </select></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td><input type="date" value="<?= $data['tgl_transaksi'] ?? $hari_ini ?>" name="tgl_transaksi"></td>
            </tr>
            <tr>
                <td>Harga Beli (Rp)</td>
                <td>
                    <input
                        type="text"
                        id="harga-transaksi-display"
                        value="<?= htmlspecialchars($harga_transaksi_display, ENT_QUOTES, 'UTF-8') ?>"
                        inputmode="numeric"
                        oninput="formatUang(this, 'harga-transaksi-raw')"
                    >
                    <input
                        type="hidden"
                        id="harga-transaksi-raw"
                        name="harga_beli"
                        value="<?= htmlspecialchars($harga_transaksi_raw, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </td>
            </tr>
            <tr>
                <td>Jenis Pembayaran</td>
                <td><select name="jenis_pembayaran">
                    <?php status_pembayaran($data['jenis_pembayaran'] ?? '') ?>
                </select></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button>Simpan</button>
                    <a href="?page=transaksi">Back</a>
                </td>
            </tr>
        </tbody>
    </table>
</form>
</section>
<?php endif; ?>