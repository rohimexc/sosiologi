<?php
/**
 * Template Name: AkreditasiTemplate
 */

get_header();

$sosiologi_akr = function_exists( 'sosiologi_get_akreditasi' ) ? sosiologi_get_akreditasi() : array(
	'judul'               => 'Sertifikat Akreditasi Program Studi Sosiologi',
	'deskripsi'           => '',
	'no_sk'               => '',
	'peringkat'           => 'B',
	'lembaga'             => 'BAN-PT',
	'berlaku_hingga'      => '',
	'berlaku_hingga_text' => '',
	'url'                 => '',
	'filename'            => '',
	'filesize'            => '',
	'updated_at'          => '',
	'is_image'            => false,
);

$akr_no_sk     = trim( (string) ( $sosiologi_akr['no_sk'] ?? '' ) );
$akr_peringkat = trim( (string) ( $sosiologi_akr['peringkat'] ?? '' ) );
$akr_lembaga   = trim( (string) ( $sosiologi_akr['lembaga'] ?? '' ) );
$akr_berlaku   = trim( (string) ( $sosiologi_akr['berlaku_hingga_text'] ?? '' ) );
$akr_is_image  = ! empty( $sosiologi_akr['is_image'] );
$akr_fmt_label = $akr_is_image ? 'Gambar' : 'PDF';
?>

<main class="ui-pdf-main">
	<article class="pdf-preview-card" data-aos="fade-up" data-aos-duration="650">
		<header class="pdf-preview-toolbar">
			<div class="pdf-toolbar-info">
				<div class="pdf-file-badge" aria-hidden="true">
					<svg width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
					</svg>
				</div>
				<div class="min-w-0">
					<h2 id="pdfTitle" class="pdf-toolbar-title"><?php echo esc_html( $sosiologi_akr['judul'] ); ?></h2>
					<?php if ( ! empty( $sosiologi_akr['deskripsi'] ) ) : ?>
						<p id="pdfDescription" class="pdf-toolbar-desc"><?php echo esc_html( $sosiologi_akr['deskripsi'] ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $sosiologi_akr['url'] ) ) : ?>
						<div class="pdf-meta-list">
							<span class="pdf-meta-chip">
								<svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
								Format: <?php echo esc_html( $akr_fmt_label ); ?>
							</span>
							<?php if ( ! empty( $sosiologi_akr['filesize'] ) ) : ?>
								<span class="pdf-meta-chip">
									<svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" /></svg>
									Ukuran: <?php echo esc_html( $sosiologi_akr['filesize'] ); ?>
								</span>
							<?php endif; ?>
							<?php if ( ! empty( $sosiologi_akr['updated_at'] ) ) : ?>
								<span class="pdf-meta-chip">
									<svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
									Update: <?php echo esc_html( $sosiologi_akr['updated_at'] ); ?>
								</span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( ! empty( $sosiologi_akr['url'] ) ) : ?>
				<div class="pdf-toolbar-actions">
					<a id="btnOpenNewTab" class="ui-btn ui-btn-outline" href="<?php echo esc_url( $sosiologi_akr['url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
						<span>Buka Penuh</span>
					</a>
					<a id="btnDownload" class="ui-btn ui-btn-accent" href="<?php echo esc_url( ! empty( $sosiologi_akr['download_url'] ) ? $sosiologi_akr['download_url'] : $sosiologi_akr['url'] ); ?>" download="<?php echo esc_attr( $sosiologi_akr['filename'] ); ?>" target="_blank" rel="noopener noreferrer">
						<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
						<span id="btnDownloadText">Download <?php echo esc_html( $akr_fmt_label ); ?></span>
					</a>
				</div>
			<?php endif; ?>
		</header>

		<!-- Informasi Akreditasi (No. SK bisa disalin, Peringkat, Lembaga, Masa Berlaku) -->
		<section class="akreditasi-info-section" aria-label="Informasi Akreditasi Program Studi" data-aos="fade-up" data-aos-delay="60">
			<div class="akreditasi-info-grid">
				<div class="akreditasi-info-item akreditasi-info-item--sk">
					<div class="akreditasi-info-head">
						<span class="akreditasi-info-icon" aria-hidden="true">
							<i class="fas fa-file-signature"></i>
						</span>
						<span class="akreditasi-info-label">No. SK Akreditasi</span>
					</div>
					<div class="akreditasi-sk-row">
						<span id="akreditasiNoSkValue" class="akreditasi-sk-value">
							<?php echo '' !== $akr_no_sk ? esc_html( $akr_no_sk ) : '<span class="akreditasi-empty-val">Belum diisi</span>'; ?>
						</span>
						<?php if ( '' !== $akr_no_sk ) : ?>
							<button
								type="button"
								id="akreditasiCopySkBtn"
								class="akreditasi-copy-btn"
								data-copy-text="<?php echo esc_attr( $akr_no_sk ); ?>"
								aria-label="Salin Nomor SK Akreditasi"
								title="Salin Nomor SK Akreditasi"
							>
								<i class="far fa-copy" aria-hidden="true"></i>
								<span>Salin</span>
							</button>
						<?php endif; ?>
					</div>
				</div>

				<div class="akreditasi-info-item">
					<div class="akreditasi-info-head">
						<span class="akreditasi-info-icon" aria-hidden="true">
							<i class="fas fa-award"></i>
						</span>
						<span class="akreditasi-info-label">Akreditasi</span>
					</div>
					<div class="akreditasi-info-val-wrap">
						<?php if ( '' !== $akr_peringkat ) : ?>
							<span class="akreditasi-grade-badge"><?php echo esc_html( $akr_peringkat ); ?></span>
						<?php else : ?>
							<span class="akreditasi-empty-val">Belum diisi</span>
						<?php endif; ?>
					</div>
				</div>

				<div class="akreditasi-info-item">
					<div class="akreditasi-info-head">
						<span class="akreditasi-info-icon" aria-hidden="true">
							<i class="fas fa-landmark"></i>
						</span>
						<span class="akreditasi-info-label">Lembaga Akreditasi</span>
					</div>
					<div class="akreditasi-info-value">
						<?php echo '' !== $akr_lembaga ? esc_html( $akr_lembaga ) : '<span class="akreditasi-empty-val">Belum diisi</span>'; ?>
					</div>
				</div>

				<div class="akreditasi-info-item">
					<div class="akreditasi-info-head">
						<span class="akreditasi-info-icon" aria-hidden="true">
							<i class="far fa-calendar-check"></i>
						</span>
						<span class="akreditasi-info-label">Berlaku Hingga</span>
					</div>
					<div class="akreditasi-info-value">
						<?php echo '' !== $akr_berlaku ? esc_html( $akr_berlaku ) : '<span class="akreditasi-empty-val">Belum diisi</span>'; ?>
					</div>
				</div>
			</div>
		</section>

		<!-- Pratinjau Dokumen Sertifikat Akreditasi -->
		<?php if ( ! empty( $sosiologi_akr['url'] ) ) : ?>
			<div class="pdf-preview-body" data-aos="fade-up" data-aos-delay="100">
				<div class="pdf-frame-wrapper<?php echo $akr_is_image ? ' akreditasi-image-wrapper' : ''; ?>">
					<?php if ( $akr_is_image ) : ?>
						<img
							src="<?php echo esc_url( $sosiologi_akr['url'] ); ?>"
							alt="<?php echo esc_attr( $sosiologi_akr['judul'] ); ?>"
							class="akreditasi-preview-image"
							loading="lazy"
							referrerpolicy="no-referrer"
						/>
					<?php else : ?>
						<iframe
							class="pdf-frame"
							src="<?php echo esc_url( $sosiologi_akr['url'] . '#view=FitH' ); ?>"
							title="<?php echo esc_attr( 'Preview ' . $sosiologi_akr['judul'] ); ?>"
							loading="lazy"
						></iframe>
					<?php endif; ?>
				</div>
				<div class="pdf-preview-note">
					<span>
						<i class="fas <?php echo $akr_is_image ? 'fa-file-image' : 'fa-file-pdf'; ?> text-[#8B1D2C] mr-1"></i>
						<?php echo esc_html( ! empty( $sosiologi_akr['filename'] ) ? $sosiologi_akr['filename'] : 'Sertifikat Akreditasi' ); ?>
					</span>
					<span>Jika pratinjau tidak tampil di perangkat Anda, gunakan tombol <strong>Download <?php echo esc_html( $akr_fmt_label ); ?></strong> atau <strong>Buka Penuh</strong> di atas.</span>
				</div>
			</div>
		<?php else : ?>
			<div class="pdf-empty-state">
				<div class="pdf-empty-icon">
					<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
					</svg>
				</div>
				<h3 class="text-lg font-bold text-slate-800 mb-1">Dokumen Sertifikat Akreditasi Belum Tersedia</h3>
				<p class="max-w-md mx-auto text-sm">File sertifikat akreditasi belum diunggah. Admin dapat mengelola informasi dan mengunggah sertifikat melalui menu <strong>Akreditasi</strong> atau <strong>Portal Sosiologi &rarr; Manajemen Laman</strong> di dashboard.</p>
			</div>
		<?php endif; ?>
	</article>
