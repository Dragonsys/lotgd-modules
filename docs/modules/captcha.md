# Captcha

`classic-lotgd/captcha.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
Anti-bot check: after a random number of page hits (about 75) the player's page is replaced by an image captcha; wrong answers several times in a row lock the account out for some hours. Correct answers can earn one gem per real day. Needs the GD extension with FreeType and TrueType fonts you supply.

## Resurrection compatibility
**Not planned for conversion.** I decided not to add captcha modules.

## What it does
- Every logged-in page view (except form submissions) counts down the player's `hitsleft`. The count is set to `pagehits` ± 25%.
- When it reaches 0 the page is intercepted with a "Bot detection" page: intro story, a PNG of `length` random characters rendered in random TrueType fonts, sizes and rotations, and an answer box. The original destination is remembered.
- Characters come from `ABCDEFGHJKMNPQRSTUVWXYZ!@#$%&?23456789` (I, L, 1, O, 0 are excluded); duplicates are avoided unless `allowdupes`. Answers are case-insensitive. `mistakes` allows that many wrong characters (only substitutions; missing or extra characters fail).
- **Correct:** counters reset; with `reward` on, +1 gem once per real day; then the player is sent to the page they were going to (or a success page with a Continue nav if `storysuccess` is set).
- **Wrong:** "Please try again" with a new captcha. After `maxfailures` wrong answers in a row the player is locked out for `lockouttime` hours and offered only Logout; logging in during the lockout shows a "Lockout" page.
- Players with the `nocaptcha` pref are exempt.
- Install step: create `modules/captcha/fonts/` and put `.ttf` files in it; install fails until that folder has at least one font. No fonts are included.

## Settings
| Setting | Description | Default |
|---|---|---|
| allcaps | Captchas all uppercase | Yes |
| allowdupes | Allow the same character more than once | No |
| reward | Reward a gem (max 1 per day) for answering | Yes |
| pagehits | Average page hits between captchas | 75 |
| mistakes | Wrong characters still accepted (0–2) | 0 |
| length | Characters per captcha (4–8) | 6 |
| lockouttime | Lockout length in hours (1–5) | 2 |
| maxfailures | Failures in a row before lockout (1–5) | 3 |
| storysetup | Intro text (4 `%s`: failures, time/times, hours, hour/hours) | English intro |
| storyreward | Reward explanation text | English text |
| successheader | Success page header | (empty) |
| storysuccess | Success text (empty = redirect straight on) | (empty) |
| continuenav | Continue nav text | (empty) |
| failureheader | Failure page header | (empty) |
| lockoutmsg | Lockout message (2 `%s`) | You have been locked out for %s %s. |
| retrymsg | Retry message | Please try again. |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lastcaptcha | Captcha last displayed (view only) | |
| curfail | Failures in a row (view only) | |
| hitsleft | Hits until next captcha | 0 |
| nocaptcha | Exempt from captchas | No |
| lastrewarded | Last date rewarded | 0000-00-00 |
| lastlockout | Last lockout time (GMT) | 0000-00-00 00:00:00 |
| interceptpage | Page the player was going to (view only) | |
| inprogress | Captcha in progress after a failure | No |

## Hooks
- `check-login`: blocks login during a lockout.
- `everyheader` (priority 10): hit countdown and captcha interception.

## Database & files
- No tables. Helper files in `modules/captcha/`: `hooks.php`, `display.php`, `execute.php` (image drawing and answer checking), `generate.php`, `getfonts.php`.
- Fonts folder `modules/captcha/fonts/` must be created by the admin.

## Notes
- After one wrong answer `inprogress` is set to 1, and while it is 1 the `everyheader` hook does not intercept or count hits at all. The player is normally held on the retry page by forced navigation, but if they leave it any other way (session restore, a new-day redirect, an admin edit) captchas stop for them until they answer one correctly. The first interception does not set `inprogress`, despite the pref's description.
- `$text{$i}` and `$str{$n}` string offsets are a fatal error on PHP 8.
- The return page is stored as `REQUEST_URI` without its first character, which only works when the game runs at the web root.
- The success text is output before `page_header()`.
