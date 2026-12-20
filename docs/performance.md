# Performance and SEO (Lighthouse)

Tested: December 19, 2026 · Lighthouse 13.6.0 · page: Home · Incognito (no extensions)

| Run | Performance | Accessibility | Best Practices | SEO |
|---|---|---|---|---|
| Desktop, before fixes | 99 | 100 | 96 | 92 |
| Mobile, before fixes (slow 4G) | 90 | 100 | 96 | 92 |
| **Desktop, after fixes** | **100** | **100** | **100** | **100** |
| **Mobile, after fixes (slow 4G)** | **95** | **100** | **100** | **100** |

## What I fixed
- **SEO:** added a meta description to every page with a theme hook (`desert_energy.theme`). The front page gets a site summary; updates and lectures use their summary field; other pages use the start of their body text.
- **Best Practices:** fixed a 404 for `logo.svg` (Drupal requested the theme's default logo). Added an original SVG logo, also used as the favicon.
- **Performance:** made WebP copies of all photos (JPG kept as fallback via CSS `image-set`) and preloaded the hero photo on the front page. Mobile Largest Contentful Paint dropped from 3.6 s to 2.9 s; "improve image delivery" savings dropped from 158 KiB to 4 KiB.

## Known remaining item
- Mobile render-blocking request: the Google Fonts stylesheet (~0.6 s on slow 4G). Self-hosting the two fonts would remove it.

## Security items Lighthouse flagged (handled in the security review)
- Content Security Policy (CSP), HSTS, Cross-Origin-Opener-Policy (COOP), Trusted Types.
