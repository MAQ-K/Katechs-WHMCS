{* Katechs footer (site-pack snapshot footer). Company details live in the language files: katechs.footer.* *}
<footer id="footer" class="k-footer">
    <div class="container">
        <div class="k-footer-grid">
            <div>
                <a class="k-footer-logo" href="{$WEB_ROOT}/index.php"><img src="{$WEB_ROOT}/templates/{$template}/images/logo.png" alt="{$companyname}" width="200" height="77"></a>
                <p>{lang key='katechs.footer.about'}</p>
                <p><strong>{lang key='katechs.footer.taxId'}</strong></p>
                <ul class="k-social">
                    <li><a href="https://www.facebook.com/1katechs" target="_blank" rel="noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a></li>
                    <li><a href="https://www.instagram.com/ka.techs/" target="_blank" rel="noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a></li>
                    <li><a href="https://x.com/KA_TECHS" target="_blank" rel="noreferrer" aria-label="X"><i class="fab fa-twitter"></i></a></li>
                    <li><a href="https://www.youtube.com/@KATECHS-j9h" target="_blank" rel="noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a></li>
                    <li><a href="https://www.tiktok.com/@ka.techs" target="_blank" rel="noreferrer" aria-label="TikTok"><svg width="14" height="14" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M448 209.9a210.1 210.1 0 0 1-122.8-39.3v178.8A162.6 162.6 0 1 1 185 188.3v89.9a74.6 74.6 0 1 0 52.2 71.2V0h88a121.2 121.2 0 0 0 1.9 22.2A122.2 122.2 0 0 0 381 102.4a121.4 121.4 0 0 0 67 20.1z"/></svg></a></li>
                </ul>
            </div>
            <div>
                <h3>{lang key='katechs.footer.services'}</h3>
                <ul class="k-footer-links">
                    <li><a href="{$WEB_ROOT}/hosting.php">{lang key='katechs.nav.hosting'}</a></li>
                    <li><a href="{$WEB_ROOT}/emails.php">{lang key='katechs.nav.emails'}</a></li>
                    <li><a href="{$WEB_ROOT}/services.php">{lang key='katechs.nav.websites'}</a></li>
                    <li><a href="{$WEB_ROOT}/seo.php">{lang key='katechs.footer.seo'}</a></li>
                    <li><a href="{$WEB_ROOT}/app-development.php">{lang key='katechs.footer.apps'}</a></li>
                    <li><a href="{$WEB_ROOT}/digital-marketing.php">{lang key='katechs.nav.marketing'}</a></li>
                </ul>
            </div>
            <div>
                <h3>{lang key='katechs.footer.links'}</h3>
                <ul class="k-footer-links">
                    <li><a href="{$WEB_ROOT}/index.php">{lang key='katechs.footer.home'}</a></li>
                    <li><a href="{$WEB_ROOT}/about-us.php">{lang key='katechs.footer.aboutUs'}</a></li>
                    <li><a href="{$WEB_ROOT}/contact.php">{lang key='katechs.footer.contact'}</a></li>
                    <li><a href="{$WEB_ROOT}/privacy-policy.php">{lang key='katechs.footer.terms'}</a></li>
                    <li><a href="{$WEB_ROOT}/jobs.php">{lang key='katechs.footer.jobs'}</a></li>
                    <li><a href="{$WEB_ROOT}/clientarea.php">{lang key='katechs.footer.clientArea'}</a></li>
                </ul>
            </div>
            <div>
                <h3>{lang key='katechs.footer.reach'}</h3>
                <ul class="k-footer-info">
                    <li><i class="fab fa-whatsapp" aria-hidden="true"></i><span>{lang key='katechs.footer.whatsapp'}</span><a href="https://wa.me/201555085828" target="_blank" rel="noreferrer" dir="ltr">+201555085828</a></li>
                    <li><i class="fas fa-envelope" aria-hidden="true"></i><span>{lang key='katechs.footer.sales'}</span><a href="mailto:sales@katechs.com">sales@katechs.com</a></li>
                    <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i><span>{lang key='katechs.footer.address'}</span>{lang key='katechs.footer.addressText'}</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="k-footer-shape" aria-hidden="true">
        <img src="{$WEB_ROOT}/templates/{$template}/images/footer-shape-one.png" alt="" width="270" height="235">
        <img src="{$WEB_ROOT}/templates/{$template}/images/footer-shape-two.png" alt="" width="270" height="235">
    </div>
</footer>
<div class="k-footer-bar">
    <div class="container">
        <p>{lang key='katechs.footer.copyright' year=$date_year}</p>
        {if $acceptTOS}<a href="{$tosURL}" target="_blank">{lang key='ordertos'}</a>{/if}
    </div>
</div>
<a href="https://wa.me/201555085828" class="k-whatsapp" target="_blank" rel="noreferrer" aria-label="{lang key='katechs.footer.whatsappChat'}">
    <img src="{$WEB_ROOT}/templates/{$template}/images/whatsapp.png" alt="" aria-hidden="true" width="56" height="56">
</a>
