
<?php

$id = $_GET['id'] ?? '';
$data = [];

// Ambil data jika sedang mengedit
if (!empty($id)) {
    $data = $db->get("jajanan", ['id_jajanan' => $id]);

    if (!$data) {
        echo "<script>alert('Data jajanan tidak ditemukan!'); 
        window.location.assign('./?page=jajanan');</script>";
        exit;
    }
}

// Proses simpan
if (isset($_POST['csimpan'])) {

    $tnama = trim($_POST['tnama']);
    $tdeskripsi = trim($_POST['tdeskripsi']);
    $tharga = (int) $_POST['tharga'];
    $tstok = (int) $_POST['tstok'];
    $tstatus = $_POST['tstatus'];

    $gambarLama = $data['gambar'] ?? '';
    $tgambar = $gambarLama;

    // Validasi gambar
    if (!empty($_FILES['tgambar']['name'])) {

        $folder = '../img2/';

        $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];
        $namaAsli = $_FILES['tgambar']['name'];
        $ukuran = $_FILES['tgambar']['size'];
        $tmp = $_FILES['tgambar']['tmp_name'];
        $error = $_FILES['tgambar']['error'];

        $ekstensi = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));

        if ($error !== UPLOAD_ERR_OK) {
            echo "<script>alert('Gagal mengunggah gambar!');</script>";
        } elseif (!in_array($ekstensi, $ekstensiDiizinkan)) {
            echo "<script>alert('Format gambar harus JPG, JPEG, PNG, atau WEBP!');</script>";
        } elseif ($ukuran > 2 * 1024 * 1024) {
            echo "<script>alert('Ukuran gambar maksimal 2 MB!');</script>";
        } else {

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaBaru = uniqid('jajanan_', true) . '.' . $ekstensi;
            $tujuan = $folder . $namaBaru;

            if (move_uploaded_file($tmp, $tujuan)) {
                $tgambar = $namaBaru;
            } else {
                echo "<script>alert('Gambar gagal disimpan!');</script>";
            }
        }
    }

    // Simpan jika data sudah valid
    if (!empty($tnama) && !empty($tdeskripsi) && $tharga >= 0 && $tstok >= 0 && !empty($tstatus)) {

        if (empty($_FILES['tgambar']['name']) || $tgambar !== $gambarLama || $id === '') {

            if (empty($id)) {

                $db->insert("jajanan", [
                    'nama_jajanan' => $tnama,
                    'deskripsi' => $tdeskripsi,
                    'harga' => $tharga,
                    'stok' => $tstok,
                    'gambar' => $tgambar,
                    'status' => $tstatus
                ]);

            } else {

                $db->save("jajanan", [
                    'nama_jajanan' => $tnama,
                    'deskripsi' => $tdeskripsi,
                    'harga' => $tharga,
                    'stok' => $tstok,
                    'gambar' => $tgambar,
                    'status' => $tstatus
                ], ['id_jajanan' => $id]);

                // Hapus gambar lama jika berhasil mengganti gambar
                if ($tgambar !== $gambarLama && !empty($gambarLama)) {
                    $fileLama = '../img2/' . basename($gambarLama);

                    if (is_file($fileLama)) {
                        unlink($fileLama);
                    }
                }
            }

            echo "<script>
                alert('Data jajanan berhasil disimpan!');
                window.location.assign('./?page=jajanan');
            </script>";
            exit;
        }
    } else {
        echo "<script>alert('Mohon lengkapi data dengan benar!');</script>";
    }
}

?>

<div class="row">
    <div class="col-12">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <?= !empty($id) ? 'Edit Data Jajanan' : 'Tambah Jajanan'; ?>
                </h3>
            </div>

            <div class="card-body">

                <form method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">Nama Jajanan</label>
                        <input type="text"
                            name="tnama"
                            class="form-control"
                            placeholder="Masukkan nama jajanan"
                            value="<?= htmlspecialchars($data['nama_jajanan'] ?? ''); ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Jajanan</label>
                        <textarea name="tdeskripsi"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan deskripsi jajanan"
                            required><?= htmlspecialchars($data['deskripsi'] ?? ''); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number"
                                name="tharga"
                                class="form-control"
                                min="0"
                                placeholder="Contoh: 5000"
                                value="<?= htmlspecialchars($data['harga'] ?? ''); ?>"
                                required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number"
                                name="tstok"
                                class="form-control"
                                min="0"
                                placeholder="Masukkan jumlah stok"
                                value="<?= htmlspecialchars($data['stok'] ?? ''); ?>"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Jajanan</label>
                        <input type="file"
                            name="tgambar"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                        </small>
                    </div>

                    <?php if (!empty($data['gambar'])): ?>
                        <div class="mb-3">
                            <label class="form-label">Gambar Saat Ini</label>
                            <div>
                                <img src="../img2/<?= htmlspecialchars($data['gambar']); ?>"
                                    alt="Gambar jajanan"
                                    style="width:150px; height:120px; object-fit:cover; border-radius:10px;">
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Status Jajanan</label>
                        <select name="tstatus" class="form-select" required>
                            <option value="">-- Pilih Status --</option>

                            <option value="Tersedia"
                                <?= ($data['status'] ?? '') == 'Tersedia' ? 'selected' : ''; ?>>
                                Tersedia
                            </option>

                            <option value="Tidak Tersedia"
                                <?= ($data['status'] ?? '') == 'Tidak Tersedia' ? 'selected' : ''; ?>>
                                Tidak Tersedia
                            </option>
                        </select>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" name="csimpan" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>

                        <a href="./?page=jajanan" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
