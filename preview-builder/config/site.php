<?php
/**
 * Site configuration for the preview.
 *
 * On the live WHMCS these values live in the HostX admin (Addons > HostX):
 *   - $settings        -> HostX "Settings" / "Header" / "Footer" tabs
 *   - $pages[*].blocks -> HostX "Blocks Manager" (blocks assigned to each page)
 *   - $pages[*].group  -> HostX "Page Groups" (product group shown on each page)
 *   - $pages[*].banner -> HostX "Banners"
 * Whatever is approved here is what we set there.
 */

$company = [
    'name' => 'Katechs',
    'email' => 'info@knoztech.com',
];

/** HostX theme settings ($hostx_theme_settings). Empty = theme default. */
$settings = [
    'menu_layout' => 'mega_menu_latest',   // dropdown_menu | mega_menu | mega_menu_latest | menu_V4
    'dropdown_event' => 'hover',
    'enable_sticky_header' => 'on',
    'login_register_layout' => '1',
    'footer_layout' => '1',                // '1' = latest footer, '' = classic footer
    'disable_footer_inner_page' => '',
    'phone_display' => 'yes',
    'phone' => '',                         // empty = uses $LANG.headerphone
    'country_calling_code_phone' => '',
    'header_logo' => '/templates/hostx-child/images/katechs-logo.png',
    'header_logo_link' => '/index.php',
    'header_logo_height' => '',
    'header_logo_width' => '',
    'lg_pw_logo' => '/templates/hostx-child/images/logo-register-page.png',
    'header_button_txt' => '',
    'header_button_link' => '',
    'enable_primary_sidebar_left' => '',
    'enable_secondary_sidebar_right' => '',
    'side_menu_layout' => '',
    'bill_cycle_setting' => '1',
    'productlist_slide_setting' => '3',
    'slide_setting' => '',
    'disable_tld_dropdown_block' => '',
    'disable_domain_section_block_v2' => '',
    'disable_multi_crrency' => '',
    'enable_default_home_page' => '',
    'enable_colors_front_end' => '',
    'enable_browser_cookies_hostx' => '',
    'enable_offer_setting_hostx' => '',
    'enable_live_chat_hostx' => '',
    'dashboard_layout' => '1',
    'template_name_custom' => 'hostx-child',
    'favicon' => '/templates/hostx-child/images/favicon.ico',
];

/** Colour layout: '' = default red. Others: hostx-child-blue-mode, -dark-green-mode, -light-green-mode, -orange-mode, -purple-mode */
$colorLayout = '';
/** Image set: '' = layout one, or layouttwo ... layoutsix */
$layoutStyle = '';

/** The 4 boxes in the homepage pricing block (HostX "Home Page Products"). */
$homePageBoxes = [
    ['title' => 'Shared Hosting', 'tag' => 'Popular', 'group' => 'Shared Hosting', 'link' => '/web-hosting.php',
        'description' => "<ul class='list'><li><i class='fas fa-check'></i> Free domain</li><li><i class='fas fa-check'></i> Free SSL certificate</li><li><i class='fas fa-check'></i> Unlimited e-mails</li><li><i class='fas fa-check'></i> Multilingual cPanel</li></ul>"],
    ['title' => 'WordPress Hosting', 'tag' => 'Fast', 'group' => 'Wordpress Hosting', 'link' => '/wordpress-hosting.php',
        'description' => "<ul class='list'><li><i class='fas fa-check'></i> Unlimited SSD space</li><li><i class='fas fa-check'></i> Unlimited traffic</li><li><i class='fas fa-check'></i> Free SSL</li><li><i class='fas fa-check'></i> Free CDN</li></ul>"],
    ['title' => 'VPS Servers', 'tag' => 'Power', 'group' => 'VPS Server Plans', 'link' => '/vps-hosting.php',
        'description' => "<ul class='list'><li><i class='fas fa-check'></i> From 2 CPU cores</li><li><i class='fas fa-check'></i> From 4GB RAM</li><li><i class='fas fa-check'></i> NVMe disks</li><li><i class='fas fa-check'></i> Full root access</li></ul>"],
    ['title' => 'Website Design', 'tag' => 'New', 'group' => 'Website Design', 'link' => '/website-design.php',
        'description' => "<ul class='list'><li><i class='fas fa-check'></i> Arabic / English website</li><li><i class='fas fa-check'></i> SEO ready</li><li><i class='fas fa-check'></i> Free domain &amp; hosting</li><li><i class='fas fa-check'></i> Ready from 72 hours</li></ul>"],
];

/**
 * Marketing pages. key = URL. template = WHMCS template file.
 * banner = content of the HostX banner for that page (the "banner" block).
 */
