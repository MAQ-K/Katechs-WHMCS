# Site map

Live site = what `app/pages/` serves. New design = the finished designs, seen only in dev at
`/lab/pages/<name>/`. **None of the new designs is live yet.**

```
/  الرئيسية
├── عن الشركة                /about-us/
├── دومين و استضافة          /services/hosting-services/
├── بريد إلكتروني            /services/emails/
├── مواقع ويب                /services/
│   ├── موقع مخصص            /services/custom-website/
│   ├── ووردبريس             /services/wordpress/
│   ├── متجر إلكتروني مخصص   /services/online-store/
│   └── استشارات وتحسين      /services/#type-4
├── تطبيقات الموبايل         /services/app-development/
├── سيو                      /services/seo/
├── تسويق إلكتروني           /services/digital-marketing/
└── الدعم الفني              /support/

Footer also: /services/website-design/ · /contact/ · /privacy-policy/ · /jobs/
```

## Pages with a new design

| Page | Live address today | New design | HTML copy | Layout file |
|---|---|---|---|---|
| Home | `/` (also `/hp-new/`) | `/lab/pages/homepage-original/` | index-home.html | [home](pages/home.md) |
| Web services hub | `/services/` | `/lab/pages/hub/` | services.html | [services](pages/services.md) |
| Custom website | `/services/custom-website/` | `/lab/pages/custom-website/` | custom-website.html | [custom-website](pages/custom-website.md) |
| WordPress | `/services/wordpress/` | `/lab/pages/wordpress/` | wordpress.html | [wordpress](pages/wordpress.md) |
| Online store | `/services/online-store/` | `/lab/pages/online-store/` | online-store.html | [online-store](pages/online-store.md) |
| Salla store | none | `/lab/pages/salla-store/` | salla-store.html | [salla-store](pages/salla-store.md) |
| Mobile apps | `/services/app-development/` | `/lab/pages/app-development/` | app-development.html | [app-development](pages/app-development.md) |
| Email | `/services/emails/` | `/lab/pages/emails-new/` | emails.html | [emails](pages/emails.md) |
| Hosting and domain | `/services/hosting-services/` | `/lab/pages/hosting/` | hosting.html | [hosting](pages/hosting.md) |
| SEO | `/services/seo/` | `/lab/pages/seo/` | seo.html | [seo](pages/seo.md) |
| Digital marketing | `/services/digital-marketing/` | `/lab/pages/digital-marketing/` | digital-marketing.html | [digital-marketing](pages/digital-marketing.md) |
| About | `/about-us/` | `/lab/pages/about-us/` | about-us.html | [about-us](pages/about-us.md) |
| Contact | `/contact/` | `/lab/pages/contact/` | contact.html | [contact](pages/contact.md) |
| Jobs | `/jobs/` | `/lab/pages/jobs/` | jobs.html | [jobs](pages/jobs.md) |
| Privacy and terms | `/privacy-policy/`, `/Terms_and_Conditions/` | `/lab/pages/privacy-policy/` | privacy-policy.html | [privacy-policy](pages/privacy-policy.md) |

## Live pages with no new design

Their layouts are in [pages/not-redesigned.md](pages/not-redesigned.md).

## Things to decide

- `/services/website-design/` is still linked in the footer, next to the newer `/services/`.
- `/training/` opens as "page not found"; it is already hidden from the menu and footer.
- Some pages look like unused template leftovers: `style-3`, `style-4`, `service-details`,
  `case-studies-details`, `coming-soon`, `auth/*`. They carry English or placeholder text.
- Salla store has a new design but no live address.
