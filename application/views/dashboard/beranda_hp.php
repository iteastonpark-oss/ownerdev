<?php
/**
 * Beranda versi HP (< md), sama dengan beranda aplikasi mobile owner:
 * sapaan + unit, kartu tagihan bulan ini (invoice terbaru) + Bayar Sekarang, grid fitur.
 * Data: $p (pemilik), $u (db_unit), $tagihan (piutang), $tagihan_terbaru (Home::tagihanTerbaru).
 */
$jam = (int) date('G');
$sapa = $jam < 11 ? 'Selamat Pagi' : ($jam < 15 ? 'Selamat Siang' : ($jam < 18 ? 'Selamat Sore' : 'Selamat Malam'));
$bulan = array(1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
$rp = function ($n) { return 'Rp' . number_format((float) $n, 0, ',', '.'); };
$t = isset($tagihan_terbaru) ? $tagihan_terbaru : null;
$url_tagihan = site_url('bayar/invoice/bayar?id_unit=' . $this->session->id_unit);
if (!$t) {
	$ket = 'Belum ada tagihan';
} elseif ($t->lunas) {
	$ket = 'Lunas — terima kasih';
} elseif (!$t->jatuh_tempo) {
	$ket = 'Segera lakukan pembayaran';
} else {
	$d = strtotime($t->jatuh_tempo);
	$ket = ($d < strtotime(date('Y-m-d')) ? 'Lewat jatuh tempo ' : 'Jatuh tempo ') . date('j', $d) . ' ' . $bulan[(int) date('n', $d)] . ' ' . date('Y', $d);
}
$fitur = array(
	array('url' => $url_tagihan, 'icon' => 'receipt_long', 'label' => 'Tagihan'),
	array('url' => site_url('tiket'), 'icon' => 'build', 'label' => 'Request'),
	array('url' => site_url('meter/utility/view/air'), 'icon' => 'water_drop', 'label' => 'Pemakaian Air'),
	array('url' => site_url('pbb'), 'icon' => 'description', 'label' => 'Info PBB'),
	array('url' => 'https://wa.me/6282312122021', 'icon' => 'call', 'label' => 'Hubungi Pengelola', 'attr' => 'target="_blank" rel="noopener"'),
	array('url' => site_url('login/ganti_password'), 'icon' => 'tune', 'label' => 'Pengaturan'),
);
?>
<div class="md:hidden -mx-sm -mt-sm mb-md">
	<!-- sapaan -->
	<div class="px-md pt-md pb-lg text-[#2F2A05]" style="background:linear-gradient(135deg,#C9B437 0%,#9C8C1F 100%);border-radius:0 0 24px 24px">
		<div style="font-size:13px;opacity:.85"><?= $sapa; ?></div>
		<div class="font-bold truncate" style="font-size:22px"><?= htmlspecialchars(isset($p->nama) ? $p->nama : ''); ?></div>
		<div class="flex items-center gap-xs mt-xs" style="font-size:13px">
			<span class="material-symbols-outlined" style="font-size:16px">home</span>
			<span class="truncate">Unit <?= htmlspecialchars($u->kode); ?><?= !empty($u->tower) ? ' · Tower ' . htmlspecialchars($u->tower) : ''; ?></span>
			<span class="ml-xs rounded-full px-sm" style="background:rgba(255,255,255,.35);font-size:11px;font-weight:700">Aktif</span>
		</div>
	</div>

	<div class="px-sm">
		<!-- tagihan bulan ini -->
		<div class="rounded-2xl border border-outline-variant p-md -mt-sm relative" style="background:linear-gradient(135deg,#FBF8EC 0%,#FFFFFF 100%)">
			<div class="flex justify-between items-center">
				<span class="font-bold" style="font-size:12px;letter-spacing:.3px;color:#6B7280">TAGIHAN BULAN INI</span>
				<?php if ($t): ?>
					<span class="rounded-full px-sm py-[2px] font-bold" style="font-size:12px;<?= $t->lunas ? 'background:#E1EEDD;color:#3F7A3A' : 'background:#FBE3E8;color:#B8345A'; ?>">● <?= $t->lunas ? 'Lunas' : 'Belum Lunas'; ?></span>
				<?php endif; ?>
			</div>
			<div class="font-extrabold mt-xs" style="font-size:28px;color:#111827"><?= $rp($t ? max(0, $t->total) : 0); ?></div>
			<div class="font-bold" style="font-size:13px;color:<?= ($t && $t->lunas) ? '#3F7A3A' : '#B42318'; ?>"><?= $ket; ?></div>
			<?php if ($t && (float) $tagihan - $t->total > 1): ?>
				<div class="mt-xs" style="font-size:12px;color:#6B7280">Total belum dibayar seluruh tagihan: <?= $rp($tagihan); ?></div>
			<?php endif; ?>
			<?php if ($t && !$t->lunas): ?>
				<a href="<?= $url_tagihan; ?>" class="mt-md flex items-center justify-center gap-sm rounded-full text-white font-bold" style="height:50px;background:#C8423A;font-size:16px">
					<span class="material-symbols-outlined" style="font-size:20px">credit_card</span>Bayar Sekarang
				</a>
			<?php endif; ?>
		</div>

		<!-- semua fitur -->
		<div class="mt-lg mb-sm font-bold" style="font-size:12px;letter-spacing:.5px;color:#6B7280">SEMUA FITUR</div>
		<div class="grid grid-cols-3 gap-sm">
			<?php foreach ($fitur as $f): ?>
				<a href="<?= $f['url']; ?>" <?= isset($f['attr']) ? $f['attr'] : ''; ?>
				   class="flex flex-col items-center justify-center gap-sm text-center bg-surface-container-lowest border border-outline-variant rounded-2xl px-xs" style="min-height:104px">
					<span class="inline-flex items-center justify-center rounded-xl" style="width:40px;height:40px;background:#F1ECD6;color:#9C8C1F">
						<span class="material-symbols-outlined" style="font-size:22px"><?= $f['icon']; ?></span>
					</span>
					<span class="font-medium leading-tight" style="font-size:13px;color:#111827"><?= $f['label']; ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</div>
