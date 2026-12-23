=== DBS Easy Forms ===
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

Lead forms for WordPress that send every entry straight to DBS Easy CRM.

== Description ==

* Drag-and-drop builder: name, email, phone with country code, paragraph, number, dropdown, choice, checkboxes, date, time, website, star rating, file upload, consent tick, hidden values, headings and steps.
* Multi-step forms with a progress bar, Next and Back.
* Show or hide any field based on other answers (all/any rules; is, is not, contains, empty, more than, less than). The server checks the same rules.
* Indian mobile numbers checked properly (+91, 10 digits starting 6–9); other countries by length.
* Spam protection: hidden trap field, "filled in too fast" check, a limit per visitor, and optional Cloudflare Turnstile or Google reCAPTCHA v3.
* Ad tracking with no hidden fields: UTM tags, Google and Meta click ids (gclid, gbraid, wbraid, fbclid, fbc, fbp), TikTok and Microsoft click ids, landing page, referrer and first visit, kept for 90 days.
* CRM: map each field to the CRM's own fields or its custom fields, choose the starting stage, the teammate who gets the lead and tags, per form.
* Never loses a lead: every entry is kept in WordPress first; if the CRM can't be reached it is sent again automatically.
* Forms can be saved to the CRM and loaded on other sites (or edited in the CRM later).
* Entries screen with search, "Send to CRM now" and CSV download (opens correctly in Excel, Hindi and ₹ included).
* Email alert per form, thank-you message or redirect to a thank-you page, Google Tag Manager event `dbsef_submit`.
* Use it as a block, a shortcode `[dbs_form id="12"]` or an Elementor widget. Modern style, or your theme's own fields.

== Installation ==

1. Plugins → Add New → Upload Plugin → choose dbs-easy-forms.zip → Install → Activate.
2. Forms → Settings: enter your CRM address and API key (CRM → Settings → Website & tracking). Click "Test and load CRM fields".
3. Forms → New form. Build it, set where leads go on the CRM tab, Save.
4. Add the "DBS Easy Form" block to a page (or paste the shortcode). Submit a test entry: it shows in Forms → Entries and in the CRM pipeline.

== Developers ==

    // Change what is sent to the CRM
    add_filter( 'dbsef_crm_payload', function ( $payload, $form, $values ) { return $payload; }, 10, 3 );
    // After every entry
    add_action( 'dbsef_submitted', function ( $form, $answers, $payload, $entry_id ) {}, 10, 4 );
    // In the browser
    document.addEventListener( 'dbsef:submitted', function ( e ) { console.log( e.detail.formId ); } );

Other filters: dbsef_country_codes, dbsef_rate_limit, dbsef_recaptcha_score, dbsef_client_ip.

== Changelog ==

= 1.0.0 =
* First release.
