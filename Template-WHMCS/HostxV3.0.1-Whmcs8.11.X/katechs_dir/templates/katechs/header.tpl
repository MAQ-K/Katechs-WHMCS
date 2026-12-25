{* Right-to-left languages get the mirrored stylesheets and dir="rtl". *}
{assign var=kRtl value=($language == 'arabic' || $language == 'farsi' || $language == 'hebrew') scope=global}
{* Full-width pages (home, marketing pages) draw their own sections; portal pages get the title band + sidebar layout. *}
{assign var=kFull value=($templatefile == 'homepage' || $kFullWidth) scope=global}
<!doctype html>
<html lang="{if $kRtl}ar{else}en{/if}" dir="{if $kRtl}rtl{else}ltr{/if}">
<head>
    <meta charset="{$charset}" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{if $kbarticle.title}{$kbarticle.title} - {/if}{$pagetitle} - {$companyname}</title>
    {if $kMetaDescription}<meta name="description" content="{$kMetaDescription}">{/if}
    {include file="$template/includes/head.tpl"}
    {$headoutput}
</head>
<body class="k-body primary-bg-color k-tpl-{$templatefile|replace:'/':'-'}{if $loggedin} k-loggedin{/if}{if $kFull} k-full{/if}" data-phone-cc-input="{$phoneNumberInputStyle}">
    {if $captcha}{$captcha->getMarkup()}{/if}
    {$headeroutput}

    {include file="$template/includes/k-navbar.tpl"}

    {include file="$template/includes/network-issues-notifications.tpl"}
    {include file="$template/includes/validateuser.tpl"}
    {include file="$template/includes/verifyemail.tpl"}

{if $kFull}
    <main id="main-body" class="k-main">
{else}
    <div class="k-page-band">
        <div class="container">
            <nav class="k-crumb" aria-label="breadcrumb">
                {foreach $breadcrumb as $item}
                    {if !$item@last}<a href="{$item.link}">{$item.label}</a><span class="sep" aria-hidden="true">{if $kRtl}&lsaquo;{else}&rsaquo;{/if}</span>{else}<span aria-current="page">{$item.label}</span>{/if}
                {/foreach}
            </nav>
            <h1>{if $displayTitle}{$displayTitle}{else}{$pagetitle}{/if}</h1>
        </div>
    </div>

    <section id="main-body">
        <div class="{if !$skipMainBodyContainer}container{/if}">
            <div class="row">

            {if !$inShoppingCart && ($primarySidebar->hasChildren() || $secondarySidebar->hasChildren())}
                <div class="col-lg-4 col-xl-3">
                    <div class="sidebar">
                        {include file="$template/includes/sidebar.tpl" sidebar=$primarySidebar}
                    </div>
                    {if !$inShoppingCart && $secondarySidebar->hasChildren()}
                        <div class="d-none d-lg-block sidebar">
                            {include file="$template/includes/sidebar.tpl" sidebar=$secondarySidebar}
                        </div>
                    {/if}
                </div>
            {/if}
            <div class="{if !$inShoppingCart && ($primarySidebar->hasChildren() || $secondarySidebar->hasChildren())}col-lg-8 col-xl-9{else}col-12{/if} primary-content">
{/if}
