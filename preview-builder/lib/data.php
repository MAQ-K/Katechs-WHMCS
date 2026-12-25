<?php
/**
 * Sample WHMCS data for the preview.
 * Products, add-ons and domain prices are read from the spreadsheet,
 * so editing the spreadsheet and rebuilding updates the preview.
 */

const CYCLES = ['monthly', 'quarterly', 'semiannually', 'annually', 'biennially', 'triennially'];

/** Read every sheet of an .xlsx file into rows of [column letter => text]. */
function readXlsx(string $file): array
{
    $zip = new ZipArchive();
    if ($zip->open($file) !== true) {
        throw new RuntimeException("Cannot open spreadsheet: $file");
    }
    $shared = [];
    if (($xml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
        foreach (simplexml_load_string($xml)->si as $si) {
            $shared[] = cellText($si);
        }
    }
    $sheets = [];
    for ($i = 1; ($xml = $zip->getFromName("xl/worksheets/sheet$i.xml")) !== false; $i++) {
        $rows = [];
        foreach (simplexml_load_string($xml)->sheetData->row as $r) {
            $row = [];
            foreach ($r->c as $c) {
                $col = preg_replace('/\d+/', '', (string)$c['r']);
                $type = (string)$c['t'];
                if ($type === 'inlineStr') {
                    $row[$col] = cellText($c->is);
                } elseif ($type === 's') {
                    $row[$col] = $shared[(int)$c->v] ?? '';
                } else {
                    $row[$col] = (string)$c->v;
                }
            }
            $rows[(int)$r['r']] = $row;
        }
        $sheets[$i] = $rows;
    }
    $zip->close();
    return $sheets;
}

function cellText($node): string
{
    if (isset($node->r)) {
        $t = '';
        foreach ($node->r as $run) {
            $t .= (string)$run->t;
        }
        return $t;
    }
    return (string)$node->t;
}

function money($v): string
{
    return CURRENCY_PREFIX . number_format(round((float)$v, 2), 2) . CURRENCY_SUFFIX;
}

/** Turn a spreadsheet description (one feature per line) into the theme's feature list. */
function featureList(string $text): string
{
    $items = '';
    foreach (preg_split('/\r?\n/', trim($text)) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $icon = 'fas fa-check';
        if (preg_match('/^(✓|X)\s*/u', $line, $m)) {
            $icon = $m[1] === 'X' ? 'fas fa-times' : 'fas fa-check';
            $line = trim(mb_substr($line, mb_strlen($m[0])));
        }
        $items .= "<li><i class='$icon'></i> " . htmlspecialchars($line) . '</li>';
    }
    return "<ul class='list'>$items</ul>";
}

/** Products, grouped, from sheet 1 ("المنتجات"). */
function loadProducts(array $sheets): array
{
    $products = [];
    foreach ($sheets[1] as $rowNum => $r) {
        if ($rowNum < 5 || empty($r['C']) || empty($r['R'])) {
            continue;
        }
        $payType = $r['G'] ?? '';
        $pricing = [];
        $cyclesCols = ['monthly' => 'H', 'quarterly' => 'I', 'semiannually' => 'J', 'annually' => 'K', 'biennially' => 'L', 'triennially' => 'M'];
        foreach ($cyclesCols as $cycle => $col) {
            if (($r[$col] ?? '') !== '') {
                $pricing[$cycle] = (float)$r[$col];
            }
        }
        $onetime = ($r['N'] ?? '') !== '' ? (float)$r['N'] : null;
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $r['E'] ?? ''))));
        $products[] = [
            'pid' => (int)$r['R'],
            'group' => trim($r['B']),
            'name' => trim($r['C']),
            'name_ar' => trim($r['D'] ?? ''),
            'description' => trim($r['E'] ?? ''),
            'description_ar' => trim($r['F'] ?? ''),
            'paytype' => $payType === 'مرة واحدة' ? 'onetime' : ($payType === 'مجاني' ? 'free' : 'recurring'),
            'pricing' => $pricing,
            'onetime' => $onetime,
            'freedomain' => ($r['O'] ?? '') === 'نعم',
            'hidden' => ($r['P'] ?? '') === 'مخفي',
            'source' => $r['Q'] ?? '',
            'tagline' => trim(preg_replace('/^(✓|X)\s*/u', '', $lines[0] ?? '')),
        ];
    }
    return $products;
}

