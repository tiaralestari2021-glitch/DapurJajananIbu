
<?php

// AMBIL DATA PROFIL USAHA
$data = $db->get("profil_usaha", ['id_profil' => 1]);

if (empty($data)) {

    echo "
    <div class='alert alert-warning'>
        Informasi profil usaha belum tersedia.
    </div>";

    return;
}

$nama = htmlspecialchars($data['nama_usaha']);
$pemilik = htmlspecialchars($data['nama_pemilik']);
$deskripsi = htmlspecialchars($data['deskripsi_usaha']);
$alamat = htmlspecialchars($data['alamat']);
$wa = htmlspecialchars($data['no_whatsapp']);
$foto = htmlspecialchars($data['foto_usaha']);

$pesan = "Halo " . $data['nama_usaha'] . ", saya ingin bertanya mengenai produk jajanan.";

$linkWA = "https://wa.me/" . $wa . "?text=" . urlencode($pesan);

?>

<div class="row justify-content-center">

    <div class="col-lg-10">

        <div class="card mb-4">

            <div class="card-body p-4 p-md-5">

                <div class="text-center mb-4">

                    <?php if (!empty($foto)) { ?>

                        <img src="../img2/<?= $foto ?>"
                             alt="<?= $nama ?>"
                             class="img-fluid mb-3"
                             style="width:180px; height:180px; object-fit:cover; border-radius:15px;">

                    <?php } else { ?>

                        <i class="bi bi-shop"
                           style="font-size:65px; color:#C85F89;"></i>

                    <?php } ?>

                    <h3 style="color:#A3446A; font-weight:800;">
                        <?= $nama ?>
                    </h3>

                    <p style="color:#A88A96;">
                        Jajanan Rumahan, Dibuat dengan Sepenuh Hati
                    </p>

                </div>

                <hr style="border-color:#F0D5E0;">

                <h5 style="color:#A3446A; font-weight:800;">
                    Tentang Kami
                </h5>

                <p style="color:#624653; line-height:1.9; text-align:justify;">
                    <?= nl2br($deskripsi) ?>
                </p>

            </div>

        </div>


        <div class="row">

            <!-- INFORMASI USAHA -->
            <div class="col-md-6 mb-4">

                <div class="card h-100">

                    <div class="card-header">
                        <i class="bi bi-shop me-2"
                           style="color:#C85F89;"></i>
                        Informasi Usaha
                    </div>

                    <div class="card-body">

                        <p>
                            <strong style="color:#A3446A;">
                                Nama Usaha
                            </strong>
                            <br>
                            <?= $nama ?>
                        </p>

                        <hr style="border-color:#F0D5E0;">

                        <p>
                            <strong style="color:#A3446A;">
                                Nama Pemilik
                            </strong>
                            <br>
                            <?= $pemilik ?>
                        </p>

                    </div>

                </div>

            </div>


            <!-- LOKASI USAHA -->
            <div class="col-md-6 mb-4">

                <div class="card h-100">

                    <div class="card-header">
                        <i class="bi bi-geo-alt-fill me-2"
                           style="color:#C85F89;"></i>
                        Lokasi Usaha
                    </div>

                    <div class="card-body">

                        <p style="line-height:1.9;">
                            <?= nl2br($alamat) ?>
                        </p>

                        <hr style="border-color:#F0D5E0;">

                        <a href="<?= htmlspecialchars($linkWA) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-primary">

                            <i class="bi bi-whatsapp me-1"></i>
                            Hubungi Kami

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
