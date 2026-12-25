{* Design guide: every Katechs component in one page (for review; not linked from the site menu). *}
<div class="k-band-top">
    <div class="container">
        <nav class="k-crumb"><a href="{$WEB_ROOT}/index.php">{lang key='katechs.footer.home'}</a><span class="sep">{if $kRtl}&lsaquo;{else}&rsaquo;{/if}</span><span aria-current="page">{lang key='katechs.guide.title'}</span></nav>
        <h1>{lang key='katechs.guide.title'}</h1>
        <p>{lang key='katechs.guide.intro'}</p>
    </div>
</div>

<section class="k-section">
    <div class="container">
        <div class="k-head"><span class="k-eyebrow">01</span><h2 class="k-h2">{lang key='katechs.guide.colors'}</h2></div>
        <div class="k-sg-swatches">
            {foreach ['ground' => '#F5F4F2', 'band' => '#ECEBE8', 'surface' => '#FFFFFF', 'navy' => '#0A1F44', 'header' => '#060C4A', 'cyan' => '#1DD3F8', 'spice' => '#E0A82E', 'tint' => '#EAFCFF', 'heading' => '#212121', 'body' => '#4D4D4D', 'muted' => '#9CA3AF', 'error' => '#C0392B', 'success' => '#0A7D3B'] as $name => $hex}
                <div class="k-sg-swatch"><span style="background:{$hex}"></span><b>{$name}</b><small dir="ltr">{$hex}</small></div>
            {/foreach}
        </div>
    </div>
</section>

<section class="k-section k-band">
    <div class="container">
        <div class="k-head"><span class="k-eyebrow">02</span><h2 class="k-h2">{lang key='katechs.guide.type'}</h2></div>
        <div class="k-card">
            <div class="k-hero">{lang key='katechs.guide.heroSample'}</div>
            <span class="k-eyebrow">{lang key='katechs.guide.eyebrowSample'}</span>
            <h2 class="k-h2">{lang key='katechs.guide.h2Sample' mark="<mark class=\"k-mark\">{lang key='katechs.guide.h2Mark'}</mark>"}</h2>
            <h3 class="k-h3">{lang key='katechs.guide.h3Sample'}</h3>
            <p class="k-p">{lang key='katechs.guide.pSample'}</p>
            <p class="k-small">{lang key='katechs.guide.pSample'}</p>
        </div>
    </div>
</section>

<section class="k-section">
    <div class="container">
        <div class="k-head"><span class="k-eyebrow">03</span><h2 class="k-h2">{lang key='katechs.guide.buttons'}</h2></div>
        <div class="k-sg-row">
            <a href="#" class="k-btn">{lang key='katechs.guide.primary'}</a>
            <a href="#" class="k-link">{lang key='katechs.guide.linkSample'}</a>
            <button type="button" class="k-btn k-btn-ghost">{lang key='katechs.guide.ghost'}</button>
            <button type="button" class="k-btn" disabled>{lang key='katechs.guide.disabled'}</button>
        </div>
    </div>
</section>

<section class="k-section k-band" data-k-tabs-scope>
    <div class="container">
        <div class="k-head"><span class="k-eyebrow">04</span><h2 class="k-h2">{lang key='katechs.guide.cards'}</h2></div>
        <div class="k-sg-center">
            <div class="k-tabs" role="tablist" data-k-tabs>
                <button type="button" class="k-tab active" data-k-tab="y" aria-selected="true">{lang key='katechs.guide.tabYearly'}</button>
                <button type="button" class="k-tab" data-k-tab="t" aria-selected="false">{lang key='katechs.guide.tabThree'}</button>
            </div>
        </div>
        {foreach ['y' => 'annually', 't' => 'triennially'] as $panel => $cycle}
        <div class="k-plans" data-k-panel="{$panel}"{if $panel != 'y'} hidden{/if}>
            {foreach $kSamplePlans as $plan}
                {if $plan@index == 1}<div class="k-plan-ring">{/if}
                <div class="k-plan{if $plan@index == 1} k-popular{/if}">
                    {if $plan@index == 1}<span class="k-badge-popular">{lang key='katechs.plan.popular'}</span>{/if}
                    <h3 class="k-plan-name">{$plan.name}</h3>
                    {if $plan.tagline}<p class="k-plan-tag">{$plan.tagline}</p>{/if}
                    <div class="k-plan-price">{$plan.prices.$cycle} <small>{if $cycle == 'annually'}{lang key='katechs.plan.perYear'}{else}/ 3{/if}</small></div>
                    <hr class="k-plan-line">
                    <ul class="k-ticks">
                        {foreach $plan.features as $f}<li{if $f.no} class="k-no"{/if}>{$f.text}</li>{/foreach}
                    </ul>
                    <a href="{$WEB_ROOT}/cart.php?a=add&amp;pid={$plan.pid}&amp;billingcycle={$cycle}" class="k-btn k-btn-block">{lang key='katechs.plan.order'}</a>
                    <p class="k-plan-note">{lang key='katechs.plan.note'}</p>
                </div>
                {if $plan@index == 1}</div>{/if}
            {/foreach}
        </div>
        {/foreach}
    </div>
