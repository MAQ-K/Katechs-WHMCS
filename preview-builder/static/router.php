<?php
/**
 * Router for PHP's built-in web server (see start-preview.bat).
 * Serves files that exist, and maps WHMCS URLs such as /web-hosting.php or
 * /cart.php?a=view to the pages the builder generated.
 */

$uri = $_SERVER['REQUEST_URI'];
$path = rawurldecode(parse_url($uri, PHP_URL_PATH));
$query = parse_url($uri, PHP_URL_QUERY) ?? '';

// Language: ?language=english|arabic is remembered in a cookie (WHMCS keeps it in the session).
// Arabic pages are at the preview root, English ones under /en/.
if (isset($_GET['language'])) {
    $chosen = $_GET['language'] === 'english' ? 'english' : 'arabic';
    setcookie('preview_lang', $chosen, ['path' => '/', 'expires' => time() + 86400 * 365]);
    parse_str($query, $rest);
    unset($rest['language']);
    header('Location: ' . $path . ($rest ? '?' . http_build_query($rest) : ''), true, 302);
    return true;
}
$lang = ($_COOKIE['preview_lang'] ?? 'arabic') === 'english' && is_dir(__DIR__ . '/en') ? 'english' : 'arabic';
$pagesDir = __DIR__ . ($lang === 'english' ? '/en' : '');


// Auto rebuild: when a page is requested and a theme, config or spreadsheet file
// changed since the last build, run the builder first. Edit, then just refresh.
$isAsset = preg_match('/\.(css|js|png|jpe?g|gif|svg|webp|ico|woff2?|ttf|eot|map|json)$/i', $path);
if (!$isAsset && $_SERVER['REQUEST_METHOD'] === 'GET' && !getenv('PREVIEW_NO_AUTOBUILD')) {
    $root = dirname(__DIR__);
    $builder = $root . '/preview-builder';
    $theme = basename(__DIR__) === 'preview-hostx' ? 'hostx-child' : 'katechs'; // which preview this is
    $stamp = @filemtime(__DIR__ . '/_routes.json') ?: 0;
    $watch = [
        $root . '/Template-WHMCS/HostxV3.0.1-Whmcs8.11.X/katechs_dir/templates/' . $theme,
        $root . '/Template-WHMCS/HostxV3.0.1-Whmcs8.11.X/katechs_dir/templates/orderforms/katechs_cart',
        $root . '/Template-WHMCS/HostxV3.0.1-Whmcs8.11.X/katechs_dir/lang/overrides',
        $builder . '/config', $builder . '/lib', $builder . '/static',
    ];
    $changed = false;
    foreach (glob($root . '/*.xlsx') ?: [] as $x) {
        $changed = $changed || filemtime($x) > $stamp;
    }
    foreach ($watch as $dir) {
        if ($changed || !is_dir($dir)) {
            continue;
        }
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
        foreach ($it as $file) {
            if ($file->getMTime() > $stamp) {
                $changed = true;
                break;
            }
        }
    }
    if ($changed) {
        $out = [];
        putenv('PREVIEW_THEME=' . $theme);
        exec('"' . PHP_BINARY . '" -d extension=zip "' . $builder . '/build.php" 2>&1', $out);
        error_log('[preview] rebuilt: ' . ($out[0] ?? ''));
        if (preg_match('/[1-9]\d* errors/', $out[0] ?? '')) {
            error_log('[preview] see preview-builder/build-report.txt');
        }
    }
}

// Real files (css, js, images, fonts) are served directly.
if ($path !== '/' && is_file(__DIR__ . $path) && !str_ends_with($path, '.php')) {
    return false;
}

// Simulated sign in / sign out: the preview has one sample client.
$redirects = ['/dologin.php' => '/clientarea.php', '/logout.php' => '/index.php'];
if (isset($redirects[$path])) {
    header('Location: ' . $redirects[$path], true, 302);
    return true;
}

