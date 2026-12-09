# Fold and Wrap WordPress Theme

A modular custom WordPress theme starter for a handmade paper craft, gift hamper and celebration decor business.

## Stack
- WordPress theme (PHP templates)
- Vite 6
- Bootstrap 5.3
- Sass / SCSS modules
- JavaScript ES modules
- Google Fonts: Poppins + Nunito Sans

## Requirements
- WordPress 6.4+
- PHP 8.0+
- Node.js 20+ recommended
- npm

## Install
1. Copy the `fold-and-wrap` folder into `wp-content/themes/`.
2. Activate **Fold and Wrap** in WordPress Admin > Appearance > Themes.
3. Open a terminal in the theme directory.
4. Run `npm install`.

## Development
Run:

```bash
npm run dev
```

Keep the Vite server running while working on the theme. The theme detects the generated `hot` file and loads the Vite dev client and source entry.

If your WordPress site is not served from the same local environment, adjust the Vite server host/origin and the `hot` URL handling in `functions.php` to match your local setup.

## Production build
Run:

```bash
npm run build
```

Vite writes optimized assets and `.vite/manifest.json` into `dist/`. Upload the theme with the generated `dist/` directory included. Do not upload `node_modules/`.

## Design tokens
The selected brand palette and Bootstrap overrides live in:
`assets/scss/abstracts/_variables.scss`

Main Sass entry:
`assets/scss/main.scss`

## Current starter features
- Responsive header and mobile navigation toggle
- Homepage hero and CSS gift illustration
- Category cards for paper crafts, gift hampers, birthday decor and return gifts
- Brand story section and custom-order CTA
- Blog index, page, single post and 404 templates
- WordPress menus, custom logo, featured images and standard theme supports

## Next development milestones
1. Add editable homepage content using WordPress blocks/theme options.
2. Add product catalog integration (WooCommerce if online checkout is required).
3. Add custom product categories, product detail layouts and enquiry flow.
4. Add contact form integration, social links and SEO/schema refinements.
5. Test keyboard navigation, responsive layouts, performance and accessibility.

## Notes
This is a starter theme foundation, not a completed ecommerce implementation. Product checkout, payment, inventory and order management are not included yet.