</section>

<section class="k-section">
    <div class="container">
        <div class="k-head"><span class="k-eyebrow">05</span><h2 class="k-h2">{lang key='katechs.guide.forms'}</h2></div>
        <form class="k-search" action="{$WEB_ROOT}/cart.php?a=add&amp;domain=register" method="post" style="margin-bottom:32px">
            <input class="k-input" type="text" name="query" dir="auto" placeholder="{lang key='katechs.guide.domainPh'}" aria-label="{lang key='katechs.guide.domainPh'}">
            <button type="submit" class="k-btn">{lang key='katechs.guide.domainBtn'}</button>
        </form>
        <div class="k-card">
            <div class="k-form-grid">
                <div><label class="k-label" for="sgName">{lang key='katechs.guide.name'}</label><input class="k-input" id="sgName" placeholder="{lang key='katechs.guide.namePh'}"></div>
                <div><label class="k-label" for="sgEmail">{lang key='katechs.guide.email'}</label><input class="k-input is-error" id="sgEmail" value="ahmed@" dir="ltr"><div class="k-field-error">{lang key='katechs.guide.emailError'}</div></div>
                <div><label class="k-label" for="sgSvc">{lang key='katechs.guide.service'}</label><select class="k-select" id="sgSvc"><option>{lang key='katechs.nav.hosting'}</option><option>{lang key='katechs.nav.emails'}</option></select></div>
                <div><label class="k-label">&nbsp;</label><label><input type="checkbox" checked> {lang key='katechs.footer.terms'}</label></div>
                <div style="grid-column:1/-1"><label class="k-label" for="sgMsg">{lang key='katechs.guide.message'}</label><textarea class="k-textarea" id="sgMsg" rows="4"></textarea></div>
                <div style="grid-column:1/-1"><button type="button" class="k-btn k-btn-block">{lang key='katechs.guide.send'}</button></div>
            </div>
        </div>
    </div>
</section>

<section class="k-section k-band">
    <div class="container">
        <div class="k-head"><span class="k-eyebrow">06</span><h2 class="k-h2">{lang key='katechs.guide.steps'}</h2></div>
        <div class="k-steps" style="margin-bottom:24px">
            {foreach [1,2,3,4] as $n}
                <div class="k-step k-rv" style="--i:{$n}"><span class="k-step-n">0{$n}</span><h3 class="k-h3">{lang key="katechs.guide.step$n"}</h3><p class="k-small">{lang key='katechs.guide.stepText'}</p></div>
            {/foreach}
        </div>
        <div class="k-stats">
            <div><div class="k-stat">15+</div><div class="k-small">{lang key='katechs.guide.stat1'}</div></div>
            <div><div class="k-stat">500+</div><div class="k-small">{lang key='katechs.guide.stat2'}</div></div>
            <div><div class="k-stat">99.9%</div><div class="k-small">{lang key='katechs.guide.stat3'}</div></div>
            <div><div class="k-stat">24/7</div><div class="k-small">{lang key='katechs.guide.stat4'}</div></div>
        </div>
    </div>
</section>