// AJAX: the network status page checks ports and load for each server.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $path === '/serverstatus.php') {
    if (!empty($_POST['getstats'])) {
        header('Content-Type: application/json');
        echo json_encode(['load' => '0.25', 'uptime' => '120 Days']);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<i class="fas fa-arrow-up text-success"></i>';
    }
    return true;
}

// AJAX: the configure page asks cart.php for its order summary.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $path === '/cart.php') {
    header('Content-Type: text/html; charset=utf-8');
    if (!empty($_POST['calctotal'])) {
        parse_str(parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_QUERY) ?? '', $ref);
        $pid = (int)($ref['pid'] ?? 0);
        $cycle = preg_replace('/[^a-z]/', '', $_POST['billingcycle'] ?? '');
        $file = $pagesDir . "/cart/summary/$pid-$cycle.html";
        if (!is_file($file)) {
            $file = glob($pagesDir . "/cart/summary/$pid-*.html")[0] ?? '';
        }
        if ($file) {
            readfile($file);
        }
    }
    return true;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Other form posts need the live WHMCS.
    header('Content-Type: application/json');
    echo '{}';
    return true;
}

if ($path === '/_frame') {
    // shots.sh helper: phone-width view, since Chrome windows cannot be that narrow. /_frame?w=390&src=/page.php?x=1&y=2
    $w = preg_match('/(?:^|&)w=(\d+)/', $query, $m) ? (int)$m[1] : 390;
    $src = htmlspecialchars(preg_match('/(?:^|&)src=(.*)$/', $query, $m) ? urldecode($m[1]) : '/');
    echo "<!DOCTYPE html><body style=\"margin:0;background:#888\"><iframe src=\"$src\" style=\"width:{$w}px;height:100vh;border:0;display:block\"></iframe></body>";
    return true;
}
$routes = json_decode(@file_get_contents($pagesDir . '/_routes.json'), true) ?: [];
$key = ltrim($path, '/');
if ($key === '') {
    $key = 'index.php';
}

// Only these query parameters change which page is shown.
parse_str($query, $q);
$keep = array_intersect_key($q, array_flip(['a', 'gid', 'pid', 'action', 'domain', 'id', 'rp', 'tid']));
ksort($keep);
$candidates = [];
if ($keep) {
    $candidates[] = $key . '?' . urldecode(http_build_query($keep));
    foreach (['action', 'a', 'rp'] as $main) {
        if (isset($keep[$main])) {
            $candidates[] = $key . '?' . $main . '=' . $keep[$main];
        }
    }
}
$candidates[] = $key;

foreach ($candidates as $c) {
    if (isset($routes[$c])) {
        header('Content-Type: text/html; charset=utf-8');
        if (isset($q['shot'])) {
            // Screenshot helper (shots.sh): tall windows would stretch screen-height sections, so pin them to 900px.
            $shotCss = '<style>.hp-first-screen{min-height:0!important;height:auto!important}.hp-hero{height:900px!important;min-height:0!important}.hp-why-sticky{min-height:900px!important}.hub-screen,.hpm{min-height:900px!important}</style>';
            // Headless Chrome stops painting below an autoplay video, so screenshots drop it.
            $html = preg_replace('#<video.*?</video>#s', '', file_get_contents($pagesDir . '/' . $routes[$c]));
            if (!empty($q['only'])) { // only=plans,mail: keep just these home sections
                $keepSel = implode('', array_map(fn($id) => ':not(#' . preg_replace('/[^a-z0-9-]/', '', $id) . ')', explode(',', $q['only'])));
                $shotCss .= '<style>main main > *' . $keepSel . ', main main > .hp-first-screen{display:none!important}</style>';
            }
            echo str_replace('</head>', $shotCss . '</head>', $html);
            return true;
        }
        readfile($pagesDir . '/' . $routes[$c]);
        return true;
    }
}

http_response_code(404);
header('Content-Type: text/html; charset=utf-8');
$page = htmlspecialchars('/' . $key . ($query ? '?' . $query : ''));
readfile(__DIR__ . '/_not-in-preview.html');
echo "<script>document.getElementById('requested').textContent = " . json_encode('/' . $key . ($query ? '?' . $query : '')) . ";</script>";
return true;
