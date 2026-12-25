<?php
/**
 * Sample client-area data: one logged-in client with services, domains, invoices and tickets,
 * built from the real products in the spreadsheet.
 */

function sampleClient(): array
{
    return [
        'id' => 1, 'userid' => 1,
        'firstname' => 'Ahmed', 'lastname' => 'Hassan', 'fullname' => 'Ahmed Hassan',
        'companyname' => 'Example Co.', 'email' => 'ahmed@example.com',
        'address1' => '12 Tahrir Street', 'address2' => '', 'city' => 'Cairo', 'state' => 'Cairo',
        'postcode' => '11511', 'country' => 'EG', 'countryname' => 'Egypt',
        'phonenumber' => '+20.1001234567', 'tax_id' => '', 'credit' => '0.00',
        'language' => 'english', 'currency' => 1,
    ];
}

function clientObject(): PreviewMock
{
    $c = sampleClient();
    return new PreviewMock($c + [
        'fullName' => $c['fullname'], 'firstName' => $c['firstname'], 'lastName' => $c['lastname'],
        'companyName' => $c['companyname'], 'emailVerified' => true,
        'needsToCompleteEmailVerification' => false, 'hasTwoFactorAuthEnabled' => false,
        'hasSecurityQuestion' => false, '__toString' => $c['fullname'],
    ]);
}

function sampleServices(array $products): array
{
    $pick = function (string $name) use ($products) {
        foreach ($products as $p) {
            if ($p['name'] === $name) {
                return $p;
            }
        }
        return null;
    };
    $rows = [
        ['id' => 1, 'p' => $pick('Silver hosting'), 'domain' => 'example.com', 'status' => 'Active', 'cycle' => 'annually', 'due' => '2027-03-15'],
        ['id' => 2, 'p' => $pick('VPS 1'), 'domain' => 'server1.example.com', 'status' => 'Active', 'cycle' => 'annually', 'due' => '2027-06-01'],
        ['id' => 3, 'p' => $pick('Business Plan'), 'domain' => 'shop.example.com', 'status' => 'Pending', 'cycle' => 'annually', 'due' => '2027-01-10'],
    ];
    $out = [];
    foreach ($rows as $r) {
        if (!$r['p']) {
            continue;
        }
        $amount = $r['p']['pricing'][$r['cycle']] ?? 0;
        $out[] = [
            'id' => $r['id'], 'product' => $r['p']['name'], 'groupname' => $r['p']['group'], 'pid' => $r['p']['pid'],
            'domain' => $r['domain'], 'status' => $r['status'], 'rawstatus' => strtolower($r['status']),
            'statustext' => $r['status'], 'statusClass' => strtolower($r['status']),
            'isActive' => $r['status'] === 'Active',
            'billingcycle' => ucfirst($r['cycle']), 'amount' => (new PreviewPrice($amount))->toFull(), 'amountnum' => $amount,
            'nextduedate' => date('d/m/Y', strtotime($r['due'])), 'normalisedNextDueDate' => $r['due'],
            'regdate' => '15/03/2026', 'sslStatus' => $r['status'] === 'Active' ? sslStatus($r['domain']) : null,
        ];
    }
    return $out;
}

function sampleDomains(): array
{
    $rows = [
        ['id' => 1, 'domain' => 'example.com', 'reg' => '2025-03-15', 'due' => '2027-03-15', 'status' => 'Active'],
        ['id' => 2, 'domain' => 'example.net', 'reg' => '2025-05-02', 'due' => '2027-01-20', 'status' => 'Active'],
    ];
    $out = [];
    foreach ($rows as $r) {
        $out[] = [
            'id' => $r['id'], 'domain' => $r['domain'], 'status' => $r['status'], 'statustext' => $r['status'],
            'statusClass' => strtolower($r['status']), 'isActive' => true, 'autorenew' => true, 'expiringSoon' => false,
            'registrationdate' => date('d/m/Y', strtotime($r['reg'])), 'normalisedRegistrationDate' => $r['reg'],
            'nextduedate' => date('d/m/Y', strtotime($r['due'])), 'normalisedNextDueDate' => $r['due'],
            'sslStatus' => sslStatus($r['domain']),
        ];
    }
    return $out;
}

