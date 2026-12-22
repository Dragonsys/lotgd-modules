# Namesextension

`classic-lotgd/namesextension.php` · **Category:** Names · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A helper that stores each player's bare name (without title) in a module pref, plus a one-shot megauser conversion that fills the pref for all accounts.

## Resurrection compatibility
**Not planned for conversion.** A helper that stores bare names for other modules, and no module in this repo uses it.

## What it does
- **Grotto** (megausers only): "Name Conversion" under Conversions.
- The conversion walks every account, strips the custom title (or, if none, the normal title) from the front of `name`, removes `` `0 `` codes, saves the result in the `name` pref, and prints one line per account.
- Other Shinobi Legends modules read this pref; this module does not update it when names change later.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| name | The name of the player | (empty) |

## Hooks
- `superuser`: adds the nav for SU_MEGAUSER.

## Database & files
Reads `accounts` (name, ctitle, title).

## Notes
- `run()` doesn't check superuser flags and leaves that to the Grotto nav.
- On a large server the conversion does one pref write and one output line per account on a single page.
- Uses `mb_*` functions, so the mbstring extension is needed.
