# Community Brothel

`classic-lotgd/brothel.php` · **Category:** Village · **Version:** 1.5 · **Author:** Kallell (Phofire), Converted by Chris Vorndran
**Requires:** None
**Source:** brothel.zip from dragonprime-reborn.ca

## Summary
An adult-themed village shop where players pay gems for time with a staff member, with a random reward afterwards. Content is suggestive (no explicit text); consider your audience before enabling.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Village nav (tavern section) in `brothloc`, for players with at least `mindk` dragon kills. Shop name is `shoppe`, owner `owner`.
- Entry requires `gemcost` gems (default 2) and fewer than `times` visits today (default 2). The player picks one of four female and/or four male staff (all eight if `allow` is on, otherwise only the opposite sex).
- Each visit costs `gemcost` gems, shows one of four short flavour stories, then a 1–10 outcome roll:
  - 40%: +2 forest fights.
  - 10%: robbed – all gold on hand lost.
  - 30%: find a pouch with 500 gold.
  - 20%: +5 charm.
- New day resets the visit counter.

## Settings
| Setting | Description | Default |
|---|---|---|
| gemcost | Gems per visit | 2 |
| times | Visits allowed per day | 2 |
| owner | Owner's name (female) | Ge'Mah |
| shoppe | Name of the shop | Ge'Mah's Relaxation Respite |
| allow | Allow same-sex partnering | 1 |
| m1–m4 | Male staff names | Vincent, Caramon, Timothy, Lancelot |
| f1–f4 | Female staff names | Elissa, Vermillion, Sapphire, Jessica |
| mindk | Minimum dragon kills before the shop appears | 0 |
| brothloc | Village where the shop appears | default village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| done | Visits today | 0 |

## Hooks
- `village`: shop link.
- `newday`: resets `done`.
- `changesetting`: follows a village rename.

## Database & files
None.

## Notes
- The flat 500-gold find makes each visit worth far more than 2 gems at low levels.
- The staff ops do not re-check gems or the daily limit; they rely on the entry page only offering the links when allowed.
- The flavour text is written for a male player with female staff and vice versa; with `allow` on, same-sex choices get the same text.
