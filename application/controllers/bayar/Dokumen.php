<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pratinjau dokumen tagihan untuk owner (invoice, kwitansi IPL, kwitansi listrik).
 *
 * lihat/{jenis}/{id}: halaman pratinjau bergaya aplikasi mobile (kembali + Simpan PDF), dokumen di iframe.
 * isi/{jenis}/{id}:   isi dokumen (view cetak yang sudah ada) TANPA cetak otomatis; ?cetak=1 membuka
 *                     dialog cetak browser (pilih "Simpan sebagai PDF").
 * Hanya dokumen milik pemilik yang sedang login yang bisa dibuka. Tidak menulis ke database
 * (QR kwitansi disisipkan sebagai data URI, tidak disimpan ke kolom bayar.qr_code).
 */
class Dokumen extends CI_Controller
{
	/** penanda qr_code untuk view cetak (yang memakai base_url(qr_code)); diganti data URI di isi() */
	const QR = 'qr-kwitansi-owner.png';

	private static $judul = array('invoice' => 'Invoice', 'ipl' => 'Kwitansi', 'listrik' => 'Kwitansi Listrik');

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Bayar_Model', 'bayar');
		$this->load->model('Billing_Model', 'billing');
		$this->apl = new Apl();
	}

	public function lihat($jenis = '', $id = 0)
	{
		$id = (int) $id;
		if (!$this->boleh($jenis, $id)) {
			show_404();
			return;
		}
		$this->load->view('bayar/dokumen/lihat', array(
			'judul' => self::$judul[$jenis],
			'url_isi' => site_url('bayar/dokumen/isi/' . $jenis . '/' . $id),
			'url_kembali' => site_url($jenis === 'listrik' ? 'bayar/listrik?id_unit=' . $this->session->id_unit : 'bayar/invoice/bayar?id_unit=' . $this->session->id_unit),
		));
	}

	public function isi($jenis = '', $id = 0)
	{
		$id = (int) $id;
		if (!$this->boleh($jenis, $id)) {
			show_404();
			return;
		}
		if ($jenis === 'invoice') {
			$this->load->view('billing/invoice/share', $this->dataInvoice($id));
		} elseif ($jenis === 'ipl') {
			$this->load->view('bayar/invoice/cetak', $this->dataKwitansiIpl($id));
		} else {
			$this->load->view('bayar/listrik/cetak', $this->dataKwitansiListrik($id));
		}

		// view cetak lama memanggil window.print() + window.close() saat dimuat; di pratinjau
		// keduanya dibuang, dan dialog cetak hanya dibuka bila diminta (?cetak=1).
		$html = preg_replace('/window\.(print|close)\(\);?/', '', $this->output->get_output());
		// layout/header (dipakai view cetak) ikut menampilkan navbar portal; bukan bagian dokumen
		$html = preg_replace('#<!-- TopNavBar -->\s*<nav\b.*?</nav>#s', '', $html);
		// logo/berkas di upload/ hanya ada di server admin BMS, tidak di portal owner
		$html = str_replace(array(base_url() . '/upload//', base_url('upload/')), URLADMIN . 'upload/', $html);
		// watermark kepala_cetak (#image) jatuh ke no_pict karena logo tidak ada di server ini
		$html = str_replace(URLADMIN . 'upload/no_pict.png', URLADMIN . 'upload/logo/' . $this->bm_model->get()->logo, $html);
		if ($jenis !== 'invoice') {
			$html = str_replace(base_url(self::QR), $this->qrDataUri($id), $html);
		}
		if ($this->input->get('cetak') === '1') {
			$html .= '<script>window.addEventListener("load",function(){setTimeout(function(){window.print();},300);});</script>';
		}
		$this->output->set_output($html);
	}

	/** Dokumen hanya untuk pemilik unit yang sedang login (semua unit miliknya). */
	private function boleh($jenis, $id)
	{
		if (!$this->session->login || $this->session->tipe != 'owner' || !isset(self::$judul[$jenis]) || $id <= 0) {
			return false;
		}
		$pemilik = $this->db->select('id_pemilik')->get_where('bast', array('id_bast' => $this->session->id_bast))->row();
		if (!$pemilik) {
			return false;
		}
		if ($jenis === 'invoice') {
			$this->db->from('billing')->join('bast', 'bast.id_bast = billing.id_bast')
				->where(array('billing.id_billing' => $id, 'billing.hapus' => 0));
		} else {
			$this->db->from('bayar')->join('bast', 'bast.id_bast = bayar.id_bast')
				->where(array('bayar.id_bayar' => $id, 'bayar.hapus' => 0));
		}
		return $this->db->where('bast.id_pemilik', $pemilik->id_pemilik)->count_all_results() > 0;
	}

	/** Sama dengan billing/Invoice::share(). */
	private function dataInvoice($id)
	{
		$data['billing'] = $this->apl->getSelectedData("billing", array('id_billing' => $id))->row();
		$data['bast'] = $this->apl->getSelectedData("bast", array('id_bast' => $data['billing']->id_bast))->row();
		$data['p'] = $this->apl->getSelectedData("pemilik", array('id_pemilik' => $data['bast']->id_pemilik))->row();
		$data['unit'] = $this->billing->getDataUnitBast($data['billing']->id_bast)->row();
		$data['billing_detail'] = $this->billing->getDataBillingTagihanDetail($id, "1")->result();
		$data['tagihan_sebelumnya'] = $this->billing->getDataBillingTagihanDetailPiutang($id, "30")->row();
		$data['id'] = $id;
		$data['denda'] = $this->apl->get_nilai_pilih("billing_detail", "SUM(jumlah)", array(
			'id_billing' => $id, 'id_tag' => 11, 'status' => 1, 'hapus' => 0,
		));
		$data['over_payment'] = ($data['tagihan_sebelumnya']->tagih < -10000) ? $data['tagihan_sebelumnya']->tagih : 0;
		$data['qr_code'] = $this->apl->get_nilai_pilih("log_print", "qr_code", array(
			'nama_tabel' => 'billing', 'id_tabel' => $id, 'print' => $data['billing']->print,
		));
		$data['va'] = $this->apl->getSelectedData("db_bank", array('inv' => 1, 'hapus' => '0'))->result();
		$data['va2'] = $this->db->select('*')->from('billing_va')
			->where(array('id_billing' => $id, 'hapus' => 0))->get()->result();
		$data['redirect'] = '';
		return $data;
	}

	/**
	 * Gambar QR kwitansi ("Kasir : .. -- Print : Aplikasi Owner") sebagai data URI, dibuat lewat berkas
	 * sementara lalu dihapus. Portal owner tidak punya folder upload/qr_bayar, dan pratinjau tidak
	 * menulis ke kolom bayar.qr_code seperti modul kasir.
	 */
	private function qrDataUri($id)
	{
		$berkas = tempnam(sys_get_temp_dir(), 'qrkwt');
		$this->load->library('ciqrcode');
		$this->ciqrcode->generate(array(
			'data' => "Kasir : " . $this->namaKasir($id) . " -- Print : Aplikasi Owner -- TM Print=" . date('Y-m-d H:i:s'),
			'level' => 'H',
			'size' => 50,
			'savename' => $berkas,
		));
		$png = (string) file_get_contents($berkas);
		@unlink($berkas);
		return 'data:image/png;base64,' . base64_encode($png);
	}

	private function namaKasir($id)
	{
		$id_kasir = $this->apl->get_nilai_pilih("bayar", "id_admin", array('id_bayar' => $id));
		$kasir = $this->apl->get_nilai_pilih("admin", "id_karyawan", array('id_admin' => $id_kasir));
		return $this->apl->get_nilai_pilih("karyawan", "nama", array('id_karyawan' => $kasir));
	}

	/** Sama dengan bayar/Invoice::cetak(). */
	private function dataKwitansiIpl($id)
	{
		$data['ka'] = $this->namaKasir($id);
		$data['bayar'] = $this->apl->getSelectedData("bayar", array('id_bayar' => $id))->row();
		$data['bayar']->qr_code = self::QR; // diganti data URI di isi()
		$data['b'] = $this->apl->getSelectedData("billing_detail", array('id_bayar' => $id, 'status' => 2, 'hapus' => 0))->row();
		$data['bast'] = $this->apl->getSelectedData("bast", array('id_bast' => $data['b']->id_bast, 'hapus' => 0))->row();
		$data['bast_sewa'] = $this->apl->getSelectedData("bast_huni", array(
			'id_bast' => $data['b']->id_bast, 'hapus' => 0, 'tipe' => 10, 'status' => 1,
		))->row();
		$data['unit'] = $this->apl->getSelectedData("db_unit", array('id_unit' => $data['bast']->id_unit))->row();
		$data['d'] = $this->bayar->getDataBillingTotal($data['bast']->id_unit)->row();
		return $data;
	}

	/** Sama dengan bayar/Listrik::cetak(). */
	private function dataKwitansiListrik($id)
	{
		$data['ka'] = $this->namaKasir($id);
		$data['bayar'] = $this->apl->getSelectedData("bayar", array('id_bayar' => $id))->row();
		$data['bayar']->qr_code = self::QR; // diganti data URI di isi()
		$data['l'] = $this->apl->getSelectedData("bayar_lainnya", array('id_bayar' => $id, 'hapus' => 0))->row();
		$id_unit = $this->apl->get_nilai_pilih("bast", "id_unit", array('id_bast' => $data['bayar']->id_bast));
		$data['unit'] = $this->apl->get_nilai_pilih("db_unit", "kode", array('id_unit' => $id_unit));
		return $data;
	}
}
