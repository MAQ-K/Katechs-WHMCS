<link href="{assetPath file='store.css'}" rel="stylesheet">
<link href="{assetPath file='store_hostx.css'}" rel="stylesheet">
<link href="{assetPath file='store_hostx_responsive.css'}" rel="stylesheet">
{if $LANG.locale == 'ar_AR' || $LANG.locale == 'fa_IR' || $LANG.locale == 'he_IL'}
    <link href="{assetPath file='store_rtl_hostx.css'}" rel="stylesheet">
{/if}
<div class="landing-page bg-white ssl ssl-main">

    <div class="hero ssl-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-left">
                    <h1>{lang key="store.ssl.landingPage.title"}</h1>
                    <p>{lang key="store.ssl.landingPage.tagline1"} {lang key="store.ssl.landingPage.tagline2"}</p>
                    <a href="#" class="button-style hx-primary-btn">learn more</a>
                </div>
                <div class="col-md-6">
                    <div class="hero-right-img">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/hero-img-ssl.png">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="validation-levels p-vertical">
        <div class="container">
            <h2>{lang key="store.ssl.landingPage.chooseLevel"}</h2>
            <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="item">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/ssl-dv-icon.png">
                        <h6>{lang key="store.ssl.landingPage.dv"}</h6>
                        <p>{lang key="store.ssl.landingPage.dvInformation"}</p>
                        <a href="{routePath('store-product-group', $routePathSlug, 'dv')}" class="btn button-style hx-primary-btn">{lang key="store.ssl.landingPage.buy"}</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="item">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/ssl-ov-icon.png">
                        <h6>{lang key="store.ssl.landingPage.ov"}</h6>
                        <p>{lang key="store.ssl.landingPage.ovInformation"}</p>
                        <a href="{routePath('store-product-group', $routePathSlug, 'ov')}" class="btn button-style hx-primary-btn">{lang key="store.ssl.landingPage.buy"}</a>
                    </div>
                </div>
                <div class="col-md-6 offset-md-3 col-lg-4 offset-lg-0">
                    <div class="item">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/ssl-ev-icon.png">
                        <h6>{lang key="store.ssl.landingPage.ev"}</h6>
                        <p>{lang key="store.ssl.landingPage.evInformation"}</p>
                        <a href="{routePath('store-product-group', $routePathSlug, 'ev')}" class="btn button-style hx-primary-btn">{lang key="store.ssl.landingPage.buy"}</a>
                    </div>
                </div>
            </div>
            <p class="help-me-choose m-0">
                <a href="#"><i class="fas fa-check-circle"></i> {lang key="store.ssl.shared.helpMeChoose"}</a>
            </p>
        </div>
    </div>

    {include file="$template/store/ssl/shared/nav.tpl" current=""}

    <div class="content-block what-is-ssl standout">
        <div class="container">
            <div class="row">
                <div class="col-md-7 what-is-ssl-left">
                    <h2>{lang key="store.ssl.landingPage.what"}</h2>
                    <!-- <div class="text-center d-block d-sm-none">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/ssl-multi.png">
                        <br><br>
                    </div> -->

                    <p>{lang key="store.ssl.landingPage.whatInfo"}</p>

                    <ul>
                        <li class="mb-1">
                            <i class="fas fa-check-circle"></i>
                            {lang key="store.ssl.landingPage.secureConnection"}
                        </li>
                        <li class="mb-1">
                            <i class="fas fa-check-circle"></i>
                            {lang key="store.ssl.landingPage.encrypts"}
                        </li>
                        <li class="mb-1">
                            <i class="fas fa-check-circle"></i>
                            {lang key="store.ssl.landingPage.padlock"}
                        </li>
                        <li class="mb-1">
                            <i class="fas fa-check-circle"></i>
                            {lang key="store.ssl.landingPage.authenticates"}
                        </li>
                    </ul>

                    <p>{lang key="store.ssl.landingPage.certTypeInfo" dvLink=routePath('store-product-group', $routePathSlug, 'dv') ovLink=routePath('store-product-group', $routePathSlug, 'ov') evLink=routePath('store-product-group', $routePathSlug, 'ev')}</p>
                </div>
                <div class="col-md-5">
                    <div class="ssl-desc-img-sec">
                          <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/ssl-multi.png" class="float-md-right ml-md-4 mb-4">
                      </div>
                </div>
            </div>
        </div>
    </div>

    <div class="content-block ssl-benefits standout">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/search-engin-ssl.png">
                </div>
                <div class="col-md-7 ssl-benefits-content">
                    <h2>{lang key="store.ssl.landingPage.benefits.title"}</h2>

                    <h6>{lang key="store.ssl.landingPage.benefits.subtitle"}</h6>

                    <p>{lang key="store.ssl.landingPage.benefits.higherResults"}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="more-reason p-vertical">
        <div class="container">
            <h2>{lang key="store.ssl.landingPage.benefits.reasons"}:</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="more-reason-col">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/more-icon-one.svg">
                        <h6>{lang key="store.ssl.landingPage.benefits.encrypt"}</h6>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="more-reason-col">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/more-icon-two.svg">
                        <h6>{lang key="store.ssl.landingPage.benefits.privacy"}</h6>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="more-reason-col">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/more-icon-three.svg">
                        <h6>{lang key="store.ssl.landingPage.benefits.secure"}</h6>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="more-reason-col">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/more-icon-four.svg">
                        <h6>{lang key="store.ssl.landingPage.benefits.https"}</h6>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="more-reason-col">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/more-icon-fifth.svg">
                        <h6>{lang key="store.ssl.landingPage.benefits.legitimacy"}</h6>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="more-reason-col">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/more-icon-sixth.svg">
                        <h6>{lang key="store.ssl.landingPage.benefits.seo"}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="standout-competitive-banner">
        <div class="standout-1">
            <div class="container browser">
                <h2>{lang key="store.ssl.landingPage.browser.title"}</h2>
                
            </div>
            <div class="browser-notice">
                <div class="wrapper-container">
                    <div class="browser-image">
                    <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/browser-warning.png">
                </div>
                    <div class="wrapper">
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/padlock-x.png">
                        {lang key="store.ssl.landingPage.browser.insecureNotice"}
                    </div>
                </div>
            </div>
        </div>
        <div class="content-block competitive-upgrade-promo">
            <div class="container">
                <p>{lang key="store.ssl.landingPage.secureInMinutes"}</p>
            </div>
        </div>
    </div>
    <div class="content-block standout p-vertical">
        <div class="container">
            <div class="upgrade-sec">
                <div class="upgrade-sec-left">
                    <h2>{lang key="store.ssl.landingPage.evs.upgradeTitle"}</h2>
                    <p>{lang key="store.ssl.landingPage.evs.description"}</p>
                    <p>{lang key="store.ssl.landingPage.evs.whatIs"}</p>
                </div>
                <div class="upgrade-sec-right">
                    <a href="{routePath('store-product-group', $routePathSlug, 'ev')}" class="btn btn-default button-style hx-primary-btn">Learn more</a>
                </div>
            </div>
            <div class="row text-center">
                <div class="col-sm-6 col-md-4">
                    <div class="item">
                         <h6>{lang key="store.ssl.landingPage.dv"}</h6>
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/shopfront-dv.png">
                       
                    </div>
                </div>
                <div class="col-sm-6 col-md-4">
                    <div class="item">
                         <h6>{lang key="store.ssl.landingPage.ov"}</h6>
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/shopfront-ov.png">
                    </div>
                </div>
                <div class="col-sm-6 offset-sm-3 col-md-4 offset-md-0">
                    <div class="item">
                        <h6>{lang key="store.ssl.landingPage.ev"}</h6>
                        <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/shopfront-ev.png">
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    <div class="content-helpme-sec p-vertical">
        <div class="container">
            <div class="content-helpme-inner">
                <div class="content-heading-sec">
                    <h2>{lang key="store.ssl.landingPage.help.title"}</h2>
                    <p>{lang key="store.ssl.landingPage.help.guide"}</p>
                </div>
                <div  class="collapse show">
                    <div class="card-body">
                        <div class="row help-me-choose">
                            <div class="col-md-12">
                                <div class="help-me-choose-left-sec ">
                                    <h4>{lang key="store.ssl.landingPage.help.dv.title"}</h4>
                                    <ul>
                                        <li>{lang key="store.ssl.landingPage.help.dv.verify"}</li>
                                        <li>{lang key="store.ssl.landingPage.help.dv.issued"}</li>
                                        <li>{lang key="store.ssl.landingPage.help.dv.compliance"}</li>
                                    </ul>
                                    <p class="ideal">{lang key="store.ssl.landingPage.help.dv.for"}</p>
                                    <p class="ssl-types-expl">{lang key="store.ssl.landingPage.help.dv.type"}</p>
                                    <a href="{routePath('store-product-group', $routePathSlug, 'dv')}" class="btn btn-primary btn-block button-style hx-primary-btn">{lang key="store.ssl.landingPage.help.dv.browse"}</a>
                                </div>
                                <div class="help-me-choose-right-sec">
                                    <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/card-library.png" class="img-fluid">
                                </div>
                                <hr class="help-me-choose-line">
                            </div>
                            <div class="col-md-12">
                                <div class="help-me-choose-left-sec ">
                                    <h4>{lang key="store.ssl.landingPage.help.ov.title"}</h4>

                                    <ul>
                                        <li>{lang key="store.ssl.landingPage.help.ov.verify"}</li>
                                        <li>{lang key="store.ssl.landingPage.help.ov.issued"}</li>
                                        <li>{lang key="store.ssl.landingPage.help.ov.compliance"}</li>
                                    </ul>

                                    <p class="ideal">{lang key="store.ssl.landingPage.help.ov.for"}</p>
                                    <p class="ssl-types-expl">{lang key="store.ssl.landingPage.help.ov.type"}</p>

                                    <a href="{routePath('store-product-group', $routePathSlug, 'ov')}" class="btn btn-primary btn-block button-style hx-primary-btn">{lang key="store.ssl.landingPage.help.ov.browse"}</a>
                                </div>
                                <div class="help-me-choose-right-sec">
                                    <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/card-driving.png" class="img-fluid">
                                </div>
                                <hr class="help-me-choose-line">
                            </div>
                            <div class="col-md-12">
                                <div class="help-me-choose-left-sec ">
                                    <h4>{lang key="store.ssl.landingPage.help.ev.title"}</h4>
                                    <ul>
                                        <li>{lang key="store.ssl.landingPage.help.ev.verify"}</li>
                                        <li>{lang key="store.ssl.landingPage.help.ev.issued"}</li>
                                        <li>{lang key="store.ssl.landingPage.help.ev.compliance"}</li>
                                    </ul>

                                    <p class="ideal">{lang key="store.ssl.landingPage.help.ev.for"}</p>
                                    <p class="ssl-types-expl">{lang key="store.ssl.landingPage.help.ev.type"}</p>
                                    <a href="{routePath('store-product-group', $routePathSlug, 'ev')}" class="btn btn-primary btn-block button-style hx-primary-btn">{lang key="store.ssl.landingPage.help.ev.browse"}</a>
                                </div>
                                <div class="help-me-choose-right-sec">
                                   <img src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/card-passport.png" class="img-fluid">
                               </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    <div class="content-block detailed-info" id="sslDetail">
        <div class="container accordion" id="sslAccordion">
            <div class="card">
                <div class="card-header" id="sslHeadingTwo" role="button" data-toggle="collapse" data-target="#collapseAllCerts" aria-expanded="false" aria-controls="collapseHelpMeChoose">
                    <h4>
                        {lang key="store.ssl.landingPage.viewAll"}
                         <span class="arrow"><i class="fas fa-chevron-right"></i></span>
                    </h4>
                </div>
                <div id="collapseAllCerts" class="collapse" aria-labelledby="sslHeadingTwo" data-parent="#sslAccordion">
                    <div class="card-body">
                        {include file="$template/store/ssl/shared/currency-chooser.tpl"}

                        <ul class="ssl-certs-all">
                            {if count($certificates) > 0}
                                {foreach $certificates as $type => $products}
                                    {foreach $products as $product}
                                        <li{if $product->isFeatured} class="featured"{/if}>
                                            <div class="row">
                                                <div class="col-md-7">
                                                    <h4>{$product->name}</h4>
                                                    <p>{$product->description}</p>
                                                </div>
                                                <div class="col-md-5 ssl-certs-right-sec">
                                                    <div class="padded-cell price">
                                                        {lang key='from'}<br>
                                                        <strong>{$product->pricing()->best()->yearlyPrice()}</strong>
                                                        {if $product->isFeatured}<br>{{lang key='recommended'}|upper}{/if}
                                                    </div>
                                                    <div class="padded-cell btn-sec">
                                                        <form method="post" action="{routePath('cart-order')}">
                                                            <input type="hidden" name="pid" value="{$product->id}">
                                                            <button type="submit" class="btn btn-success btn-block hx-secondary button-style">{lang key="store.ssl.landingPage.buyNow"}</button>
                                                        </form>
                                                        <a class="button-style hx-primary-btn" href="{routePath("store-product-group", $routePathSlug, $type)}">{lang key="learnmore"}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    {/foreach}
                                {/foreach}
                            {elseif $inPreview}
                                <div class="lead text-center">
                                    {lang key="store.ssl.shared.noProducts"}
                                </div>
                            {/if}
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="sslHeaderMultiYear" role="button" data-toggle="collapse" data-target="#collapseMultiYear" aria-expanded="false" aria-controls="collapseHelpMeChoose">
                    <h4>
                        {lang key='store.ssl.landingPage.multiYear.title'}
                         <span class="arrow"><i class="fas fa-chevron-down"></i></span>
                    </h4>
                </div>
                <div id="collapseMultiYear" class="collapse" aria-labelledby="sslHeaderMultiYear" data-parent="#sslAccordion">
                    <div class="card-body">
                        <p>{lang key='store.ssl.landingPage.multiYear.p1'}</p>
                        <p>{lang key='store.ssl.landingPage.multiYear.p2'}</p>
                        <p>{lang key='store.ssl.landingPage.multiYear.p3'}</p>
                        <p>
                            {lang key='store.ssl.landingPage.multiYear.p4'}
                            <img class="img-fluid mx-auto d-block py-3" alt="SSL certificate lifecycle" src="{$WEB_ROOT}/templates/{$template}/marketconnect/symantec/{$layoutStyle}/multi-year-flow.png">
                        </p>
                        <p>{lang key='store.ssl.landingPage.multiYear.p5'}</p>
                        <h3>{lang key='store.ssl.landingPage.multiYear.benefits.title'}</h3>
                        <ul>
                            <li>{lang key='store.ssl.landingPage.multiYear.benefits.b1'}</li>
                            <li>{lang key='store.ssl.landingPage.multiYear.benefits.b2'}</li>
                            <li>{lang key='store.ssl.landingPage.multiYear.benefits.b3'}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="sslHeadingThree" role="button" data-toggle="collapse" data-target="#collapseFaq" aria-expanded="false" aria-controls="collapseHelpMeChoose">
                    <h4>
                        {lang key="store.ssl.landingPage.faq.title"}
                         <span class="arrow"><i class="fas fa-chevron-right"></i></span>
                    </h4>
                </div>
                <div id="collapseFaq" class="collapse" aria-labelledby="sslHeadingThree" data-parent="#sslAccordion">
                    <div class="card-body">
                        <div class="faq-inner">
                            <h4>{lang key="store.ssl.landingPage.faq.q1"}</h4>
                            <p>{lang key="store.ssl.landingPage.faq.a1"}</p>
                        </div>
                        <div class="faq-inner">
                            <h4>{lang key="store.ssl.landingPage.faq.q2"}</h4>
                            <p>{lang key="store.ssl.landingPage.faq.a2"}</p>
                        </div>
                        <div class="faq-inner">
                            <h4>{lang key="store.ssl.landingPage.faq.q3"}</h4>
                            <p>{lang key="store.ssl.landingPage.faq.a3"}</p>
                        </div>

                        {if $certTypes.wildcard > 0 || $inPreview}
                        <div class="faq-inner">
                            <h4>{lang key="store.ssl.landingPage.faq.q4"}</h4>
                            <p>{lang key="store.ssl.landingPage.faq.a4"} <a href="{routePath('store-product-group', $routePathSlug, 'wildcard')}">{lang key="learnmore"}</a></p>
                        </div>    
                        {/if}

                        {if $certTypes.ev > 0 || $inPreview}
                        <div class="faq-inner">
                            <h4>{lang key="store.ssl.landingPage.faq.q5"}</h4>
                            <p>{lang key="store.ssl.landingPage.faq.a5"}</p>
                        </div>
                        {/if}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {include file="$template/store/ssl/shared/logos.tpl"}