/** Add-ons from sheet 2. */
function loadAddons(array $sheets): array
{
    $addons = [];
    foreach ($sheets[2] as $rowNum => $r) {
        if ($rowNum < 5 || empty($r['B'])) {
            continue;
        }
        $addons[] = [
            'id' => (int)($r['M'] ?? 0),
            'name' => trim($r['B']),
            'description' => trim($r['C'] ?? ''),
            'annually' => ($r['H'] ?? '') !== '' ? (float)$r['H'] : null,
            'monthly' => ($r['E'] ?? '') !== '' ? (float)$r['E'] : null,
            'onetime' => ($r['K'] ?? '') !== '' ? (float)$r['K'] : null,
            'products' => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $r['L'] ?? '')))),
        ];
    }
    return $addons;
}

/** Domain prices from sheet 3. */
function loadTlds(array $sheets): array
{
    $tlds = [];
    foreach ($sheets[3] as $rowNum => $r) {
        if ($rowNum < 5 || empty($r['B'])) {
            continue;
        }
        $tlds[] = [
            'tld' => ltrim(trim($r['B']), '.'),
            'register' => (float)$r['C'],
            'transfer' => (float)$r['D'],
            'renew' => (float)$r['E'],
        ];
    }
    return $tlds;
}

/**
 * The structure HostX's page class (encoded) gives to the pricing blocks:
 * productsData, productsDataCycles and productsDataCount.
 */
function pricingBlockData(array $products, string $group): array
{
    $list = array_values(array_filter($products, fn($p) => $p['group'] === $group && !$p['hidden']));
    $cycles = array_fill_keys(array_merge(CYCLES, ['onetime', 'free']), false);
    $data = [];
    foreach ($list as $p) {
        $pricing = [];
        if ($p['paytype'] === 'onetime') {
            $cycles['onetime'] = true;
            // WHMCS keeps one-time prices in the monthly column.
            $pricing['monthly'] = ['price' => money($p['onetime']), 'cycleHasConfig' => '0', 'strikedPrice' => null];
            $pricing['onetime'] = ['price' => money($p['onetime']), 'cycleHasConfig' => '0', 'strikedPrice' => null];
        } elseif ($p['paytype'] === 'free') {
            $cycles['free'] = true;
            $pricing['free'] = ['price' => 'Free', 'cycleHasConfig' => '0', 'strikedPrice' => null];
        } else {
            foreach ($p['pricing'] as $cycle => $amount) {
                $cycles[$cycle] = true;
                $pricing[$cycle] = ['price' => money($amount), 'cycleHasConfig' => '0', 'strikedPrice' => null];
            }
        }
        $data[] = [
            'pid' => $p['pid'],
            'name' => $p['name'],
            'customDescription' => [
                'pHeadSortDesc' => htmlspecialchars($p['tagline']),
                'pDescription' => featureList($p['description']),
                'pFootCaption' => $p['freedomain'] ? 'Free domain included' : '',
                'pFootSortDesc' => '',
            ],
            'pricing' => $pricing,
        ];
    }
    $cycles['pricing'] = ['onetime' => $cycles['onetime'], 'free' => $cycles['free']];
    return [
        'pageHaveProductData' => $data ? 'yes' : 'no',
        'productsData' => $data,
        'productsDataCycles' => $cycles,
        'productsDataCount' => (string)count($data),
    ];
}

/** Lowest price of a group, for "starting from" boxes. */
function startingPrice(array $products, string $group): array
{
    $best = null;
    $label = '';
    foreach ($products as $p) {
        if ($p['group'] !== $group || $p['hidden']) {
            continue;
        }
        if ($p['paytype'] === 'onetime') {
            $v = $p['onetime'];
            $l = ' one time';
        } else {
            $v = $p['pricing']['annually'] ?? reset($p['pricing']);
            $l = isset($p['pricing']['annually']) ? '/yr' : '';
        }
        if ($v !== null && ($best === null || $v < $best)) {
            $best = $v;
            $label = $l;
        }
    }
    return ['value' => $best, 'label' => $label];
}

