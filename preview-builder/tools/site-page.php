<?php
/**
 * Scaffolds a Katechs theme page from a site-pack HTML snapshot (one-time; the result is then edited by hand).
 *
 *   php site-page.php <snapshot.html> <name> <template-name>
 *   e.g. php site-page.php ../../site-pack/html/hosting.html hosting k-hosting
 *
 * Writes, in the theme package:
 *   templates/katechs/<template-name>.tpl          the page's <main> markup, text replaced by {lang} tags
 *   templates/katechs/css/pages/<name>.css         only the snapshot CSS rules that this markup uses
 *   lang/overrides/katechs/pages/<name>.arabic.php the Arabic text, keys katechs.<name>.<section>_<n>
 *   templates/katechs/site-assets/...              images/fonts/videos the page and its CSS refer to
 */

error_reporting(E_ALL & ~E_DEPRECATED);
[$_, $snapshot, $name, $tplName] = $argv + [null, null, null, null];
if (!$snapshot || !$name || !$tplName) {
    fwrite(STDERR, "usage: php site-page.php <snapshot.html> <name> <template-name>\n");
    exit(1);
}
$pkg = dirname(__DIR__, 2) . '/Template-WHMCS/HostxV3.0.1-Whmcs8.11.X/katechs_dir';
$theme = "$pkg/templates/katechs";
$snapDir = dirname(realpath($snapshot));
$html = file_get_contents($snapshot);

// ---------------------------------------------------------------- page links
$pageMap = [
    'index-home.html' => 'index.php', 'hosting.html' => 'hosting.php', 'emails.html' => 'emails.php',
    'services.html' => 'services.php', 'custom-website.html' => 'custom-website.php', 'wordpress.html' => 'wordpress.php',
    'online-store.html' => 'online-store.php', 'salla-store.html' => 'salla-store.php', 'app-development.html' => 'app-development.php',
    'seo.html' => 'seo.php', 'digital-marketing.html' => 'digital-marketing.php', 'about-us.html' => 'about-us.php',
    'contact.html' => 'contact.php', 'jobs.html' => 'jobs.php', 'privacy-policy.html' => 'privacy-policy.php',
];
$externalMap = [
    'https://katechs.com/website-order/' => 'contact.php',
    'https://katechs.com/support/' => 'submitticket.php',
    'https://katechs.com/services/website-design/' => 'services.php',
    'https://katechs.com/services/hosting-services/' => 'hosting.php',
    'https://katechs.com/contact/' => 'contact.php',
];
function mapHref(string $href): string
{
    global $pageMap, $externalMap;
    if (isset($externalMap[$href])) {
        return '@@WR@@/' . $externalMap[$href];
    }
    $base = strtok($href, '#');
    $hash = str_contains($href, '#') ? substr($href, strpos($href, '#')) : '';
    if (isset($pageMap[$base])) {
        return '@@WR@@/' . $pageMap[$base] . $hash;
    }
    return $href;
}

// ---------------------------------------------------------------- assets
$assets = [];
function mapAssets(string $s): string
{
    global $assets;
    return preg_replace_callback('#(?<![\w/.-])(\.\./)?assets/([^"\')\s,?]+)#', function ($m) use (&$assets) {
        $assets[$m[2]] = true;
        return "\x01SITEASSET\x01" . $m[2];
    }, $s);
}

// ---------------------------------------------------------------- markup
preg_match('#<main[^>]*>.*</main>#s', $html, $m);
if (!$m) {
    // pages without <main>: everything between the navbar and the footer
    $navEnd = strpos($html, '</nav></div>', strpos($html, 'id="navbar"')) + 12;
    $m = ['<div class="k-site-main">' . substr($html, $navEnd, strpos($html, '<footer') - $navEnd) . '</div>'];
}
$markup = $m[0];

