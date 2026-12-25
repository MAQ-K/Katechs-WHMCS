<?php
/**
 * Katechs theme: data for the marketing pages.
 *
 * - katechs_plans($groupName, $max): plan cards from a product group (name, price in the visitor's
 *   currency, features from the description lines), in the visitor's language.
 * - Home page (index.php / homepage.tpl): page CSS + the plan tabs.
 * Root pages such as hosting.php call katechs_plans() directly.
 */

use WHMCS\Database\Capsule;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

if (!function_exists('katechs_plans')) {
    function katechs_plans($groupName, $max = 3)
    {
        $cycles = ['monthly', 'quarterly', 'semiannually', 'annually', 'biennially', 'triennially'];
        $currencyId = isset($_SESSION['currency']) ? (int)$_SESSION['currency'] : 0;
        if (!$currencyId && !empty($_SESSION['uid'])) {
            $currencyId = (int)Capsule::table('tblclients')->where('id', (int)$_SESSION['uid'])->value('currency');
        }
        if (!$currencyId) {
            $currencyId = (int)Capsule::table('tblcurrencies')->where('default', 1)->value('id');
        }
        $language = isset($_SESSION['Language']) ? $_SESSION['Language'] : null;

        $rows = Capsule::table('tblproducts as p')
            ->join('tblproductgroups as g', 'g.id', '=', 'p.gid')
            ->where('g.name', $groupName)
            ->where('p.hidden', 0)
            ->where('p.retired', 0)
            ->orderBy('p.order')->orderBy('p.id')
            ->limit($max)
            ->get(['p.id', 'p.name', 'p.description', 'p.paytype']);

        $out = [];
        foreach ($rows as $p) {
            $name = $p->name;
            $desc = $p->description;
            if (class_exists('\WHMCS\Product\Product')) {
                if (method_exists('\WHMCS\Product\Product', 'getProductName')) {
                    $name = \WHMCS\Product\Product::getProductName($p->id, $p->name, $language);
                }
                if (method_exists('\WHMCS\Product\Product', 'getProductDescription')) {
                    $desc = \WHMCS\Product\Product::getProductDescription($p->id, $p->description, $language);
                }
            }

            $features = [];
            foreach (preg_split('/\r?\n|<br\s*\/?>/i', trim(strip_tags($desc, '<br>'))) as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $no = (bool)preg_match('/^X\s*/u', $line);
                $features[] = ['text' => trim(preg_replace('/^(✓|X)\s*/u', '', $line)), 'no' => $no];
            }

            $price = Capsule::table('tblpricing')
                ->where('type', 'product')->where('relid', $p->id)->where('currency', $currencyId)->first();
            $cycle = 'free';
            $value = 0;
            if ($p->paytype === 'onetime') {
                $cycle = 'onetime';
                $value = $price ? (float)$price->monthly : 0;
            } elseif ($p->paytype === 'recurring' && $price) {
                // Card price: yearly if offered, else the first offered cycle
                if ((float)$price->annually >= 0) {
                    $cycle = 'annually';
                } else {
                    foreach ($cycles as $c) {
                        if ((float)$price->$c >= 0) {
                            $cycle = $c;
                            break;
                        }
                    }
                }
                $value = $cycle === 'free' ? 0 : (float)$price->$cycle;
            }

            $out[] = [
                'pid' => (int)$p->id,
                'cycle' => $cycle,
                'amount' => number_format($value, 2),
                'monthly' => $cycle === 'annually' ? number_format($value / 12, 2) : '',
                'name' => $name,
                'tagline' => '',
                'features' => $features,
                'paytype' => $p->paytype,
            ];
        }
        return $out;
    }
}

add_hook('ClientAreaPageHome', 1, function ($vars) {
    return [
        'kPageCss' => 'pages/home.css',
        'kPlanTabs' => [
            'design' => katechs_plans('Website Design', 3),
            'wordpress' => katechs_plans('Wordpress Hosting', 4),
        ],
    ];
});