$pages = [
    'index.php' => [
        'title' => 'Portal Home', 'template' => 'homepage',
        'blocks' => ['banner_v1', 'banner_bottombar', 'home_page_pricing_head', 'hostx_web_hosting', 'find_best_domain', 'our_products', 'why_choose_us', 'how_it_works', 'testimonials', 'frequently_asked', 'call_us'],
    ],
    'web-hosting.php' => [
        'title' => 'Web Hosting', 'group' => 'Shared Hosting',
        'blocks' => ['banner', 'cpanel_pricing_block_head', 'cpanel_pricing', 'include_all_features', 'more_feature', 'we_have_hosting_solution', 'frequently_asked_basic', 'call_us'],
        'banner' => ['h6' => 'Web Hosting', 'h2' => 'Fast, secure shared hosting', 'p' => 'Free domain, free SSL and unlimited e-mails on every plan.', 'btn' => 'View Plans', 'img' => 'web-hosting.webp'],
    ],
    'wordpress-hosting.php' => [
        'title' => 'Wordpress Hosting', 'group' => 'Wordpress Hosting',
        'blocks' => ['banner', 'cpanel_pricing_block_head', 'cpanel_pricing', 'build_sites', 'we_take_care_upgrade', 'premium_everything', 'frequently_asked_basic'],
        'banner' => ['h6' => 'WordPress Hosting', 'h2' => 'Hosting built for WordPress', 'p' => 'Unlimited SSD space and traffic, free SSL and CDN.', 'btn' => 'View Plans', 'img' => 'wordpress-hosting-banner.webp'],
    ],
    'vps-hosting.php' => [
        'title' => 'Vps-Hosting', 'group' => 'VPS Server Plans',
        'blocks' => ['banner', 'vps_block_head', 'pricing_vps_block', 'why_choose_vps_hosting', 'technical_specifications', 'available_operating_system', 'frequently_asked'],
        'banner' => ['h6' => 'VPS Servers', 'h2' => 'Powerful NVMe VPS servers', 'p' => 'Dedicated CPU cores and RAM with full root access.', 'btn' => 'View Plans', 'img' => 'vps_ssd_banner.webp'],
    ],
    'website-design.php' => [
        'title' => 'Website Design', 'group' => 'Website Design',
        'blocks' => ['banner', 'cpanel_pricing_block_head', 'cpanel_pricing', 'how_it_works', 'three_simple_steps', 'testimonials_new'],
        'banner' => ['h6' => 'Website Design', 'h2' => 'A professional website for your business', 'p' => 'Arabic / English, SEO ready, with free domain and hosting.', 'btn' => 'View Packages', 'img' => 'web-design-new.webp'],
    ],
    'ssl-certificate.php' => [
        'title' => 'SSL Certificate', 'group' => 'SSL Certificates',
        'blocks' => ['banner', 'sslpricing_section', 'ssl_effect_site', 'ssl_four_easy_steps', 'google_recent_changes_effact', 'frequently_asked_advanced'],
        'banner' => ['h6' => 'SSL Certificates', 'h2' => 'Secure your website with SSL', 'p' => 'Protect your visitors with up to 256-bit encryption.', 'btn' => 'View Certificates', 'img' => 'ssl-certificates_banner.webp'],
    ],
    'domain.php' => [
        'title' => 'Domain',
        'blocks' => ['find_ideal_domain_name', 'all_tlds_below', 'domain_services', 'three_simple_steps', 'perfect_domain_name', 'get_your_custom_email_address'],
    ],
    'cpanel-hosting.php' => [
        'title' => 'Cpanel Hosting', 'group' => '',
        'blocks' => ['banner', 'cpanel_pricing_block_head', 'cpanel_pricing', 'why_choose_us', 'unlimited_bandwidth', 'frequently_asked_basic'],
        'banner' => ['h6' => 'cPanel Hosting', 'h2' => 'cPanel hosting made simple', 'p' => 'Manage sites, e-mail and databases from one panel.', 'btn' => 'View Plans', 'img' => 'c_panel_banner.webp'],
    ],
    'plesk-hosting.php' => [
        'title' => 'Plesk Hosting', 'group' => '',
        'blocks' => ['banner', 'cpanel_pricing_block_head', 'cpanel_pricing', 'why_choose_us', 'unlimited_bandwidth', 'frequently_asked_basic'],
        'banner' => ['h6' => 'Plesk Hosting', 'h2' => 'Plesk hosting for every project', 'p' => 'Easy control panel with one-click apps.', 'btn' => 'View Plans', 'img' => 'plesk-banner.webp'],
    ],
    'windows-hosting.php' => [
        'title' => 'Windows Hosting', 'group' => '',
        'blocks' => ['banner', 'cpanel_pricing_block_head', 'cpanel_pricing', 'why_choose_us', 'unlimited_bandwidth', 'frequently_asked_basic'],
        'banner' => ['h6' => 'Windows Hosting', 'h2' => 'Reliable Windows hosting', 'p' => 'ASP.NET and MSSQL support on fast servers.', 'btn' => 'View Plans', 'img' => 'window-hosting.webp'],
    ],
    'dedicated-server.php' => [
        'title' => 'Dedicated Server', 'group' => '',
        'blocks' => ['banner', 'dedicated_server_head', 'dedicated_server', 'dedicated_why_choose_us', 'available_operating_system', 'frequently_asked'],
        'banner' => ['h6' => 'Dedicated Servers', 'h2' => 'Your own dedicated server', 'p' => 'Full hardware, full control, full performance.', 'btn' => 'View Servers', 'img' => 'dedicated.webp'],
    ],
    'enterprise-servers.php' => [
        'title' => 'Enterprise Servers', 'group' => '',
        'blocks' => ['banner', 'vps_block_head', 'pricing_vps_block', 'best_vps_server', 'technical_specifications', 'frequently_asked'],
        'banner' => ['h6' => 'Enterprise Servers', 'h2' => 'Servers for demanding workloads', 'p' => 'High-availability infrastructure for business.', 'btn' => 'View Servers', 'img' => 'enterprise_banner.webp'],
    ],
    'game-servers.php' => [
        'title' => 'Game Servers', 'group' => '',
        'blocks' => ['banner', 'vps_block_head', 'pricing_vps_block', 'best_vps_server', 'technical_specifications', 'frequently_asked'],
        'banner' => ['h6' => 'Game Servers', 'h2' => 'Low-latency game servers', 'p' => 'DDoS protected servers for your community.', 'btn' => 'View Servers', 'img' => 'game_server_banner.webp'],
    ],
    'developer-friendly.php' => [
        'title' => 'Developer Friendly', 'group' => '',
        'blocks' => ['banner', 'vps_block_head', 'pricing_vps_block', 'best_vps_server', 'why_choose_vps_hosting', 'frequently_asked'],
        'banner' => ['h6' => 'Developer Friendly', 'h2' => 'Built for developers', 'p' => 'SSH, Git and the tools you already use.', 'btn' => 'View Plans', 'img' => 'developer-friendly.webp'],
    ],
    'vps-publiccloud.php' => [
        'title' => 'Vps Public Cloud', 'group' => '',
        'blocks' => ['banner', 'vps_block_head', 'pricing_vps_block', 'best_vps_server', 'why_choose_vps_hosting', 'frequently_asked'],
        'banner' => ['h6' => 'VPS Public Cloud', 'h2' => 'Scalable public cloud VPS', 'p' => 'Pay for what you use and scale any time.', 'btn' => 'View Plans', 'img' => 'vps-public-cloud_banner.webp'],
    ],
    'vps-privatecloud.php' => [
        'title' => 'Vps Private Cloud', 'group' => '',
        'blocks' => ['banner', 'vps_block_head', 'pricing_vps_block', 'best_vps_server', 'why_choose_vps_hosting', 'frequently_asked'],
        'banner' => ['h6' => 'VPS Private Cloud', 'h2' => 'Private cloud, isolated resources', 'p' => 'Dedicated resources with cloud flexibility.', 'btn' => 'View Plans', 'img' => 'vps-private-cloud_banner.webp'],
    ],
    'about-us.php' => [
        'title' => 'About Us',
        'blocks' => ['about_us_banner', 'about_us_our_story', 'about_us_why_choose', 'our_team', 'website_rating', 'get_started_about_page'],
    ],
    'offers.php' => [
        'title' => 'Offers',
        'blocks' => ['offers', 'offer_block_2', 'ready_to_grab', 'free_trial'],
    ],
    'privacy-policy.php' => [
        'title' => 'Privacy Policy',
        'blocks' => ['privacy_policy_banner', 'privacy_policy_content'],
    ],
    'refund-policy.php' => [
        'title' => 'Refund Policy',
        'blocks' => ['refund_policy_banner', 'refund_policy_content'],
    ],
    'terms-and-conditions.php' => [
        'title' => 'Terms And Conditions',
        'blocks' => ['terms_condition_banner', 'terms_condition_content'],
    ],
    'comingsoon.php' => [
        'title' => 'Comingsoon', 'template' => 'comingsoon', 'blocks' => [],
    ],
];

// Currency, as set in WHMCS > Setup > Payments > Currencies. Format 2 = 1,234.56
define('CURRENCY_CODE', 'EGP');
define('CURRENCY_PREFIX', '');
define('CURRENCY_SUFFIX', ' ج.م');
