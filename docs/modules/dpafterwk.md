# WK DonationPoints

`classic-lotgd/dpafterwk.php` · **Category:** General · **Version:** 1.0 · **Author:** Daisuke
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (anpera)

## Summary
A tiny German module that grants donation points for a flawless ("perfect") thrill-seeking forest fight. "WK" is German shorthand for Waldkampf (forest fight).

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this forest fight reward out of the conversion.

## What it does
- On every battle victory, if the enemy did no damage (`diddamage != 1`) and the current request has `type=thrill`, the player gets `dp` donation points (default 1) and sees "Du erhälst N DP's" ("You receive N DP").
- The points are added to `donation` (total earned), so they become spendable in the Hunter's Lodge.

## Settings
| Setting | Description | Default |
|---|---|---|
| dp | Donation points for a perfect forest fight (1–15) | 1 |

## Player preferences
None.

## Hooks
- `battle-victory`: awards the points.

## Database & files
None.

## Notes
- The `type=thrill` check reads the current URL. Only the first forest request ("Go Thrillseeking", `forest.php?op=search&type=thrill`) carries it; later rounds use `forest.php?op=fight`, so in practice only fights won on that first request pay out.
- The hook does not check that the fight was in the forest; any battle won flawlessly on a request with `type=thrill` would count.
- Player text is German only and the file uses ISO-8859-1 umlauts.
