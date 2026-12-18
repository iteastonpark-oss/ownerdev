<?php
// Navigasi bawah untuk layar < md, sama dengan aplikasi mobile owner: Beranda, Tagihan, Acara, Lainnya.
$seg1 = $this->uri->segment(1, '');
$seg2 = $this->uri->segment(2, '');
if ($seg1 === '' || ($seg1 === 'home' && $seg2 !== 'lainnya')) {
    $tab = 'beranda';
} elseif ($seg1 === 'bayar') {
    $tab = 'tagihan';
} elseif ($seg1 === 'acara') {
    $tab = 'acara';
} else {
    $tab = 'lainnya';
}
$tabs = array(
    'beranda' => array('url' => site_url(''), 'icon' => 'home', 'label' => 'Beranda'),
    'tagihan' => array('url' => site_url('bayar/invoice/bayar?id_unit=' . $this->session->id_unit), 'icon' => 'receipt_long', 'label' => 'Tagihan'),
    'acara'   => array('url' => site_url('acara'), 'icon' => 'calendar_today', 'label' => 'Acara'),
    'lainnya' => array('url' => site_url('home/lainnya'), 'icon' => 'grid_view', 'label' => 'Lainnya'),
);
?>
<nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-surface-container-lowest border-t border-outline-variant"
     style="padding-bottom:env(safe-area-inset-bottom)">
    <ul class="grid grid-cols-4" style="height:68px;margin:0;padding:0;list-style:none">
        <?php foreach ($tabs as $k => $t): $on = ($k === $tab); ?>
            <li class="flex">
                <a href="<?= $t['url']; ?>" class="flex-1 flex flex-col items-center justify-center gap-1 <?= $on ? 'text-on-surface font-semibold' : 'text-on-surface-variant'; ?>"
                   <?= $on ? 'aria-current="page"' : ''; ?>>
                    <span class="inline-flex items-center justify-center rounded-full" style="width:60px;height:30px;<?= $on ? 'background:#F1ECD6;color:#5E5410' : ''; ?>">
                        <span class="material-symbols-outlined" style="font-size:22px"><?= $t['icon']; ?></span>
                    </span>
                    <span style="font-size:12px"><?= $t['label']; ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>
