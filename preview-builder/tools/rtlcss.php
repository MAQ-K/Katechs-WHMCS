<?php
/**
 * Mirrors a left-to-right stylesheet for right-to-left pages (like the rtlcss tool).
 * Usage: php rtlcss.php input.css output.css
 *
 * Swaps left/right in property names and values, mirrors 4-value margin/padding/border
 * shorthands and border-radius, and flips direction. Rules marked with a
 * comment containing "rtl:ignore" are kept as they are.
 */

[$_, $in, $out] = $argv + [null, null, null];
if (!$in || !$out) {
    fwrite(STDERR, "usage: php rtlcss.php input.css output.css\n");
    exit(1);
}

function swapLR(string $s): string
{
    return strtr($s, ['left' => 'right', 'right' => 'left', 'Left' => 'Right', 'Right' => 'Left']);
}

function mirrorFour(string $value): string
{
    // Only plain space-separated values: "a b c d" -> "a d c b"
    if (str_contains($value, '(') || str_contains($value, ',')) {
        return $value;
    }
    $imp = '';
    if (preg_match('/\s*!important\s*$/i', $value, $m)) {
        $imp = $m[0];
        $value = substr($value, 0, -strlen($imp));
    }
    $p = preg_split('/\s+/', trim($value));
    if (count($p) === 4) {
        [$p[1], $p[3]] = [$p[3], $p[1]];
    }
    return implode(' ', $p) . $imp;
}

function mirrorRadius(string $value): string
{
    if (str_contains($value, '(')) {
        return $value;
    }
    $imp = '';
    if (preg_match('/\s*!important\s*$/i', $value, $m)) {
        $imp = $m[0];
        $value = substr($value, 0, -strlen($imp));
    }
    $halves = explode('/', $value);
    foreach ($halves as &$h) {
        $p = preg_split('/\s+/', trim($h));
        $p = match (count($p)) {
            2 => [$p[1], $p[0]],
            3 => [$p[1], $p[0], $p[1], $p[2]],
            4 => [$p[1], $p[0], $p[3], $p[2]],
            default => $p,
        };
        $h = implode(' ', $p);
    }
    return implode(' / ', $halves) . $imp;
}

function flipDecl(string $prop, string $value): array
{
    $lp = strtolower(trim($prop));
    $v = trim($value);
    if (str_contains($lp, 'left') || str_contains($lp, 'right')) {
        $lp = swapLR($lp);
    }
    switch ($lp) {
        case 'float':
        case 'clear':
        case 'text-align':
        case 'text-align-last':
        case 'caption-side':
            $v = preg_replace_callback('/\b(left|right)\b/', fn($m) => swapLR($m[1]), $v);
            break;
        case 'direction':
            $v = preg_replace_callback('/\b(ltr|rtl)\b/', fn($m) => $m[1] === 'ltr' ? 'rtl' : 'ltr', $v);
            break;
        case 'margin':
        case 'padding':
        case 'border-width':
        case 'border-color':
        case 'border-style':
        case 'inset':
            $v = mirrorFour($v);
            break;
        case 'border-radius':
            $v = mirrorRadius($v);
            break;
        case 'background-position':
        case 'background-position-x':
        case 'background':
        case 'transform-origin':
        case 'perspective-origin':
            $v = preg_replace_callback('/\b(left|right)\b/', fn($m) => swapLR($m[1]), $v);
            break;
        case 'cursor':
            $v = preg_replace_callback('/\b([ns]?)([ew])-resize\b/', fn($m) => $m[1] . ($m[2] === 'e' ? 'w' : 'e') . '-resize', $v);
            break;
    }
    return [$lp, $v];
}

$css = file_get_contents($in);
// Leave data: URIs alone while working (they can contain ; and :).
$keep = [];
$css = preg_replace_callback('/url\((?:[^()]|\([^()]*\))*\)/i', function ($m) use (&$keep) {
    $keep[] = $m[0];
    return "\x01" . (count($keep) - 1) . "\x02";
}, $css);

$css = preg_replace_callback('/([^{}]*)\{([^{}]*)\}/', function ($m) {
    $selector = $m[1];
    $body = $m[2];
    if (str_contains($selector, 'rtl:ignore') || preg_match('/@(-webkit-)?keyframes|@font-face/i', $selector)) {
        return $m[0];
    }
    $decls = [];
    foreach (explode(';', $body) as $d) {
        if (trim($d) === '') {
            continue;
        }
        $pos = strpos($d, ':');
        if ($pos === false) {
            $decls[] = $d;
            continue;
        }
        [$p, $v] = flipDecl(substr($d, 0, $pos), substr($d, $pos + 1));
        $decls[] = "$p:$v";
    }
    return $selector . '{' . implode(';', $decls) . '}';
}, $css);

$css = preg_replace_callback("/\x01(\d+)\x02/", fn($m) => $keep[(int)$m[1]], $css);
file_put_contents($out, "/* Mirrored for right-to-left by preview-builder/tools/rtlcss.php from " . basename($in) . " */\n" . $css);
echo "wrote $out (" . strlen($css) . " bytes)\n";
