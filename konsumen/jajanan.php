
<?php

$tcari = trim($_POST['tcari'] ?? '');

// AMBIL DATA JAJANAN
$data = $db->show("jajanan");

// FILTER DATA JAJANAN
$dataTampil = [];

foreach ($data as $d) {

    if (
        strtolower(trim($d['status'])) == 'tersedia' &&
        (int) $d['stok'] > 0
    ) {

        if (
            empty($tcari) ||
            stripos($d['nama_jajanan'], $tcari) !== false
        ) {
            $dataTampil[] = $d;
        }

    }

}

?>

<!-- DAFTAR JAJANAN -->
<div class="row">

    <div class="col-12 mb-4">

        <div class="card">

            <div class="card-body p-4">

                <h4 style="color:#A3446A; font-weight:800;">
                    Temukan Jajanan Favoritmu!
                </h4>

                <p style="color:#A88A96;">
                    Berbagai pilihan jajanan rumahan tersedia
                    untuk menemani waktu santaimu.
                </p>

                <!-- FORM PENCARIAN -->
                <form method="post" action="index.php?page=jajanan">

                    <div class="input-group">

                        <input
                            type="text"
                            name="tcari"
                            class="form-control"
                            placeholder="Cari nama jajanan..."
                            value="<?= htmlspecialchars($tcari) ?>"
                        >

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="index.php?page=jajanan"
                           class="btn btn-secondary">
                            Reset
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <!-- KARTU PRODUK -->
    <?php

    if (count($dataTampil) > 0) {

        foreach ($dataTampil as $d) {

            $id = (int) $d['id_jajanan'];
            $nama = htmlspecialchars($d['nama_jajanan']);
            $deskripsi = htmlspecialchars($d['deskripsi']);
            $harga = (int) $d['harga'];
            $stok = (int) $d['stok'];
            $gambar = htmlspecialchars($d['gambar']);

    ?>

    <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4">

        <div class="card h-100">

            <!-- GAMBAR PRODUK -->
            <?php if (!empty($gambar)) { ?>

                <img
                    src="../img2/<?= $gambar ?>"
                    alt="<?= $nama ?>"
                    style="width:100%; height:190px; object-fit:cover;"
                >

            <?php } else { ?>

                <div style="
                    height:190px;
                    background:#FFF1F6;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                ">

                    <i class="bi bi-image"
                       style="font-size:45px; color:#E99BB8;">
                    </i>

                </div>

            <?php } ?>


            <!-- INFORMASI PRODUK -->
            <div class="card-body d-flex flex-column">

                <h5 style="color:#A3446A; font-weight:800;">
                    <?= $nama ?>
                </h5>

                <p style="color:#A88A96; font-size:12px;">
                    <?= $deskripsi ?>
                </p>

                <div class="mt-auto">

                    <h5 style="color:#C85F89; font-weight:800;">
                        Rp <?= number_format($harga, 0, ',', '.') ?>
                    </h5>

                    <p class="mb-3" style="color:#A88A96; font-size:12px;">
                        <i class="bi bi-box-seam me-1"></i>
                        Stok: <?= $stok ?>
                    </p>

                    <a
                        href="index.php?page=detail-jajanan&id=<?= $id ?>"
                        class="btn btn-primary btn-sm w-100">

                        <i class="bi bi-eye me-1"></i>
                        Lihat Detail

                    </a>

                </div>

            </div>

        </div>

    </div>

    <?php

        }

    } else {

    ?>

        <div class="col-12">

            <div class="card">

                <div class="card-body text-center p-5">

                    <i class="bi bi-basket"
                       style="font-size:45px; color:#E99BB8;">
                    </i>

                    <h5 class="mt-3" style="color:#A3446A;">
                        Jajanan Belum Ditemukan
                    </h5>

                    <p style="color:#A88A96;">
                        Maaf, belum ada jajanan tersedia
                        yang sesuai dengan pencarianmu.
                    </p>

                </div>

            </div>

        </div>

    <?php } ?>

</div>
