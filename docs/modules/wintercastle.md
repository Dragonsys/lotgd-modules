# Winter Castle, copy of Haunted House

`classic-lotgd/wintercastle.php` · **Category:** Winter · **Version:** 0.1 · **Author:** Based on work by KainStrider
**Requires:** None declared (uses `wc_trickortreat` and `wc_casper`)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A seasonal explorable location reached from the village gates during a date window (default all of December). It is mostly descriptive rooms with chat areas, plus links to the Winter Castle trick-or-treat door and Casper's rock-paper-scissors game.

## Resurrection compatibility
**Not planned for conversion.** The Winter Castle is a seasonal location, and I'm not offering seasonal modules on Resurrection Enhanced.

## What it does
- **Village** (between `start` and `end`): a line about an ice parlor near the gates and a "Winter Castle" link in the Village Gates section.
- Rooms:
  - **Snowy Gate** – "Enter the Gate" or back to the village.
  - **Castle main hall** – chat area `wintercastle`; links upstairs, to the cellar and to the gardens.
  - **Frosty Garden** – chat area `wc_garden`.
  - **Second floor** – "Knock on the Locked Door" (`wc_trickortreat`).
  - **Cellar** – chat area `wc_cellar`, "The Left Room" and a `hhbasement-navs` hook for other modules.
  - **Left Room** – "Speak To Casper" (`wc_casper`).
- Every page has "Return to the Gates".

## Settings
| Setting | Description | Default |
|---|---|---|
| start | Activation start date (mm-dd) | 12-1 |
| end | Activation end date (mm-dd) | 12-31 |

## Player preferences
None.

## Hooks
- `Village` (registered with a capital V; handled as `village`) – adds the castle link while the date window is open.

Calls `hhbasement-navs` in the cellar for other modules.

## Database & files
Commentary sections `wintercastle`, `wc_garden`, `wc_cellar`.

## Notes
- The hook is registered as `Village`. It only fires because MySQL's default case-insensitive collation matches it to `village`; on a case-sensitive setup the castle link would never appear.
- The end date is converted to midnight at the start of that day, so the default window actually closes at the start of December 31. A window crossing New Year (e.g. 12-15 to 01-05) never matches.
- The date window only hides the village link; `wc_trickortreat`'s village text still runs all year.
- Copied from `hauntedhouse`; comments and commented-out links (applebob, gravestones, pumpkin patch) are leftovers.