</main>

<script>
(function () {
	var btn = document.getElementById('akreditasiCopySkBtn');
	if (!btn) return;
	var labelSpan = btn.querySelector('span');
	var iconEl = btn.querySelector('i');
	var resetTimer = null;

	function showCopiedState() {
		btn.classList.add('is-copied');
		if (labelSpan) labelSpan.textContent = 'Tersalin';
		if (iconEl) iconEl.className = 'fas fa-check';
		clearTimeout(resetTimer);
		resetTimer = setTimeout(function () {
			btn.classList.remove('is-copied');
			if (labelSpan) labelSpan.textContent = 'Salin';
			if (iconEl) iconEl.className = 'far fa-copy';
		}, 2000);
	}

	function fallbackCopy(text) {
		var ta = document.createElement('textarea');
		ta.value = text;
		ta.setAttribute('readonly', '');
		ta.style.position = 'fixed';
		ta.style.opacity = '0';
		document.body.appendChild(ta);
		ta.select();
		try {
			document.execCommand('copy');
			showCopiedState();
		} catch (e) {
			// Abaikan jika browser menolak copy
		}
		document.body.removeChild(ta);
	}

	btn.addEventListener('click', function () {
		var text = btn.getAttribute('data-copy-text') || '';
		if (!text) return;
		if (navigator.clipboard && window.isSecureContext) {
			navigator.clipboard.writeText(text).then(showCopiedState).catch(function () {
				fallbackCopy(text);
			});
		} else {
			fallbackCopy(text);
		}
	});
})();
</script>

<?php
get_footer();
