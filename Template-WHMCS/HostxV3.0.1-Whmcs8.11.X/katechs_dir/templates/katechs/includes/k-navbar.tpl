{* Katechs navbar (site-pack sitemap.md). Links point at the WHMCS pages of this theme. *}
<header id="header" class="k-nav" data-k-nav>
    <div class="container k-nav-inner">
        <a class="k-nav-brand" href="{$WEB_ROOT}/index.php">
            <img src="{$WEB_ROOT}/templates/{$template}/images/logo.png" alt="{$companyname}" width="180" height="69">
        </a>

        <div class="k-nav-collapse" id="kNavCollapse">
            <ul class="k-nav-menu">
                <li><a href="{$WEB_ROOT}/about-us.php"{if $kActive == 'about'} class="active"{/if}>{lang key='katechs.nav.about'}</a></li>
                <li><a href="{$WEB_ROOT}/hosting.php"{if $kActive == 'hosting'} class="active"{/if}>{lang key='katechs.nav.hosting'}</a></li>
                <li><a href="{$WEB_ROOT}/emails.php"{if $kActive == 'emails'} class="active"{/if}>{lang key='katechs.nav.emails'}</a></li>
                <li>
                    <a href="{$WEB_ROOT}/services.php"{if $kActive == 'services'} class="active"{/if}>{lang key='katechs.nav.websites'}<i class="fas fa-chevron-down k-caret" aria-hidden="true"></i></a>
                    <ul class="k-dropdown">
                        <li><a href="{$WEB_ROOT}/services.php">{lang key='katechs.nav.allWebServices'}</a></li>
                        <li><a href="{$WEB_ROOT}/custom-website.php">{lang key='katechs.nav.customWebsite'}</a></li>
                        <li><a href="{$WEB_ROOT}/wordpress.php">{lang key='katechs.nav.wordpress'}</a></li>
                        <li><a href="{$WEB_ROOT}/online-store.php">{lang key='katechs.nav.onlineStore'}</a></li>
                        <li><a href="{$WEB_ROOT}/services.php#type-4">{lang key='katechs.nav.consulting'}</a></li>
                    </ul>
                </li>
                <li><a href="{$WEB_ROOT}/app-development.php"{if $kActive == 'apps'} class="active"{/if}>{lang key='katechs.nav.apps'}</a></li>
                <li><a href="{$WEB_ROOT}/seo.php"{if $kActive == 'seo'} class="active"{/if}>{lang key='katechs.nav.seo'}</a></li>
                <li><a href="{$WEB_ROOT}/digital-marketing.php"{if $kActive == 'marketing'} class="active"{/if}>{lang key='katechs.nav.marketing'}</a></li>
            </ul>
            <div class="k-nav-support-wrap d-lg-none">
                <a class="k-btn k-nav-support" href="{$WEB_ROOT}/submitticket.php">{lang key='katechs.nav.support'} <i class="fas fa-headset" aria-hidden="true"></i></a>
            </div>
        </div>

        <div class="k-nav-tools">
            {if $languagechangeenabled && count($locales) > 1}
                {foreach $locales as $locale}
                    {if $locale.language != $language && ($locale.language == 'arabic' || $locale.language == 'english')}
                        <a class="k-nav-icon k-nav-lang" href="{$currentpagelinkback}language={$locale.language}" title="{$locale.localisedName}" lang="{if $locale.language == 'arabic'}ar{else}en{/if}">{if $locale.language == 'arabic'}ع{else}EN{/if}</a>
                    {/if}
                {/foreach}
            {/if}
            <a class="k-nav-icon" href="{$WEB_ROOT}/cart.php?a=view" title="{lang key='carttitle'}">
                <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                <span id="cartItemCount" class="k-count">{$cartitemcount}</span>
                <span class="sr-only">{lang key='carttitle'}</span>
            </a>
            <div class="k-nav-account">
                <a class="k-nav-icon" href="{$WEB_ROOT}/clientarea.php" title="{if $loggedin}{lang key='clientareanavhome'}{else}{lang key='login'}{/if}">
                    <i class="fas fa-user" aria-hidden="true"></i>
                    <span class="sr-only">{lang key='clientareanavhome'}</span>
                </a>
                <ul class="k-dropdown">
                    {if $loggedin}
                        <li><a href="{$WEB_ROOT}/clientarea.php">{lang key='clientareanavhome'}</a></li>
                        <li><a href="{$WEB_ROOT}/clientarea.php?action=services">{lang key='clientareanavservices'}</a></li>
                        <li><a href="{$WEB_ROOT}/clientarea.php?action=domains">{lang key='clientareanavdomains'}</a></li>
                        <li><a href="{$WEB_ROOT}/clientarea.php?action=invoices">{lang key='invoices'}</a></li>
                        <li><a href="{$WEB_ROOT}/supporttickets.php">{lang key='clientareanavsupporttickets'}</a></li>
                        <li><a href="{$WEB_ROOT}/clientarea.php?action=details">{lang key='clientareanavdetails'}</a></li>
                        <li><a href="{$WEB_ROOT}/logout.php">{lang key='clientareanavlogout'}</a></li>
                    {else}
                        <li><a href="{$WEB_ROOT}/login.php">{lang key='login'}</a></li>
                        <li><a href="{$WEB_ROOT}/register.php">{lang key='register'}</a></li>
                        <li><a href="{$WEB_ROOT}/password-reset.php">{lang key='forgotpw'}</a></li>
                    {/if}
                </ul>
            </div>
            <a class="k-btn k-nav-support d-none d-lg-inline-flex" href="{$WEB_ROOT}/submitticket.php">{lang key='katechs.nav.support'} <i class="fas fa-headset" aria-hidden="true"></i></a>
            <button class="k-nav-toggle" type="button" aria-controls="kNavCollapse" aria-expanded="false" aria-label="{lang key='katechs.nav.menu'}" data-k-nav-toggle>
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>
