<?php

/**
 * Template Name: KontakTemplate
 */

get_header();

$kontak_status = isset($_GET['kontak']) ? sanitize_text_field($_GET['kontak']) : '';
?>

  <style>
        body {
            box-sizing: border-box;
        }
        
        :root {
            --bg-primary: #F5F5F5;
            --color-primary: #8B1D2C;
            --color-accent: #F2B705;
            --text-dark: #1a1a1a;
            --text-muted: #6b7280;
            --surface-white: #ffffff;
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 8px 32px rgba(0, 0, 0, 0.08);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Crimson Pro', Georgia, serif;
            color: var(--color-primary);
            font-weight: 700;
            line-height: 1.3;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--color-primary);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #6d161f;
        }
        
        /* Hero Section */
        .hero-section {
            position: relative;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 50%, #4a0f15 100%);
            padding: 5rem 0 4rem;
            overflow: hidden;
        }
        
        .hero-pattern {
            position: absolute;
            inset: 0;
            opacity: 0.08;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.06) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(242,183,5,0.1) 0%, transparent 50%);
        }
        
        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
        }
        
        .hero-title {
            font-size: 3rem;
            color: white;
            margin-bottom: 0.75rem;
        }
        
        .hero-subtitle {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.9);
            max-width: 640px;
            margin: 0 auto;
        }
        
        /* Main Container */
        .main-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3.5rem 1.25rem;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        @media (min-width: 1024px) {
            .contact-grid {
                grid-template-columns: 1fr 1.3fr;
                gap: 2.5rem;
            }
        }
        
        /* Info Cards */
        .info-card {
            background: var(--surface-white);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(139, 29, 44, 0.08);
            margin-bottom: 1.5rem;
        }
        
        .info-card:last-child {
            margin-bottom: 0;
        }
        
        .info-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .info-icon {
            flex-shrink: 0;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--color-primary) 0%, #6d161f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .info-icon svg {
            width: 20px;
            height: 20px;
            color: white;
        }
        
        .info-label {
            font-size: 0.8125rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.03em;
            margin-bottom: 0.2rem;
        }
        
        .info-value {
            font-size: 1rem;
            color: var(--text-dark);
            font-weight: 600;
        }
        
        .info-value a {
            color: var(--text-dark);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .info-value a:hover {
            color: var(--color-primary);
        }
        
        /* Social Links */
        .social-links {
            display: flex;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }
        
        .social-link {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--bg-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-primary);
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .social-link:hover {
            background: var(--color-primary);
            color: white;
            transform: translateY(-3px);
        }
        
        .social-link svg {
            width: 20px;
            height: 20px;
        }
        
        /* Map */
        .map-wrapper {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(139, 29, 44, 0.08);
        }
        
        .map-wrapper iframe {
            width: 100%;
            height: 280px;
            border: 0;
            display: block;
        }
        
        /* Contact Form */
        .form-card {
            background: var(--surface-white);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(139, 29, 44, 0.08);
        }
        
        .form-card h2 {
            font-size: 1.75rem;
            margin-bottom: 0.5rem;
        }
        
        .form-card .form-intro {
            color: var(--text-muted);
            margin-bottom: 2rem;
            font-size: 0.9375rem;
        }
        
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.9375rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }
        
        .alert-error {
            background: rgba(220, 38, 38, 0.08);
            color: #b91c1c;
            border: 1px solid rgba(220, 38, 38, 0.25);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            margin-bottom: 1.25rem;
        }
        
        @media (min-width: 640px) {
            .form-row.two-col {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        .form-field {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .form-field label {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .form-field input,
        .form-field textarea {
            width: 100%;
            padding: 0.85rem 1.1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-family: 'Outfit', sans-serif;
            color: var(--text-dark);
            background: var(--surface-white);
            transition: all 0.3s ease;
        }
        
        .form-field textarea {
            resize: vertical;
            min-height: 140px;
        }
        
        .form-field input:focus,
        .form-field textarea:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(139, 29, 44, 0.1);
        }
        
        .honeypot-field {
            position: absolute;
            left: -9999px;
            opacity: 0;
            pointer-events: none;
        }
        
        .submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.9rem 2rem;
            background: var(--color-primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 0.9375rem;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .submit-btn:hover {
            background: #6d161f;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(139, 29, 44, 0.3);
        }
        
        .submit-btn svg {
            width: 18px;
            height: 18px;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 3.5rem 0 2.5rem;
            }
            
            .hero-title {
                font-size: 2.25rem;
            }
            
            .form-card {
                padding: 1.75rem;
            }
        }
        
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        textarea:focus-visible {
            outline: 3px solid var(--color-accent);
            outline-offset: 3px;
        }
    </style>

  <?php
  $sp_c        = function_exists('sosiologi_get_contact_settings') ? sosiologi_get_contact_settings() : array();
  $c_address   = ! empty($sp_c['address']) ? $sp_c['address'] : 'Jl. Soekarno Hatta Km. 9, Palu, Sulawesi Tengah';
  $c_email     = ! empty($sp_c['email']) ? $sp_c['email'] : 'ppici.id@gmail.com';
  $c_wa_label  = ! empty($sp_c['whatsapp_label']) ? $sp_c['whatsapp_label'] : '+62 895-3294-10477';
  $c_wa_num    = ! empty($sp_c['whatsapp_number']) ? $sp_c['whatsapp_number'] : '62895329410477';
  $c_hours     = ! empty($sp_c['service_hours']) ? $sp_c['service_hours'] : 'Senin - Jumat, 08.00 - 16.00 WITA';
  $c_ig        = isset($sp_c['instagram_url']) ? $sp_c['instagram_url'] : '';
  $c_fb        = isset($sp_c['facebook_url']) ? $sp_c['facebook_url'] : '';
  $c_map_embed = ! empty($sp_c['map_embed_url']) ? $sp_c['map_embed_url'] : '';
  $c_form_tit  = ! empty($sp_c['form_title']) ? $sp_c['form_title'] : 'Kirim Pesan';
  $c_form_int  = ! empty($sp_c['form_intro']) ? $sp_c['form_intro'] : 'Isi formulir di bawah ini dan tim kami akan segera merespons pesan Anda.';
  ?>
  <div class="w-full h-full">
   <main class="main-container">
    <div class="contact-grid">
     <!-- Info & Map -->
     <div>
      <div class="info-card" data-aos="fade-up" data-aos-duration="600">
       <ul class="info-list">
        <li class="info-item">
         <div class="info-icon">
          <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
         </div>
         <div>
          <div class="info-label">Alamat</div>
          <div class="info-value"><?php echo esc_html($c_address); ?></div>
         </div>
        </li>
        <li class="info-item">
         <div class="info-icon">
          <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
         </div>
         <div>
          <div class="info-label">Email</div>
          <div class="info-value"><a href="<?php echo esc_url('mailto:' . $c_email); ?>"><?php echo esc_html($c_email); ?></a></div>
         </div>
        </li>
        <li class="info-item">
         <div class="info-icon">
          <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
          </svg>
         </div>
         <div>
          <div class="info-label">WhatsApp</div>
          <div class="info-value"><a href="<?php echo esc_url('https://wa.me/' . $c_wa_num); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($c_wa_label); ?></a></div>
         </div>
        </li>
        <li class="info-item">
         <div class="info-icon">
          <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
         </div>
         <div>
          <div class="info-label">Jam Layanan</div>
          <div class="info-value"><?php echo esc_html($c_hours); ?></div>
         </div>
        </li>
       </ul>
       <div class="social-links">
        <?php if ($c_ig) : ?>
         <a href="<?php echo esc_url($c_ig); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram">
          <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5" stroke-width="2" /><circle cx="12" cy="12" r="4" stroke-width="2" /><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" /></svg>
         </a>
        <?php endif; ?>
        <?php if ($c_fb) : ?>
         <a href="<?php echo esc_url($c_fb); ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Facebook">
          <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 9h3V6h-3a3 3 0 00-3 3v2H8v3h3v6h3v-6h3l1-3h-4V9a1 1 0 011-1z" /></svg>
         </a>
        <?php endif; ?>
       </div>
      </div>

      <?php if ($c_map_embed) : ?>
       <div class="map-wrapper" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
        <iframe src="<?php echo esc_url($c_map_embed); ?>" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi Program Studi Sosiologi UNTAD"></iframe>
       </div>
      <?php endif; ?>
     </div>

     <!-- Contact Form -->
     <div class="form-card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="150">
      <h2><?php echo esc_html($c_form_tit); ?></h2>
      <p class="form-intro"><?php echo esc_html($c_form_int); ?></p>

      <?php if ($kontak_status === 'success') : ?>
       <div class="alert alert-success" role="alert">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
        <span>Pesan Anda berhasil terkirim. Terima kasih telah menghubungi kami.</span>
       </div>
      <?php elseif ($kontak_status === 'error') : ?>
       <div class="alert alert-error" role="alert">
        <svg width="20" height="20" fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        <span>Maaf, pesan gagal terkirim. Mohon periksa kembali data Anda dan coba lagi.</span>
       </div>
      <?php endif; ?>

      <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
       <input type="hidden" name="action" value="sosiologi_contact_form">
       <?php wp_nonce_field('sosiologi_contact_form', 'sosiologi_contact_nonce'); ?>
       <!-- Honeypot anti-spam, disembunyikan dari pengguna -->
       <div class="honeypot-field" aria-hidden="true">
        <label for="contact_website">Website</label>
        <input type="text" id="contact_website" name="contact_website" tabindex="-1" autocomplete="off">
       </div>

       <div class="form-row two-col">
        <div class="form-field">
         <label for="contact_name">Nama Lengkap</label>
         <input type="text" id="contact_name" name="contact_name" required maxlength="100" placeholder="Nama Anda">
        </div>
        <div class="form-field">
         <label for="contact_email">Email</label>
         <input type="email" id="contact_email" name="contact_email" required maxlength="150" placeholder="nama@email.com">
        </div>
       </div>

       <div class="form-row">
        <div class="form-field">
         <label for="contact_subject">Subjek</label>
         <input type="text" id="contact_subject" name="contact_subject" maxlength="150" placeholder="Topik pesan Anda">
        </div>
       </div>

       <div class="form-row">
        <div class="form-field">
         <label for="contact_message">Pesan</label>
         <textarea id="contact_message" name="contact_message" required maxlength="2000" placeholder="Tuliskan pesan Anda di sini..."></textarea>
        </div>
       </div>

       <button type="submit" class="submit-btn">
        <span>Kirim Pesan</span>
        <svg fill="none" stroke="currentColor" viewbox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
       </button>
      </form>
     </div>
    </div>
   </main>
  </div>

<?php get_footer(); ?>
