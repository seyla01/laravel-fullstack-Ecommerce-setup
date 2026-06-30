# TODO

## Tailwind/PostCSS dev-server fix

- [ ] Inspect current Tailwind + PostCSS config (postcss.config.js, style.css imports)
- [ ] Update `postcss.config.js` to use `@tailwindcss/postcss` instead of `tailwindcss` as a plugin
- [ ] Remove/replace `@import 'tailwindcss';` from `src/style.css` (Tailwind should be generated via PostCSS, not imported)
- [ ] Restart dev server and verify Vite starts without PostCSS error


