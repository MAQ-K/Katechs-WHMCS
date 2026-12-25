<?php
/**
 * Sample data for the order form (cart) pages, in the shape WHMCS's cart.php gives the templates.
 */

const CYCLE_LABELS = [
    'monthly' => 'Monthly', 'quarterly' => 'Quarterly', 'semiannually' => 'Semi-Annually',
    'annually' => 'Annually', 'biennially' => 'Biennially', 'triennially' => 'Triennially',
];

/** Product groups shown in the store (visible ones only), with a group id and icon. */
function storeGroups(array $products): array
{
    $icons = [
        'Shared Hosting' => 'share_hosting.png',
        'Wordpress Hosting' => 'wordpress-hosting.png',
        'VPS Server Plans' => 'vps_server.png',
        'Website Design' => 'website_builder.png',
    ];
    $groups = [];
    $gid = 1;
    foreach ($products as $p) {
        if ($p['hidden'] || isset($groups[$p['group']])) {
            continue;
        }
        $groups[$p['group']] = (object)[
            'id' => $gid++,
            'name' => $p['group'],
            'icon' => $icons[$p['group']] ?? 'default_icon.jpg',
        ];
    }
    return $groups;
}

function productDescriptionHtml(string $text): string
{
    return nl2br(htmlspecialchars(trim($text)), false);
}

/** $pricing for one product, like WHMCS's getPricingInfo(). */
function productPricing(array $p): array
{
    if ($p['paytype'] === 'onetime') {
        $price = new PreviewPrice($p['onetime'], 'onetime');
        return [
            'type' => 'onetime',
            'hasconfigoptions' => false,
            'onetime' => $price->toFull() . ' One Time',
            'minprice' => ['price' => $price, 'cycle' => 'onetime', 'simple' => $price->toPrefixed(), 'setupFee' => null],
            'rawpricing' => ['onetime' => number_format($p['onetime'], 2)],
            'cycles' => ['onetime' => $price->toFull()],
        ];
    }
    if ($p['paytype'] === 'free') {
        return [
            'type' => 'free', 'hasconfigoptions' => false,
            'minprice' => ['price' => new PreviewPrice(0), 'cycle' => 'free', 'simple' => 'Free', 'setupFee' => null],
            'rawpricing' => [], 'cycles' => [],
        ];
    }
    $out = ['type' => 'recurring', 'hasconfigoptions' => false, 'rawpricing' => [], 'cycles' => []];
    $min = null;
    foreach ($p['pricing'] as $cycle => $amount) {
        $price = new PreviewPrice($amount, $cycle);
        $out[$cycle] = $price->toFull() . ' ' . CYCLE_LABELS[$cycle];
        $out['rawpricing'][$cycle] = number_format($amount, 2);
        $out['cycles'][$cycle] = $price->toFull();
        if ($min === null) {
            $min = ['price' => $price, 'cycle' => $cycle, 'simple' => $price->toPrefixed(), 'setupFee' => null];
        }
    }
    $out['minprice'] = $min;
    return $out;
}

/** Variables for cart.php?gid=N (product list). */
function cartProductsVars(array $products, array $groups, object $group): array
{
    $list = [];
    $custom = [];
    foreach ($products as $p) {
        if ($p['group'] !== $group->name || $p['hidden']) {
            continue;
        }
        $pricing = productPricing($p);
        $list[] = [
            'pid' => $p['pid'],
            'bid' => 0,
            'gid' => $group->id,
            'name' => $p['name'],
            'description' => productDescriptionHtml($p['description']),
            'featuresdesc' => productDescriptionHtml($p['description']),
            'features' => [],
            'pricing' => $pricing,
            'displayprice' => '',
            'qty' => 0,
            'stockControlEnabled' => false,
            'isFeatured' => false,
            'productUrl' => '/cart.php?a=add&pid=' . $p['pid'],
            'hasRecommendations' => false,
        ];
        $lines = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $p['description']))));
        $custom[$p['pid']] = [
            'pHeadSortDesc' => $p['tagline'],
            'pFootCaption' => $p['freedomain'] ? 'Free domain included' : '',
            'pFootSortDesc' => '',
        ];
    }
    return [
        'products' => $list,
        'gid' => $group->id,
        'groupname' => $group->name,
        'productGroup' => ['id' => $group->id, 'name' => $group->name, 'headline' => '', 'tagline' => ''],
        'groupCats' => array_values($groups),
        'totalNoOffProductGroups' => count($groups),
        'customDescripti' => $custom,
        'hasStrikedData' => [],
        'allowDomainRegister' => 'on',
        'allowDomainTransfer' => 'on',
        'registerdomainenabled' => true,
        'transferdomainenabled' => true,
    ];
}

