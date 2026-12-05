# Public asset build

Readable CSS and JavaScript remain the source files. Pages serve the adjacent
generated `.min.css` / `.min.js` files. The homepage uses one stylesheet containing
the shared, mobile and homepage styles in their original order.

After editing an asset:

1. Increase `version` in `assets.json` to invalidate browser/CDN caches.
2. Run `npm ci --prefix build-tools` once, then `npm run build --prefix build-tools`.
3. Review and commit the source, generated assets and updated page references.

The explicit inventory excludes private projects. No build packages are needed
on the PHP server. CSS uses whitespace/comment minification only, preserving
the cascade, custom properties and browser fallbacks.
