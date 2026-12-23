# Security for kevalaniru.com

Everything below is in our own plugin, **DBS Site Shield** (`plugins/dbs-site-shield/`). It replaces Wordfence's login protection and can be installed on any WordPress site. Each protection can be switched on or off under **Settings → Site Shield**.

## Installing it

- **kevalaniru.com:** merging this update uploads the plugin automatically. Then in wp-admin go to **Plugins**, find **DBS Site Shield** and click **Activate**.
- **Any other site:** wp-admin → **Plugins → Add New → Upload Plugin**, choose `dbs-site-shield.zip`, click **Install Now**, then **Activate**.
- After activating, open **Settings → Site Shield** to see what each protection does.

## What the theme does, and why

| # | Protection | What it stops |
|---|---|---|
| 1 | File editor in wp-admin turned off | A stolen admin login can't be used to add code to theme or plugin files. |
| 2 | XML-RPC turned off | A popular way for bots to guess passwords thousands of times a minute. |
| 3 | WordPress version hidden | Bots look for sites on old versions to attack. |
| 4 | Usernames hidden from visitors | `?author=1`, the REST user list, users sitemap and oEmbed no longer reveal login names. |
| 5 | Same error for every failed login | Attackers can't tell whether a username exists. |
| 6 | Browser security headers | Stops the site being framed by other sites, and similar browser tricks. |
| 7 | Login limit | 5 wrong passwords for a username from one address locks that pair for 15 minutes. 20 failures from one address in an hour locks it for an hour. |
| 8 | Email login code for admins | After the right password, admins get a 6-digit code by email (valid 10 minutes) and enter it in the **Email code** box on `/wp-login.php`. A stolen password alone is no longer enough. |
| 9 | Admin guard and alerts | Anyone made an administrator without a logged-in admin doing it is turned back into a subscriber at once, and you get an email. Every new admin is emailed to the site admin address, and an hourly check emails you if the admin list changes (even if someone adds an admin straight into the database). |
| 10 | App passwords only for admins | Customers can't create API passwords. |
| 11 | No PHP in uploads | Adds a rule to `wp-content/uploads/.htaccess` so PHP files there can't run. Hackers usually hide backdoors in uploads. |

## How to log in as an admin from now on

1. Go to `https://kevalaniru.com/wp-login.php`.
2. Enter your username and password, leave **Email code** empty, and click **Log In**.
3. The page says a code was emailed. Open your email, then enter your password again **and** the 6-digit code, and click **Log In**.

Customers are not affected: they log in as before, with no code.

## If you're ever locked out

1. hPanel → **Files → File Manager** → `public_html/wp-config.php` → Edit.
2. Above the line `/* That's all, stop editing! */`, add:
   `define( 'DBS_SHIELD_LOGIN_OFF', true );`
3. Save. The login limit and the email code are now off. Log in, fix the problem (usually email sending), then delete that line again.

## What stays outside the theme (no plugin needed)

- **Firewall and malware scanning:** hPanel → **Security → Malware Scanner** (keep it on) and **Web Application Firewall** if offered on the plan.
- **Backups:** hPanel → **Websites → Backups** (daily backups on).
- **Passwords:** hPanel, every WordPress admin, database, FTP and email. Use a different strong password for each.

## Test plan before removing Wordfence

1. After deploy, log in at `/wp-login.php` and check the email code arrives and works.
2. In a private window, enter a wrong password 5 times and check you see the "Too many failed logins" message.
3. Users → Add New → create a test admin, check you get the "New administrator added" email, then delete the test user.
4. Only then: Plugins → Wordfence → Deactivate → Delete.

If something on the site misbehaves, untick the matching protection under Settings → Site Shield, or deactivate the plugin: deactivating also removes its uploads rule.
