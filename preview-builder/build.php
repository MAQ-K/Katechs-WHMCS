<?php
/**
 * Builds the static preview of the HostX WHMCS theme.
 *
 * It renders the REAL theme files (.tpl) with Smarty, using sample WHMCS data,
 * and writes plain HTML pages to ../preview. Edit the theme, run build.bat, refresh.
 *
 * Usage: C:\xampp\php\php.exe -d extension=zip build.php
 */

error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
ini_set('display_errors', '0');
mb_internal_encoding('UTF-8');

define('WHMCS', true);
define('BUILDER', __DIR__);
define('ROOT', dirname(__DIR__));
define('THEME_PKG', ROOT . '/Template-WHMCS/HostxV3.0.1-Whmcs8.11.X/katechs_dir');
define('TEMPLATES', THEME_PKG . '/templates');
define('VENDOR', BUILDER . '/vendor');
define('SPREADSHEET', ROOT . '/منتجات وخدمات1 WHMCS.xlsx');
// Theme to preview: "katechs" (the redesign, default) or "hostx-child" (the original, for comparison):
//   set PREVIEW_THEME=hostx-child && php build.php
define('THEME', getenv('PREVIEW_THEME') ?: 'katechs');
define('PARENT_THEME', 'twenty-one');
define('CART', THEME === 'hostx-child' ? 'hostx_cart' : 'katechs_cart');
define('PARENT_CART', 'standard_cart');
// Language: the Katechs build makes Arabic (default, at /) and then English (at /en/).
define('BUILD_LANG', getenv('PREVIEW_LANG') ?: (THEME === 'hostx-child' ? 'english' : 'arabic'));
define('IS_FIRST_RUN', BUILD_LANG !== 'english' || THEME === 'hostx-child');
// The HostX preview goes to its own folder so both previews can be open (Katechs :8080, HostX :8081).
define('OUT_ROOT', ROOT . (THEME === 'hostx-child' ? '/preview-hostx' : '/preview'));
define('OUT', OUT_ROOT . (IS_FIRST_RUN ? '' : '/en'));

require VENDOR . '/smarty/libs/Smarty.class.php';
require BUILDER . '/lib/stubs.php';
require BUILDER . '/lib/data.php';
require BUILDER . '/config/site.php';

$started = microtime(true);
$log = ['errors' => [], 'missingLang' => [], 'untranslated' => [], 'pages' => []];

// Collect PHP warnings from templates into the build log instead of the console.
set_error_handler(function ($no, $msg, $file, $line) use (&$log) {
    if ($no & (E_DEPRECATED | E_USER_DEPRECATED) || str_contains($msg, "File exists") || str_contains($msg, "could not be converted")) {
        return true;
    }
    if (str_contains($msg, 'Undefined') || str_contains($msg, 'on null') || str_contains($msg, 'on bool')
        || str_contains($msg, 'on string') || str_contains($msg, 'on array') || str_contains($msg, 'on int')) {
        return true;
    }
    $log['errors'][] = "$msg (" . basename($file) . ":$line)";
    return true;
});

// ---------------------------------------------------------------- language
/** Load one language: WHMCS core strings (preview copy) + the theme's overrides. */
function loadLangFiles(string $language): array
{
    $_LANG = [];
    require BUILDER . "/lib/lang_{$language}_base.php";
    $base = $_LANG;
    $_LANG = [];
    require THEME_PKG . "/lang/overrides/$language.php";
    return array_replace_recursive($base, $_LANG);
}

/** English is always loaded as the fallback, like WHMCS does for a missing translation. */
function loadLang(): array
{
    global $LANG_OWN;
    $en = loadLangFiles('english');
    $LANG_OWN = BUILD_LANG === 'english' ? $en : loadLangFiles(BUILD_LANG);
    return BUILD_LANG === 'english' ? $en : array_replace_recursive($en, $LANG_OWN);
}

$LANG_OWN = [];
$LANG = loadLang();

/** True when $key has its own translation in the language being built. */
function langOwnHas(string $key): bool
{
    global $LANG_OWN;
    $v = $LANG_OWN;
    foreach (explode('.', $key) as $part) {
        if (!is_array($v) || !array_key_exists($part, $v)) {
            return array_key_exists($key, $LANG_OWN);
        }
        $v = $v[$part];
    }
    return true;
}

function langLookup(string $key)
{
    global $LANG, $log;
    if (BUILD_LANG !== 'english' && !langOwnHas($key)) {
        $log['untranslated'][$key] = ($log['untranslated'][$key] ?? 0) + 1;
    }
    $v = $LANG;
    foreach (explode('.', $key) as $part) {
        if (is_array($v) && array_key_exists($part, $v)) {
            $v = $v[$part];
        } else {
            $v = null;
            break;
        }
    }
    if ($v === null && array_key_exists($key, $LANG)) {
        $v = $LANG[$key];
    }
    if ($v === null) {
        $log['missingLang'][$key] = ($log['missingLang'][$key] ?? 0) + 1;
        return humanize($key);
    }
    return $v;
}

/** Readable fallback for a missing string, so the page still looks right. */
function humanize(string $key): string
{
    $last = basename(str_replace('.', '/', $key));
    $words = trim(preg_replace('/(?<!^)[A-Z]/', ' $0', $last));
    return ucfirst(strtolower(str_replace('_', ' ', $words)));
}

/** $LANG for templates: nested groups stay wrapped, so missing keys are logged and filled in. */
class PreviewLang extends ArrayObject
{
    public string $prefix;

    public function __construct(array $data, string $prefix = '')
    {
        parent::__construct($data);
        $this->prefix = $prefix;
    }

    public function offsetGet($key): mixed
    {
        $full = $this->prefix . $key;
        if (parent::offsetExists($key)) {
            $v = parent::offsetGet($key);
            return is_array($v) ? new PreviewLang($v, $full . '.') : $v;
        }
        langLookup($full); // logs it
        return new PreviewLangMissing($full);
    }

    public function offsetExists($key): bool
    {
        return true;
    }
}

/** A missing string: prints a readable fallback and can be indexed further. */
class PreviewLangMissing implements ArrayAccess, Stringable
{
    public function __construct(public string $key) {}
    public function __toString(): string { return humanize($this->key); }
    public function offsetExists($o): bool { return true; }
    public function offsetGet($o): mixed { langLookup($this->key . '.' . $o); return new PreviewLangMissing($this->key . '.' . $o); }
    public function offsetSet($o, $v): void {}
    public function offsetUnset($o): void {}
}

