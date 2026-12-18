
<?php

// Ambil data profil usaha
$data = $db->get("profil_usaha", ['id_profil' => 1]);

$id = $data['id_profil'] ?? '';

if (isset($_POST['csimpan'])) {

    $tnama = $_POST['tnama'];
    $tpemilik = $_POST['tpemilik'];
    $tdeskripsi = $_POST['tdeskripsi'];
    $talamat = $_POST['talamat'];
    $twa = $_POST['twa'];

    $tfoto = $data['foto_usaha'] ?? '';

    // Upload foto usaha
    if (!empty($_FILES['tfoto']['name'])) {

        $nama = $_FILES['tfoto']['name'];
        $tmp = $_FILES['tfoto']['tmp_name'];

        $folder = "../img2/";
        $tfoto = time() . "_" . $nama;

        move_uploaded_file($tmp, $folder . $tfoto);
    }

    if (empty($id)) {

        $db->insert("profil_usaha", [
            'nama_usaha' => $tnama,
            'nama_pemilik' => $tpemilik,
            'deskripsi_usaha' => $tdeskripsi,
            'alamat' => $talamat,
            'no_whatsapp' => $twa,
            'foto_usaha' => $tfoto
        ]);

    } else {

        $db->save("profil_usaha", [
            'nama_usaha' => $tnama,
            'nama_pemilik' => $tpemilik,
            'deskripsi_usaha' => $tdeskripsi,
            'alamat' => $talamat,
            'no_whatsapp' => $twa,
            'foto_usaha' => $tfoto
        ], ['id_profil' => $id]);

    }

    echo "<script>window.location.assign('./?page=profil-usaha');</script>";
}

?>

<div class="row">
    <div class="col-12">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">Profil Usaha</h3>
            </div>

            <div class="card-body">

                <form method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">Nama Usaha</label>
                        <input type="text" name="tnama"
                            class="form-control"
                            value="<?= htmlspecialchars($data['nama_usaha'] ?? ''); ?>"
                            placeholder="Masukkan nama usaha" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Pemilik</label>
                        <input type="text" name="tpemilik"
                            class="form-control"
                            value="<?= htmlspecialchars($data['nama_pemilik'] ?? ''); ?>"
                            placeholder="Masukkan nama pemilik" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi Usaha</label>
                        <textarea name="tdeskripsi"
                            class="form-control"
                            rows="4"
                            placeholder="Masukkan deskripsi usaha"
                            required><?= htmlspecialchars($data['deskripsi_usaha'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Usaha</label>
                        <textarea name="talamat"
                            class="form-control"
                            rows="3"
                            placeholder="Masukkan alamat usaha"
                            required><?= htmlspecialchars($data['alamat'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="twa"
                            class="form-control"
                            value="<?= htmlspecialchars($data['no_whatsapp'] ?? ''); ?>"
                            placeholder="Contoh: 628123456789" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto Usaha</label>
                        <input type="file" name="tfoto"
                            class="form-control"
                            accept="image/*">
                    </div>

                    <?php if (!empty($data['foto_usaha'])) { ?>
                        <div class="mb-3">
                            <label class="form-label">Foto Saat Ini</label>
                            <br>
                            <img src="../img2/<?= htmlspecialchars($data['foto_usaha']); ?>"
                                width="150"
                                style="border-radius: 10px;">
                        </div>
                    <?php } ?>

                    <button type="submit" name="csimpan" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>

                </form>

            </div>

        </div>

    </div>
</div>

