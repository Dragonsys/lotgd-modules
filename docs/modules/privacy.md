# Privacy Policy

`classic-lotgd/privacy.php` · **Category:** General · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
Adds a "Privacy Policy" popup linked from the login page, the About page and the character creation form. The text is the original lotgd.net / logd.dragoncat.net policy, so any other server must rewrite it before using the module.

## Resurrection compatibility
**Not planned for conversion.** The core already has a privacy page.

## What it does
- Adds a "Privacy Policy" popup nav on the home page (`index`) and the About page, and on the account creation form both the nav and a "please read our privacy policy" link.
- The popup shows a table of contents and sections: commitment to privacy, information collected (username, password, email, session cookie, IP logs, mail and commentary), how it is used, data security, children's privacy, access/correction, and contact via petition. It names LotGD.net, MightyE.org and LoGD.DragonCat.net as the covered sites and refers to the U.S. PATRIOT Act.
- All text goes through the translator, so a server could replace it with translations, but the simpler route is editing `privacy_run()`.

## Settings
None.

## Player preferences
None.

## Hooks
- `about` – popup nav.
- `index` – popup nav on the login page.
- `create-form` – nav and inline link on the account creation form.

## Database & files
None. Contains links to `http://lotgd.net`, `http://logd.mightye.org`, `http://logd.dragoncat.net`.

## Notes
- `allowanonymous` and `override_forced_nav` are set so logged-out visitors can open it; the page only prints static text, so this is safe.
- The policy text is hard-coded and site-specific (operators, domains, advertising use); publishing it unchanged on another server would be misleading.