// ---------------------------------------------------------------- data
$sheets = readXlsx(SPREADSHEET);
$products = loadProducts($sheets);
$addons = loadAddons($sheets);
$tlds = loadTlds($sheets);
$groups = [];
foreach ($products as $p) {
    $groups[$p['group']][] = $p;
}

// ---------------------------------------------------------------- smarty
/** Child theme first, then its parent, the way WHMCS resolves template files. */
function resolveTemplate(string $name): ?string
{
    $name = ltrim(str_replace('\\', '/', $name), '/');
    $candidates = [TEMPLATES . '/' . $name];
    if (str_starts_with($name, THEME . '/')) {
        $candidates[] = VENDOR . '/' . PARENT_THEME . '/' . substr($name, strlen(THEME) + 1);
    }
    if (str_starts_with($name, 'orderforms/' . CART . '/')) {
        $candidates[] = VENDOR . '/' . PARENT_CART . '/' . substr($name, strlen('orderforms/' . CART) + 1);
    }
    if (str_starts_with($name, 'orderforms/' . PARENT_CART . '/')) {
        $candidates[] = VENDOR . '/' . PARENT_CART . '/' . substr($name, strlen('orderforms/' . PARENT_CART) + 1);
    }
    if (str_starts_with($name, PARENT_THEME . '/')) {
        $candidates[] = VENDOR . '/' . $name;
    }
    foreach ($candidates as $c) {
        if (is_file($c)) {
            return $c;
        }
    }
    return null;
}

/** Find a theme asset (css/js/img) in the child theme, then the parent. Returns its URL. */
function findAsset(string $file, bool $inCart = false): ?string
{
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $dirs = match ($ext) {
        'css' => ['css'],
        'js' => ['js'],
        default => ['img', 'images'],
    };
    $themes = [THEME => TEMPLATES . '/' . THEME, PARENT_THEME => VENDOR . '/' . PARENT_THEME];
    if ($inCart) {
        // Order form templates load assets from the order form folder first.
        $themes = ['orderforms/' . CART => TEMPLATES . '/orderforms/' . CART, 'orderforms/' . PARENT_CART => VENDOR . '/' . PARENT_CART] + $themes;
    }
    foreach ($themes as $theme => $path) {
        foreach ($dirs as $d) {
            if (is_file("$path/$d/$file")) {
                return "/templates/$theme/$d/$file";
            }
        }
    }
    return null;
}

/** WHMCS route names used by twenty-one / standard_cart, mapped to classic URLs. */
function routeUrl(string $route, ...$args): string
{
    $map = [
        'clientarea-home' => '/clientarea.php',
        'login-index' => '/login.php',
        'login-validate' => '/login.php',
        'password-reset-begin' => '/password-reset.php',
        'password-reset-validate-email' => '/password-reset.php',
        'store-product-group' => '/cart.php?gid=' . ($args[0] ?? ''),
        'store-ssl-certificates-index' => '/store/ssl-certificates',
        'store' => '/cart.php',
        'cart-order' => '/cart.php',
        'cart-index' => '/cart.php',
        'cart-domain-renewals' => '/cart.php?a=view',
        'cart-service-renewals' => '/cart.php?a=view',
        'domain-pricing' => '/domain.php',
        'knowledgebase-index' => '/knowledgebase.php',
        'announcement-index' => '/announcements.php',
        'download-index' => '/downloads.php',
        'contact' => '/contact.php',
        'clientarea-sitejet-index' => '/clientarea.php',
        'account-index' => '/clientarea.php?action=details',
        'user-profile' => '/clientarea.php?action=details',
        'user-password' => '/clientarea.php?action=changepw',
        'user-security' => '/clientarea.php?action=security',
        'user-accounts' => '/clientarea.php',
        'account-users' => '/clientarea.php',
        'account-contacts' => '/clientarea.php?action=contacts',
        'account-paymentmethods' => '/clientarea.php?action=paymentmethods',
        'subscription-manage' => '/clientarea.php',
    ];
    return $map[$route] ?? '#';
}

function makeSmarty(): Smarty
{
    $s = new Smarty();
    $s->setTemplateDir(TEMPLATES);
    $s->setCompileDir(BUILDER . '/tmp/compiled');
    $s->setCacheDir(BUILDER . '/tmp/cache');
    $s->muteUndefinedOrNullWarnings();
    $s->error_reporting = E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED & ~E_USER_DEPRECATED;
    $s->default_template_handler_func = function ($type, $name, &$content, &$modified, $smarty) {
        return resolveTemplate($name) ?? false;
    };

    $s->registerPlugin('function', 'lang', function ($params) {
        $text = langLookup($params['key'] ?? '');
        if (!is_string($text)) {
            return '';
        }
        foreach ($params as $k => $v) {
            if ($k !== 'key' && $k !== 'defaultValue' && is_scalar($v)) {
                $text = str_replace(':' . $k, (string)$v, $text);
            }
        }
        return $text;
    });
    $inCart = fn($tpl) => (bool)preg_match('#orderforms|standard_cart#', str_replace('\\', '/', $tpl->source->filepath ?? ''));
    $s->registerPlugin('function', 'assetPath', function ($params, $tpl) use ($inCart) {
        return findAsset($params['file'] ?? '', $inCart($tpl)) ?? '';
    });
    $s->registerPlugin('block', 'assetExists', function ($params, $content, $tpl, &$repeat) use ($inCart) {
        $url = findAsset($params['file'] ?? '', $inCart($tpl));
        if ($repeat) {
            $tpl->assign('__assetPath__', $url ?? '');
            return '';
        }
        return $url ? $content : '';
    });
    $s->registerPlugin('modifier', 'routePath', 'routeUrl');
    $s->registerPlugin('modifier', 'fqdnRoutePath', fn($r, ...$a) => routeUrl($r, ...$a));
    $s->registerPlugin('modifier', 'routePathWithQuery', fn($r, ...$a) => routeUrl($r));
    $s->registerPlugin('function', 'outputHomePanels', fn() => '');
    $s->registerPlugin('function', 'dataLayer', fn() => '');
    $s->registerPlugin('modifier', 'get_flash_message', fn() => '');
    foreach (['count', 'addslashes', 'in_array', 'is_array', 'strtolower', 'strtoupper', 'ucfirst', 'ucwords',
                 'implode', 'explode', 'array_keys', 'str_replace', 'strlen', 'trim', 'json_encode', 'urlencode',
                 'htmlspecialchars', 'html_entity_decode', 'intval', 'is_null', 'sprintf', 'substr', 'array_key_exists',
                 'is_numeric', 'number_format', 'round', 'nl2br', 'strip_tags', 'rawurlencode', 'array_merge', 'end',
                 'reset', 'key', 'current', 'max', 'min', 'array_slice', 'base64_encode', 'md5', 'time', 'date',
                 'is_object', 'is_string', 'mb_strtoupper', 'array_filter', 'array_values', 'ceil', 'floor'] as $fn) {
        try {
            $s->registerPlugin('modifier', $fn, $fn);
        } catch (Throwable $e) {
        }
    }
    return $s;
}

