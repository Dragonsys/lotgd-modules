# Small Petition Captcha

`classic-lotgd/smallcaptcha_111.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/lotgd_avanae (modules)

## Summary
Adds a simple 4-digit captcha to the petition (help request) form to stop spam bots. This version is written for PHP 7.4+; the check can be bypassed trivially.

## Resurrection compatibility
**Not planned for conversion.** I decided not to add captcha modules.

## What it does
- **Petition form**: shows a random 4-digit number drawn as a block-pixel picture (white/black table cells) and a "Captcha Code" box. A hidden field carries sha1(number) plus today's date code.
- **Petition submit**: if the typed code's sha1 plus the date code does not match the hidden field, the petition is cancelled with "Sorry, but you entered the wrong captcha code, try again".

## Settings
None. (A commented-out mail-limit settings block was left over from another module.)

## Player preferences
None.

## Hooks
- `petitionform` (priority 50) – draws the captcha and adds the fields.
- `addpetition` (priority 50) – checks the answer and cancels the petition on mismatch.

## Database & files
None. The digit drawing classes `Digit` and `Number` are in the namespace `Lotgd\Modules\SmallCaptcha` inside the module file.

## Notes
- Requires PHP 7.4+ (typed properties, `declare(strict_types=1)`, return types).
- **Security:** the expected answer is not stored on the server; the check only compares two POST fields with each other. A bot can submit any `gamma` together with `alpha = sha1(gamma) . date("zty")` and pass. Even used as intended, the sha1 of a 4-digit number in the hidden field can be reversed in a few thousand tries. It stops only bots that do not know this module.
- `override_forced_nav` is set, though the module has no run page that needs it.