function sampleInvoices(): array
{
    $rows = [
        ['id' => 5003, 'created' => '2026-12-20', 'due' => '2027-01-03', 'total' => 15.95, 'status' => 'Unpaid'],
        ['id' => 5002, 'created' => '2026-06-01', 'due' => '2026-06-01', 'total' => 599.00, 'status' => 'Paid'],
        ['id' => 5001, 'created' => '2026-03-15', 'due' => '2026-03-15', 'total' => 67.95, 'status' => 'Paid'],
    ];
    $out = [];
    foreach ($rows as $r) {
        $out[] = [
            'id' => $r['id'], 'invoicenum' => (string)$r['id'],
            'datecreated' => date('d/m/Y', strtotime($r['created'])), 'normalisedDateCreated' => $r['created'],
            'datedue' => date('d/m/Y', strtotime($r['due'])), 'normalisedDateDue' => $r['due'],
            'total' => (new PreviewPrice($r['total']))->toFull(), 'totalnum' => $r['total'],
            'status' => $r['status'], 'rawstatus' => strtolower($r['status']), 'statusClass' => strtolower($r['status']),
        ];
    }
    return $out;
}

function sampleTickets(): array
{
    return [
        ['id' => 1, 'tid' => '482913', 'c' => 'abc123', 'subject' => 'Help setting up my email account', 'department' => 'Technical Support',
            'status' => '<span class="label status status-answered">Answered</span>', 'statusClass' => 'answered', 'statusColor' => '#000000',
            'unread' => true, 'lastreply' => '24/12/2026 (14:20)', 'normalisedLastReply' => '2026-12-24 14:20:00', 'date' => '23/12/2026 (10:05)'],
        ['id' => 2, 'tid' => '371054', 'c' => 'def456', 'subject' => 'Question about VPS upgrade', 'department' => 'Sales',
            'status' => '<span class="label status status-closed">Closed</span>', 'statusClass' => 'closed', 'statusColor' => '#888888',
            'unread' => false, 'lastreply' => '10/11/2026 (09:12)', 'normalisedLastReply' => '2026-11-10 09:12:00', 'date' => '09/11/2026 (16:40)'],
    ];
}

/** HostX's client side menu, from its default menu file (side_menu.json). */
function sideMenuHostx(string $jsonFile, string $activeUrl): array
{
    $items = json_decode(file_get_contents($jsonFile), true) ?: [];
    // parent_id is the parent's position in the file (from 1); show_type 1 = logged-out only.
    $byParent = [];
    foreach ($items as $i => $item) {
        if (($item['status'] ?? '1') !== '1' || ($item['show_type'] ?? '0') === '1') {
            continue;
        }
        $item['id'] = (string)($i + 1);
        $byParent[(string)($item['parent_id'] ?? '0')][] = $item;
    }
    foreach ($byParent as &$list) {
        usort($list, fn($a, $b) => (int)$a['sort_order'] <=> (int)$b['sort_order']);
    }
    unset($list);
    $make = function (array $item, array $children = []) use ($activeUrl) {
        $icon = $item['icon'] ?? '';
        if ($icon !== '' && !str_contains($icon, ' ')) {
            $icon = 'fas ' . $icon;
        }
        return (object)[
            'name' => $item['name'], 'url' => $item['url'] ?? '#', 'icon' => $icon, 'class' => '',
            'is_third_party' => '0', 'open_new_tab' => '0',
            'activeClass' => ($item['url'] ?? '') === $activeUrl,
            'submenus' => $children,
        ];
    };
    $out = [];
    foreach ($byParent['0'] ?? [] as $item) {
        $kids = [];
        foreach ($byParent[$item['id']] ?? [] as $child) {
            $kids[] = $make($child);
        }
        $out[] = $make($item, $kids);
    }
    return $out;
}

/** Account menu shown to a logged-in client. */
function loggedInSecondaryNavbar(): PreviewMenuItem
{
    return new PreviewMenuItem('Secondary Navbar', ['children' => [
        'Account' => ['label' => 'Hello, Ahmed!', 'uri' => '#', 'children' => [
            'Edit Account Details' => ['label' => 'Edit Account Details', 'uri' => '/clientarea.php?action=details'],
            'Contacts/Sub-Accounts' => ['label' => 'Contacts', 'uri' => '/clientarea.php?action=contacts'],
            'Change Password' => ['label' => 'Change Password', 'uri' => '/clientarea.php?action=changepw'],
            'Divider' => ['label' => '-----'],
            'Logout' => ['label' => 'Logout', 'uri' => '/logout.php'],
        ]],
    ]]);
}