</div>

<script>
jQuery(document).ready(function() {
    var collapseHeader = jQuery(".card-header[data-toggle='collapse']");
    collapseHeader.on("click", function() {
        var expand = jQuery(this).find('span.arrow:first-child i');
        if(expand.hasClass('fa-chevron-right')) {
            expand.removeClass('fa-chevron-right').addClass('fa-chevron-down');
            jQuery(this).closest('.card')
                .siblings()
                .find('span.arrow:first-child i')
                .removeClass('fa-chevron-down')
                .addClass('fa-chevron-right');
        } else {
            expand.removeClass('fa-chevron-down').addClass('fa-chevron-right');
        }
    });
    jQuery('p.help-me-choose').click(function(e) {
        e.preventDefault();
        if (!jQuery('#collapseHelpMeChoose').hasClass('show')) {
            jQuery('#collapseHelpMeChoose').collapse('show');
        }
        jQuery('html, body').animate({
            scrollTop: jQuery('#collapseHelpMeChoose').offset().top - 75
        }, 500);
    });
    var hash = location.hash.replace('#', '');
    if (hash == 'helpmechoose') {
        jQuery('html, body').animate({
            scrollTop: jQuery('#collapseHelpMeChoose').offset().top - 75
        }, 500);
    }
});
</script>
