
<script>
    function konfirmasi(id) {
        if (confirm("Apakah Anda yakin ingin menghapus jajanan ini?") == true) {
            window.location.assign("./?page=delete-jajanan&id=" + id);
        }
    }
</script>

<?php
$tcari = $_POST['tcari'] ?? '';
?>

<!-- APP CONTENT HEADER -->
<div class="app-content-header">

    <div class="container-fluid">

        <div class="row">

            <div class="col-sm-6">
                <h3 class="mb-0 fs-3" style="color:#A3446A;">
                    Data Jajanan
                </h3>
            </div>

            <div class="col-sm-6">

                <nav aria-label="breadcrumb">

                    <ol class="breadcrumb float-sm-end">

                        <li class="breadcrumb-item">
                            <a href="./?page=dashboard">Dashboard</a>
                        </li>

                        <!-- Breadcrumb terakhir dihilangkan -->

                    </ol>

                </nav>

            </div>

        </div>

    </div>

</div>


<!-- APP CONTENT -->
<div class="app-content">

    <div class="container-fluid">

        <div class="row">

            <div class="col-12">

                <div class="card"
                     style="border:1px solid #F0D5E0;
                            border-radius:12px;
                            overflow:hidden;">

                    <!-- CARD HEADER -->
                    <div class="card-header"
                         style="background:#FFFFFF;
                                border-bottom:1px solid #F0D5E0;">

                        <h3 class="card-title"
                            style="color:#A3446A;
                                   font-weight:700;">

                            <i class="bi bi-basket2-fill me-2"
                               style="color:#C85F89;"></i>

                            Daftar Produk Jajanan

                        </h3>

                    </div>


                    <!-- CARD BODY -->
                    <div class="card-body">

                        <!-- FORM PENCARIAN -->
                        <form method="post" action="#">

                            <div class="row mb-3">

                                <div class="col-md-3 col-12 mb-2">

                                    <a href="./?page=form-jajanan"
                                       class="btn btn-primary"
                                       style="background:#C85F89;
                                              border-color:#C85F89;">

                                        <i class="bi bi-plus-circle me-1"></i>
                                        Tambah Jajanan

                                    </a>

                                </div>

                                <div class="col-md-6 col-12 mb-2">

                                    <input
                                        type="text"
                                        name="tcari"
                                        class="form-control"
                                        placeholder="Cari nama jajanan..."
                                        value="<?= htmlspecialchars($tcari) ?>"
                                    >

                                </div>

                                <div class="col-md-3 col-12 mb-2">

                                    <button
                                        type="submit"
                                        name="ccari"
                                        class="btn btn-success">

                                        <i class="bi bi-search me-1"></i>
                                        Cari

                                    </button>

                                    <a href="./?page=jajanan"
                                       class="btn btn-secondary">

                                        Reset

                                    </a>

                                </div>

                            </div>

                        </form>


                        <!-- TABEL JAJANAN -->
                        <div class="table-responsive">

                            <table class="table table-striped table-bordered table-hover align-middle">

                                <thead style="background:#FFF1F6;
                                              color:#A3446A;">

                                    <tr>

                                        <th class="text-center">No</th>
                                        <th>Nama Jajanan</th>
                                        <th>Deskripsi</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Gambar</th>
                                        <th>Status</th>
                                        <th class="text-center">Opsi</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php

                                    if (empty($tcari)) {

                                        $data = $db->show("jajanan");

                                    } else {

                                        $cari = $db->sql(
                                            "SELECT * FROM jajanan
                                             WHERE nama_jajanan LIKE '%$tcari%'"
                                        );

                                        $data = $cari;

                                    }

                                    $a = 0;

                                    foreach ($data as $d) {

                                        $a++;

                                        $id = (int) $d['id_jajanan'];

                                        $nama = htmlspecialchars($d['nama_jajanan']);
                                        $deskripsi = htmlspecialchars($d['deskripsi']);
                                        $harga = (int) $d['harga'];
                                        $stok = (int) $d['stok'];
                                        $gambar = htmlspecialchars($d['gambar']);
                                        $status = htmlspecialchars($d['status']);

                                    ?>

                                    <tr>

                                        <td class="text-center">
                                            <?= $a ?>
                                        </td>

                                        <td>
                                            <strong><?= $nama ?></strong>
                                        </td>

                                        <td>
                                            <?= $deskripsi ?>
                                        </td>

                                        <td>
                                            Rp <?= number_format($harga, 0, ',', '.') ?>
                                        </td>

                                        <td>
                                            <?= $stok ?>
                                        </td>

                                        <td class="text-center">

                                            <?php if (!empty($gambar)) { ?>

                                                <img
                                                    src="../img2/<?= $gambar ?>"
                                                    alt="<?= $nama ?>"
                                                    width="65"
                                                    height="55"
                                                    style="object-fit:cover;
                                                           border-radius:7px;"
                                                >

                                            <?php } else { ?>

                                                <span class="text-muted">
                                                    Belum ada gambar
                                                </span>

                                            <?php } ?>

                                        </td>

                                        <td>

                                            <span class="badge"
                                                  style="background:<?= ($status == 'Tersedia') ? '#DDF3E4' : '#FCE4ED' ?>;
                                                         color:<?= ($status == 'Tersedia') ? '#267344' : '#A3446A' ?>;">

                                                <?= $status ?>

                                            </span>

                                        </td>

                                        <td class="text-center">

                                            <a
                                                href="./?page=form-jajanan&id=<?= $id ?>"
                                                class="btn btn-warning btn-sm">

                                                <i class="bi bi-pencil-square"></i>
                                                Edit

                                            </a>

                                            <a
                                                href="javascript:konfirmasi(<?= $id ?>)"
                                                class="btn btn-danger btn-sm">

                                                <i class="bi bi-trash"></i>
                                                Hapus

                                            </a>

                                        </td>

                                    </tr>

                                    <?php
                                    }

                                    if ($a == 0) {

                                        echo "
                                        <tr>
                                            <td colspan='8' class='text-center p-4'>
                                                Tidak ditemukan data jajanan
                                                berdasarkan kata kunci
                                                <strong>" .
                                                htmlspecialchars($tcari) .
                                                "</strong>
                                            </td>
                                        </tr>";

                                    } else {

                                        echo "
                                        <tr>
                                            <td colspan='8' class='text-center'
                                                style='color:#A3446A;'>
                                                Ditemukan <strong>$a</strong>
                                                data jajanan.
                                            </td>
                                        </tr>";

                                    }

                                    ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <!-- CARD FOOTER -->
                    <div class="card-footer"
                         style="background:#FFFFFF;
                                color:#BD94A4;
                                font-size:11px;">

                        <i class="bi bi-info-circle me-1"></i>

                        Kelola informasi dan ketersediaan produk
                        Dapur Jajanan Ibu.

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>
