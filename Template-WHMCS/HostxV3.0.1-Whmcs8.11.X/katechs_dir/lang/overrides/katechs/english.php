<?php
/**
 * Katechs theme strings, English (drafts translated from the Arabic designs; review before launch).
 * Loaded from lang/overrides/english.php. Same keys as katechs/arabic.php.
 */

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

$_LANG['katechs']['nav'] = [
    'about' => 'About',
    'hosting' => 'Domains & Hosting',
    'emails' => 'Business Email',
    'websites' => 'Websites',
    'allWebServices' => 'All website services',
    'customWebsite' => 'Custom website',
    'wordpress' => 'WordPress',
    'onlineStore' => 'Custom online store',
    'consulting' => 'Consulting & optimisation',
    'apps' => 'Mobile Apps',
    'seo' => 'SEO',
    'marketing' => 'Digital Marketing',
    'support' => 'Support',
    'menu' => 'Menu',
];

$_LANG['katechs']['footer'] = [
    'about' => 'We are a registered Egyptian company based in Cairo, offering complete digital solutions that help you reach your goals professionally. We specialise in designing innovative websites that meet all your needs.',
    'taxId' => 'Tax ID: 107-241-769',
    'services' => 'Services',
    'seo' => 'Search engine optimisation (SEO)',
    'apps' => 'Mobile apps',
    'links' => 'Useful links',
    'home' => 'Home',
    'aboutUs' => 'About us',
    'contact' => 'Contact us',
    'terms' => 'Terms & conditions',
    'jobs' => 'Careers',
    'clientArea' => 'Client area',
    'reach' => 'Get in touch',
    'whatsapp' => 'WhatsApp',
    'sales' => 'Sales',
    'address' => 'Address',
    'addressText' => 'Office RO1, Plus Mall Al Mostathmerin, Fifth Settlement, Cairo, Egypt',
    'copyright' => '© 2011-:year Konoz Al Jeel for Advanced Technology (KATECHS). All rights reserved.',
    'whatsappChat' => 'Chat with us on WhatsApp',
];

$_LANG['katechs']['plan'] = [
    'perYear' => '/ year',
    'perMonth' => '/ month',
    'oneTime' => 'one time',
    'free' => 'Free',
    'monthlyAbout' => 'about :currency :price a month',
    'cycle' => [
        'monthly' => 'monthly',
        'quarterly' => 'every 3 months',
        'semiannually' => 'every 6 months',
        'annually' => 'yearly',
        'biennially' => 'every 2 years',
        'triennially' => 'every 3 years',
        'onetime' => 'one time',
        'free' => 'free',
    ],
    'order' => 'Order now',
    'popular' => 'Most popular',
    'note' => 'Every plan includes a free SSL certificate',
];

$_LANG['katechs']['ui'] = [
    'stepOf' => ':n of :total',
];

$_LANG['katechs']['guide'] = [
    'title' => 'Design guide',
    'intro' => 'Every component of the Katechs design system as it appears in the theme, for review before the pages are built.',
    'colors' => 'Colours',
    'type' => 'Typography',
    'buttons' => 'Buttons',
    'cards' => 'Cards and plans',
    'forms' => 'Forms',
    'tabs' => 'Tabs',
    'faq' => 'FAQ',
    'steps' => 'Steps and numbers',
    'tags' => 'Tags and notices',
    'table' => 'Comparison table',
    'cta' => 'Call to action',
    'heroSample' => 'Your online success starts here',
    'h2Sample' => 'Hosting that works :mark',
    'h2Mark' => 'without worrying you',
    'h3Sample' => 'Register a new domain',
    'pSample' => 'We help you pick a short, memorable name, register it in your name and connect it to hosting and email.',
    'eyebrowSample' => 'Domains',
    'primary' => 'Choose your plan',
    'linkSample' => 'Learn more',
    'ghost' => 'Cancel',
    'disabled' => 'Unavailable',
    'name' => 'Name',
    'email' => 'Email',
    'service' => 'Service',
    'message' => 'Your message',
    'namePh' => 'Your name',
    'emailError' => 'Enter a valid email address',
    'send' => 'Send',
    'domainPh' => 'Type the domain name you want',
    'domainBtn' => 'Search domain',
    'tabYearly' => 'Yearly',
    'tabMonthly' => 'Monthly',
    'tabThree' => '3 years',
    'q1' => 'Does hosting include an SSL certificate?',
    'a1' => 'Yes. Every hosting plan includes a free SSL certificate, activated automatically.',
    'q2' => 'Will you move my site from another host?',
    'a2' => 'We move your site and email for free, with no downtime your visitors would notice.',
    'step1' => 'Assess your site',
    'step2' => 'Prepare the server',
    'step3' => 'Move without downtime',
    'step4' => 'Ongoing support',
    'stepText' => 'We work out the right resources for your site before you pick a plan.',
    'stat1' => 'years of experience',
    'stat2' => 'projects delivered',
    'stat3' => 'uptime guarantee',
    'stat4' => 'support',
    'available' => 'Available',
    'taken' => 'Taken',
    'offer' => 'Limited offer',
    'noticeInfo' => 'Note: plans renew automatically seven days before they expire.',
    'noticeOk' => 'Done: we received your message and will reply during working hours.',
    'noticeErr' => 'Error: the message could not be sent, please try again.',
    'feature' => 'Feature',
    'space' => 'Storage',
    'emailsCount' => 'Email accounts',
    'ctaTitle' => 'Ready to :mark?',
    'ctaMark' => 'start your website',
    'ctaText' => 'Talk to us now and we will help you choose the right plan for your business.',
    'ctaBtn' => 'Get started',
];

// Page text, one file per page. Until a page has its English file (pages/<name>.english.php),
// its Arabic text is shown so the page is never blank.
foreach (glob(__DIR__ . '/pages/*.arabic.php') as $kPageLang) {
    $kPageEn = str_replace('.arabic.php', '.english.php', $kPageLang);
    require is_file($kPageEn) ? $kPageEn : $kPageLang;
}