/** Variables for cart.php?a=add&pid=N (configure product). */
function cartConfigureVars(array $p, object $group, array $addons): array
{
    $pricing = productPricing($p);
    $productAddons = [];
    foreach ($addons as $a) {
        if (!in_array($p['name'], $a['products'], true)) {
            continue;
        }
        $price = $a['annually'] ?? $a['monthly'] ?? $a['onetime'];
        $cycle = $a['annually'] !== null ? 'Annually' : ($a['monthly'] !== null ? 'Monthly' : 'One Time');
        $productAddons[] = [
            'id' => $a['id'],
            'name' => $a['name'],
            'description' => htmlspecialchars(mb_strimwidth($a['description'], 0, 160, '...')),
            'pricing' => money($price) . ' ' . $cycle,
            'status' => false,
        ];
    }
    $isServer = $p['group'] === 'VPS Server Plans';
    $cycle = $pricing['minprice']['cycle'] ?? 'annually';
    return [
        'productinfo' => [
            'pid' => $p['pid'], 'gid' => $group->id, 'name' => $p['name'], 'groupname' => $group->name,
            'description' => productDescriptionHtml($p['description']), 'type' => $isServer ? 'server' : 'hostingaccount',
        ],
        'pricing' => $pricing,
        'billingcycle' => $cycle,
        'configurableoptions' => [],
        'customfields' => [],
        'addons' => $productAddons,
        'metrics' => [],
        'server' => ['hostname' => '', 'ns1prefix' => 'ns1', 'ns2prefix' => 'ns2', 'rootpw' => ''],
        'i' => 0,
        'editconfig' => false,
        'domain' => '',
        'gid' => $group->id,
        'addonsPromoOutput' => [],
        'productRecommendations' => [],
    ];
}

/** Sample cart contents used by the cart, checkout and complete pages. */
function sampleCart(array $products): array
{
    $first = null;
    foreach ($products as $p) {
        if ($p['group'] === 'Shared Hosting' && !$p['hidden']) {
            $first = $p;
            break;
        }
    }
    $hostingPrice = new PreviewPrice($first['pricing']['annually'] ?? 0);
    $domainPrice = new PreviewPrice(15.00);
    $total = new PreviewPrice($hostingPrice->value + $domainPrice->value);
    return [
        'products' => [[
            'productinfo' => ['pid' => $first['pid'], 'name' => $first['name'], 'groupname' => $first['group'], 'gid' => 1],
            'billingcycle' => 'annually',
            'billingcyclefriendly' => 'Annually',
            'pricing' => [
                'totalTodayExcludingTaxSetup' => $hostingPrice->toFull(),
                'totaltoday' => $hostingPrice,
                'recurringexcltax' => ['annually' => $hostingPrice],
                'productonlysetup' => null,
            ],
            'domain' => 'example.com',
            'configoptions' => [],
            'addons' => [],
            'allowqty' => false,
            'qty' => 1,
            'proratadate' => '',
        ]],
        'domains' => [[
            'type' => 'register',
            'domain' => 'example.com',
            'regperiod' => 1,
            'yearsLanguage' => 'Year/s',
            'shortRenewalYearsLanguage' => '/yr',
            'price' => $domainPrice->toFull(),
            'renewprice' => new PreviewPrice(15.95),
            'pricing' => [1 => ['register' => $domainPrice->toFull()]],
            'dnsmanagement' => false, 'emailforwarding' => false, 'idprotection' => false,
        ]],
        'addons' => [],
        'renewals' => [],
        'upgrades' => [],
        'cartitems' => 2,
        'cartitemcount' => 2,
        'subtotal' => $total,
        'total' => $total,
        'rawtotal' => $total->toNumeric(),
        'discount' => '',
        'taxrate' => 0,
        'taxrate2' => 0,
        'taxtotal' => '',
        'taxtotal2' => '',
        'taxenabled' => false,
        'totalrecurringannually' => (new PreviewPrice($hostingPrice->value + 15.95))->toFull(),
        'totalrecurringmonthly' => '', 'totalrecurringquarterly' => '', 'totalrecurringsemiannually' => '',
        'totalrecurringbiennially' => '', 'totalrecurringtriennially' => '',
        'promotioncode' => '',
        'bundlewarnings' => [],
        'hookOutput' => [],
        'gatewaysoutput' => [],
        'expressCheckoutButtons' => '',
        'showqtyoptions' => false,
        'showAddonQtyOptions' => false,
        'showUpgradeQtyOptions' => false,
        'checkoutButton' => '',
        'countries' => ['EG' => 'Egypt', 'SA' => 'Saudi Arabia', 'AE' => 'United Arab Emirates', 'US' => 'United States'],
        'defaultcountry' => 'EG',
        'countrylabel' => 'Country',
        'gateways' => [
            ['sysname' => 'paypal', 'name' => 'PayPal', 'type' => 'Invoices', 'payment_type' => 'Invoices', 'uses_remote_inputs' => false, 'show_local_cards' => false],
            ['sysname' => 'banktransfer', 'name' => 'Bank Transfer', 'type' => 'Invoices', 'payment_type' => 'Invoices', 'uses_remote_inputs' => false, 'show_local_cards' => false],
        ],
        'selectedgateway' => 'paypal',
        'selectedgatewaytype' => 'Invoices',
        'accepttos' => true,
        'tosurl' => '/terms-and-conditions.php',
        'shownotesfield' => true,
        'orderNotes' => '',
        'custtype' => 'new',
        'accounts' => [],
        'securityquestions' => [],
        'domainsinorder' => true,
        'domaincontacts' => [],
        'creditBalance' => new PreviewPrice(0),
        'canUseCreditOnCheckout' => false,
        'applyCredit' => false,
        'showMarketingEmailOptIn' => true,
        'marketingEmailOptInMessage' => 'We would like to send you occasional news, information and special offers by email.',
        'marketingEmailOptIn' => false,
        'pwStrengthErrorThreshold' => 50,
        'pwStrengthWarningThreshold' => 75,
        'supportedCardTypes' => '',
        'inExpressCheckout' => false,
        'servedOverSsl' => true,
        'ipaddress' => '127.0.0.1',
        'remote_auth_prelinked' => false,
        'showTaxIdField' => false,
    ];
}

