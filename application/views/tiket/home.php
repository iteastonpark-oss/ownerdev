<?php
// Menu Request (gaya aplikasi mobile owner).
$this->load->view('layout/menu_kartu', array('items' => array(
	array('url' => site_url('tiket/fo/view/open'), 'icon' => 'construction', 'label' => 'Fit Out', 'sub' => 'Renovasi unit', 'warna' => 'gold'),
	array('url' => site_url('tiket/defect/view/open'), 'icon' => 'build', 'label' => 'Defect', 'sub' => 'Kerusakan unit', 'warna' => 'pink'),
	array('url' => site_url('tiket/general/view/open'), 'icon' => 'chat', 'label' => 'Complain', 'sub' => 'Keluhan & masukan', 'warna' => 'blue'),
	array('url' => site_url('tiket/wo/view/open'), 'icon' => 'handyman', 'label' => 'Work Order', 'sub' => 'Perbaikan & bantuan', 'warna' => 'red'),
	array('url' => site_url('tiket/access/view/open'), 'icon' => 'badge', 'label' => 'Access Card', 'sub' => 'Kartu akses', 'warna' => 'gray'),
)));
