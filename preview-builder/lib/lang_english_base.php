<?php
/**
 * WHMCS core English strings used by the pages in the preview.
 * (WHMCS ships these in lang/english.php, which is not part of the theme package.)
 * The theme's own strings come from lang/overrides/english.php and win over these.
 */
$_LANG = [];
$_LANG['locale'] = 'en_GB';
$_LANG['globalsystemname'] = 'Portal Home';
$_LANG['startingfrom'] = 'Starting from';
$_LANG['orderpaymenttermmonthly'] = 'Monthly';
$_LANG['orderpaymenttermquarterly'] = 'Quarterly';
$_LANG['orderpaymenttermsemiannually'] = 'Semi-Annually';
$_LANG['orderpaymenttermannually'] = 'Annually';
$_LANG['orderpaymenttermbiennially'] = 'Biennially';
$_LANG['orderpaymenttermtriennially'] = 'Triennially';
$_LANG['orderpaymenttermonetime'] = 'One Time';
$_LANG['orderpaymenttermfreeaccount'] = 'Free';
$_LANG['orderfree'] = 'FREE!';
$_LANG['pricingCycleShort'] = [
    'monthly' => 'mo', 'quarterly' => 'qtr', 'semiannually' => 'semi-annual', 'annually' => 'yr', 'biennially' => '2 yrs', 'triennially' => '3 yrs',
];
$_LANG['pricingCycleLong'] = [
    'monthly' => 'Month', 'quarterly' => 'Quarter', 'semiannually' => 'Semi-Year', 'annually' => 'Year', 'biennially' => '2 Years', 'triennially' => '3 Years',
];
$_LANG['buyadomain'] = 'Buy a Domain';
$_LANG['domainsearch'] = 'Search';
$_LANG['domainsregister'] = 'Register';
$_LANG['domainstransfer'] = 'Transfer';
$_LANG['domainsrenew'] = 'Renew';
$_LANG['domainrenew'] = 'Renew Domain';
$_LANG['domaintransfer'] = 'Transfer Domain';
$_LANG['orderdomain'] = 'Domain';
$_LANG['contactname'] = 'Name';
$_LANG['readmore'] = 'Read More';
$_LANG['close'] = 'Close';
$_LANG['loading'] = 'Loading...';
$_LANG['submit'] = 'Submit';
$_LANG['apply'] = 'Apply';
$_LANG['cancel'] = 'Cancel';
$_LANG['back'] = 'Back';
$_LANG['chooselanguage'] = 'Choose language';
$_LANG['choosecurrency'] = 'Choose Currency';
$_LANG['notificationsnone'] = 'You have no notifications at this time.';
$_LANG['adminloggedin'] = 'You are currently logged in as an admin.';
$_LANG['returntoadminarea'] = 'Return to Admin Area';
$_LANG['adminmasqueradingasclient'] = 'You are currently masquerading as a client.';
$_LANG['logoutandreturntoadminarea'] = 'Logout & Return to Admin Area';
$_LANG['admin'] = ['returnToAdmin' => 'Return to Admin'];
$_LANG['markdown'] = ['title' => 'Markdown Guide', 'saved' => 'saved', 'saving' => 'autosaving'];
$_LANG['copyright'] = 'Copyright';
$_LANG['allrightsreserved'] = 'All Rights Reserved';
$_LANG['poweredby'] = 'Powered by';
$_LANG['login'] = 'Login';
$_LANG['logout'] = 'Logout';
$_LANG['register'] = 'Register';
$_LANG['cartitems'] = 'Items';
$_LANG['carttitle'] = 'Shopping Cart';
$_LANG['viewcart'] = 'View Cart';
$_LANG['checkout'] = 'Checkout';
$_LANG['ordernowbutton'] = 'Order Now';
$_LANG['addtocart'] = 'Add to Cart';
$_LANG['learnmore'] = 'Learn More';
$_LANG['home'] = 'Home';
$_LANG['search'] = 'Search';
$_LANG['contactus'] = 'Contact Us';
$_LANG['announcementstitle'] = 'Announcements';
$_LANG['knowledgebasetitle'] = 'Knowledgebase';
$_LANG['networkstatustitle'] = 'Network Status';
$_LANG['affiliatestitle'] = 'Affiliates';
$_LANG['clientareatitle'] = 'Client Area';
$_LANG['supportticketsopentickets'] = 'Open Tickets';
$_LANG['navservicesorder'] = 'Order New Services';
$_LANG['price'] = 'Price';
$_LANG['domainname'] = 'Domain Name';
$_LANG['domainprice'] = 'Domain Price';
$_LANG['domainregistration'] = 'Domain Registration';
$_LANG['domaintld'] = 'TLD';
$_LANG['domainsrenewalsnone'] = 'No domains are currently eligible for renewal.';
$_LANG['domaincheckerdomainexample'] = 'eg. example.com';
$_LANG['years'] = 'Years';
$_LANG['year'] = 'Year';
$_LANG['month'] = 'Month';
$_LANG['months'] = 'Months';
$_LANG['free'] = 'Free';
$_LANG['new'] = 'New';
$_LANG['hot'] = 'Hot';
$_LANG['sale'] = 'Sale';
$_LANG['domainCheckerSalesGroup'] = ['sale' => 'Sale', 'hot' => 'Hot', 'new' => 'New'];
$_LANG['copy'] = 'Copy';
$_LANG['loginbutton'] = 'Login';
$_LANG['generatePassword'] = [
    'title' => 'Generate Password',
    'lengthValidationError' => 'Must be a number between 8 and 64',
    'pwLength' => 'Password Length',
    'generatedPw' => 'Generated Password',
    'generateNew' => 'Generate new password',
    'copyAndInsert' => 'Copy to clipboard and Insert',
];
// Not in WHMCS or in the theme's language file: blank on the live site too (theme bug).
$_LANG['headerdomainsale'] = '';
$_LANG['domainfreeemailsale'] = '';
$_LANG['headerdomainhot'] = '';
$_LANG['headerdomainnew'] = '';
$_LANG['domainfreeemailhot'] = '';
$_LANG['domainfreeemailnew'] = '';
require __DIR__ . '/lang_english_groups.php';
$_LANG['cartavailableaddons'] = 'Available Addons';
$_LANG['cartchoosecycle'] = 'Choose Billing Cycle';
$_LANG['cartconfigserver'] = 'Configure Server';
$_LANG['cartemptyconfirm'] = 'Are you sure you want to empty your shopping cart?';
$_LANG['cartremoveitemconfirm'] = 'Are you sure you want to remove this item from your cart?';
$_LANG['cartreviewcheckout'] = 'Review & Checkout';
$_LANG['clientareaconfirmpassword'] = 'Confirm Password';
$_LANG['clientareanavaddcontact'] = 'Add New Contact';
$_LANG['clientareapassword'] = 'Password';
$_LANG['continue'] = 'Continue';
$_LANG['domainContactUs'] = 'Contact Us';
$_LANG['domainTldCategory'] = ['All' => 'All', 'Popular' => 'Popular', 'Other' => 'Other'];
$_LANG['domainavailablemessage'] = 'Congratulations! :domain is available!';
$_LANG['domaincheckernomoresuggestions'] = "That's all the results we have for you! If you still haven't found what you're looking for, please try a different search term or keyword.";
$_LANG['domaincheckertaken'] = 'is already taken!';
$_LANG['domainregistrantinfo'] = 'Domain Registrant Information';
$_LANG['domainsmoresuggestions'] = 'Give me more suggestions!';
$_LANG['domainssuggestionswarnings'] = 'Domain name suggestions may not always be available. Availability is checked in real-time at the point of adding to the cart.';
$_LANG['generatePassword']['btnLabel'] = 'Generate Password';
$_LANG['emptycart'] = 'Empty Cart';
$_LANG['findyourdomain'] = 'Find your Domain';
$_LANG['invoicenumber'] = 'Invoice #';
$_LANG['na'] = 'N/A';
$_LANG['no'] = 'No';
$_LANG['yes'] = 'Yes';
$_LANG['or'] = 'or';
$_LANG['orderPromoCodePlaceholder'] = 'Enter promo code if you have one';
$_LANG['ordercompletebutnotpaid'] = 'Attention! Your order has been completed but you have not yet paid for it so it will not be activated.<br />Click on the link below to go to your invoice to make payment.';
$_LANG['orderconfigure'] = 'Configure';
$_LANG['orderconfirmation'] = 'Order Confirmation';
$_LANG['orderdomainregistration'] = 'Domain Registration';
$_LANG['orderdomaintransfer'] = 'Domain Transfer';
$_LANG['orderfinalinstructions'] = 'If you have any questions about your order, please open a support ticket from your client area and quote your order number.';
$_LANG['ordernumberis'] = 'Your Order Number is:';
$_LANG['orderpromovalidatebutton'] = 'Validate Code';
$_LANG['orderreceived'] = 'Thank you for your order. You will receive a confirmation email shortly.';
$_LANG['ordersetupfee'] = 'Setup Fee';
$_LANG['ordersubtotal'] = 'Subtotal';
$_LANG['ordersummary'] = 'Order Summary';
$_LANG['ordertotalduetoday'] = 'Total Due Today';
$_LANG['orderyears'] = 'Year/s';
$_LANG['orderprorata'] = 'Pro Rata';
$_LANG['orderaddon'] = 'Addon';
$_LANG['pleasewait'] = 'Please Wait...';
$_LANG['pwstrength'] = 'Password Strength';
$_LANG['pwstrengthenter'] = 'Enter a Password';
$_LANG['pwstrengthweak'] = 'Weak';
$_LANG['pwstrengthmoderate'] = 'Moderate';
$_LANG['pwstrengthstrong'] = 'Strong';
$_LANG['registerdomain'] = 'Register Domain';
$_LANG['serverhostname'] = 'Hostname';
$_LANG['serverns1prefix'] = 'NS1 Prefix';
$_LANG['serverns2prefix'] = 'NS2 Prefix';
$_LANG['serverrootpw'] = 'Root Password';
$_LANG['usedefaultcontact'] = 'Use Default Contact (Details Above)';
$_LANG['yourdomainplaceholder'] = 'example';
$_LANG['yourtldplaceholder'] = 'com';
$_LANG['domainrenewalprice'] = 'Renewal';
$_LANG['domaindnsmanagement'] = 'DNS Management';
$_LANG['domainemailforwarding'] = 'Email Forwarding';
$_LANG['domainidprotection'] = 'ID Protection';
$_LANG['ordertos'] = 'Terms of Service';
$_LANG['ordertosagreement'] = 'I have read and agree to the';
$_LANG['ordersecure'] = 'This order form is provided in a secure environment and to help protect against fraud your current IP address';
$_LANG['completeorder'] = 'Complete Order';
$_LANG['confirmAndPay'] = 'Confirm & Pay';
$_LANG['ordernotesdescription'] = 'You can enter any additional notes or information you want included with your order here...';
$_LANG['orderadditionalrequiredinfo'] = 'Additional Required Information';
$_LANG['paymentMethodsManage'] = ['title' => 'Manage Payment Method'];
$_LANG['creditcardcvvnumbershort'] = 'CVV';
$_LANG['creditcardcardexpires'] = 'Expiry Date';
$_LANG['creditcardcardstart'] = 'Start Date';
$_LANG['creditcardcardissuenum'] = 'Issue Number';
$_LANG['creditCardStore'] = 'Save card details for future payments';
$_LANG['clientareasecurityquestion'] = 'Security Question';
$_LANG['clientareasecurityanswer'] = 'Security Answer';
$_LANG['upgrade'] = 'Upgrade';
$_LANG['upgradeCredit'] = 'Upgrade Credit';
$_LANG['promoappliedbutnodiscount'] = 'The promotion code you entered has been applied to your cart but no items qualify for the discount yet - please refer to the promotion terms';
$_LANG['bundlereqsnotmet'] = 'Bundle Requirements Not Met';
$_LANG['cartempty'] = 'Your Shopping Cart is Empty';
$_LANG['orderavailable'] = 'Available';
$_LANG['bundledeal'] = 'Bundle Deal!';
$_LANG['enable'] = 'Enable';
$_LANG['orderconfigpackage'] = 'Configurable Options';
$_LANG['orderregperiod'] = 'Registration Period';
$_LANG['hosting'] = 'Hosting';
$_LANG['domainnameservers'] = 'Nameservers';
$_LANG['domainnameserver'] = 'Nameserver';
$_LANG['domaineppcode'] = 'EPP Code';
$_LANG['domaineppcodedesc'] = 'This must be obtained from the current registrar for authorisation';
$_LANG['cartnameserversdesc'] = 'If you want to use custom nameservers then enter them below. By default, new domains will use our nameservers for hosting on our network.';
$_LANG['cartdomainsconfig'] = 'Domains Configuration';
$_LANG['cartdomainshashosting'] = 'Has Hosting';
$_LANG['cartdomainsnohosting'] = 'No Hosting! Click to Add';
$_LANG['domainaddonsdnsmanagementinfo'] = 'External DNS Hosting can help speed up your website and improve availability with reduced redundancy.';
$_LANG['domainaddonsemailforwardinginfo'] = 'Get emails forwarded to alternate email addresses of your choice so that you can monitor all from a single account.';
$_LANG['domainaddonsidprotectioninfo'] = 'Protect your personal information and reduce the amount of spam to your inbox by enabling ID Protection.';
$_LANG['creditcardenternewcard'] = 'Enter New Card Information Below';
$_LANG['emailMarketing'] = ['joinOurMailingList' => 'Join our mailing list'];
$_LANG['ordersecure2'] = 'is being logged.';
$_LANG['paymentMethods']['descriptionInput'] = 'Description (Optional)';
$_LANG['paymentMethodsManage'] += [
    'cardNumberNotValid' => 'Card number is not valid', 'cvcNumberNotValid' => 'CVC number is not valid',
    'expiryDateNotValid' => 'Expiry date is not valid', 'optional' => 'Optional', 'unsupportedCardType' => 'Unsupported card type',
];

