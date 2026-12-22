# Title Change

`classic-lotgd/titlechange.php` · **Category:** Lodge · **Version:** 1.1 · **Author:** JT Traub
**Requires:** None

## Summary
A Hunter's Lodge reward that lets donors set a custom title (the prefix before their name). It can be a free unlock at a points threshold or an actual purchase that spends points.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert this Hunter's Lodge title reward.

## What it does
- In the Lodge, shows "Set Custom Title (cost)" once the player's total donation points reach `initialpoints` + (titles bought x `extrapoints`).
- The player types a title (form limit 25 characters), sees a preview of the title and full name, then confirms.
- Title cleanup: line breaks removed; bold/italic codes stripped if disallowed; spaces handled per `spaceinname`; center/`H`/`w` codes and HTML removed. A blank title is allowed only if `blank` is on.
- On confirm: name updated, news item "X has become known as Y", `namechange` hook fired, `timespurchased` +1. If `take` is on, the cost is added to `donationspent`.
- Adds a line to the Lodge points description explaining the cost.

## Settings
| Setting | Description | Default |
|---|---|---|
| initialpoints | Donator points needed for the first title change | 5000 |
| extrapoints | Additional donator points needed for later changes | 0 |
| take | Actually remove points when purchasing a title? | No |
| bold | Allow bold? | Yes |
| italics | Allow italics? | Yes |
| blank | Allow blank titles? | Yes |
| spaceinname | Allow spaces in custom titles? | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| timespurchased | How many title changes have been bought | 0 |

## Hooks
- `lodge`: adds the title-change nav when eligible.
- `pointsdesc`: describes the reward on the Lodge points page.

## Database & files
None.

## Notes
- When `take` is on, the charge uses `get_module_setting("timespurchased")` instead of the pref, so every purchase is charged `initialpoints`, never `extrapoints`.
- Eligibility compares against total `donation`, not unspent points (`donation - donationspent`), so with `take` on a player can buy titles with points already spent elsewhere.
- The 25-character limit is only the HTML `maxlength`; the server does not check length. The confirm step reads the title back from its nav URL without re-sanitizing; that nav is built from the sanitized preview and core enforces offered navs, so this is not player-exploitable.
