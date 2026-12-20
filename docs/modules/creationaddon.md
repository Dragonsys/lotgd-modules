# Creation Addon

`classic-lotgd/creationaddon.php` · **Category:** Administrative · **Version:** 3.0.1 · **Author:** Billie Kennedy
**Requires:** None
**Source:** creationaddon.zip from dragonprime-reborn.ca

## Summary
Adds checks to the character creation page: minimum-age, terms and privacy-policy checkboxes, an optional birthday, and a "bad names" word filter with its own admin editor. It also links the terms and privacy policy in every page footer. The bad-name editor is reachable by anyone, logged in or not (see Notes).

## What it does
- **Create page:** shows `creationmsg`, then, depending on settings, checkboxes "I am at or over the age of N", "I have read the Terms and Agreements" and "I have read the Privacy Policy" (each linked to a popup showing the text), and month/day (and optional year 1935–2009) dropdowns for the birthday.
- **Validation:** account creation is blocked if a required box is unticked; if `chkbday` is on, the entered birth date must give an age of at least `age` (only passes when `requireage` is also on); if `filter_badnames` is on, the sanitized name is regex-matched against every entry in the bad names table.
- **After creation:** stores that the player ticked the boxes and their birthday as prefs.
- **Footer:** when `requireterms` / `requireprivacy` are on, every page footer gets links to the terms and privacy popups.
- **Admin:** Superuser grotto link "Bad Names Editor" (for SU_EDIT_USERS) lists bad names (click to delete) and has an "Add a Name" form.
- The `requirebday`, `showfooter` and `filter_titles` settings exist but are never used.

## Settings
| Setting | Description | Default |
|---|---|---|
| creationmsg | Message displayed to new users on the create page | Some Message |
| requireage | Require the player to confirm a minimum age | 1 |
| age | Minimum age | 13 |
| requireterms | Require the player to read the terms | 1 |
| terms | Terms text | Some Message |
| requireprivacy | Show Privacy Policy (and require the checkbox) | 1 |
| privacy | Privacy statement text | Some Message |
| askbday | Ask for the birthday | 0 |
| requirebday | Require the birthday (unused) | 0 |
| bdaymsg | Message for entering the birthday | Please enter your Birthday:`n |
| requireyear | Ask for the year | 0 |
| chkbday | Do an age check from the birthday | 0 |
| showfooter | Show terms/privacy in every footer (unused; footer links follow requireterms/requireprivacy) | 0 |
| filter_titles | Filter names for titles (unused) | 1 |
| filter_badnames | Filter names against the bad names table | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| ageverified | Player's age has been verified | 0 |
| termsverified | Player has read the terms | 0 |
| privacyverified | Player was shown the privacy statement | 0 |
| month | Birth month | 0 |
| day | Birth day | 0 |
| year | Birth year | 0 |

## Hooks
- `create-form` – adds the message, checkboxes and birthday fields.
- `check-create` – validates checkboxes, age and bad names; sets `blockaccount`.
- `process-create` – saves the prefs for the new account.
- `everyfooter` – adds terms/privacy links to the footer `source` area.
- `superuser` – Bad Names Editor link.

## Database & files
Creates table `badnames` (`bad_id` TINYINT auto-increment, `badname` VARCHAR(50)) on install. No other files.

## Notes
- **Security (serious):** the module sets `allowanonymous`, and `creationaddon_run()` has no superuser check. Anyone, even without logging in, can request `runmodule.php?module=creationaddon&op=delete&bad_id=...` or POST to `op=add`. `bad_id` and `bname` go into SQL unescaped, so this is an unauthenticated SQL injection (e.g. delete the whole table, or worse), in addition to letting anyone edit the bad names list.
- Bad names are used directly as regex patterns (no `preg_quote`), so an entry with regex characters can break the check or match too much.
- Install uses `each()` (removed in PHP 8) and `TYPE=MyISAM` (rejected by MySQL 5.5+), so the table is not created on modern servers.
- `bad_id` is TINYINT, limiting the list to 127 entries.
- The privacy-checkbox error message says "You must read the terms."
- `process-create` relies on a global `$shortname` from core create.php.