// ---------------------------------------------------------------- common variables
function emptyMenu(): PreviewMenuItem
{
    return new PreviewMenuItem('root');
}

function primaryNavbar(): PreviewMenuItem
{
    return new PreviewMenuItem('Primary Navbar', ['children' => [
        'Home' => ['label' => 'Home', 'uri' => '/index.php', 'order' => 10],
        'Store' => ['label' => 'Store', 'uri' => '#', 'order' => 20, 'children' => [
            'Browse Products Services' => ['label' => 'Browse All', 'uri' => '/cart.php'],
            'Register a New Domain' => ['label' => 'Register a New Domain', 'uri' => '/cart.php?a=add&domain=register'],
            'Transfer a Domain to Us' => ['label' => 'Transfer Domains to Us', 'uri' => '/cart.php?a=add&domain=transfer'],
        ]],
        'Announcements' => ['label' => 'Announcements', 'uri' => '/announcements.php', 'order' => 30],
        'Knowledgebase' => ['label' => 'Knowledgebase', 'uri' => '/knowledgebase.php', 'order' => 40],
        'Network Status' => ['label' => 'Network Status', 'uri' => '/serverstatus.php', 'order' => 50],
        'Contact Us' => ['label' => 'Contact Us', 'uri' => '/contact.php', 'order' => 60],
    ]]);
}

function secondaryNavbar(): PreviewMenuItem
{
    return new PreviewMenuItem('Secondary Navbar', ['children' => [
        'Account' => ['label' => 'Account', 'uri' => '#', 'children' => [
            'Login' => ['label' => 'Login', 'uri' => '/clientarea.php'],
            'Register' => ['label' => 'Register', 'uri' => '/register.php'],
            'Divider' => ['label' => '-----'],
            'Forgot Password?' => ['label' => 'Forgot Password?', 'uri' => '/password-reset.php'],
        ]],
    ]]);
}

function commonVars(string $pageKey, string $templatefile, string $title): array
{
    global $LANG, $company, $settings, $colorLayout, $layoutStyle, $tlds, $products, $homePageBoxes;
    $path = parse_url('/' . $pageKey, PHP_URL_PATH);
    $currentPageClass = basename($path, '.php');
    $currency = ['id' => 1, 'code' => CURRENCY_CODE, 'prefix' => CURRENCY_PREFIX, 'suffix' => CURRENCY_SUFFIX, 'format' => 2, 'rate' => 1];
    return [
        'WEB_ROOT' => '', 'carbon' => new PreviewCarbon(),
        'BASE_PATH_JS' => '/assets/js',
        'BASE_PATH_CSS' => '/assets/css',
        'BASE_PATH_IMG' => '/assets/img',
        'BASE_PATH_FONTS' => '/assets/fonts',
        'systemurl' => '/',
        'systemsslurl' => '/',
        'template' => THEME,
        'templatefile' => $templatefile,
        'carttpl' => CART,
        'charset' => 'utf-8',
        'language' => BUILD_LANG,
        'LANG' => new PreviewLang($LANG),
        'locales' => [
            ['language' => 'arabic', 'localisedName' => 'العربية', 'languageCode' => 'ar', 'countryCode' => 'EG'],
            ['language' => 'english', 'localisedName' => 'English', 'languageCode' => 'en', 'countryCode' => 'GB'],
        ],
        'activeLocale' => BUILD_LANG === 'arabic' ? ['language' => 'arabic', 'localisedName' => 'العربية', 'languageCode' => 'ar', 'countryCode' => 'EG'] : ['language' => 'english', 'localisedName' => 'English', 'languageCode' => 'en', 'countryCode' => 'GB'],
        'languagechangeenabled' => true,
        'hxselectedlanguage' => ['language' => 'english', 'localisedName' => 'English', 'flagcode' => 'gb'],
        'hxlanguagesflags' => [
            ['language' => 'english', 'localisedName' => 'English', 'flagcode' => 'gb'],
            ['language' => 'arabic', 'localisedName' => 'العربية', 'flagcode' => 'sa'],
        ],
        'companyname' => $company['name'],
        'companyNameWhmcs' => $company['name'],
        'companyEmailAddress' => $company['email'],
        'pagetitle' => $title,
        'displayTitle' => $title,
        'loggedin' => false,
        'client' => null,
        'clientsdetails' => [],
        'cartitemcount' => 0,
        'clientAlerts' => [],
        'currencies' => [$currency],
        'activeCurrency' => $currency,
        'currency' => $currency,
        'hxselectedcurrency' => $currency,
        'token' => 'preview',
        'versionHash' => 'preview',
        'date_year' => date('Y'),
        'todaysdate' => date('l, jS F Y'),
        'currentpagelinkback' => '/' . $path . '?',
        'hostxcurrentpagelink' => '/' . $path,
        'breadcrumb' => [
            ['link' => '/index.php', 'label' => langLookup('globalsystemname')],
            ['link' => '/' . $pageKey, 'label' => $title],
        ],
        'primaryNavbar' => primaryNavbar(),
        'secondaryNavbar' => secondaryNavbar(),
        'primarySidebar' => emptyMenu(),
        'secondarySidebar' => emptyMenu(),
        'captcha' => new PreviewCaptcha(),
        'headoutput' => '',
        'headeroutput' => '',
        'footeroutput' => '',
        'adminLoggedIn' => false,
        'adminMasqueradingAsClient' => false,
        'phoneNumberInputStyle' => 0,
        // HostX hook variables
        'hostx_theme_settings' => $settings,
        'hostx_color_layout' => $colorLayout,
        'layoutStyle' => $layoutStyle,
        'topMenusData' => topMenus(THEME_PKG . '/modules/addons/hostx/json/top_menu.json'),
        'tld_data' => tldData($tlds),
        'hostx_blocks' => [],
        'block_layouts' => [],
        'currentPageClass' => $currentPageClass,
        'defaultHomePageProductData' => homePageProducts($products, $homePageBoxes),
        'whmcsDefaultPagesHostx' => 'false',
        'sideBarHostxBodyClass' => '',
        'marketConnectStorePages' => '',
        'seo_data_only' => null,
        'overridesJsChild' => false,
    ];
}

