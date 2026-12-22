# Well-wisher module

`classic-lotgd/heidi.php` · **Category:** Village · **Version:** 1.0 · **Author:** Shannon Brown
**Requires:** None (resets `tynan` prefs when DK points are reallocated)

## Summary
"Heidi's Place", a village hut where players can trade PvP fights for forest fights, donate gold for a small buff, and (optionally) pay gems to re-choose their dragon point allocation. Also randomly gives players an "anonymous" gold gift at new day.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert Heidi's Place.

## What it does
- **Access:** "Heidi's Place" appears in the market section of the configured village for players with at least 1 DK or level 10+, if any feature is enabled.
- **Blue candle** (if `changeallowed` > 0): lose 1 PvP fight, gain ceil(newday turns × `turnmult`/100) + `turnadd` forest fights (newday turns = base turns setting + spirits + "ff" DK points; defaults 10% + 3). Limited to `changeallowed` per day (default 1); each further burn uses 75% of the previous base.
- **Donation** (if `allowgift`): pay a computed amount of gold (usually 10 × level; see Notes) for the "Unselfishness" buff: 15 rounds, defense ×1.05, survives new day. The gold is not actually transferred to anyone.
- **Orange candles** (if `allowdp` and more than 10 DKs): pay gems equal to your DK count (in full, in installments of all your gems, or 25 at a time). When fully paid, all HP/attack/defense bought with DK points is removed, Tynan's stat buffs and prefs are reset, `dkpointspentreset` is fired, DK points are cleared and the player re-spends them at the next new day.
- **New day:** resets the PvP exchange count (unless it's a resurrection) and pending DP flag, records new-day turns, and with `findperc`% chance (25%) gives a gift of round(200–400 × level / max(10, DKs)) gold "beside your pillow".

## Settings
| Setting | Description | Default |
|---|---|---|
| changeallowed | How many PvP may players exchange per day (0 to `pvpday`) | 1 |
| allowgift | Allow gifting to other players | Yes |
| allowdp | Allow dragon point exchange | No |
| findperc | Percent of time a player finds a gift by their pillow | 25 |
| turnmult | Multiplier (percent) for the extra turns | 10 |
| turnadd | Addition for the extra turns | 3 |
| heidiloc | Where Heidi appears | main village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| pvpchange | How many changes have been done today | 0 |
| newdayturns | Turns the player had at new day | 0 |
| addgold | Gift amount received today | 0 |
| pendingdp | DK point reallocation pending | No |
| gemspaid | Gems paid so far toward DK point reallocation | 0 |

## Hooks
- `changesetting` — follows a village rename.
- `village` — adds the nav.
- `newday` — resets, records turns, random gold gift.
- Fires its own hooks `heidi-start` and `heidi-end` (with changeallowed/allowdp/allowgift/giftgold) for other modules to add options.
- Fires `dkpointspentreset` before wiping DK points.

## Database & files
None.

## Notes
- The "gift" at new day is created from nothing; donations don't fund it.
- Donation price: today's gift amount × round(min(1,DK) × max(1, DK×0.5/maxHP)) − max(1000, maxHP); if that is ≤0 (almost always), it becomes 10 × level.
- Line `$addgold*1.5;` in the newday hook has no effect (intended low-DK bonus never applies).
- Hardening: `op=orangepay&amt=` uses the amount from the URL without validating it or re-checking `allowdp`, DK count or gems on hand. The offered links only carry legitimate amounts (remaining owed, all gems on hand, or 25), and core checks the full URL against the allowed navs, so the amount can't be altered; adding validation would only be defensive.
- An `op=give` when `allowgift` is off falls through to the blue-candle branch (not reachable in normal flow, since the link isn't offered).
- Uses `each()`, removed in PHP 8.