/** The 4 homepage pricing boxes (HostX "home page products" setting). */
function homePageProducts(array $products, array $config): array
{
    $out = [];
    foreach ($config as $box) {
        $start = startingPrice($products, $box['group']);
        $out[] = [
            'pHomeServiceName' => $box['title'],
            'pHomeHeadSortDesc' => $box['tag'],
            'pHomePriceHasConfig' => '1',
            'pHomePrice' => $start['value'] !== null ? money($start['value']) . '<span>' . $start['label'] . '</span>' : '',
            'pHomePriceHasStriked' => null,
            'pHomeDescription' => $box['description'],
            'pHomeFootCaption' => $box['caption'] ?? '',
            'pHomeFootSortDesc' => $box['note'] ?? '',
            'pHomeLink' => $box['link'],
            'pHomeButtonName' => $box['button'] ?? 'Get Started',
        ];
    }
    return $out;
}

/** TLD data in the shape HostX's hooks provide ($tld_data). */
function tldData(array $tlds): array
{
    $items = [];
    foreach ($tlds as $t) {
        $items[] = (object)[
            'tld_id' => $t['tld'],
            'register' => money($t['register']),
            'transfer' => money($t['transfer']),
            'renew' => money($t['renew']),
        ];
    }
    return [
        'currency_formate' => CURRENCY_PREFIX,
        'tld_count_on_menu' => count($items),
        'show_on_menu' => $items,
        'show_on_home' => $items,
        'show_on_domain' => $items,
        'show_on_domain_companys' => $items,
        'show_on_price_table' => $items,
        'hot_tld_for_sale' => $items,
        'tld_for_sale' => $items,
        'tld_for_new' => $items,
    ];
}

/** Top menu from HostX's default menu file, keeping only enabled items. */
function topMenus(string $jsonFile): array
{
    $menus = json_decode(file_get_contents($jsonFile), true) ?: [];
    $clean = function (array $items) use (&$clean) {
        $out = [];
        foreach ($items as $item) {
            if (($item['status'] ?? '1') !== '1') {
                continue;
            }
            foreach (['submenu', 'childsubmenu'] as $k) {
                if (isset($item[$k])) {
                    $item[$k] = $clean($item[$k]);
                }
            }
            $out[] = $item;
        }
        return $out;
    };
    return $clean($menus);
}

/**
 * Plan cards for the Katechs pages: visible products of one group, in the language being built.
 * features: [['text' => ..., 'no' => bool]] from the description lines (lines starting with X are "not included").
 */
function samplePlans(array $products, string $group, int $max = 3): array
{
    $ar = defined('BUILD_LANG') && BUILD_LANG === 'arabic';
    $out = [];
    foreach ($products as $p) {
        if ($p['group'] !== $group || $p['hidden']) {
            continue;
        }
        $desc = $ar && $p['description_ar'] !== '' ? $p['description_ar'] : $p['description'];
        $features = [];
        foreach (preg_split('/\r?\n/', trim($desc)) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $no = (bool)preg_match('/^X\s*/u', $line);
            $features[] = ['text' => trim(preg_replace('/^(✓|X)\s*/u', '', $line)), 'no' => $no];
        }
        $prices = [];
        foreach ($p['pricing'] as $cycle => $amount) {
            $prices[$cycle] = money($amount);
        }
        if ($p['onetime'] !== null) {
            $prices['onetime'] = money($p['onetime']);
        }
        // Main price shown on the card: yearly if offered, else the first cycle, else one-time.
        $cycle = isset($p['pricing']['annually']) ? 'annually' : (array_key_first($p['pricing']) ?? ($p['onetime'] !== null ? 'onetime' : 'free'));
        $value = $cycle === 'onetime' ? $p['onetime'] : ($p['pricing'][$cycle] ?? 0);
        $out[] = [
            'pid' => $p['pid'],
            'cycle' => $cycle,
            'amount' => number_format((float)$value, 2),
            'monthly' => $cycle === 'annually' ? number_format($value / 12, 2) : '',
            'name' => $ar && $p['name_ar'] !== '' ? $p['name_ar'] : $p['name'],
            'tagline' => '',
            'features' => $features,
            'prices' => $prices,
            'paytype' => $p['paytype'],
        ];
        if (count($out) >= $max) {
            break;
        }
    }
    return $out;
}