<section class="k-section">
    <div class="container">
        <div class="k-head"><span class="k-eyebrow">07</span><h2 class="k-h2">{lang key='katechs.guide.tags'}</h2></div>
        <div class="k-sg-row" style="margin-bottom:24px">
            <span class="k-tag k-tag-navy">.com</span>
            <span class="k-tag k-tag-cyan">.net</span>
            <span class="k-tag k-tag-white">.org</span>
            <span class="k-tag k-tag-ok">{lang key='katechs.guide.available'}</span>
            <span class="k-tag k-tag-no">{lang key='katechs.guide.taken'}</span>
            <span class="k-tag k-tag-spice">{lang key='katechs.guide.offer'}</span>
            <ul class="k-pages"><li><a href="#">1</a></li><li><span class="current">2</span></li><li><a href="#">3</a></li></ul>
        </div>
        <div style="display:grid;gap:12px;max-width:820px;margin:0 auto">
            <div class="k-notice">{lang key='katechs.guide.noticeInfo'}</div>
            <div class="k-notice k-notice-ok">{lang key='katechs.guide.noticeOk'}</div>
            <div class="k-notice k-notice-err">{lang key='katechs.guide.noticeErr'}</div>
        </div>
    </div>
</section>

<section class="k-section k-band">
    <div class="container">
        <div class="k-head"><span class="k-eyebrow">08</span><h2 class="k-h2">{lang key='katechs.guide.table'}</h2></div>
        <div class="k-card">
            <table class="k-table">
                <thead><tr><th>{lang key='katechs.guide.feature'}</th>{foreach $kSamplePlans as $plan}<th>{$plan.name}</th>{/foreach}</tr></thead>
                <tbody>
                    <tr><td>{lang key='katechs.guide.space'}</td><td>5 GB</td><td>15 GB</td><td>30 GB</td></tr>
                    <tr><td>{lang key='katechs.guide.emailsCount'}</td><td>10</td><td>50</td><td>&infin;</td></tr>
                    <tr><td>SSL</td><td>&#10003;</td><td>&#10003;</td><td>&#10003;</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="k-section">
    <div class="container">
        <div class="k-head"><span class="k-eyebrow">09</span><h2 class="k-h2">{lang key='katechs.guide.faq'}</h2></div>
        <div class="k-faq">
            <details open><summary>{lang key='katechs.guide.q1'}</summary><div class="k-faq-a">{lang key='katechs.guide.a1'}</div></details>
            <details><summary>{lang key='katechs.guide.q2'}</summary><div class="k-faq-a">{lang key='katechs.guide.a2'}</div></details>
        </div>
    </div>
</section>

<section class="k-section k-band">
    <div class="container">
        <div class="k-cta">
            <div>
                <span class="k-eyebrow">{lang key='katechs.guide.cta'}</span>
                <h2 class="k-h2">{lang key='katechs.guide.ctaTitle' mark="<mark class=\"k-mark\">{lang key='katechs.guide.ctaMark'}</mark>"}</h2>
                <p class="k-p">{lang key='katechs.guide.ctaText'}</p>
                <div class="k-sg-row"><a href="{$WEB_ROOT}/hosting.php" class="k-btn">{lang key='katechs.guide.ctaBtn'}</a><a href="{$WEB_ROOT}/contact.php" class="k-link">{lang key='katechs.footer.contact'}</a></div>
            </div>
            <div class="k-media"><img src="{$WEB_ROOT}/templates/{$template}/images/cta.jpg" alt=""></div>
        </div>
    </div>
</section>

<style>
    .k-sg-swatches { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 16px; }
    .k-sg-swatch { background: var(--k-surface); border-radius: var(--k-r-card); box-shadow: var(--k-raise); padding: 12px; display: flex; flex-direction: column; gap: 2px; }
    .k-sg-swatch span { height: 64px; border-radius: 10px; box-shadow: inset 0 0 0 1px rgba(15,23,42,.06); margin-bottom: 8px; }
    .k-sg-swatch b { color: var(--k-heading); font-size: 14px; }
    .k-sg-swatch small { color: var(--k-body); }
    .k-sg-row { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; justify-content: center; }
    .k-sg-center { text-align: center; margin-bottom: 36px; }
</style>