function bannerHtml(?array $b): string
{
    if (!$b) {
        return '';
    }
    $img = $b['img'] ? '<img src="/templates/' . THEME . '/banners/' . $b['img'] . '" alt="' . htmlspecialchars($b['h6']) . '" class="img-fluid">' : '';
    return '<div class="container"><div class="row align-items-center">'
        . '<div class="col-md-6 left"><h6>' . $b['h6'] . '</h6><h2>' . $b['h2'] . '</h2><p>' . $b['p'] . '</p>'
        . '<a href="#pricing" class="button-style hx-primary-btn">' . $b['btn'] . '</a></div>'
        . '<div class="col-md-6 right">' . $img . '</div></div></div>';
}

// ---------------------------------------------------------------- rendering
$routes = [];

function renderPage(string $pageKey, string $templatefile, array $vars, string $outFile): void
{
    global $log, $routes;
    $smarty = makeSmarty();
    $data = $smarty->createData();
    foreach ($vars as $k => $v) {
        $data->assign($k, $v);
    }
    $html = '';
    try {
        foreach (['header', $templatefile, 'footer'] as $part) {
            $file = $part === $templatefile && str_contains($templatefile, '/') ? $templatefile : THEME . "/$part.tpl";
            $html .= $smarty->fetch($file, $data);
        }
        $status = 'ok';
    } catch (Throwable $e) {
        $status = 'FAILED';
        $log["errors"][] = "$pageKey: " . get_class($e) . ": " . $e->getMessage() . " @ " . basename($e->getFile()) . ":" . $e->getLine();
        $html = '<!doctype html><meta charset="utf-8"><title>Build error</title><body style="font-family:sans-serif;padding:40px">'
            . '<h1>This page could not be built</h1><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    }
    @mkdir(dirname(OUT . '/' . $outFile), 0777, true);
    file_put_contents(OUT . '/' . $outFile, $html);
    $routes[$pageKey] = $outFile;
    $log['pages'][] = sprintf('%-6s %-28s -> %s', $status, $pageKey, $outFile);
}

/** Render one template on its own (AJAX responses). */
function renderFragment(string $tpl, array $vars, string $outFile): void
{
    global $log, $LANG;
    $smarty = makeSmarty();
    $data = $smarty->createData();
    foreach ($vars + ['LANG' => new PreviewLang($LANG), 'WEB_ROOT' => '', 'template' => THEME, 'carttpl' => CART] as $k => $v) {
        $data->assign($k, $v);
    }
    try {
        $html = $smarty->fetch($tpl, $data);
    } catch (Throwable $e) {
        $log['errors'][] = "$outFile: " . $e->getMessage();
        $html = '';
    }
    @mkdir(dirname(OUT . '/' . $outFile), 0777, true);
    file_put_contents(OUT . '/' . $outFile, $html);
}

// ---------------------------------------------------------------- Katechs marketing pages
$sitePages = [];

/** Variables for a full-width Katechs page (home and marketing pages). */
function katechsVars(string $pageKey, string $templatefile, string $title, array $extra = []): array
{
    $vars = commonVars($pageKey, $templatefile, $title);
    $vars['kFullWidth'] = true;
    return array_merge($vars, $extra);
}

function renderSite(string $pageKey, string $tpl, string $title, array $extra, string $outFile): void
{
    global $sitePages;
    renderPage($pageKey, THEME . "/$tpl.tpl", katechsVars($pageKey, $tpl, $title, $extra), $outFile);
    $sitePages[$pageKey] = $title;
}

if (THEME === 'katechs') {
    $guideVars = ['kSamplePlans' => samplePlans($products, 'Shared Hosting')];
    renderSite('styleguide.php', 'k-styleguide', langLookup('katechs.guide.title'), $guideVars, 'styleguide.html');
    renderSite('index.php', 'homepage', langLookup('globalsystemname'), [
        'kFullWidth' => false, // homepage is full width by template name
        'kPageCss' => 'pages/home.css',
        'kPlanTabs' => [
            'design' => samplePlans($products, 'Website Design', 3),
            'wordpress' => samplePlans($products, 'Wordpress Hosting', 4),
        ],
    ], 'index.html');
    renderSite('hosting.php', 'k-hosting', langLookup('katechs.nav.hosting'), [
        'kPageCss' => 'pages/hosting.css',
        'kActive' => 'hosting',
        'kPlans' => samplePlans($products, 'Shared Hosting', 3),
    ], 'hosting.html');
}

// Marketing pages (HostX pages built from blocks), only when previewing the original theme
foreach (THEME === 'hostx-child' ? $pages : [] as $pageKey => $page) {
    $templatefile = $page['template'] ?? 'hostx';
    $vars = commonVars($pageKey, $templatefile, $page['title']);
    $vars['sidebarHostxRemove'] = 'true';
    $vars['seodata'] = (object)[
        'page_blocks' => $page['blocks'],
        'banner' => (object)['description' => bannerHtml($page['banner'] ?? null), 'image' => ''],
        'page_style' => '',
        'pagetitle' => $page['title'],
    ];
    $vars['block_layouts'] = array_combine($page['blocks'], $page['blocks']) ?: [];
    if (!empty($page['group'])) {
        $vars = array_merge($vars, pricingBlockData($products, $page['group']));
    } else {
        $vars['pageHaveProductData'] = 'no';
    }
    $outFile = basename($pageKey, '.php') . '.html';
    renderPage($pageKey, THEME . "/$templatefile.tpl", $vars, $outFile);
}

// ---------------------------------------------------------------- order form (cart) pages
require BUILDER . '/lib/cart.php';
$storeGroups = storeGroups($products);
$cartPages = [];

function cartVars(string $pageKey, string $templatefile, string $title, array $extra = []): array
{
    $vars = commonVars($pageKey, $templatefile, $title);
    $vars['inShoppingCart'] = true;
    $vars['whmcsDefaultPagesHostx'] = 'false'; // the cart is styled by hostx_cart, not the client-area CSS
    $vars['breadcrumb'] = [
        ['link' => '/index.php', 'label' => 'Portal Home'],
        ['link' => '/cart.php', 'label' => 'Shopping Cart'],
        ['link' => '/' . $pageKey, 'label' => $title],
    ];
    $vars['secondarySidebar'] = emptyMenu();
    return array_merge($vars, $extra);
}

function renderCart(string $pageKey, string $tpl, string $title, array $extra, string $outFile): void
{
    global $cartPages;
    renderPage($pageKey, 'orderforms/' . CART . "/$tpl.tpl", cartVars($pageKey, $tpl, $title, $extra), $outFile);
    $cartPages[$pageKey] = $title;
}

$firstGroup = reset($storeGroups);
foreach ($storeGroups as $group) {
    $extra = cartProductsVars($products, $storeGroups, $group);
    renderCart('cart.php?gid=' . $group->id, 'products', $group->name, $extra, 'cart/group-' . $group->id . '.html');
    if ($group === $firstGroup) {
        renderCart('cart.php', 'products', $group->name, $extra, 'cart/index.html');
    }
}
foreach ($products as $p) {
    if ($p['hidden'] || !isset($storeGroups[$p['group']])) {
        continue;
    }
    $extra = cartConfigureVars($p, $storeGroups[$p['group']], $addons);
    renderCart('cart.php?a=add&pid=' . $p['pid'], 'configureproduct', 'Configure', $extra, 'cart/configure-' . $p['pid'] . '.html');
    // Order summary the configure page loads by AJAX, one per billing cycle.
    foreach (productSummaries($p) as $cycle => $totals) {
        renderFragment('orderforms/' . CART . '/ordersummary.tpl', ['producttotals' => $totals, 'carttotals' => []],
            "cart/summary/{$p['pid']}-$cycle.html");
    }
}
$cart = sampleCart($products);
$domainVars = cartDomainVars($tlds);
renderCart('cart.php?a=add&domain=register', 'domainregister', 'Register Domain', $domainVars, 'cart/domain-register.html');
renderCart('cart.php?a=add&domain=transfer', 'domaintransfer', 'Transfer Domain', $domainVars, 'cart/domain-transfer.html');
renderCart('cart.php?a=view', 'viewcart', 'Review & Checkout', $cart, 'cart/view.html');
renderCart('cart.php?a=checkout', 'checkout', 'Checkout', $cart + ['loggedin' => false], 'cart/checkout.html');
renderCart('cart.php?a=complete', 'complete', 'Order Confirmation',
    ['ordernumber' => '1001', 'invoiceid' => '5001', 'ispaid' => false, 'addons_html' => [], 'expressCheckoutInfo' => '', 'expressCheckoutError' => ''],
    'cart/complete.html');

// ---------------------------------------------------------------- client area pages
require BUILDER . '/lib/client.php';
$clientPages = [];
$services = sampleServices($products);
$clientDomains = sampleDomains();
$invoices = sampleInvoices();
$tickets = sampleTickets();
$client = sampleClient();

function clientVars(string $pageKey, string $templatefile, string $title, bool $loggedIn, array $extra = []): array
{
    global $client, $services, $clientDomains, $invoices, $tickets;
    $vars = commonVars($pageKey, $templatefile, $title);
    $vars['whmcsDefaultPagesHostx'] = 'true';
    $vars['breadcrumb'] = $loggedIn
        ? [['link' => '/index.php', 'label' => 'Portal Home'], ['link' => '/clientarea.php', 'label' => 'Client Area'], ['link' => '/' . $pageKey, 'label' => $title]]
        : [['link' => '/index.php', 'label' => 'Portal Home'], ['link' => '/' . $pageKey, 'label' => $title]];
    if ($loggedIn) {
        $vars['loggedin'] = true;
        $vars['client'] = clientObject();
        $vars['clientsdetails'] = $client;
        $vars['secondaryNavbar'] = loggedInSecondaryNavbar();
        $vars['sidebarLinksHostx'] = sideMenuHostx(THEME_PKG . '/modules/addons/hostx/json/side_menu.json', parse_url($pageKey, PHP_URL_PATH) === 'clientarea.php' && !str_contains($pageKey, '?') ? 'clientarea.php' : $pageKey);
        $vars['avtarProfilePicClientHostx'] = '';
        $vars['clientsstats'] = [
            'productsnumactive' => count(array_filter($services, fn($s) => $s['isActive'])),
            'productsnumtotal' => count($services),
            'numdomains' => count($clientDomains), 'numactivedomains' => count($clientDomains),
            'numunpaidinvoices' => count(array_filter($invoices, fn($i) => $i['status'] === 'Unpaid')),
            'unpaidinvoicesamount' => money(15.95),
            'numactivetickets' => 1, 'numtickets' => count($tickets), 'numquotes' => 0,
            'isAffiliate' => false, 'numaffiliatesignups' => 0, 'creditbalance' => money(0),
        ];
        $vars['clientAlerts'] = [new PreviewMock(['message' => 'You have an unpaid invoice due 03/01/2027.', 'severity' => 'warning', 'link' => '/clientarea.php?action=invoices'])];
        $vars['condlinks'] = ['affiliates' => true, 'domainreg' => true, 'domaintrans' => true, 'addfunds' => true, 'masspay' => true];
    }
    $vars['registerdomainenabled'] = true;
    $vars['transferdomainenabled'] = true;
    $vars['showbreadcrumb'] = true;
    return array_merge($vars, $extra);
}

function renderClient(string $pageKey, string $tpl, string $title, bool $loggedIn, array $extra, string $outFile): void
{
    global $clientPages;
    renderPage($pageKey, THEME . "/$tpl.tpl", clientVars($pageKey, $tpl, $title, $loggedIn, $extra), $outFile);
    $clientPages[$pageKey] = $title;
}

$tableVars = ['orderby' => '', 'sort' => 'ASC', 'tableName' => ''];
$homeSidebar = clientSidebar();

// Logged out
renderClient('login.php', 'login', 'Login', false, ['loginpage' => true, 'formaction' => '/dologin.php', 'linkableProviders' => [], 'remember' => false], 'client/login.html');
renderClient('register.php', 'clientregister', 'Register', false, [
    'clientcountries' => ['EG' => 'Egypt', 'SA' => 'Saudi Arabia', 'AE' => 'United Arab Emirates', 'US' => 'United States'],
    'clientcountriesdropdown' => '<select name="country" class="form-control"><option value="EG" selected>Egypt</option><option value="SA">Saudi Arabia</option><option value="AE">United Arab Emirates</option><option value="US">United States</option></select>',
    'defaultCountry' => 'EG', 'currencies' => [], 'customfields' => [], 'securityquestions' => [], 'optionalFields' => [],
    'showMarketingEmailOptIn' => true, 'marketingEmailOptInMessage' => 'We would like to send you occasional news, information and special offers by email.',
    'accepttos' => true, 'tosurl' => '/terms-and-conditions.php', 'showTaxIdField' => false, 'registrationDisabled' => false, 'noregistration' => false,
    'pwStrengthErrorThreshold' => 50, 'pwStrengthWarningThreshold' => 75,
], 'client/register.html');
renderClient('password-reset.php', 'password-reset-container', 'Lost Password Reset', false, ['innerTemplate' => 'email-prompt', 'loggedin' => false], 'client/password-reset.html');
renderClient('contact.php', 'contact', 'Contact Us', false, ['companyNameContact' => $company['name'], 'sent' => false, 'name' => '', 'email' => '', 'subject' => '', 'message' => '', 'captchaForm' => 'contactUs'], 'client/contact.html');
$announcements = [
    ['id' => 2, 'title' => 'New VPS plans with NVMe storage', 'urlfriendlytitle' => 'new-vps-plans', 'summary' => 'Our new VPS plans come with NVMe disks and dedicated CPU cores.', 'text' => '<p>Our new VPS plans come with NVMe disks and dedicated CPU cores.</p>', 'timestamp' => strtotime('2026-12-01'), 'date' => '01/12/2026', 'editLink' => ''],
    ['id' => 1, 'title' => 'Welcome to our new website', 'urlfriendlytitle' => 'welcome', 'summary' => 'We have launched our new website and client area.', 'text' => '<p>We have launched our new website and client area.</p>', 'timestamp' => strtotime('2026-11-15'), 'date' => '15/11/2026', 'editLink' => ''],
];
foreach (['announcements.php', 'index.php?rp=/announcements'] as $k) {
    renderClient($k, 'announcements', 'Announcements', false, ['announcements' => $announcements, 'prevpage' => 0, 'nextpage' => 0, 'pagination' => [], 'view' => '', 'announcementsFbRecommend' => false], 'client/announcements.html');
}
$kbcats = [
    ['id' => 1, 'name' => 'Getting Started', 'urlfriendlyname' => 'getting-started', 'description' => 'First steps with your new account', 'numarticles' => 3, 'editLink' => ''],
    ['id' => 2, 'name' => 'Email', 'urlfriendlyname' => 'email', 'description' => 'Setting up and using email', 'numarticles' => 2, 'editLink' => ''],
    ['id' => 3, 'name' => 'Domains', 'urlfriendlyname' => 'domains', 'description' => 'Managing your domain names', 'numarticles' => 2, 'editLink' => ''],
];
$kbarticles = [
    ['id' => 1, 'title' => 'How do I log in to cPanel?', 'urlfriendlytitle' => 'cpanel-login', 'article' => 'Go to your client area, open your hosting service and click Login to cPanel.', 'views' => 120, 'editLink' => '', 'tagsearch' => ''],
    ['id' => 2, 'title' => 'How do I create an email account?', 'urlfriendlytitle' => 'create-email', 'article' => 'In cPanel, open Email Accounts and click Create.', 'views' => 98, 'editLink' => '', 'tagsearch' => ''],
];
foreach (['knowledgebase.php', 'index.php?rp=/knowledgebase'] as $k) {
    renderClient($k, 'knowledgebase', 'Knowledgebase', false, ['kbcats' => $kbcats, 'kbmostviews' => $kbarticles, 'kbcatscount' => count($kbcats), 'tag' => '', 'searchterm' => ''], 'client/knowledgebase.html');
}
renderClient('downloads.php', 'downloads', 'Downloads', false, ['dlcats' => [['id' => 1, 'name' => 'Software', 'urlfriendlyname' => 'software', 'description' => 'Useful tools', 'numarticles' => 0, 'numdownloads' => 1]], 'mostdownloads' => []], 'client/downloads.html');
renderClient('serverstatus.php', 'serverstatus', 'Network Status', false, [
    'servers' => [['name' => 'Server 1', 'ipaddress' => '192.0.2.10', 'statusaddress' => '', 'phpinfourl' => '', 'http' => true, 'ftp' => true, 'pop3' => true, 'serverload' => '0.25', 'uptime' => '120 days']],
    'issues' => [], 'noissuesmsg' => 'There are no known issues at this time.', 'view' => '', 'networkIssues' => [],
], 'client/serverstatus.html');

// Logged in
renderClient('clientarea.php', 'clientareahome', 'Client Area', true, [
    'displayTitle' => 'Welcome Back, Ahmed', 'panels' => homePanels($services, $tickets, $invoices),
    'primarySidebar' => $homeSidebar, 'addons_html' => [], 'marketConnectPromosData' => [],
], 'client/home.html');
foreach (['clientarea.php?action=services', 'clientarea.php?action=products'] as $k) {
    renderClient($k, 'clientareaproducts', 'My Products & Services', true, $tableVars + ['services' => $services], 'client/services.html');
}
$svc = $services[0];
renderClient('clientarea.php?action=productdetails', 'clientareaproductdetails', 'Manage Product', true, [
    'id' => $svc['id'], 'serviceid' => $svc['id'], 'product' => $svc['product'], 'groupname' => $svc['groupname'], 'domain' => $svc['domain'],
    'status' => $svc['status'], 'rawstatus' => $svc['rawstatus'], 'regdate' => $svc['regdate'], 'nextduedate' => $svc['nextduedate'],
    'billingcycle' => $svc['billingcycle'], 'firstpaymentamount' => $svc['amount'], 'recurringamount' => $svc['amount'],
    'paymentmethod' => 'PayPal', 'username' => 'exampleco', 'dedicatedip' => '', 'assignedips' => [], 'serverdata' => ['hostname' => 'server1.example.com', 'ipaddress' => '192.0.2.10', 'nameserver1' => 'ns1.example.com', 'nameserver2' => 'ns2.example.com'],
    'type' => 'hostingaccount', 'module' => 'cpanel', 'moduleclientarea' => '', 'diskusage' => '1200', 'disklimit' => '5120', 'diskpercent' => '23%',
    'bwusage' => '800', 'bwlimit' => '5120', 'bwpercent' => '15%', 'lastupdate' => '24/12/2026', 'showcancelbutton' => true, 'pendingcancellation' => false,
    'packagesupgrade' => true, 'configurableoptions' => [], 'customfields' => [], 'downloads' => [], 'addons' => [], 'addonsavailable' => false,
    'hookOutput' => [], 'quantitySupported' => false, 'quantity' => 1, 'metricStats' => [], 'sslStatus' => null, 'unpaidInvoice' => false, 'tplOverviewTabOutput' => '',
], 'client/product-details.html');
foreach (['clientarea.php?action=domains'] as $k) {
    renderClient($k, 'clientareadomains', 'My Domains', true, $tableVars + ['domains' => $clientDomains, 'allowrenew' => true, 'warnings' => []], 'client/domains.html');
}
$dom = $clientDomains[0];
renderClient('clientarea.php?action=domaindetails', 'clientareadomaindetails', 'Manage Domain', true, [
    'domainid' => $dom['id'], 'domain' => $dom['domain'], 'status' => $dom['status'], 'registrationdate' => $dom['registrationdate'], 'nextduedate' => $dom['nextduedate'],
    'firstpaymentamount' => money(15), 'recurringamount' => money(15.95), 'registrationperiod' => 1, 'paymentmethod' => 'PayPal',
    'autorenew' => true, 'lockstatus' => 'locked', 'canDomainBeManaged' => true, 'systemStatus' => 'Active',
    'managementoptions' => ['nameservers' => true, 'locking' => true, 'contacts' => true, 'privatens' => false, 'dnsmanagement' => false, 'emailforwarding' => false, 'idprotection' => false, 'eppcode' => true, 'release' => false],
    'nameservers' => [1 => ['num' => 1, 'value' => 'ns1.example.com'], 2 => ['num' => 2, 'value' => 'ns2.example.com']], 'defaultns' => true,
    'addons' => ['dnsmanagement' => false, 'emailforwarding' => false, 'idprotection' => false], 'addonstatus' => [], 'addonspricing' => [],
    'alerts' => [], 'hookOutput' => [], 'registrarclientarea' => '', 'sslStatus' => null, 'renew' => true, 'unpaidInvoice' => false,
], 'client/domain-details.html');
renderClient('clientarea.php?action=invoices', 'clientareainvoices', 'My Invoices', true, $tableVars + ['invoices' => $invoices], 'client/invoices.html');
renderClient('clientarea.php?action=quotes', 'clientareaquotes', 'My Quotes', true, $tableVars + ['quotes' => []], 'client/quotes.html');
renderClient('clientarea.php?action=details', 'clientareadetails', 'Account Details', true, [
    'clientfirstname' => $client['firstname'], 'clientlastname' => $client['lastname'], 'clientcompanyname' => $client['companyname'],
    'clientemail' => $client['email'], 'clientaddress1' => $client['address1'], 'clientaddress2' => '', 'clientcity' => $client['city'],
    'clientstate' => $client['state'], 'clientpostcode' => $client['postcode'], 'clientphonenumber' => $client['phonenumber'], 'clientTaxId' => '',
    'clientcountriesdropdown' => '<select name="country" id="country" class="form-control"><option value="EG" selected>Egypt</option><option value="SA">Saudi Arabia</option><option value="US">United States</option></select>',
    'clientLanguage' => 'english', 'languages' => ['english', 'arabic'], 'paymentmethods' => [['sysname' => 'paypal', 'name' => 'PayPal'], ['sysname' => 'banktransfer', 'name' => 'Bank Transfer']],
    'defaultpaymentmethod' => 'paypal', 'contacts' => [], 'billingcid' => 0, 'customfields' => [], 'uneditablefields' => [], 'optionalFields' => [],
    'emailPreferencesEnabled' => true, 'emailPreferences' => ['general' => true, 'invoice' => true, 'support' => true, 'product' => true, 'domain' => true, 'affiliate' => true],
    'showMarketingEmailOptIn' => true, 'marketingEmailOptIn' => false, 'marketingEmailOptInMessage' => 'We would like to send you occasional news by email.', 'showTaxIdField' => false,
], 'client/details.html');
renderClient('clientarea.php?action=changepw', 'user-password', 'Change Password', true, [], 'client/change-password.html');
renderClient('clientarea.php?action=addfunds', 'clientareaaddfunds', 'Add Funds', true, ['minimumamount' => money(10), 'maximumamount' => money(300), 'maximumbalance' => money(300), 'amount' => '10.00', 'gateways' => [['sysname' => 'paypal', 'name' => 'PayPal']], 'addfundsdisabled' => false, 'notallowed' => false], 'client/add-funds.html');
renderClient('supporttickets.php', 'supportticketslist', 'Support Tickets', true, $tableVars + ['tickets' => $tickets], 'client/tickets.html');
$t = $tickets[0];
renderClient('viewticket.php', 'viewticket', 'View Ticket', true, [
    'tid' => $t['tid'], 'c' => $t['c'], 'id' => $t['id'], 'subject' => $t['subject'], 'status' => $t['status'], 'department' => $t['department'],
    'date' => $t['date'], 'lastreply' => $t['lastreply'], 'urgency' => 'Medium', 'showCloseButton' => true, 'closedticket' => false,
    'descreplies' => [
        ['id' => 2, 'admin' => true, 'requestor' => ['name' => 'Support Team', 'type' => 'Operator', 'type_normalised' => 'operator', 'email' => ''], 'name' => 'Support Team', 'date' => '24/12/2026 (14:20)', 'message' => '<p>Hello Ahmed,</p><p>You can create email accounts from cPanel &gt; Email Accounts. Let us know if you need more help.</p>', 'attachments' => [], 'attachments_removed' => false, 'rating' => 0, 'ipaddress' => '', 'user' => null],
        ['id' => 1, 'admin' => false, 'requestor' => ['name' => 'Ahmed Hassan', 'type' => 'Owner', 'type_normalised' => 'owner', 'email' => 'ahmed@example.com'], 'name' => 'Ahmed Hassan', 'date' => '23/12/2026 (10:05)', 'message' => '<p>Hi, how do I set up an email account for my domain?</p>', 'attachments' => [], 'attachments_removed' => false, 'rating' => 0, 'ipaddress' => '', 'user' => null],
    ],
    'ratingenabled' => false, 'allowedfiletypes' => '.jpg, .gif, .png, .pdf', 'uploadMaxFileSize' => '2 MB', 'replyname' => 'Ahmed Hassan', 'replyemail' => 'ahmed@example.com', 'replymessage' => '',
    'primarySidebar' => new PreviewMenuItem('Primary Sidebar', ['children' => ['Ticket Information' => ['label' => 'Ticket Information', 'icon' => 'fa-ticket-alt',
        'bodyHtml' => '<p><strong>' . $t['subject'] . '</strong></p><p>Department: ' . $t['department'] . '<br>Submitted: ' . $t['date'] . '<br>Last Updated: ' . $t['lastreply'] . '<br>Priority: Medium</p>']]]),
], 'client/view-ticket.html');
renderClient('submitticket.php', 'supportticketsubmit-stepone', 'Open Ticket', true, [
    'departments' => [['id' => 1, 'name' => 'Technical Support', 'description' => 'Help with your services'], ['id' => 2, 'name' => 'Sales', 'description' => 'Questions before you buy'], ['id' => 3, 'name' => 'Billing', 'description' => 'Invoices and payments']],
], 'client/submit-ticket.html');

// ---------------------------------------------------------------- assets
/** Copy a folder's assets (not templates or PHP), only files that changed. */
function syncAssets(string $from, string $to, bool $all = false): int
{
    $n = 0;
    if (!is_dir($from)) {
        return 0;
    }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($from, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        $ext = strtolower($f->getExtension());
        if (!$all && in_array($ext, ['tpl', 'php', 'yaml', 'md', 'zip'], true)) {
            continue;
        }
        $rel = substr($f->getPathname(), strlen($from));
        $dest = $to . $rel;
        if (!is_file($dest) || filesize($dest) !== $f->getSize() || filemtime($dest) < $f->getMTime()) {
            @mkdir(dirname($dest), 0777, true);
            copy($f->getPathname(), $dest);
            $n++;
        }
    }
    return $n;
}

$copied = 0;
if (IS_FIRST_RUN) {
    $copied += syncAssets(TEMPLATES . '/' . THEME, OUT_ROOT . '/templates/' . THEME);
    $copied += syncAssets(VENDOR . '/' . PARENT_THEME, OUT_ROOT . '/templates/' . PARENT_THEME);
    $copied += syncAssets(TEMPLATES . '/orderforms/' . CART, OUT_ROOT . '/templates/orderforms/' . CART);
    $copied += syncAssets(VENDOR . '/' . PARENT_CART, OUT_ROOT . '/templates/orderforms/' . PARENT_CART);
    $copied += syncAssets(VENDOR . '/whmcs-assets', OUT_ROOT . '/assets');
    // WHMCS's own TLD logos are not public; HostX's domain icons stand in for them.
    $copied += syncAssets(TEMPLATES . '/hostx-child/domain_icons', OUT_ROOT . '/assets/img/tld_logos');
    $copied += syncAssets(BUILDER . '/static', OUT_ROOT, true);
    if (THEME === 'hostx-child') {
        $bat = OUT_ROOT . '/start-preview.bat';
        file_put_contents($bat, str_replace('8080', '8081', file_get_contents($bat)));
    }
}

file_put_contents(OUT . '/_routes.json', json_encode($routes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

// Index of all preview pages (written once, by the first run).
function listLinks(array $list): string
{
    $out = '';
    foreach ($list as $key => $title) {
        $out .= '<li><a href="/' . htmlspecialchars($key) . '">' . htmlspecialchars($title) . '</a> <code>/' . htmlspecialchars($key) . '</code></li>';
    }
    return $out;
}
if (IS_FIRST_RUN) {
    $siteList = '';
    if (THEME === 'hostx-child') {
        foreach ($pages as $key => $page) {
            $siteList .= '<li><a href="/' . htmlspecialchars($key) . '">' . htmlspecialchars($page['title']) . '</a> <code>/' . htmlspecialchars($key) . '</code></li>';
        }
    } else {
        $siteList = listLinks($sitePages);
    }
    $langNote = THEME === 'katechs'
        ? '<p>Pages open in Arabic. Switch language with <b>EN</b> / <b>ع</b> in the menu bar, or here: <a href="/_pages.html?language=english">English</a> · <a href="/_pages.html?language=arabic">العربية</a>.</p>'
        : '';
    file_put_contents(OUT . '/_pages.html', '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Preview pages</title>'
        . '<style>body{font-family:Almarai,"Open Sans",Arial,sans-serif;max-width:820px;margin:40px auto;padding:0 20px;color:#222}'
        . 'h1{font-size:24px}li{margin:8px 0}a{color:#0A1F44;font-weight:700;text-decoration:none}a:hover{color:#1DD3F8}code{color:#888;margin-left:6px}</style></head><body>'
        . '<h1>' . htmlspecialchars($company['name']) . ' &ndash; preview pages (theme: ' . THEME . ')</h1>'
        . '<p>Built ' . date('Y-m-d H:i') . ' from the theme files and the products spreadsheet.</p>' . $langNote
        . '<h2>Website pages</h2><ul>' . $siteList . '</ul>'
        . '<h2>Shopping cart</h2><ul>' . listLinks($cartPages) . '</ul>'
        . '<h2>Client area</h2><p>Pages after login show the sample client Ahmed Hassan. The login form opens the client area home.</p><ul>' . listLinks($clientPages) . '</ul></body></html>');
}

// ---------------------------------------------------------------- report
ksort($log['missingLang']);
ksort($log['untranslated']);
$reportFile = BUILDER . '/build-report' . (THEME === 'hostx-child' ? '-hostx' : '') . (IS_FIRST_RUN ? '' : '-' . BUILD_LANG) . '.txt';
$report = "Preview build " . date('Y-m-d H:i:s') . " (theme " . THEME . ", language " . BUILD_LANG . ")\n\n"
    . "PAGES\n" . implode("\n", $log['pages']) . "\n\n"
    . "ERRORS (" . count($log['errors']) . ")\n" . implode("\n", array_unique($log['errors'])) . "\n\n"
    . "MISSING STRINGS (" . count($log['missingLang']) . ") - not in any language file; shown with a readable fallback\n"
    . implode("\n", array_keys($log['missingLang'])) . "\n"
    . (BUILD_LANG !== 'english' ? "\nUNTRANSLATED (" . count($log['untranslated']) . ") - no " . BUILD_LANG . " text yet; English shown\n" . implode("\n", array_keys($log['untranslated'])) . "\n" : '');
file_put_contents($reportFile, $report);

printf("%s: %d pages, %d errors, %d missing strings%s, %d asset files copied, %.1fs\n",
    ucfirst(BUILD_LANG), count($log['pages']), count(array_unique($log['errors'])), count($log['missingLang']),
    BUILD_LANG !== 'english' ? ', ' . count($log['untranslated']) . ' untranslated' : '', $copied, microtime(true) - $started);

// The Katechs build continues with the English copy (at /en/).
if (THEME === 'katechs' && BUILD_LANG !== 'english') {
    putenv('PREVIEW_LANG=english');
    passthru('"' . PHP_BINARY . '" -d extension=zip "' . __FILE__ . '"');
} else {
    echo "Report: $reportFile\n";
}
