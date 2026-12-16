# Kevala Niru Child Theme

WordPress child theme for Kevala Niru. The repository root is the theme folder; pushes to `main` deploy to `public_html/wp-content/themes/kevala-niru-child-theme` on Hostinger.

## Native pages (no Elementor)

Pages assigned a **Kevala Native** template render with the theme's own header, footer and CSS. Elementor's assets are not loaded on them.

- `page-templates/native-contact.php` — Contact page (Gravity Form ID 1).
- `page-templates/native-page.php` — title hero + editor content, for text pages.
- `parts/native-header.php`, `parts/native-footer.php` — header/footer. Menus: Appearance → Menus → locations "Native header menu", "Native footer: Product/Support" (built-in fallbacks match the live site).
- `inc/native.php` — phone, email, address, logos (`kn_site()`), asset loading.
