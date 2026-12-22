# Donator Point Resurrection

`improbable-island/modules/dpresurrect.php` · **Category:** Shades · **Version:** 20090516 · **Author:** Dan Hall, AKA CavemanJoe, improbableisland.com
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a dead player spend donator points to be resurrected immediately from the graveyard (the Island's "FailBoat"). Small and works on stock core.

## What it does
- In the Ramius favours menu (`ramiusfavors`), players with at least `pointsrequired` unspent donator points (`donation - donationspent`) see "Buy your way off the FailBoat (N Donator Points)".
- Choosing it adds `pointsrequired` to `donationspent`, counts the use in `timestaken`, and gives a link to `newday.php?resurrection=true`, the normal resurrection path.

## Settings
| Setting | Description | Default |
|---|---|---|
| pointsrequired | Donator points required for a resurrection | 25 |
| timestaken | Number of times this option has been taken | 0 |

## Player preferences
None.

## Hooks
- `ramiusfavors`: offers the paid resurrection.

## Database & files
None.

## Notes
- The page itself never checks the point balance or whether the player is dead. It trusts that the player arrived through the favours menu.
- `debug()` prints the points left in the favours menu.
- Text uses Island names ("The Watcher", "FailBoat"); otherwise stock-compatible.
