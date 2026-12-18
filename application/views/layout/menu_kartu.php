<?php
/**
 * Grid kartu menu bergaya aplikasi mobile owner (Lainnya/Tagihan/Request/Utility).
 * Pakai: $this->load->view('layout/menu_kartu', array('items' => array(
 *     array('url' => .., 'icon' => material symbol, 'label' => .., 'sub' => .., 'warna' => 'gold|pink|blue|red|gray', 'aktif' => bool),
 * )));
 */
$warna_ikon = array(
	'gold' => 'background:#F1ECD6;color:#B3A22C',
	'pink' => 'background:#FBE3E8;color:#D4587C',
	'blue' => 'background:#E3EBFA;color:#5C86D6',
	'red'  => 'background:#FBE4E2;color:#C8423A',
	'gray' => 'background:#F3F4F6;color:#4B5563',
);
?>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-sm md:gap-md mb-md">
	<?php foreach ($items as $it):
		$gaya = isset($warna_ikon[$it['warna']]) ? $warna_ikon[$it['warna']] : $warna_ikon['gold'];
		$aktif = !empty($it['aktif']);
	?>
		<a href="<?= $it['url']; ?>" <?= !empty($it['attr']) ? $it['attr'] : ''; ?>
		   class="owner-kartu flex flex-col gap-sm bg-surface-container-lowest rounded-2xl p-md transition-all hover:shadow-md <?= $aktif ? 'border-2 border-primary-container' : 'border border-outline-variant'; ?>"
		   style="min-height:<?= !empty($it['sub']) ? '128px' : '96px'; ?>">
			<span class="inline-flex items-center justify-center rounded-xl" style="width:44px;height:44px;<?= $gaya; ?>">
				<span class="material-symbols-outlined" style="font-size:24px"><?= $it['icon']; ?></span>
			</span>
			<span class="flex flex-col">
				<span class="font-label-md text-label-md font-semibold text-on-surface"><?= $it['label']; ?></span>
				<?php if (!empty($it['sub'])): ?>
					<span class="font-label-sm text-label-sm text-on-surface-variant"><?= $it['sub']; ?></span>
				<?php endif; ?>
			</span>
		</a>
	<?php endforeach; ?>
</div>