$doc = new DOMDocument();
libxml_use_internal_errors(true);
$doc->loadHTML('<?xml encoding="utf-8"?><div id="k-root">' . $markup . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
libxml_clear_errors();
$root = $doc->getElementById('k-root');

$inline = ['a', 'b', 'strong', 'em', 'i', 'mark', 'span', 'br', 'small', 'sup', 'sub', 'u', 'bdi', 'code'];
$strings = [];
$counters = [];

function hasLetters(string $s): bool
{
    return (bool)preg_match('/\p{L}/u', $s);
}

function sectionOf(DOMNode $n): string
{
    for ($p = $n instanceof DOMElement ? $n : $n->parentNode; $p && $p instanceof DOMElement; $p = $p->parentNode) {
        if ($p->hasAttribute('id') && $p->getAttribute('id') !== 'k-root' && !str_starts_with($p->getAttribute('id'), ':')) {
            $id = strtolower(preg_replace('/[^a-z0-9]+/i', '_', $p->getAttribute('id')));
            return trim(preg_replace('/^(svc_)/', '', $id), '_') ?: 'main';
        }
    }
    return 'main';
}

function newKey(DOMNode $n, string $text): string
{
    global $strings, $counters, $name;
    $sec = sectionOf($n);
    $counters[$sec] = ($counters[$sec] ?? 0) + 1;
    $key = $sec . '_' . $counters[$sec];
    $strings[$key] = $text;
    return "@@K:$name.$key@@";
}

function isInlineOnly(DOMElement $el): bool
{
    global $inline;
    // Links and buttons stay markup unless they sit inside a sentence (the element has its own text too).
    $ownText = false;
    foreach ($el->childNodes as $c) {
        if ($c instanceof DOMText && hasLetters($c->nodeValue)) {
            $ownText = true;
        }
    }
    foreach ($el->childNodes as $c) {
        if ($c instanceof DOMElement) {
            $tag = strtolower($c->tagName);
            if ($tag === 'a' && !$ownText) {
                return false;
            }
            if (!in_array($tag, $inline, true) || $c->getElementsByTagName('svg')->length || $c->getElementsByTagName('img')->length) {
                return false;
            }
            if ($tag === 'i' && !hasLetters($c->textContent)) {
                return false; // icon
            }
            if (!isInlineOnly($c)) {
                return false;
            }
        }
    }
    return true;
}

function innerHtml(DOMElement $el): string
{
    $s = '';
    foreach ($el->childNodes as $c) {
        $s .= $el->ownerDocument->saveHTML($c);
    }
    return trim(preg_replace('/\s+/u', ' ', $s));
}

function walk(DOMElement $el): void
{
    $tag = strtolower($el->tagName);
    if (in_array($tag, ['script', 'style', 'svg', 'video', 'noscript'], true)) {
        return;
    }
    foreach (['placeholder', 'aria-label', 'alt', 'title'] as $attr) {
        if ($el->hasAttribute($attr) && hasLetters($el->getAttribute($attr))) {
            $el->setAttribute($attr, newKey($el, trim($el->getAttribute($attr))));
        }
    }
    if ($el->getAttribute('id') !== 'k-root' && hasLetters($el->textContent) && isInlineOnly($el) && $el->childNodes->length) {
        $text = innerHtml($el);
        while ($el->firstChild) {
            $el->removeChild($el->firstChild);
        }
        $el->appendChild($el->ownerDocument->createTextNode(newKey($el, $text)));
        return;
    }
    foreach (iterator_to_array($el->childNodes) as $c) {
        if ($c instanceof DOMElement) {
            walk($c);
        } elseif ($c instanceof DOMText && hasLetters($c->nodeValue)) {
            $lead = preg_match('/^\s+/u', $c->nodeValue) ? ' ' : '';
            $trail = preg_match('/\s+$/u', $c->nodeValue) ? ' ' : '';
            $c->nodeValue = $lead . newKey($c, trim(preg_replace('/\s+/u', ' ', $c->nodeValue))) . $trail;
        }
    }
}
walk($root);

// Links
foreach ($root->getElementsByTagName('a') as $a) {
    if ($a->hasAttribute('href')) {
        $a->setAttribute('href', mapHref($a->getAttribute('href')));
    }
}

$out = '';
foreach ($root->childNodes as $c) {
    $out .= $doc->saveHTML($c);
}
// Classes actually used (for the CSS purge), before Smarty escaping
preg_match_all('/class="([^"]*)"/', $out, $cm);
$used = [];
foreach ($cm[1] as $c) {
    foreach (preg_split('/\s+/', trim($c)) as $x) {
        if ($x !== '') {
            $used[$x] = true;
        }
    }
}
foreach ($strings as $s) {
    if (preg_match_all('/class="([^"]*)"/', $s, $sm)) {
        foreach ($sm[1] as $c) {
            foreach (preg_split('/\s+/', trim($c)) as $x) {
                $used[$x] = true;
            }
        }
    }
}
preg_match_all('/id="([^"]*)"/', $out, $im);
$usedIds = array_flip($im[1]);
// State classes the page's script adds later
foreach (['is-active', 'is-open', 'open', 'on', 'active', 'show', 'seo-in', 'is-visible', 'is-expanded', 'is-current', 'is-pinned', 'is-drifting', 'k-in'] as $state) {
    $used[$state] = true;
}

$out = mapAssets($out);
$out = strtr($out, ['{' => '{ldelim}', '}' => '{rdelim}']);
$out = preg_replace("/@@K:([a-z0-9_.-]+)@@/i", "{lang key='katechs.$1'}", $out);
$out = str_replace("\x01SITEASSET\x01", '{$WEB_ROOT}/templates/{$template}/site-assets/', $out);
$out = str_replace('@@WR@@', '{$WEB_ROOT}', $out);
$out = str_replace(' dir="rtl"', ' dir="{if $kRtl}rtl{else}ltr{/if}"', $out);

$tplHeader = "{* Page: $name. Scaffolded from site-pack/html/" . basename($snapshot) . " by preview-builder/tools/site-page.php, then edited by hand.\n   Text: lang/overrides/katechs/pages/$name.*.php   Styles: css/pages/$name.css *}\n";
file_put_contents("$theme/$tplName.tpl", $tplHeader . $out . "\n");

// Lang file
$php = "<?php\n/**\n * Katechs page \"$name\": Arabic text (from site-pack/html/" . basename($snapshot) . ").\n * Keys are katechs.$name.<section>_<n>; the template is templates/katechs/$tplName.tpl.\n */\n\n"
    . "if (!defined('WHMCS')) {\n    die('This file cannot be accessed directly');\n}\n\n\$_LANG['katechs']['$name'] = [\n";
foreach ($strings as $k => $v) {
    $v = mapAssets($v);
    $v = preg_replace_callback('/href="([^"]+)"/', fn($mm) => 'href="' . str_replace('@@WR@@/', '', mapHref($mm[1])) . '"', $v);
    $v = str_replace("\x01SITEASSET\x01", 'templates/katechs/site-assets/', $v);
    $php .= '    ' . var_export($k, true) . ' => ' . var_export($v, true) . ",\n";
}
$php .= "];\n";
@mkdir("$pkg/lang/overrides/katechs/pages", 0777, true);
file_put_contents("$pkg/lang/overrides/katechs/pages/$name.arabic.php", $php);

// ---------------------------------------------------------------- CSS purge
preg_match('#<style[^>]*>(.*?)</style>#s', $html, $sm);
$css = $sm[1] ?? '';
$generic = '/^(container(-\w+)?|row|col(-\w+)*|g[xy]?-\d|d-\w+|justify-content-\w+|align-items-\w+|align-self-\w+|text-(center|start|end|left|right|white|muted)|[mp][trblxy]?-(\d|auto)|w-\d+|h-\d+|position-\w+|flex-\w+|order-\w+|btn|btn-\w+|img-fluid|navbar.*|nav|nav-\w+|dropdown.*|collapse|show|active|fade|modal.*)$/';

function selectorUsed(string $sel): bool
{
    global $used, $usedIds, $generic;
    $sel = trim($sel);
    if ($sel === '' || preg_match('/^(html|body|:root)\b/', $sel)) {
        return false;
    }
    $plain = preg_replace('/::?[a-z-]+(\([^)]*\))?/i', '', $sel);   // drop pseudo parts
    $plain = preg_replace('/\[[^\]]*\]/', '', $plain);               // drop attribute parts
    preg_match_all('/\.(-?[_a-zA-Z][\w-]*)/', $plain, $c);
    preg_match_all('/#(-?[_a-zA-Z][\w-]*)/', $plain, $i);
    if (!$c[1] && !$i[1]) {
        return false;
    }
    $specific = false;
    foreach ($c[1] as $cl) {
        if (!isset($used[$cl])) {
            return false;
        }
        if (!preg_match($generic, $cl)) {
            $specific = true;
        }
    }
    foreach ($i[1] as $id) {
        if (!isset($usedIds[$id])) {
            return false;
        }
        $specific = true;
    }
    return $specific;
}

$keep = '';
$keyframesWanted = [];
$keyframes = [];
$fontFaces = [];
$rootVars = [];

/** Walk a CSS block list; returns the kept CSS. */
function purge(string $css, int &$pos, int $len, bool $nested = false): string
{
    global $keyframes, $keyframesWanted, $fontFaces, $rootVars;
    $out = '';
    $buf = '';
    while ($pos < $len) {
        $ch = $css[$pos];
        if ($ch === '}') {
            $pos++;
            return $out;
        }
        if ($ch !== '{') {
            $buf .= $ch;
            $pos++;
            continue;
        }
        $head = trim($buf);
        $buf = '';
        $pos++;
        if (preg_match('/^@(media|supports|container|layer)\b/i', $head)) {
            $inner = purge($css, $pos, $len, true);
            if (trim($inner) !== '') {
                $out .= $head . '{' . $inner . "}\n";
            }
            continue;
        }
        // read a flat block (keyframes may nest one level)
        $depth = 1;
        $start = $pos;
        while ($pos < $len && $depth) {
            if ($css[$pos] === '{') {
                $depth++;
            } elseif ($css[$pos] === '}') {
                $depth--;
            }
            $pos++;
        }
        $body = substr($css, $start, $pos - $start - 1);
        if (preg_match('/^@(-webkit-)?keyframes\s+([\w-]+)/i', $head, $km)) {
            $keyframes[$km[2]] = $head . '{' . $body . '}';
            continue;
        }
        if (stripos($head, '@font-face') === 0) {
            $fontFaces[] = '@font-face{' . $body . '}';
            continue;
        }
        if ($head === ':root' || $head === ':root, :host') {
            preg_match_all('/(--(?!bs-)[\w-]+)\s*:\s*([^;]+);/', $body, $vm, PREG_SET_ORDER);
            foreach ($vm as $v) {
                $rootVars[$v[1]] = $v[2];
            }
            continue;
        }
        $sels = array_filter(array_map('trim', explode(',', $head)), 'selectorUsed');
        if ($sels) {
            $out .= implode(', ', $sels) . '{' . trim($body) . "}\n";
            if (preg_match_all('/animation(?:-name)?\s*:\s*([^;]+)/i', $body, $am)) {
                foreach ($am[1] as $decl) {
                    foreach (preg_split('/[\s,]+/', $decl) as $tok) {
                        $keyframesWanted[$tok] = true;
                    }
                }
            }
        }
    }
    return $out;
}
$pos = 0;
$kept = purge($css, $pos, strlen($css));

// Variables referenced by kept rules but defined on :root
preg_match_all('/var\((--[\w-]+)/', $kept, $vr);
$vars = '';
foreach (array_unique($vr[1]) as $v) {
    if (isset($rootVars[$v])) {
        $vars .= "  $v: {$rootVars[$v]};\n";
    }
}
$frames = '';
foreach ($keyframes as $kname => $k) {
    if (isset($keyframesWanted[$kname])) {
        $frames .= $k . "\n";
    }
}
$fonts = '';
foreach ($fontFaces as $f) {
    if (preg_match('/font-family:\s*["\']?(boxicons|Flaticon)/i', $f) && (isset($used['bx']) || isset($used['bxs']) || preg_grep('/^flaticon-/', array_keys($used)))) {
        $fonts .= $f . "\n";
    }
}
$cssOut = "/* Page \"$name\": rules from site-pack/html/" . basename($snapshot) . " used by $tplName.tpl (tools/site-page.php). */\n"
    . $fonts . ($vars ? ":root{\n$vars}\n" : '') . $kept . $frames;
$cssOut = mapAssets($cssOut);
$cssOut = str_replace("\x01SITEASSET\x01", '../../site-assets/', $cssOut);
@mkdir("$theme/css/pages", 0777, true);
file_put_contents("$theme/css/pages/$name.css", $cssOut);

// ---------------------------------------------------------------- copy assets
$copied = 0;
$missing = [];
foreach (array_keys($assets) as $a) {
    $src = "$snapDir/assets/$a";
    $dst = "$theme/site-assets/$a";
    if (!is_file($src)) {
        $missing[] = $a;
        continue;
    }
    @mkdir(dirname($dst), 0777, true);
    if (!is_file($dst) || filesize($dst) !== filesize($src)) {
        copy($src, $dst);
        $copied++;
    }
}

printf("%s: %d strings, %d classes, css %d KB, %d assets copied%s\n", $name, count($strings), count($used),
    strlen($cssOut) / 1024, $copied, $missing ? ', missing: ' . implode(', ', $missing) : '');
