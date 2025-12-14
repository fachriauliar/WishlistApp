<?php
require 'function.php';

$wishlist = query("SELECT * FROM wishlist ORDER BY tanggal_ditambahkan DESC");

$filename = "data-wishlist-" . date('Ymd') . ".xls";

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$filename");

?>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr style="background: #ddd; font-weight: bold;">
            <th>No</th>
            <th>ID Wishlist</th>
            <th>Nama Item</th>
            <th>Kategori</th>
            <th>Tanggal Ditambahkan</th>
            <th>Harga Estimasi</th>
            <th>Status</th>
            <th>Catatan</th>
        </tr>
    </thead>

    <tbody>
        <?php $no = 1; ?>
        <?php foreach ($wishlist as $row) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['id_wishlist']; ?></td>
                <td><?= $row['nama_item']; ?></td>
                <td><?= $row['kategori']; ?></td>
                <td><?= date("d M Y", strtotime($row['tanggal_ditambahkan'])); ?></td>
                <td>
                    <?php
                        $angka = str_replace("Rp_", "", $row['harga_estimasi']);
                        $angka_format = number_format($angka, 0, ',', '.');
                        echo "Rp " . $angka_format;
                    ?>
                </td>
                <td><?= $row['status']; ?></td>
                <td><?= $row['catatan']; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>