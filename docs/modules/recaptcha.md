# Google ReCaptcha Plugin

`classic-lotgd/recaptcha.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (PHP curl extension must be loaded to install)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Puts a Google reCAPTCHA (v2 checkbox) on the character creation form and the petition form, and rejects submissions whose captcha does not verify. Useful against bot sign-ups and petition spam if you have Google site keys.

## Resurrection compatibility
**Not planned for conversion.** I decided not to add captcha modules.

## What it does
- **Create form / petition form**: loads `https://www.google.com/recaptcha/api.js` and shows the reCAPTCHA widget (dark theme) using the `sitekey` setting.
- **On submit** (account creation check and petition add): posts the `g-recaptcha-response` field and `sitesecret` to Google's `siteverify` endpoint. If Google does not answer `success`, the petition is cancelled and account creation is blocked with "Sorry, but you entered the wrong captcha code".
- If the curl extension is not loaded at runtime, it prints "Verification by Captcha disabled" and lets everything through.

## Settings
| Setting | Description | Default |
|---|---|---|
| sitekey | Your Google Site Key | KEY |
| sitesecret | Your Google Site Secret | SECRET |

## Player preferences
None.

## Hooks
- `create-form`, `petitionform` (priority 50) – output the captcha widget.
- `check-create`, `addpetition` (priority 50) – verify the captcha with Google and cancel/block on failure.

## Database & files
No tables. External URLs: `https://www.google.com/recaptcha/api.js`, `https://www.google.com/recaptcha/api/siteverify`.

## Notes
- Install refuses without the curl extension, but the verification actually uses `file_get_contents()` with a stream context, so it needs `allow_url_fopen` rather than curl.
- The error-code display reads `$answer->{'error-codes'}`, an undefined variable (should be `$captcha_success`), so the reason shown is always "not-available".
- If the Google request fails entirely, `json_decode` returns null and the submission is rejected (fails closed).
- `override_forced_nav` is set but the module has no run page, so it has no effect.
- The `check-create` arguments it sets (`blockaccount`, `msg`) must be honoured by your core's create.php.
