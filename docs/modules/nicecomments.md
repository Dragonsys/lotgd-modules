# Nice Comments Comment Sanitizer

`classic-lotgd/nicecomments.php` · **Category:** Commentary · **Version:** 1.0 · **Author:** Eric Stevens
**Requires:** None

## Summary
Rewrites chat shorthand and shouting in commentary into more in-character text (for example "lol" becomes an emote, "u" becomes "you", ALL CAPS gets lowered).

## What it does
Runs on every commentary post (code in `modules/nicecomments/dohook.php`):
- **Emotes (`do_emotes`):** a post that is only "hehe", "haha", "lol", "gtg", "bbiab", "brb"-style shorthand, "rofl", "lmao" or "wtf" (with trailing !, ., 1, "one", "eleven") becomes a `:` emote such as ":laughs heartily!". Inside other text, words such as omg, brb, bbl, wb, ty, yom, motd, dk/dks, rng, lvl, g2g, atm are expanded ("Goodness!", "I'll be right back.", "dragon kill", etc.).
- **AOL speak (`do_aol`):** u, r, ur, ru, ne1/ne, n00b/newb, a/s/l, sum1/someone, som/sum, wun are replaced with plain English.
- **Caps (`do_caps`):** if a post longer than 5 characters is at least half capital letters, every word is changed to have only its first letter capitalised.

## Settings
| Setting | Description | Default |
|---|---|---|
| do_emotes | Perform common emote replacements (such as hehe => /me chuckles) | 1 |
| do_aol | Perform common AOL chat replacements (such as ne1 => any one) | 1 |
| do_caps | Check for excessive capitalization | 1 |

## Player preferences
None.

## Hooks
- `commentary` (priority 25) — rewrites `commentline`.

## Database & files
- `modules/nicecomments/dohook.php` holds the hook logic.

## Notes
- The caps fix uses `preg_replace` with the `/e` modifier, removed in PHP 7; on modern PHP that step fails and returns nothing/warns.
- Replacements add a trailing space after each replaced word, and the single-letter rules ("u", "r") will also change legitimate uses (e.g. "Plan B, r" or the letter "u" in role-play).
- The "lmao" emote uses his/her based on the player's sex.
