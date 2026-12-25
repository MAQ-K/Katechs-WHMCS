<?php
// Print CSS rules from a site-pack snapshot whose selector matches a regex: php cssgrep.php file.html 'regex' [maxRules]
[$_, $file, $re] = $argv; $max = (int)($argv[3] ?? 200);
$h = file_get_contents($file);
preg_match('#<style[^>]*>(.*?)</style>#s', $h, $m);
$css = $m[1];
// walk blocks with depth so @media context is shown
$len = strlen($css); $i = 0; $ctx = []; $buf = ''; $n = 0;
while ($i < $len) {
    $c = $css[$i];
    if ($c === '{') {
        $sel = trim($buf); $buf = '';
        if ($sel !== '' && $sel[0] === '@' && !preg_match('/^@(font-face|keyframes|-webkit-keyframes|page)/', $sel)) { $ctx[] = $sel; $i++; continue; }
        $depth = 1; $j = $i + 1;
        while ($j < $len && $depth) { if ($css[$j] === '{') $depth++; elseif ($css[$j] === '}') $depth--; $j++; }
        $body = substr($css, $i + 1, $j - $i - 2);
        if (preg_match("~$re~", $sel)) { echo ($ctx ? implode(' ', $ctx) . ' ' : ''), preg_replace('/\s+/', ' ', $sel), ' { ', preg_replace('/\s+/', ' ', trim($body)), " }\n"; if (++$n >= $max) exit; }
        $i = $j; continue;
    }
    if ($c === '}') { array_pop($ctx); $buf = ''; $i++; continue; }
    $buf .= $c; $i++;
}
