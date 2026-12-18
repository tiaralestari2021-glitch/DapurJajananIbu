
<?php

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// AMBIL DATA JAJANAN
$data = $db->get("jajanan", ['id_jajanan' => $id]);

if (
    empty($data) ||
    strtolower(trim($data['status'])) != 'tersedia'
) {
    echo "
    <div class='alert alert-warning'>
        Maaf, jajanan tidak ditemukan atau sedang tidak tersedia.
        <a href='index.php?page=jajanan'>Kembali ke daftar jajanan</a>
    </div>";

    return;
}

$nama = htmlspecialchars($data['nama_jajanan']);
$deskripsi = htmlspecialchars($data['deskripsi']);
$harga = (int) $data['harga'];
$stok = (int) $data['stok'];
$gambar = htmlspecialchars($data['gambar']);

$nomorWA = "6283845834802";
$pesan = "Halo, Dapur Jajanan Ibu! 😊\n\n"
       . "Saya tertarik dengan " . $data['nama_jajanan']
       . ". Mau tanya, apakah masih tersedia untuk dipesan?\n\n"
       . "Terima kasih yaa!";

$linkWA = "https://wa.me/" . $nomorWA . "?text=" . urlencode($pesan);

?>

<div class="row justify-content-center">

    <div class="col-lg-10">

        <div class="card">

            <div class="card-body p-4">

                <div class="row align-items-center">

                    <!-- GAMBAR -->
                    <div class="col-md-5 mb-4 mb-md-0">

                        <?php if (!empty($gambar)) { ?>

                            <img
                                src="../img2/<?= $gambar ?>"
                                alt="<?= $nama ?>"
                                class="img-fluid w-100"
                                style="height:320px; object-fit:cover; border-radius:12px;"
                            >

                        <?php } else { ?>

                            <div style="
                                height:320px;
                                background:#FFF1F6;
                                display:flex;
                                align-items:center;
                                justify-content:center;
                                border-radius:12px;
                            ">

                                <i class="bi bi-image"
                                   style="font-size:65px; color:#E99BB8;">
                                </i>

                            </div>

                        <?php } ?>

                    </div>


                    <!-- INFORMASI -->
                    <div class="col-md-7">

                        <span class="badge mb-3"
                              style="background:#FFF1F6; color:#A3446A;">

                            <i class="bi bi-check-circle me-1"></i>
                            Tersedia

                        </span>

                        <h3 style="color:#A3446A; font-weight:800;">
                            <?= $nama ?>
                        </h3>

                        <h4 style="color:#C85F89; font-weight:800;"
                            class="my-3">

                            Rp <?= number_format($harga, 0, ',', '.') ?>

                        </h4>

                        <hr style="border-color:#F0D5E0;">

                        <h6 style="color:#A3446A; font-weight:700;">
                            Deskripsi Jajanan
                        </h6>

                        <p style="color:#624653; line-height:1.8;">
                            <?= nl2br($deskripsi) ?>
                        </p>

                        <p style="color:#A88A96;">
                            <i class="bi bi-box-seam me-1"></i>
                            Stok tersedia: <?= $stok ?>
                        </p>

                        <div class="d-flex flex-wrap gap-2 mt-4">

                            <a href="index.php?page=jajanan"
                               class="btn btn-secondary">

                                <i class="bi bi-arrow-left me-1"></i>
                                Kembali

                            </a>

                            <?php if ($stok > 0) { ?>

                                <a href="<?= htmlspecialchars($linkWA) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn btn-primary">

                                    <i class="bi bi-whatsapp me-1"></i>
                                    Pesan melalui WhatsApp

                                </a>

                            <?php } else { ?>

                                <button class="btn btn-secondary" disabled>
                                    Stok Habis
                                </button>

                            <?php } ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
