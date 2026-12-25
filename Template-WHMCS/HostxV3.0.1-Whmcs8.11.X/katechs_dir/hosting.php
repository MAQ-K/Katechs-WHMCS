<?php
/**
 * Katechs: domains and hosting page (templates/katechs/k-hosting.tpl).
 * Plans come from the "Shared Hosting" product group; see includes/hooks/katechs.php.
 */

use WHMCS\ClientArea;

define('CLIENTAREA', true);
require __DIR__ . '/init.php';

$ca = new ClientArea();
$ca->setPageTitle(Lang::trans('katechs.nav.hosting'));
$ca->addToBreadCrumb('index.php', Lang::trans('globalsystemname'));
$ca->addToBreadCrumb('hosting.php', Lang::trans('katechs.nav.hosting'));
$ca->initPage();

$ca->assign('kFullWidth', true);
$ca->assign('kPageCss', 'pages/hosting.css');
$ca->assign('kActive', 'hosting');
$ca->assign('kPlans', function_exists('katechs_plans') ? katechs_plans('Shared Hosting', 3) : []);

$ca->setTemplate('k-hosting');
$ca->output();
