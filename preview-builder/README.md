# WHMCS preview builder

Builds a clickable preview of the WHMCS site from the real theme files, without WHMCS.

It previews the **Katechs** theme (`templates/katechs`, parent Twenty-One, with the `katechs_cart` order form).
Pages are built in Arabic (at `/`) and English (at `/en/`); switch with **EN** / **ع** in the menu bar.
To preview the original HostX theme instead: `set PREVIEW_THEME=hostx-child` before running `build.php`.

- **See the preview:** double-click `..\preview\start-preview.bat`. It opens http://localhost:8080.
- **After a change:** just refresh the browser. While the preview is running it rebuilds by itself when a theme file, `config\` file or the spreadsheet changed (about 3 seconds). `build.bat` still works for a manual rebuild.

## How it works

`build.php` renders the HostX `.tpl` files with Smarty (WHMCS's template engine) and writes
plain HTML to `..\preview`. Pieces WHMCS would normally supply come from here:

| What | Where |
|---|---|
| Products, add-ons, domain prices | the spreadsheet `..\منتجات وخدمات1 WHMCS.xlsx` (read on every build) |
| HostX settings, blocks per page, banners, product group per page | `config\site.php` (same choices as the HostX admin) |
| WHMCS core strings (English / Arabic) | `lib\lang_english_base.php`, `lib\lang_arabic_base.php` |
| Katechs text (both languages) | theme package `lang\overrides\katechs\*.php` |
| Right-to-left copy of Twenty-One's CSS | `tools\rtlcss.php` writes `templates\katechs\css\*-rtl.min.css` |
| WHMCS objects (menus, prices, captcha) | `lib\stubs.php` |
| Cart pages and their sample cart | `lib\cart.php` |
| Sample client (Ahmed Hassan), services, domains, invoices, tickets | `lib\client.php` |
| Parent theme `twenty-one` and `standard_cart` 8.11.3, Smarty 4.5.8, Font Awesome 5.10.1 | `vendor\` (downloaded from their official sources) |

`build-report.txt` (Arabic) and `build-report-english.txt` list every page built, any errors, missing strings,
and the strings that have no Arabic text yet.

## Limits

- Forms, search and checkout don't submit: they need the live WHMCS. Two things are simulated:
  the login form opens the client area home, and Logout goes back to the home page.
- Client-area pages always show the same sample client and data.
- Pages that WHMCS fills by AJAX get fixed sample answers from `router.php` (cart order summary, server status).
- The default text in HostX blocks is the theme's own. Banners for inner pages are written in `config\site.php`.
- WHMCS ships Font Awesome 5 **Pro**. The preview uses the free fonts, so a few icons can differ.
- The SSL padlock icons are drawn by the preview (WHMCS's own images are not public).