/** Variables for the domain register / transfer pages. */
function cartDomainVars(array $tlds): array
{
    $featured = [];
    $pricing = [];
    foreach ($tlds as $t) {
        $tld = '.' . $t['tld'];
        // WHMCS keys this list by extension without the dot, with Price objects per year.
        $pricing[$t['tld']] = [
            'tld' => $tld, 'tldNoDots' => $t['tld'], 'group' => '', 'groupDisplayName' => '',
            'register' => [1 => new PreviewPrice($t['register'])],
            'transfer' => [1 => new PreviewPrice($t['transfer'])],
            'renew' => [1 => new PreviewPrice($t['renew'])],
            'categories' => ['Popular'],
            'period' => 1,
        ];
        $featured[] = [
            'tld' => $tld, 'tldNoDots' => $t['tld'], 'period' => 1,
            'register' => new PreviewPrice($t['register']),
            'image' => '',
        ];
    }
    return [
        'featuredTlds' => $featured,
        'spotlightTlds' => [],
        'pricing' => ['pricing' => $pricing, 'categoriesWithCounts' => ['Popular' => count($pricing)]],
        'categoriesWithCounts' => ['Popular' => count($pricing)],
        'lookupTerm' => '',
        'domainTransferEnabled' => true,
        'showSuggestionsContainer' => false,
        'idnLanguages' => [],
        'captchaForm' => 'domainChecker',
        'invalid' => false,
        'allowDomainRegister' => 'on',
        'allowDomainTransfer' => 'on',
    ];
}

/** $producttotals for the order summary, one entry per billing cycle the product offers. */
function productSummaries(array $p): array
{
    $out = [];
    $cycles = $p['paytype'] === 'onetime' ? ['onetime' => $p['onetime']] : $p['pricing'];
    foreach ($cycles as $cycle => $amount) {
        $price = new PreviewPrice($amount);
        $label = $cycle === 'onetime' ? 'One Time' : CYCLE_LABELS[$cycle];
        $out[$cycle] = [
            'productinfo' => ['name' => $p['name'], 'groupname' => $p['group']],
            'allowqty' => false, 'qty' => 1,
            'configoptions' => [], 'addons' => [],
            'pricing' => [
                'baseprice' => $price->toFull(),
                'setup' => '',
                'recurring' => $cycle === 'onetime' ? '' : $price->toFull(),
                'recurringexcltax' => $cycle === 'onetime' ? [] : [$label => $price->toFull()],
                'totaltoday' => $price->toFull(),
                'tax1' => '', 'tax2' => '',
            ],
        ];
    }
    return $out;
}
