# Pawn Shop

`classic-lotgd/pawnshop.php` · **Category:** Village · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** pawnshop.zip from dragonprime-reborn.ca

## Summary
A village shop where players sell gems for a random amount of gold, a few per day. Two of its settings (days between visits, DK requirement) do not work.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Village nav** (tavern section) in the city set by `storeloc`.
- The shopkeeper buys one gem per click, up to `perday` gems per day (default 3).
- Price per gem: random between `minunder` and `maxunder` (25-100) for players below `level` (default 4), otherwise between `minover` and `maxover` (100-300).
- One of ten insulting appraisal lines is shown each time.
- New day resets the daily count.

## Settings
| Setting | Description | Default |
|---|---|---|
| storeloc | Shop location | capital |
| perday | Gems sold per day | 3 |
| lapse | Days between visits (0 = daily) | 0 |
| dkreq | Dragon kills required | 1 |
| minunder / maxunder | Gold per gem under the level limit | 25 / 100 |
| level | Level for the higher price | 4 |
| minover / maxover | Gold per gem at or above the level | 100 / 300 |
| shopname | Shop name | Ye Olde Pawn Shop |
| shopkeepname | Shopkeeper's name | Odin |
| shopkeeprace | Shopkeeper's race | Troll |
| shopkeepdesc | Shopkeeper description | retched old man |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| gemtoday | Gems sold today | 0 |
| gemtotal | Total gems sold | 0 |
| daysleft | Days until the next visit | 0 |

## Hooks
- `changesetting`: follows village renames.
- `newday`: counts down `daysleft`, resets `gemtoday`.
- `village`: nav.

## Database & files
None.

## Notes
- `dkreq` is never checked.
- `lapse` does not work: the sell page compares an undefined `$gemtoday` with `lapse`, and the shop never checks `daysleft` on entry. With the default `lapse` = 0 the "Sell another?" link is never shown, so the player has to leave and re-enter for each gem.
- Appraisal line 1 uses an undefined `$weapon`; line 5 prints the `level` setting as a gem count.
