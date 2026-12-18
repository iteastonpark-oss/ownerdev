<?php
/**
 * Created by PhpStorm.
 * User: iy2
 * Date: 4/8/2016
 * Time: 2:42 PM
 */

defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Home_Model', 'home');
		$this->home = new Home_Model();

		$this->load->model('Dropdown_Model', 'dropdown_model');
		$this->dropdown_model = new Dropdown_Model();


		$this->apl = new Apl();
		$this->pesan = new Pesan();


	}

	public function index()
	{
		$data['judul'] = 'Dashboard'; //Halaman di tampilkan
		$data['page'] = 'dashboard/dashboard'; //Halaman di tampilkan
		$this->session->redirect = "";

		$id_bast=$this->session->id_bast;
		if ($id_bast != '' && $this->session->tipe == 'owner') {
			$login=$this->session->login;
			$data['b'] = $this->apl->getSelectedData("bast", array('id_bast' => $id_bast))->row();
			$data['u'] = $this->apl->getSelectedData("db_unit", array('id_unit' => $data['b']->id_unit))->row();
			$data['p'] = $this->apl->getSelectedData("pemilik", array('id_pemilik' => $data['b']->id_pemilik))->row();


			$data['tagihan'] = $this->db
				//->select('tagihan as `piutang`')
				->select('SUM(tagihan)+SUM(denda)-SUM(bayar)-SUM(cn) as `piutang`')
				->from('cache_rekap_outstanding')
				->where(
					array(
						'id_bast' => $id_bast,

					)
				)
				->get()->row()->piutang;


			$data['air'] = $this->db->select('MAX(utility.meter) as `meter`')
				->join('(SELECT * FROM db_tag where tagihan=2 AND unit=1) db_tag', '`utility_rekening`.`id_tag` = `db_tag`.`id_tag`')
				->join('db_unit', '`utility_rekening`.`id_unit` = `db_unit`.`id_unit`')
				->join('utility', '`utility`.`id_rekening` = `utility_rekening`.`id_rekening`')
				->where(array(
					'utility_rekening.hapus' => 0,
					'utility_rekening.id_tag' => 4,
					'utility_rekening.id_unit' => $data['u']->id_unit,
					'utility.hapus' => 0,

					'db_unit.hapus' => 0,
					'db_unit.id_group' => '1',
				))->from('utility_rekening')->get()->row()->meter;
			//$data['gp'] = $this->bast->getHistoriGantiPemilik($id_bast);

			// Pengumuman acara: yang publish & ditandai tampil di dashboard,
			// lengkap status RSVP unit ini (untuk CTA "Konfirmasi").
			$data['pengumuman_acara'] = $this->db
				->select('a.kode, a.nama, a.deskripsi, a.lokasi, a.tgl_mulai, a.batas_rsvp')
				->select('p.kehadiran, p.mode')
				->from('acara a')
				->join("(SELECT id_acara, kehadiran, mode FROM acara_peserta
					WHERE id_bast = " . (int) $id_bast . " AND hapus = 0) p", 'p.id_acara = a.id_acara', 'left')
				->where('a.hapus', 0)
				->where('a.status', 1)
				->where('a.tampil_dashboard', 1)
				->order_by('a.tgl_mulai', 'ASC')
				->get()->result();

			$data['tagihan_terbaru'] = $this->tagihanTerbaru($id_bast);
		}
		$this->load->view('home', $data);

	}

	/**
	 * Invoice terbit paling baru milik unit + sisa tagihannya, untuk kartu "Tagihan Bulan Ini"
	 * di beranda HP. Rumus sama dengan API mobile (Laravel Api\V1\DashboardController::tagihanTerbaru):
	 * sisa = detail status 1 - status 2/3; lunas bila sisa <= 0. Null bila belum ada invoice.
	 */
	private function tagihanTerbaru($id_bast)
	{
		$r = $this->db->select('billing.id_billing, billing.invoice, billing.tanggal_jt')
			->from('billing')
			->join('bast', 'bast.id_bast = billing.id_bast')
			->where(array('billing.hapus' => 0, 'bast.hapus' => 0, 'billing.id_bast' => $id_bast))
			->order_by('billing.id_billing', 'DESC')->limit(1)
			->get()->row();
		if (!$r) {
			return null;
		}
		$sisa = (float) $this->db->select('(SUM(IF(status=1,jumlah,0)) - SUM(IF(status IN(2,3),jumlah,0))) AS sisa', FALSE)
			->from('billing_detail')
			->where(array('id_billing' => $r->id_billing, 'hapus' => 0))
			->get()->row()->sisa;
		$jt = strtotime((string) $r->tanggal_jt);

		return (object) array(
			'invoice' => $r->invoice,
			'jatuh_tempo' => ($jt !== false && $jt >= strtotime('2000-01-01')) ? date('Y-m-d', $jt) : null,
			'total' => $sisa,
			'lunas' => $sisa <= 0,
		);
	}

	// Menu "Lainnya" (navigasi bawah di HP), sama dengan tab Lainnya aplikasi mobile owner.
	public function lainnya()
	{
		if (!$this->session->login || $this->session->tipe != 'owner') {
			redirect(site_url(''));
			return;
		}
		$data['judul'] = 'Lainnya';
		$data['page'] = 'dashboard/lainnya';
		$this->load->view('home', $data);
	}



}

?>
