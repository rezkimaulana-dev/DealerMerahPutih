<?php
$page = $_GET['page'] ?? 'home';
switch ($page) {
    case 'home':
        include 'menu/home.php';
        break;
    case 'unit':
        include 'menu/unit.php';
        break;
    case 'kategori':
        include 'menu/kategori.php';
        break;
    case 'login':
        include 'menu/login.php';
        break;
    case 'sales':
        include 'menu/sales.php';
        break;
    case 'transaksi':
        include 'menu/transaksi.php';
        break;
    case 'tambah_data_unit':
    case 'form_edit_unit':
        include 'menu/form/form_unit.php';
        break;
    case 'form_tambah_unit_apply':
        tambah_unit($db);
        break;
    case 'form_edit_unit_apply':
        edit_data_unit($db);
        break;
    case 'delete_unit':
        delete_unit($db);
        break;
    case 'tambah_data_kategori':
    case 'form_edit_kategori':
        include 'menu/form/form_kategori.php';
        break;
    case 'form_tambah_kategori_apply':
        tambah_kategori($db);
        break;
    case 'form_edit_kategori_apply':
        edit_data_kategori($db);
        break;
    case 'delete_kategori':
        delete_kategori($db);
        break;
    case 'tambah_data_sales':
    case 'form_edit_sales':
        include 'menu/form/form_sales.php';
        break;
    case 'form_tambah_sales_apply':
        tambah_sales($db);
        break;
    case 'form_edit_sales_apply':
        edit_data_sales($db);
        break;
    case 'delete_sales':
        delete_sales($db);
        break;
    case 'tambah_data_transaksi':
    case 'form_edit_transaksi':
        include 'menu/form/form_transaksi.php';
        break;
    case 'form_tambah_transaksi_apply':
        tambah_transaksi($db);
        break;
    case 'form_edit_transaksi_apply':
        edit_data_transaksi($db);
        break;
    case 'delete_transaksi':
        delete_transaksi($db);
        break;
    default:
        include 'menu/home.php'; 
        break;

}
?>
