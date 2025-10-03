<?php
include "Form.php";

$form = new Form("proses.php", "Simpan Produk");

// Tambah field
$form->addText("nama", "Nama Produk");
$form->addText("harga", "Harga Produk");
$form->addTextarea("deskripsi", "Deskripsi Produk");
$form->addDropdown("kategori", "Kategori Produk", array("Makanan", "Minuman", "Elektronik", "Lainnya"));
$form->addRadio("status", "Status Produk", array("aktif", "tidak"));
$form->addCheckbox("promo", "Promo", array("Free Ongkir", "Cashback", "Diskon"));
$form->addPassword("admin_pass", "Password Admin (Contoh)");

// Tampilkan form
$form->displayForm();
?>
