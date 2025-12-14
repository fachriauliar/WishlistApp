<?php
$koneksi = mysqli_connect("localhost", "root", "", "data_wishlist", 3307);

function query($query)
{
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }

    return $rows;
}

function tambah($data)
{
    global $koneksi;

    if (!isset($_SESSION['user_id'])) {
        return 0;
    }

    $user_id = $_SESSION['user_id'];

    $q = mysqli_query($koneksi, 
        "SELECT MAX(id_wishlist) AS maxID 
         FROM wishlist 
         WHERE user_id = '$user_id'"
    );
    $r = mysqli_fetch_assoc($q);

    if ($r['maxID'] === null) {
        $newID = "WL001";
    } else {
        $num = (int) substr($r['maxID'], 2);
        $num++;
        $newID = "WL" . sprintf("%03d", $num);
    }

    $nama_item = htmlspecialchars($data['nama_item']);
    $kategori  = htmlspecialchars($data['kategori']);
    $tanggal   = htmlspecialchars($data['tanggal_ditambahkan']);
    $harga     = htmlspecialchars($data['harga_estimasi']);
    $status    = htmlspecialchars($data['status']);
    $catatan   = htmlspecialchars($data['catatan']);

    $query = "INSERT INTO wishlist
        (id_wishlist, user_id, nama_item, kategori, tanggal_ditambahkan, harga_estimasi, status, catatan)
    VALUES
        ('$newID', '$user_id', '$nama_item', '$kategori', '$tanggal', '$harga', '$status', '$catatan')";

    mysqli_query($koneksi, $query);

    if (mysqli_error($koneksi)) {
        die(mysqli_error($koneksi));
    }

    return mysqli_affected_rows($koneksi);
}

// Fungsi Hapus Wishlist
function hapus($id)
{
    global $koneksi;

    if (!isset($_SESSION['user_id'])) return 0;

    $user_id = $_SESSION['user_id'];
    $id = mysqli_real_escape_string($koneksi, $id);

    mysqli_query($koneksi,
        "DELETE FROM wishlist 
         WHERE id_wishlist = '$id' 
         AND user_id = '$user_id'"
    );

    return mysqli_affected_rows($koneksi);
}

// Fungsi Ubah Wishlist
function ubah($data)
{
    global $koneksi;

    if (!isset($_SESSION['user_id'])) return 0;
    $user_id = $_SESSION['user_id'];

    $id = mysqli_real_escape_string($koneksi, $data['id_wishlist']);
    $nama = htmlspecialchars($data['nama_item']);
    $kategori = htmlspecialchars($data['kategori']);
    $tanggal = htmlspecialchars($data['tanggal_ditambahkan']);
    $harga = htmlspecialchars($data['harga_estimasi']);
    $status = htmlspecialchars($data['status']);
    $catatan = htmlspecialchars($data['catatan']);

    $sql = "UPDATE wishlist SET
                nama_item = '$nama',
                kategori = '$kategori',
                tanggal_ditambahkan = '$tanggal',
                harga_estimasi = '$harga',
                status = '$status',
                catatan = '$catatan'
            WHERE id_wishlist = '$id'
              AND user_id = '$user_id'";

    mysqli_query($koneksi, $sql);

    return mysqli_affected_rows($koneksi);
}


function registrasi($data)
{
    global $koneksi;

    $username  = strtolower(trim($data["username"]));
    $password  = $data["password"];
    $password2 = $data["password2"];

    $result = mysqli_query($koneksi, 
        "SELECT username FROM user WHERE username = '$username'"
    );
    if (mysqli_fetch_assoc($result)) {
        echo "<script>alert('Username sudah terdaftar');</script>";
        return 0;
    }

    if ($password !== $password2) {
        echo "<script>alert('Konfirmasi password tidak sesuai');</script>";
        return 0;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($koneksi,
        "INSERT INTO user (username, password)
         VALUES ('$username', '$passwordHash')"
    );

    return mysqli_affected_rows($koneksi);
}

