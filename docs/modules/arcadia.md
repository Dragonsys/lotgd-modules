# Arcadia Village

`classic-lotgd/arcadia.php` · **Category:** Village · **Version:** 2.1 · **Author:** Dhampir Kampf
**Requires:** None
**Source:** arcadia.zip from dragonprime-reborn.ca

## Summary
A private "City of Gods" page for veteran players (default 31+ dragon kills) or players an admin lets in: a chat area plus up to ten admin-configured shortcut navs.

## What it does
- **Village**: under the gate nav, "Arcadia - City of Gods" for players with at least `adks` dragon kills who are not banned, or for anyone with the `allowed` pref.
- **Arcadia page**: welcome text, commentary section `arcadia` (25 lines), Forest and village navs, and an "Other" nav group built from `nav1`…`nav10` titles and URLs (defaults: weapons, armor, bank, stables, inn).

## Settings
| Setting | Description | Default |
|---|---|---|
| adks | DKs required to visit Arcadia | 31 |
| nav1 / nav1url | Title and URL of nav 1 | MightyE's Weaponry / weapons.php |
| nav2 / nav2url | Title and URL of nav 2 | Pegasus Armor / armor.php |
| nav3 / nav3url | Title and URL of nav 3 | Ye Olde Bank / bank.php |
| nav4 / nav4url | Title and URL of nav 4 | Merick's Stables / stables.php |
| nav5 / nav5url | Title and URL of nav 5 | The Inn / inn.php |
| nav6 … nav10 (+url) | Titles and URLs of navs 6–10 | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| banned | Is user banned from Arcadia? | No |
| allowed | Is user allowed to visit Arcadia? | No |

## Hooks
- `village`: Arcadia nav.
- `moderate`: adds the Arcadia commentary section.

## Database & files
No tables. Commentary section `arcadia`.

## Notes
- The file starts with the short tag `<?`; on servers with `short_open_tag` off it will not run. It also `require_once`s `common.php` and other core libs at load time.
- `banned` does not override `allowed`: an allowed player who is banned still gets the nav, and a player who qualifies both ways sees the nav twice.
- The Nav settings have no type, so they show as plain text fields; empty nav slots produce blank `addnav` calls.
- Shares the `arcadia` commentary section with the Arcadian District module.
