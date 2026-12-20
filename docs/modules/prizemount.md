# Prize Mount

`classic-lotgd/prizemount.php` · **Category:** General · **Version:** 1.15 · **Author:** JT Traub, with minor modifications by Chris Vorndran
**Requires:** None (cooperates with `mountupgrade`, `namedmount`)

## Summary
Rewards donations with temporary use of a special mount: each $5 donated gives a number of game days with the prize mount, after which the player's old mount comes back.

## Resurrection compatibility
**Not planned for conversion.** Rewards real-money donations in $5 steps; the game takes no payment.

## What it does
- When `awarding` is on and a donation is recorded, the donor gets `daysper5` game days (default 3) per $5 (500 points) unless they opted out (`user_reject`). They get a system mail. A reversed (negative) donation removes days and mails the player.
- On the first new day with days left, the player's current mount is saved and replaced by the prize mount (or its `mountupgrade` form via the `gainprizemount` hook). Each new day counts down and tells the player how many days remain.
- When days reach 0, on the next new day the old mount is restored (`loseprizemount` hook fires).
- While riding a prize mount (or any mount it upgrades into), buying and selling at the stables is blocked with a message.

## Settings
| Setting | Description | Default |
|---|---|---|
| mountid | Which mount to award (dropdown of all mounts) | 0 (none; module does nothing) |
| daysper5 | Game days awarded per $5 donated (2–10) | 3 |
| awarding | Are prize mounts being handed out | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| oldmount | Id of old mount (view only) | (none) |
| daysleft | Days left with the prize mount | 0 |
| carryed | Dollars donated not used on mount | 0 |
| user_reject | Opt out of receiving the prize mount | 0 |

## Hooks
- `pre-newday` — swaps mounts in and out and counts down days.
- `donation` — awards or removes days.
- `header-stables`, `footer-stables` — block buy/sell while on a prize mount.
- Fires `gainprizemount`, `loseprizemount` and `stable-mount` for other modules.

## Database & files
None. Deletes its own `oldmount` row from `module_userprefs` when the mount is returned.

## Notes
- Leftover-amount bug: `$amt` is used (line 103) before it is assigned, so the remainder of a donation that isn't a multiple of $5 is never carried over; `carryed` effectively never grows.
- Building the settings dropdown runs `LOCK TABLES mounts WRITE` / `UNLOCK TABLES` every time the module info is loaded.
- The upgrade chain walk (`while` over `upgradeto`) has no loop guard; a circular `mountupgrade` chain would hang the request.
