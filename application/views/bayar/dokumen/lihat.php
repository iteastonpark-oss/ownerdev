<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= htmlspecialchars($judul); ?> - Owner EPR Jatinangor</title>
	<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
	<style>
		/* Pratinjau dokumen bergaya aplikasi mobile owner: bar atas (kembali, judul, Simpan PDF) + dokumen. */
		* { box-sizing: border-box; }
		html, body { margin: 0; height: 100%; background: #F8F9FA; font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #111827; }
		.bar { position: fixed; top: 0; left: 0; right: 0; height: 60px; display: flex; align-items: center; gap: 8px; padding: 0 12px; background: #F8F9FA; border-bottom: 1px solid #E5E7EB; z-index: 2; }
		.bar a.kembali { display: inline-flex; width: 40px; height: 40px; align-items: center; justify-content: center; border-radius: 999px; color: #111827; text-decoration: none; }
		.bar h1 { flex: 1; margin: 0; font-size: 20px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
		.bar a.pdf { display: inline-flex; align-items: center; gap: 6px; height: 40px; padding: 0 16px; border-radius: 999px; background: #B3A22C; color: #fff; font-weight: 700; font-size: 14px; text-decoration: none; }
		.material-symbols-outlined { font-size: 22px; }
		.dok { position: fixed; top: 60px; left: 0; right: 0; bottom: 0; padding: 12px; }
		.dok .kertas { width: 100%; height: 100%; background: #fff; border: 1px solid #E5E7EB; border-radius: 16px; overflow: hidden; }
		.dok .kertas { overflow-x: hidden; overflow-y: auto; -webkit-overflow-scrolling: touch; }
		/* dokumen lama berukuran kertas (~800px): dirender selebar itu lalu diperkecil agar pas layar HP */
		.dok iframe { width: 800px; border: 0; display: block; transform-origin: 0 0; }
		.catatan { position: fixed; left: 0; right: 0; bottom: 0; padding: 6px 12px calc(6px + env(safe-area-inset-bottom)); font-size: 12px; color: #6B7280; text-align: center; background: #F8F9FA; }
		@media (min-width: 768px) { .dok { max-width: 900px; margin: 0 auto; } }
	</style>
</head>
<body>
	<div class="bar">
		<a class="kembali" href="<?= $url_kembali; ?>" aria-label="Kembali"><span class="material-symbols-outlined">arrow_back</span></a>
		<h1><?= htmlspecialchars($judul); ?></h1>
		<a class="pdf" href="<?= $url_isi; ?>?cetak=1" target="_blank" rel="noopener" title="Buka dialog cetak, lalu pilih Simpan sebagai PDF">
			<span class="material-symbols-outlined">picture_as_pdf</span>Simpan PDF
		</a>
	</div>
	<div class="dok" style="bottom:28px">
		<div class="kertas"><iframe src="<?= $url_isi; ?>" title="<?= htmlspecialchars($judul); ?>"></iframe></div>
	</div>
	<div class="catatan">Simpan PDF membuka dialog cetak — pilih <b>Simpan sebagai PDF</b>.</div>
	<script>
		(function () {
			var f = document.querySelector('.dok iframe'), wadah = document.querySelector('.dok .kertas');
			function pas() {
				var skala = Math.min(1, wadah.clientWidth / 800);
				var tinggi = 1200;
				try { tinggi = f.contentDocument.documentElement.scrollHeight; } catch (e) {}
				f.style.height = tinggi + 'px';
				f.style.transform = 'scale(' + skala + ')';
				f.parentNode.style.height = '';
				// transform tidak mengubah ukuran tata letak: kurangi sisa lebar & tinggi agar tidak bisa digeser ke samping
				f.style.marginBottom = (tinggi * (skala - 1)) + 'px';
				f.style.marginRight = (800 * (skala - 1)) + 'px';
			}
			f.addEventListener('load', function () { pas(); setTimeout(pas, 800); });
			window.addEventListener('resize', pas);
		})();
	</script>
</body>
</html>
