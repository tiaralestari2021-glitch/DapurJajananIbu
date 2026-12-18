
<?php
// MENGHITUNG TOTAL SELURUH JAJANAN
$totalJajanan = $db->countWhere("jajanan", []);

// MENGHITUNG JAJANAN TERSEDIA
$jajananTersedia = $db->countWhere("jajanan", [
    'status' => 'Tersedia'
]);

// MENGHITUNG TOTAL STOK JAJANAN
$dataJajanan = $db->getAll("jajanan");

$totalStok = 0;

foreach ($dataJajanan as $data) {
    $totalStok += (int) $data['stok'];
}
?>

<!-- RINGKASAN DATA -->
<div class="row">

    <!-- TOTAL JAJANAN -->
    <div class="col-lg-4 col-md-6 col-12">

        <div class="small-box"
             style="background:#FFFFFF;
                    color:#A3446A;
                    border:1px solid #F0D5E0;
                    border-radius:12px;">

            <div class="inner">
                <h3><?php echo $totalJajanan; ?></h3>
                <p>Total Jajanan</p>
            </div>

            <div class="icon">
                <i class="bi bi-basket2-fill"
                   style="color:#E99BB8;"></i>
            </div>

            <a href="index.php?page=total-jajanan"
               class="small-box-footer"
               style="background:#FFF1F6;color:#A3446A;">

                Lihat Data Jajanan
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>
    </div>

    <!-- JAJANAN TERSEDIA -->
    <div class="col-lg-4 col-md-6 col-12">

        <div class="small-box"
             style="background:#FFFFFF;
                    color:#A3446A;
                    border:1px solid #F0D5E0;
                    border-radius:12px;">

            <div class="inner">
                <h3><?php echo $jajananTersedia; ?></h3>
                <p>Jajanan Tersedia</p>
            </div>

            <div class="icon">
                <i class="bi bi-check-circle-fill"
                   style="color:#E99BB8;"></i>
            </div>

            <a href="index.php?page=jajanan-tersedia"
               class="small-box-footer"
               style="background:#FFF1F6;color:#A3446A;">

                Lihat Jajanan Tersedia
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>
    </div>

    <!-- TOTAL STOK -->
    <div class="col-lg-4 col-md-6 col-12">

        <div class="small-box"
             style="background:#FFFFFF;
                    color:#A3446A;
                    border:1px solid #F0D5E0;
                    border-radius:12px;">

            <div class="inner">
                <h3><?php echo $totalStok; ?></h3>
                <p>Total Stok Jajanan</p>
            </div>

            <div class="icon">
                <i class="bi bi-box-seam-fill"
                   style="color:#E99BB8;"></i>
            </div>

            <a href="index.php?page=stok-jajanan"
               class="small-box-footer"
               style="background:#FFF1F6;color:#A3446A;">

                Lihat Stok
                <i class="bi bi-arrow-right"></i>

            </a>

        </div>
    </div>

</div>


<!-- UCAPAN SELAMAT DATANG -->
<div class="row">

    <div class="col-12">

        <div class="card"
             style="border:1px solid #F0D5E0;
                    border-radius:12px;
                    box-shadow:0 4px 15px rgba(163,68,106,0.05);">

            <div class="card-header"
                 style="background:#FFFFFF;
                        border-bottom:1px solid #F0D5E0;">

                <h3 class="card-title"
                    style="color:#A3446A;font-weight:700;">

                    <i class="bi bi-house-heart-fill me-2"
                       style="color:#C85F89;"></i>

                    Beranda Admin

                </h3>

            </div>

            <div class="card-body p-4">

                <h4 style="color:#A3446A;
                           font-weight:800;
                           font-size:20px;">

                    Selamat Datang di Dapur Jajanan Ibu!

                </h4>

                <p style="color:#A88A96;
                          font-size:13px;
                          line-height:1.8;">

                    Selamat mengelola Dapur Jajanan Ibu.
                    Melalui halaman dashboard ini, Anda dapat
                    memantau jumlah produk, ketersediaan,
                    serta stok jajanan yang dikelola.

                </p>

                <div style="background:#FFF1F6;
                            border:1px solid #F5DCE6;
                            border-radius:10px;
                            padding:18px;
                            margin-top:18px;">

                    <h6 style="color:#A3446A;font-weight:700;">

                        <i class="bi bi-heart-fill me-2"
                           style="color:#C85F89;"></i>

                        Dapur Jajanan Ibu

                    </h6>

                    <p style="color:#A88A96;
                              font-size:12px;
                              margin-bottom:0;
                              line-height:1.7;">

                        Menghadirkan berbagai jajanan rumahan
                        dengan cita rasa dan kualitas terbaik.

                        Kelola produk dengan mudah dan pastikan
                        informasi jajanan selalu diperbarui.

                    </p>

                </div>

            </div>

            <div class="card-footer"
                 style="background:#FFFFFF;
                        color:#BD94A4;
                        font-size:11px;">

                <i class="bi bi-calendar3 me-1"></i>

                <?php echo date('l, d F Y'); ?>

            </div>

        </div>

    </div>

</div>
