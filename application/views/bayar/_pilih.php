<?php
// Pilihan Invoice / Electricity bergaya aplikasi mobile owner. $pilih: 'invoice' | 'listrik' | ''.
$pilih = isset($pilih) ? $pilih : '';
$id_unit_pilih = $this->session->id_unit;
$opsi = array(
	'invoice' => array('url' => site_url('bayar/invoice/bayar?id_unit=' . $id_unit_pilih), 'icon' => 'credit_card', 'label' => 'Invoice', 'bg' => '#B8345A'),
	'listrik' => array('url' => site_url('bayar/listrik?id_unit=' . $id_unit_pilih), 'icon' => 'bolt', 'label' => 'Electricity', 'bg' => '#C9A93A'),
);
?>
<div class="grid grid-cols-2 gap-sm md:gap-md mb-md md:max-w-xl">
	<?php foreach ($opsi as $k => $o): ?>
		<a href="<?= $o['url']; ?>"
		   class="flex flex-col items-center justify-center gap-sm bg-surface-container-lowest rounded-2xl py-md transition-all hover:shadow-md <?= $pilih === $k ? 'border-2 border-primary-container' : 'border border-outline-variant'; ?>">
			<span class="inline-flex items-center justify-center rounded-full text-white" style="width:44px;height:44px;background:<?= $o['bg']; ?>">
				<span class="material-symbols-outlined" style="font-size:24px"><?= $o['icon']; ?></span>
			</span>
			<span class="font-label-md text-label-md font-semibold text-on-surface uppercase tracking-wide"><?= $o['label']; ?></span>
		</a>
	<?php endforeach; ?>
</div>
