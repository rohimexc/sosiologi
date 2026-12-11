<!doctype html>
<html lang="id" class="min-h-full">

<head>
    <?php
    $sp_site   = function_exists('sosiologi_get_site_settings') ? sosiologi_get_site_settings() : array();
    $sp_header = function_exists('sosiologi_get_header_settings') ? sosiologi_get_header_settings() : array();
    $sp_menu   = function_exists('sosiologi_get_nav_menu_items') ? sosiologi_get_nav_menu_items() : array();
    $sp_meta_desc = ! empty($sp_site['meta_description']) ? $sp_site['meta_description'] : 'Website Resmi Program Studi Sosiologi Universitas Tadulako - Informasi akademik, riset, dan berita terkini';
    $sp_meta_kw   = ! empty($sp_site['meta_keywords']) ? $sp_site['meta_keywords'] : 'Sosiologi, Universitas Tadulako, Untad, Palu, Program Studi';
    $sp_theme_clr = ! empty($sp_site['theme_color']) ? $sp_site['theme_color'] : '#8B1D2C';
    $sp_logo_url  = ! empty($sp_site['logo_url']) ? $sp_site['logo_url'] : (get_template_directory_uri() . '/assets/images/logo.jpeg');
    $sp_logo_tit  = ! empty($sp_header['logo_title']) ? $sp_header['logo_title'] : 'Program Studi Sosiologi';
    $sp_logo_alt  = ! empty($sp_header['logo_alt']) ? $sp_header['logo_alt'] : 'Logo Program Studi Sosiologi Universitas Tadulako';
    $sp_show_home = isset($sp_header['show_home_icon']) ? (int) $sp_header['show_home_icon'] : 1;
    $sp_show_bc   = isset($sp_header['show_breadcrumb']) ? (int) $sp_header['show_breadcrumb'] : 1;
    $sp_sticky    = isset($sp_header['sticky_navbar']) ? (int) $sp_header['sticky_navbar'] : 1;
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo esc_attr($sp_meta_desc); ?>">
    <meta name="keywords" content="<?php echo esc_attr($sp_meta_kw); ?>">
    <meta name="theme-color" content="<?php echo esc_attr($sp_theme_clr); ?>">
    <title><?php wp_title(' - ', true, 'right'); echo esc_html(! empty($sp_site['site_name']) ? $sp_site['site_name'] : get_bloginfo('name')); ?></title>
    <?php wp_head(); ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body <?php body_class('min-h-full text-base flex flex-col'); ?>>
    <div class="main-wrapper flex-grow flex flex-col">
        <nav class="navbar-professional<?php echo $sp_sticky ? '' : ' !relative'; ?>" id="mainNavbar">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 lg:h-20">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-3 hover:opacity-85 transition-opacity" title="<?php echo esc_attr($sp_logo_tit); ?>">
                        <div class="logo-badge">
                            <img src="<?php echo esc_url($sp_logo_url); ?>" alt="<?php echo esc_attr($sp_logo_alt); ?>" class="logo-badge__img" height="48" loading="eager" fetchpriority="high" referrerpolicy="no-referrer">
                        </div>
                    </a>

                    <!-- Desktop Menu Dinamis -->
                    <div class="hidden lg:flex items-center gap-1">
                        <?php if ($sp_show_home) : ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-item nav-item-home" title="Beranda" aria-label="Beranda">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                            </a>
                        <?php endif; ?>

                        <?php foreach ($sp_menu as $m_item) : ?>
                            <?php
                            if (isset($m_item['visible']) && ! $m_item['visible']) {
                                continue;
                            }
                            $m_type     = isset($m_item['type']) ? $m_item['type'] : 'link';
                            $m_children = isset($m_item['children']) && is_array($m_item['children']) ? $m_item['children'] : array();
                            $m_url      = function_exists('sosiologi_resolve_nav_url') ? sosiologi_resolve_nav_url($m_item['url'] ?? '#') : home_url('/');
                            $m_target   = ! empty($m_item['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
                            ?>
                            <?php if ('link' === $m_type || empty($m_children)) : ?>
                                <a href="<?php echo esc_url($m_url); ?>"<?php echo $m_target; ?> class="nav-item"><?php echo esc_html($m_item['label'] ?? ''); ?></a>
                            <?php elseif ('grouped' === $m_type) : ?>
                                <?php
                                $grouped = array();
                                foreach ($m_children as $ch) {
                                    $gname = ! empty($ch['group']) ? $ch['group'] : 'Lainnya';
                                    $grouped[$gname][] = $ch;
                                }
                                ?>
                                <div class="nav-dropdown-container group">
                                    <button type="button" class="nav-item">
                                        <span><?php echo esc_html($m_item['label'] ?? ''); ?></span>
                                        <svg class="w-4 h-4 dropdown-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div class="dropdown-menu-professional dropdown-menu-wide">
                                        <?php foreach ($grouped as $gtitle => $gitems) : ?>
                                            <div class="dropdown-submenu-section">
                                                <div class="submenu-header"><span><?php echo esc_html($gtitle); ?></span></div>
                                                <?php foreach ($gitems as $ch) :
                                                    $c_url = function_exists('sosiologi_resolve_nav_url') ? sosiologi_resolve_nav_url($ch['url'] ?? '#') : '#';
                                                    $c_tgt = ! empty($ch['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
                                                ?>
                                                    <a href="<?php echo esc_url($c_url); ?>"<?php echo $c_tgt; ?> class="dropdown-item-professional"><span class="accordion-dot"></span><span><?php echo esc_html($ch['label'] ?? ''); ?></span></a>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="nav-dropdown-container group">
                                    <button type="button" class="nav-item">
                                        <span><?php echo esc_html($m_item['label'] ?? ''); ?></span>
                                        <svg class="w-4 h-4 dropdown-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </button>
                                    <div class="dropdown-menu-professional<?php echo ('akademik' === ($m_item['id'] ?? '')) ? ' dropdown-menu-akademik' : ''; ?>">
                                        <?php foreach ($m_children as $ch) :
                                            $c_url = function_exists('sosiologi_resolve_nav_url') ? sosiologi_resolve_nav_url($ch['url'] ?? '#') : '#';
                                            $c_tgt = ! empty($ch['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
                                        ?>
                                            <a href="<?php echo esc_url($c_url); ?>"<?php echo $c_tgt; ?> class="dropdown-item-professional"><span><?php echo esc_html($ch['label'] ?? ''); ?></span></a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <!-- Hamburger Button Mobile -->
                    <button type="button" id="mobileMenuBtn" aria-label="Buka menu navigasi" aria-expanded="false" class="flex lg:hidden flex-col justify-center items-center gap-[5px] p-2 bg-transparent border-none cursor-pointer z-50">
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                        <span class="hamburger-line"></span>
                    </button>
                </div>

                <!-- Mobile Menu Panel Dinamis -->
                <div id="mobileMenuContent" class="mobile-nav-menu lg:hidden">
                    <div class="py-2">
                        <a href="<?php echo esc_url(home_url('/')); ?>" class="mobile-nav-item">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Beranda</span>
                        </a>

                        <?php foreach ($sp_menu as $m_idx => $m_item) : ?>
                            <?php
                            if (isset($m_item['visible']) && ! $m_item['visible']) {
                                continue;
                            }
                            $m_type     = isset($m_item['type']) ? $m_item['type'] : 'link';
                            $m_children = isset($m_item['children']) && is_array($m_item['children']) ? $m_item['children'] : array();
                            $m_slug     = ! empty($m_item['id']) ? $m_item['id'] : ('menu-' . $m_idx);
                            $m_url      = function_exists('sosiologi_resolve_nav_url') ? sosiologi_resolve_nav_url($m_item['url'] ?? '#') : home_url('/');
                            $m_target   = ! empty($m_item['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
                            ?>
                            <?php if ('link' === $m_type || empty($m_children)) : ?>
                                <a href="<?php echo esc_url($m_url); ?>"<?php echo $m_target; ?> class="mobile-nav-item">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" /></svg>
                                    <span><?php echo esc_html($m_item['label'] ?? ''); ?></span>
                                </a>
                            <?php else : ?>
                                <button type="button" class="mobile-accordion-btn" data-accordion="<?php echo esc_attr($m_slug); ?>">
                                    <span class="flex items-center gap-3">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                                        <span><?php echo esc_html($m_item['label'] ?? ''); ?></span>
                                    </span>
                                    <svg class="accordion-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </button>
                                <div class="accordion-content" id="accordion-<?php echo esc_attr($m_slug); ?>">
                                    <?php if ('grouped' === $m_type) :
                                        $grouped = array();
                                        foreach ($m_children as $ch) {
                                            $gname = ! empty($ch['group']) ? $ch['group'] : 'Lainnya';
                                            $grouped[$gname][] = $ch;
                                        }
                                        foreach ($grouped as $gtitle => $gitems) : ?>
                                            <div class="px-4 py-2"><p class="accordion-group-label"><?php echo esc_html($gtitle); ?></p></div>
                                            <?php foreach ($gitems as $ch) :
                                                $c_url = function_exists('sosiologi_resolve_nav_url') ? sosiologi_resolve_nav_url($ch['url'] ?? '#') : '#';
                                                $c_tgt = ! empty($ch['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
                                            ?>
                                                <a href="<?php echo esc_url($c_url); ?>"<?php echo $c_tgt; ?> class="accordion-submenu-item"><span class="accordion-dot"></span><span><?php echo esc_html($ch['label'] ?? ''); ?></span></a>
                                            <?php endforeach; ?>
                                        <?php endforeach;
                                    else :
                                        foreach ($m_children as $ch) :
                                            $c_url = function_exists('sosiologi_resolve_nav_url') ? sosiologi_resolve_nav_url($ch['url'] ?? '#') : '#';
                                            $c_tgt = ! empty($ch['new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
                                        ?>
                                            <a href="<?php echo esc_url($c_url); ?>"<?php echo $c_tgt; ?> class="accordion-submenu-item"><span class="accordion-dot"></span><span><?php echo esc_html($ch['label'] ?? ''); ?></span></a>
                                        <?php endforeach;
                                    endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </nav>
        <?php if (!is_front_page()) :
            $hero_page_title = is_404() ? 'Halaman Tidak Ditemukan' : (is_archive() ? wp_strip_all_tags(get_the_archive_title()) : get_the_title());
        ?>
            <section class="ui-hero">
                <div class="ui-hero-pattern"></div>
                <div class="ui-hero-ornament ui-hero-ornament--top-right"></div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <?php if ($sp_show_bc) : ?>
                        <nav class="ui-breadcrumb" aria-label="Breadcrumb" data-aos="fade-down" data-aos-duration="500">
                            <a href="<?php echo esc_url(home_url('/')); ?>">Beranda</a>
                            <svg class="w-4 h-4 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>

                            <?php
                            global $post;
                            $post_ancestors = ($post && is_singular()) ? get_post_ancestors($post) : array();
                            if ($post_ancestors) :
                                $parent_id = end($post_ancestors);
                            ?>
                                <a href="<?php echo esc_url(get_permalink($parent_id)); ?>"><?php echo esc_html(get_the_title($parent_id)); ?></a>
                                <svg class="w-4 h-4 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            <?php endif; ?>

                            <span class="ui-breadcrumb-current"><?php echo esc_html($hero_page_title); ?></span>
                        </nav>
                    <?php endif; ?>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight" data-aos="fade-up" data-aos-duration="650" data-aos-delay="100">
                        <?php echo esc_html($hero_page_title); ?>
                    </h1>
                </div>
            </section>
        <?php endif; ?>