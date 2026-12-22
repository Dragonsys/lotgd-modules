# Alternate Character Listing

`classic-lotgd/alt_char_list.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** alt_char_list.zip from dragonprime-reborn.ca

## Summary
A staff tool for spotting alternate characters (multi-accounts) by matching last IP, unique ID (cookie) and email address.

## Resurrection compatibility
**Not planned for conversion.** A staff tool that lists possible alternate characters by shared IP, cookie ID and email address, left unconverted.

## What it does
- Grotto link "Alternate Character List" and bio link "View Possible Alts" for Edit Comments staff and players with the `allowed` pref.
- **List page:** every account, `pp` per page (or one account when opened from a bio), with columns listing the other accounts that share its last IP, unique ID or email.
- **Search:** fuzzy name/login search showing each match's IP, unique ID and email, with a link to that account's alt list.

## Settings
| Setting | Description | Default |
|---|---|---|
| pp | Players per page | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allowed | User may view alts | 0 |

## Hooks
- `superuser`: grotto link.
- `bioinfo`: bio link.

## Database & files
Reads `accounts`.

## Notes
- Shows IP addresses and emails to anyone with Edit Comments (moderators) or the pref. Consider whether that suits your privacy policy.
- The list page runs three extra queries per account. On a large server a page of 50 makes 150+ queries.
- "Return to viewing character" builds `bio.php?char=$char` with an undefined `$char`, so the link is broken.
- Page navs drop the `id` filter.
- The posted search text goes into SQL unescaped (staff-only).
