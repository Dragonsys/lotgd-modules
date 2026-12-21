# External Links

`classic-lotgd/extlinks.php` · **Category:** General · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None

## Summary
Adds up to five admin-defined external links (forums, wiki, Discord and so on) to the nav bar on the login page, the villages and/or the Shades.

## Resurrection compatibility
**Not planned for conversion.** It only adds a few admin-set external links to the login page, villages and Shades.

## What it does
- For each of 5 link slots the admin sets a nav heading, link text, URL and where it appears (any of Index page, Village, Shades).
- A link is added only if both its text and URL are set; it opens in a popup window. The heading is added even if the slot has no text/URL.
- Works for logged-out visitors (`allowanonymous`), so links can appear on the home page.
- Slot 1 defaults to "Forums" / "LoGD Main Forums" / http://lotgd.net/forum in all three places; change or clear it for your own server.

## Settings
| Setting | Description | Default |
|---|---|---|
| link1heading | Nav heading for Link 1 | Forums |
| link1title | Text for Link 1 | LoGD Main Forums |
| link1link | URL for Link 1 | http://lotgd.net/forum |
| link1show | Link 1 display locations (bitfield: 1 Index, 2 Village, 4 Shades) | 7 (all) |
| link2heading ... link5heading | Nav heading for Links 2-5 | (empty) |
| link2title ... link5title | Text for Links 2-5 | (empty) |
| link2link ... link5link | URL for Links 2-5 | (empty) |
| link2show ... link5show | Display locations for Links 2-5 | 0 (nowhere) |

## Player preferences
None.

## Hooks
- `village` — adds links flagged for Village.
- `footer-shades` — adds links flagged for Shades.
- `index` — adds links flagged for the Index page.
- `validatesettings` — converts the bitfield checkboxes back into numbers when saving.

## Database & files
None. Calls no URLs itself; it only links to them.

## Notes
- Uses `each()` in `validatesettings` (removed in PHP 8).
