<?php if (cek_login_status()): $data = render_data_unit($db); ?>
<?php
    $unit_image_name = basename((string) ($data['gambar'] ?? ''));
    $unit_image_src = 'config/assets/logo_dealer.png';
    $unit_image_is_placeholder = true;
    if ($unit_image_name !== '' && is_file(__DIR__ . '/../../config/assets/' . $unit_image_name)) {
        $unit_image_src = 'config/assets/' . rawurlencode($unit_image_name);
        $unit_image_is_placeholder = false;
    }
    $unit_image_preview_class = $unit_image_is_placeholder ? ' unit-image-preview--placeholder' : '';
    $unit_image_alt = !empty($data['nama_unit'])
        ? 'Pratinjau gambar ' . $data['nama_unit']
        : 'Pratinjau gambar unit';
    $harga_unit_raw = (string) ($data['harga'] ?? '');
    $harga_unit_display = $harga_unit_raw === ''
        ? ''
        : number_format((float) $harga_unit_raw, 0, ',', '.');
?>

<section class="page-card form-card">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Inventaris</span>
            <h1>Form Tambah / Ubah Unit</h1>
            <p>Lengkapi informasi unit motor yang akan disimpan ke inventaris dealer.</p>
        </div>
    </div>
<?php if (!empty($data['id_unit'])): ?>
<form action="?page=form_edit_unit_apply" method="POST" enctype="multipart/form-data">
<?php else: ?>
<form action="?page=form_tambah_unit_apply" method="POST" enctype="multipart/form-data">
<?php endif; ?>
    <table>
        <tbody>
            <?php if (!empty($data['id_unit'])): ?>
            <tr>
                <td>ID Unit</td>
                <td><input type="number" value="<?= $data['id_unit'] ?>" name="id_unit" readonly></td>
            </tr>
            <?php else: ?>
            <tr>
                <td>Admin as</td>
                <td><select name="id_admin">
                    <?php ambil_data_admin($db) ?>
                </select></td>
            </tr>
            <?php endif; ?>

            <tr>
                <td>Kategori</td>
                <td>
                    <select name="id_kategori">
                        <?php list_kategori($db, $data['id_kategori'] ?? '' ) ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nama Unit</td>
                <td><input type="text" value="<?= $data['nama_unit'] ?? '' ?>" name="nama_unit"></td>
            </tr>
            <tr>
                <td>Kondisi</td>
                <td>
                    <select name="kondisi">
                        <?php status_kondisi($data['kondisi'] ?? '') ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Spesifikasi</td>
                <td><textarea name="spesifikasi"><?= $data['spesifikasi'] ?? '' ?></textarea></td>
            </tr>
            <tr>
                <td>Harga (Rp)</td>
                <td>
                    <input
                        type="text"
                        id="harga-unit-display"
                        value="<?= htmlspecialchars($harga_unit_display, ENT_QUOTES, 'UTF-8') ?>"
                        inputmode="numeric"
                        oninput="formatUang(this, 'harga-unit-raw')"
                    >
                    <input
                        type="hidden"
                        id="harga-unit-raw"
                        name="harga"
                        value="<?= htmlspecialchars($harga_unit_raw, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    <select name="status_unit">
                        <?php status_unit($data['status'] ?? '') ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Upload Gambar</td>
                <td>
                    <div class="unit-image-field">
                        <img
                            class="unit-image-preview<?= $unit_image_preview_class ?>"
                            id="unit-image-preview"
                            src="<?= htmlspecialchars($unit_image_src, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($unit_image_alt, ENT_QUOTES, 'UTF-8') ?>"
                        >
                        <div class="unit-image-field__controls">
                            <label for="unit-image-input">Pilih gambar unit</label>
                            <input
                                type="file"
                                id="unit-image-input"
                                name="gambar"
                                accept="image/jpeg,image/png,image/webp,.jpg,.jpeg,.png,.webp"
                                data-image-preview="unit-image-preview"
                                <?= empty($data['id_unit']) ? 'required' : '' ?>
                            >
                            <p>
                                Format JPG, PNG, atau WebP. Maksimal 2 MB.
                                <?php if (!empty($data['id_unit'])): ?>
                                    Kosongkan jika ingin tetap memakai gambar saat ini.
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button>Simpan</button>
                    <a href="?page=unit">Back</a>
                </td>
            </tr>
        </tbody>
    </table>
</form>
</section>
<?php endif; ?>