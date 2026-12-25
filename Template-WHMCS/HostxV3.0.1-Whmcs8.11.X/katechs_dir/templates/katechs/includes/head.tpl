<!-- Styling: Twenty-One (mirrored for right-to-left languages) + the Katechs design system -->
<link rel="icon" type="image/png" href="{$WEB_ROOT}/templates/{$template}/images/favicon.png">
{if $kRtl}
<link href="{$WEB_ROOT}/templates/{$template}/css/all-rtl.min.css?v={$versionHash}" rel="stylesheet">
<link href="{$WEB_ROOT}/templates/{$template}/css/theme-rtl.min.css?v={$versionHash}" rel="stylesheet">
{else}
<link href="{assetPath file='all.min.css'}?v={$versionHash}" rel="stylesheet">
<link href="{assetPath file='theme.min.css'}?v={$versionHash}" rel="stylesheet">
{/if}
<link href="{$WEB_ROOT}/assets/css/fontawesome-all.min.css" rel="stylesheet">
<link href="{$WEB_ROOT}/templates/{$template}/css/katechs.css?v={$versionHash}" rel="stylesheet">
{if $kPageCss}
<link href="{$WEB_ROOT}/templates/{$template}/css/{$kPageCss}?v={$versionHash}" rel="stylesheet">
{/if}
{assetExists file="custom.css"}
<link href="{$__assetPath__}" rel="stylesheet">
{/assetExists}

<script>
    var csrfToken = '{$token}',
        markdownGuide = '{lang|addslashes key="markdown.title"}',
        locale = '{if !empty($mdeLocale)}{$mdeLocale}{else}en{/if}',
        saved = '{lang|addslashes key="markdown.saved"}',
        saving = '{lang|addslashes key="markdown.saving"}',
        whmcsBaseUrl = "{\WHMCS\Utility\Environment\WebHelper::getBaseUrl()}";
    {if $captcha}{$captcha->getPageJs()}{/if}
</script>
<script src="{assetPath file='scripts.min.js'}?v={$versionHash}"></script>

{if $templatefile == "viewticket" && !$loggedin}
  <meta name="robots" content="noindex" />
{/if}
