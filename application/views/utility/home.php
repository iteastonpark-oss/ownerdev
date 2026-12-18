<?php
// Menu Utility (gaya aplikasi mobile owner).
$this->load->view('layout/menu_kartu', array('items' => array(
	array('url' => site_url('meter/utility/view/air'), 'icon' => 'water_drop', 'label' => 'Water', 'sub' => 'Pemakaian air', 'warna' => 'blue'),
)));