/** Home page panels (WHMCS ClientAreaHomePagePanels). */
function homePanels(array $services, array $tickets, array $invoices): array
{
    $serviceChildren = [];
    foreach ($services as $s) {
        $serviceChildren['svc' . $s['id']] = [
            'label' => '<strong>' . $s['product'] . '</strong><br><span class="text-domain">' . $s['domain'] . '</span>',
            'uri' => '/clientarea.php?action=productdetails&id=' . $s['id'],
            'badge' => '<span class="label status-' . $s['statusClass'] . '">' . $s['status'] . '</span>',
        ];
    }
    $ticketChildren = [];
    foreach ($tickets as $t) {
        $ticketChildren['t' . $t['id']] = [
            'label' => '<strong>#' . $t['tid'] . ' - ' . $t['subject'] . '</strong><br><small>Last Updated: ' . $t['lastreply'] . '</small>',
            'uri' => '/viewticket.php?tid=' . $t['tid'] . '&c=' . $t['c'],
        ];
    }
    $unpaid = array_values(array_filter($invoices, fn($i) => $i['status'] === 'Unpaid'));
    return [
        new PreviewMenuItem('Unpaid Invoices', [
            'label' => 'Unpaid Invoices', 'icon' => 'fa-calculator', 'order' => 10,
            'extras' => ['color' => 'red', 'btn-link' => '/clientarea.php?action=invoices', 'btn-text' => 'Pay Now', 'btn-icon' => 'fas fa-arrow-right'],
            'bodyHtml' => '<p>You have ' . count($unpaid) . ' unpaid invoice(s) with a total balance due of '
                . ($unpaid ? $unpaid[0]['total'] : money(0)) . '. Pay them early for peace of mind.</p>',
        ]),
        new PreviewMenuItem('Active Products/Services', [
            'label' => 'Your Active Products/Services', 'icon' => 'fa-cube', 'order' => 20,
            'extras' => ['color' => 'gold', 'btn-link' => '/clientarea.php?action=services', 'btn-text' => 'My Services', 'btn-icon' => 'fas fa-plus'],
            'children' => $serviceChildren,
        ]),
        new PreviewMenuItem('Recent Support Tickets', [
            'label' => 'Recent Support Tickets', 'icon' => 'fa-comments', 'order' => 30,
            'extras' => ['color' => 'blue', 'btn-link' => '/submitticket.php', 'btn-text' => 'Open New Ticket', 'btn-icon' => 'fas fa-plus'],
            'children' => $ticketChildren,
        ]),
        new PreviewMenuItem('Register a New Domain', [
            'label' => 'Register a New Domain', 'icon' => 'fa-globe', 'order' => 40,
            'extras' => ['color' => 'emerald'],
            'bodyHtml' => '<form method="post" action="/cart.php?a=add&domain=register"><div class="input-group"><input type="text" name="query" class="form-control" placeholder="example.com"><div class="input-group-append"><button class="btn btn-success" type="submit">Register</button></div></div></form>',
        ]),
    ];
}

/** Client sidebar ("Your Info" + shortcuts), like WHMCS's default. */
function clientSidebar(): PreviewMenuItem
{
    $c = sampleClient();
    return new PreviewMenuItem('Primary Sidebar', ['children' => [
        'Client Details' => [
            'label' => 'Your Info', 'icon' => 'fa-user',
            'bodyHtml' => '<strong>' . $c['fullname'] . '</strong><em>' . $c['companyname'] . '</em><p>' . $c['address1'] . '<br>' . $c['city'] . ', ' . $c['state'] . ', ' . $c['postcode'] . '<br>' . $c['countryname'] . '</p>',
            'footerHtml' => '<a href="/clientarea.php?action=details" class="btn btn-success btn-sm btn-block"><i class="fas fa-pencil-alt"></i> Update</a>',
        ],
        'Client Shortcuts' => [
            'label' => 'Shortcuts', 'icon' => 'fa-bookmark',
            'children' => [
                'Order New Services' => ['label' => 'Order New Services', 'uri' => '/cart.php', 'icon' => 'fa-shopping-cart fa-fw'],
                'Register New Domain' => ['label' => 'Register a New Domain', 'uri' => '/cart.php?a=add&domain=register', 'icon' => 'fa-globe fa-fw'],
                'Logout' => ['label' => 'Logout', 'uri' => '/logout.php', 'icon' => 'fa-arrow-left fa-fw'],
            ],
        ],
    ]]);
}

/** WHMCS SSL status object for a domain (sample: valid certificate). */
function sslStatus(string $domain): PreviewMock
{
    return new PreviewMock([
        'imagePath' => '/assets/img/ssl/ssl-active.png',
        'tooltipContent' => 'SSL certificate active for ' . $domain,
        'class' => 'ssl-active', 'active' => true, 'expiryDate' => '15/03/2027',
    ]);
}
