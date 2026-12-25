# Katechs WHMCS

- `Template-WHMCS/HostxV3.0.1-Whmcs8.11.X/katechs_dir/` – the WHMCS files to upload: HostX theme (`templates/hostx-child`), new Katechs theme (`templates/katechs`, `templates/orderforms/katechs_cart`), language overrides, hooks and root pages.
- `preview-builder/` – builds a static preview of the theme (no WHMCS licence needed). See `preview-builder/README.md`.
- `preview/` – the last built preview. On Windows with XAMPP, double-click `preview/start-preview.bat` and open http://localhost:8080. Rebuild with `preview-builder/build.bat`.
- `preview-hostx/` – preview of the original HostX theme restyled with the Katechs design (`templates/hostx-child/css/override.css`). Double-click `preview-hostx/start-preview.bat`, open http://localhost:8081. Rebuild: `set PREVIEW_THEME=hostx-child` then `preview-builder/build.bat`.
- `site-pack/` – the Katechs website design (design system, page layouts, HTML snapshots).
- `منتجات وخدمات1 WHMCS.xlsx` – products and prices used by the preview.

The original HostX zips are not in the repo (over GitHub's 100 MB limit).
