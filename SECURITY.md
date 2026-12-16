# Security checklist for kevalaniru.com

The theme (`inc/security.php`) handles: file editor off, XML-RPC off, WP version hidden, username discovery blocked, generic login errors, security headers.

The steps below need hPanel / wp-admin access. Do them in this order.

## 1. Clean up (today)
1. **Back up first**: hPanel → Websites → Backups → generate a backup (keep it as evidence, don't restore from it).
2. **Scan**: hPanel → Security → Malware Scanner → clean everything it finds. Then install **Wordfence** (free) → Scan → repair/delete flagged files.
3. **Reinstall core and plugins from clean copies**: wp-admin → Dashboard → Updates → *Re-install version*. Delete and reinstall each plugin from wordpress.org (Elementor, etc.).
4. **Remove anything you don't recognise**:
   - Users → delete unknown administrators.
   - Plugins → delete inactive / unknown plugins (a lot of hacks hide as a fake plugin).
   - File Manager: look in `public_html` and `wp-content/uploads` for `.php` files that shouldn't be there, and check `.htaccess` for odd redirect rules.
5. **Update everything**: WordPress, all plugins, Hello Elementor. hPanel's "Vulnerabilities detected" warning should clear once outdated plugins are updated.

## 2. Lock the doors (after cleanup)
1. **Change every password**: hPanel account, all WordPress admins, database user (hPanel → Databases, then update `DB_PASSWORD` in `wp-config.php`), FTP accounts, email accounts.
2. **Update the GitHub deploy secret**: after changing the FTP password, update `FTP_PASSWORD` in GitHub → repo Settings → Secrets → Actions.
3. **New salts**: replace the `AUTH_KEY … NONCE_SALT` block in `wp-config.php` with fresh values from https://api.wordpress.org/secret-key/1.1/salt/ (logs everyone out, including the attacker).
4. **Two-factor login**: enable 2FA on hPanel and on every WordPress admin (Wordfence → Login Security).
5. **Login limits**: Wordfence → Brute Force Protection → lock out after 5 failures.
6. **Auto updates**: hPanel → WordPress → Overview → turn on auto-updates for plugins and minor core releases.
7. **Hostinger security**: keep the Malware Scanner on, keep daily backups on, and enable Cloudflare/CDN WAF if available on the plan.

## 3. Afterwards
- Google Search Console → Security issues: request a review if Google flagged the site.
- Check Google for `site:kevalaniru.com` spam pages (Japanese/pharma keyword spam is common) and remove them via Search Console → Removals.
