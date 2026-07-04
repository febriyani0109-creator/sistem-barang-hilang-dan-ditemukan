<?php
session_start();

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

require 'config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {

    mysqli_query($conn, "DELETE FROM barang WHERE id=$id");

}

header("Location: data-barang.php");
exit;
?>