// Client area strings (WHMCS English wording)
$_LANG += [
    'addfunds' => 'Add Funds', 'addfundsamount' => 'Amount to Add', 'addfundsmaximum' => 'Maximum Deposit',
    'addfundsmaximumbalance' => 'Maximum Balance', 'addfundsminimum' => 'Minimum Deposit',
    'addfundsnonrefundable' => '* All deposits are non-refundable.', 'addmore' => 'Add More',
    'announcementscontinue' => 'Continue reading', 'bandwidth' => 'Bandwidth', 'changeDomainNS' => 'Change the nameservers your domain points to',
    'changeRegLock' => 'Change the registrar lock status for your domain', 'changenameservers' => 'Change Nameservers',
    'chooseFile' => 'Choose file', 'clientAreaProductDownloadsAvailable' => 'The following downloads are available for this product',
    'clientHomeSearchKb' => 'Enter a question here to search our knowledgebase for answers...',
    'clientareaaddonpricing' => 'Pricing', 'clientareaaddress1' => 'Address 1', 'clientareaaddress2' => 'Address 2',
    'clientareacancelrequestbutton' => 'Request Cancellation', 'clientareacity' => 'City', 'clientareacompanyname' => 'Company Name',
    'clientareacontactsemails' => 'Email Preferences', 'clientareacountry' => 'Country', 'clientareaemail' => 'Email Address',
    'clientareafirstname' => 'First Name', 'clientareahostingaddons' => 'Addons', 'clientareahostingdomain' => 'Domain',
    'clientareahostingnextduedate' => 'Next Due Date', 'clientareahostingregdate' => 'Registration Date',
    'clientarealanguage' => 'Language', 'clientarealastname' => 'Last Name', 'clientarealastupdated' => 'Last Updated',
    'clientareanameserver' => 'Nameserver', 'clientareanavdetails' => 'My Details', 'clientareaphonenumber' => 'Phone Number',
    'clientareapostcode' => 'Postcode', 'clientareasavechanges' => 'Save Changes', 'clientareastate' => 'State/Region',
    'clientareastatus' => 'Status', 'clientregistertitle' => 'Register', 'confirmnewpassword' => 'Confirm New Password',
    'contactmessage' => 'Message', 'contactsend' => 'Send Message', 'createNewSupportRequest' => 'Open a new support request',
    'default' => 'Default', 'defaultbillingcontact' => 'Default Billing Contact', 'diskSpace' => 'Disk Space',
    'doToday' => 'What would you like to do today?', 'domainaddons' => 'Addons',
    'domainaddonsinfo' => 'You have the following addons available for this domain...', 'domainautorenewstatus' => 'Auto Renewal Status',
    'domaincontactinfoedit' => 'Edit Contact Information', 'domainlockingexp' => 'Lock your domain to prevent it from being transferred away without your authorization.',
    'domainmanagens' => 'Manage Nameservers', 'domainmassrenew' => 'Renew Domains',
    'domainnsexp' => 'You can change where your domain points to here. Please be aware changes can take up to 24 hours to propagate.',
    'domainregisternsip' => 'IP Address', 'domainregistrarlock' => 'Registrar Lock', 'domainreglockdisable' => 'Disable Registrar Lock',
    'domainreglockstatus' => 'Registrar Lock Status', 'domainrelease' => 'Release Domain',
    'domainreleasedescription' => 'Enter a new TAG here to move your domain to a different registrar', 'domainreleasetag' => 'New Registrar Tag',
    'domainrenewexp' => 'Enable auto renewal to have us automatically send you a renewal invoice before your domain expires.',
    'domainsautorenew' => 'Auto Renew', 'domainsautorenewdisable' => 'Disable Auto Renew', 'domainsautorenewenabled' => 'Auto Renew is currently enabled for this domain',
    'domainstatus' => 'Status', 'downloadssearch' => 'Search Downloads', 'downloadstitle' => 'Downloads', 'every' => 'Every',
    'existingpassword' => 'Existing Password', 'firstpaymentamount' => 'First Payment Amount', 'forgotpw' => 'Forgot Password?',
    'hostingInfo' => 'Hosting Information', 'invoicesdatecreated' => 'Invoice Date', 'invoicesdatedue' => 'Due Date',
    'invoicesstatus' => 'Status', 'invoicestitle' => 'Invoice #', 'invoicestotal' => 'Total', 'knowledgebasepopular' => 'Most Popular Articles',
    'loginemail' => 'Email Address', 'loginrememberme' => 'Remember Me', 'maxFileSize' => 'Max file size: :fileSize', 'more' => 'More',
    'navdomains' => 'Domains', 'navinvoices' => 'Invoices', 'navservices' => 'Services', 'navtickets' => 'Tickets',
    'networkissuesstatusopen' => 'Open', 'networkstatusnone' => 'There are no %s Network Issues Currently',
    'newpassword' => 'New Password', 'nextpage' => 'Next Page', 'norecordsfound' => 'No Records Found',
    'nschoicecustom' => 'Use custom nameservers (enter below)', 'nschoicedefault' => 'Use default nameservers',
    'orderbillingcycle' => 'Billing Cycle', 'orderpaymentmethod' => 'Payment Method', 'orderproduct' => 'Product/Service',
    'overview' => 'Overview', 'paymentmethod' => 'Payment Method', 'paymentmethoddefault' => 'Use Default (Set Per Order)',
    'previouspage' => 'Previous Page', 'pwdoesnotmatch' => 'The passwords entered do not match', 'pwreset' => 'Lost Password Reset',
    'pwresetemailneeded' => 'Forgotten your password? Enter your email address below to begin the reset process.',
    'pwresetsubmit' => 'Submit', 'pwstrengthrating' => 'Password Strength', 'quotedatecreated' => 'Date Created',
    'quotenumber' => 'Quote #', 'quotestage' => 'Stage', 'quotesubject' => 'Subject', 'quotevaliduntil' => 'Valid Until',
    'readyforquestions' => 'We\'re ready and waiting for your questions', 'recurringamount' => 'Recurring Amount',
    'renewYourDomain' => 'Renew your domain', 'resourceUsage' => 'Resource Usage', 'serverchangepassword' => 'Change Password',
    'servername' => 'Server', 'serverstatusheadingtext' => 'Below is a real-time overview of our servers where you can check if there\'s any known issues.',
    'serverstatusphpinfo' => 'PHP Info', 'serverstatusserverload' => 'Server Load', 'serverstatustitle' => 'Server Status',
    'serverstatusuptime' => 'Uptime', 'serverusername' => 'Username', 'supportticketsallowedextensions' => 'Allowed File Extensions',
    'supportticketsclientemail' => 'Email Address', 'supportticketsclientname' => 'Name', 'supportticketsclose' => 'Close',
    'supportticketsdepartment' => 'Department', 'supportticketsheader' => 'If you can\'t find a solution to your problems in our knowledgebase, you can submit a ticket by selecting the appropriate department below.',
    'supportticketsreply' => 'Reply', 'supportticketsstatus' => 'Status', 'supportticketssubject' => 'Subject',
    'supportticketsticketattachments' => 'Attachments', 'supportticketsticketlastupdated' => 'Last Updated',
    'supportticketsticketsubject' => 'Subject', 'supportticketsticketsubmit' => 'Submit', 'supportticketsviewticket' => 'View Ticket',
    'tableempty' => 'No Records Found', 'tablefiltered' => '(filtered from _MAX_ total entries)', 'tablelength' => 'Show _MENU_ entries',
    'tableloading' => 'Loading...', 'tablepagesfirst' => 'First', 'tablepageslast' => 'Last', 'tablepagesnext' => 'Next',
    'tablepagesprevious' => 'Previous', 'tableprocessing' => 'Processing...', 'tableshowing' => 'Showing _START_ to _END_ of _TOTAL_ entries',
    'tableviewall' => 'All', 'updateWhoisContact' => 'Update the WHOIS contact information for your domain', 'visitwebsite' => 'Visit Website',
];
$_LANG['downloads'] = ['numDownloads' => ':num Downloads'];
$_LANG['knowledgebase'] = ['numArticles' => ':num Articles'];
$_LANG['emailPreferences'] = ['general' => 'General Emails - All account related emails', 'invoice' => 'Invoice Emails - New Invoices, Reminders, & Overdue Notices',
    'support' => 'Support Emails - Receive a copy of all Support Ticket Communications', 'product' => 'Product Emails - Order Details, Welcome Emails, etc...',
    'domain' => 'Domain Emails - Registration/Transfer Confirmation & Renewal Notices', 'affiliate' => 'Affiliate Emails - Receive Affiliate Notifications'];
$_LANG['sslState'] = ($_LANG['sslState'] ?? []) + ['sslInactiveService' => 'SSL Status unavailable for inactive services', 'sslInactive' => 'No SSL Detected', 'sslActive' => 'SSL Active', 'sslUnknown' => 'Unknown'];
$_LANG['support']['requestor'] = ['owner' => 'Owner', 'operator' => 'Operator', 'user' => 'Authorized User', 'registereduser' => 'Registered User', 'subaccount' => 'Account Owner', 'guest' => 'Guest'];

// Account menu (Katechs navbar)
$_LANG += [
    'clientareanavhome' => 'Client Area', 'clientareanavservices' => 'My Services', 'clientareanavdomains' => 'My Domains',
    'clientareanavsupporttickets' => 'Support Tickets', 'clientareanavlogout' => 'Logout', 'invoices' => 'Invoices',
];
