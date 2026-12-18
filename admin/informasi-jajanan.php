
<?php

$jenis = $_GET['page'] ?? 'total-jajanan';

// Ambil seluruh data jajanan
$dataJajanan = $db->show("jajanan");

// Hitung jumlah jajanan
$totalJajanan = count($dataJajanan);

// Tentukan judul halaman
if ($jenis == 'total-jajanan') {
    $judul = 'Total Jajanan';
    $deskripsi = 'Daftar seluruh jajanan yang tersedia di Dapur Jajanan Ibu.';
} elseif ($jenis == 'jajanan-tersedia') {
    $judul = 'Jajanan Tersedia';
    $deskripsi = 'Daftar jajanan dengan status tersedia.';
} else {
    $judul = 'Total Stok Jajanan';
    $deskripsi = 'Informasi jumlah stok seluruh jajanan.';
}

?>

<div class="app-content-header">
    <div class="container-fluid">
        <h3 style="color:#A3446A; font-weight:700;">
            <?= $judul ?>
        </h3>
        <p style="color:#A88A96;">
            <?= $deskripsi ?>
        </p>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    <?= $judul ?>
                </h3>
            </div>

            <div class="card-body">

                <?php if ($jenis == 'total-jajanan') { ?>

                    <h5 class="mb-3">
                        Total seluruh jajanan: 
                        <strong><?= $totalJajanan ?> produk</strong>
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead style="background:#FFF1F6;">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Jajanan</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($dataJajanan as $d) { ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($d['nama_jajanan']) ?></td>
                                        <td>Rp <?= number_format((int)$d['harga'], 0, ',', '.') ?></td>
                                        <td><?= (int)$d['stok'] ?></td>
                                        <td><?= htmlspecialchars($d['status']) ?></td>
                                    </tr>
                                <?php } ?>

                                <?php if ($totalJajanan == 0) { ?>
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Belum ada data jajanan.
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                <?php } elseif ($jenis == 'jajanan-tersedia') { ?>

                    <?php
                    $tersedia = [];

                    foreach ($dataJajanan as $d) {
                        if (strtolower(trim($d['status'])) == 'tersedia') {
                            $tersedia[] = $d;
                        }
                    }
                    ?>

                    <h5 class="mb-3">
                        Jumlah jajanan tersedia:
                        <strong><?= count($tersedia) ?> produk</strong>
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead style="background:#FFF1F6;">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Jajanan</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($tersedia as $d) { ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($d['nama_jajanan']) ?></td>
                                        <td>Rp <?= number_format((int)$d['harga'], 0, ',', '.') ?></td>
                                        <td><?= (int)$d['stok'] ?></td>
                                        <td>
                                            <span class="badge bg-success">
                                                Tersedia
                                            </span>
                                        </td>
                                    </tr>
                                <?php } ?>

                                <?php if (count($tersedia) == 0) { ?>
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Belum ada jajanan tersedia.
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                <?php } else { ?>

                    <?php
                    $totalStok = 0;

                    foreach ($dataJajanan as $d) {
                        $totalStok += (int)$d['stok'];
                    }
                    ?>

                    <h5 class="mb-3">
                        Total seluruh stok:
                        <strong><?= $totalStok ?> buah</strong>
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead style="background:#FFF1F6;">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Jajanan</th>
                                    <th>Jumlah Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($dataJajanan as $d) { ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= htmlspecialchars($d['nama_jajanan']) ?></td>
                                        <td><?= (int)$d['stok'] ?></td>
                                    </tr>
                                <?php } ?>

                                <?php if ($totalJajanan == 0) { ?>
                                    <tr>
                                        <td colspan="3" class="text-center">
                                            Belum ada data stok jajanan.
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>

                <?php } ?>

            </div>

        </div>

    </div>
</div>
