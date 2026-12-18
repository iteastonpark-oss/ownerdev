<?php
// Tab "Lainnya" (navigasi bawah di HP), sama dengan aplikasi mobile owner.
$this->load->view('layout/menu_kartu', array('items' => array(
	array('url' => site_url('tiket'), 'icon' => 'build', 'label' => 'Request', 'sub' => 'Perbaikan & bantuan', 'warna' => 'pink'),
	array('url' => site_url('meter/utility/view/air'), 'icon' => 'water_drop', 'label' => 'Utility', 'sub' => 'Pemakaian air', 'warna' => 'blue'),
	array('url' => site_url('pbb'), 'icon' => 'description', 'label' => 'PBB', 'sub' => 'Pajak bumi bangunan', 'warna' => 'gold'),
	array('url' => site_url('blog'), 'icon' => 'shield', 'label' => 'P3SRS', 'sub' => 'Dokumen perhimpunan', 'warna' => 'red'),
	array('url' => site_url('login/ganti_password'), 'icon' => 'settings', 'label' => 'Pengaturan', 'sub' => 'Ganti password', 'warna' => 'gray'),
	array('url' => site_url('login/logout'), 'icon' => 'logout', 'label' => 'Keluar', 'sub' => 'Akhiri sesi', 'warna' => 'red'),
)));
