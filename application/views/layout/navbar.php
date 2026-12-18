<?php
/**
 * Created by PhpStorm.
 * User: 2kangs
 * Date: 1/22/2019
 * Time: 6:50 PM
 *
 * Layar < md: header bergaya aplikasi mobile owner (judul halaman + lonceng + profil),
 * navigasi lewat layout/bottomnav. Layar >= md: navbar emas + sidebar seperti semula.
 */
$seg1 = $this->uri->segment(1, '');
$seg2 = $this->uri->segment(2, '');
$judul_app = array('' => 'Beranda', 'bayar' => 'Tagihan', 'acara' => 'Acara', 'tiket' => 'Request', 'meter' => 'Utility', 'pbb' => 'PBB', 'blog' => 'P3SRS');
if ($seg1 === 'home' && $seg2 === 'lainnya') {
    $judul_mobile = 'Lainnya';
} elseif ($seg1 === 'login' && $seg2 === 'ganti_password') {
    $judul_mobile = 'Ganti Password';
} else {
    $judul_mobile = isset($judul_app[$seg1]) ? $judul_app[$seg1] : ucwords(isset($judul) ? $judul : '');
}
?>

<!-- Top navbar -->
<nav class="fixed top-0 left-0 md:left-64 right-0 z-50 bg-background md:bg-primary text-on-surface md:text-on-primary md:border-b md:border-primary-container md:shadow-sm">
    <div class="flex justify-between items-center px-sm md:px-md" style="height:64px">
        <div class="flex items-center gap-sm min-w-0">
            <button onclick="toggleSidebar();" class="hidden rounded-lg hover:bg-primary-container/20 transition-colors p-base">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <span class="md:hidden font-bold truncate" style="font-size:22px"><?= htmlspecialchars($judul_mobile); ?></span>
            <div class="hidden md:flex flex-col min-w-0">
                <span class="font-headline-sm text-headline-sm font-bold truncate"><?= $this->bm_model->get()->judul; ?></span>
                <span class="font-label-sm text-label-sm text-on-primary/80 uppercase tracking-wider truncate hidden sm:block">Building Management System</span>
            </div>
        </div>

        <div class="flex items-center gap-sm md:gap-md">
            <div id="notifikasi"></div>
            <a href="<?php echo site_url('login/ganti_password'); ?>" title="Akun" class="md:hidden flex items-center p-sm rounded-lg">
                <span class="material-symbols-outlined">person</span>
            </a>
            <a href="<?php echo site_url('login/logout'); ?>" title="Keluar" class="hidden md:flex items-center gap-sm p-sm rounded-lg hover:bg-primary-container/20 transition-colors">
                <span class="material-symbols-outlined">logout</span>
            </a>
        </div>
    </div>
</nav>

<!-- Page Header (desktop; di HP judul sudah di header atas) -->
<div class="md:pl-64 hidden md:block">
    <div class="px-sm md:px-md py-sm bg-surface-container-low border-b border-outline-variant">
        <div class="flex flex-wrap justify-between items-center gap-sm">
            <h1 class="font-headline-md text-headline-md font-bold text-on-surface">
                <?php echo ucwords((isset($judul)) ? $judul : 'Building Management System'); ?>
            </h1>
            <div>
                <?php
                if ($this->session->login) {
                    echo isset($tombol_view) ? $tombol_view : '';
                }
                ?>
            </div>
        </div>
    </div>
</div>
<?php if (!empty($tombol_view)): ?>
<div class="md:hidden px-sm pb-sm"><?= $tombol_view; ?></div>
<?php endif; ?>
