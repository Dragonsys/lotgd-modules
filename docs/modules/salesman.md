# Shady Salesman

`classic-lotgd/salesman.php` · **Category:** Inn Specials · **Version:** 1.5 · **Author:** Red Yates
**Requires:** None (optionally reads `drinks`, `cedrikspotions`, `globalhp`, `wayofthehero`)

## Summary
An inn special event where a shady salesman offers a mystery item for gold. Most results are good, about a quarter are bad, and turning him down can get you robbed. Seen at most once per game day.

## What it does
- Triggers as an inn event with chance `rawchance`, but only if the player has not seen him today (`seentoday`). `seentoday` is set when he appears and cleared at new day.
- Price is `costperlevel * level` gold. If the player cannot afford it, he slinks off and nothing happens.
- **Pass**: 1 in 4 chance he steals the price anyway (gold floored at 0).
- **Accept**: pays the price, then rolls 1-50 (1-48 if the player already owns the rare coin):

| Roll | Result |
|---|---|
| 1-6 | +1 gem |
| 7-8 | "rare coin" that is just +1 gold |
| 9-14 | +1 forest turn |
| 15-16 | -1 turn (if any) |
| 17-22 | heal 1/4 of max HP (not capped at max) |
| 23-24 | lose 1/4 of max HP (min 1) |
| 25-30 | ale: +33 drunkenness (`drinks` pref); 1/3 chance +1 turn, else +10% max HP; 10-round "Buzz" buff (atk x1.25). Spilled if already at max drunk |
| 31-32 | bad ale: +33 drunkenness; 1/3 chance -1 turn, else -5% max HP; 10-round "Tipsiness" (def x0.95) |
| 33-35 | +max HP (cedrikspotions `vitalgain`, or 1) |
| 36 | -max HP by the same amount if max HP > level*10, otherwise acts like roll 23-24 |
| 37-39 | +charm (cedrikspotions `charmgain`, or 1) |
| 40 | -charm by the same amount (min 0) |
| 41-43 | weapon gets " +1" (+1 dmg, +1 attack, value x1.33) or removes an existing " -1" |
| 44 | weapon gets " -1" (inverse of the above, value x0.75) |
| 45-47 | armor " +1" (+1 def) as for weapons |
| 48 | armor " -1" |
| 49-50 | sets the `hascoin` pref (the rare gold coin) |

  Weapon/armor results give an empty box if the player has a `wayofthehero` weapon/armour level.

## Settings
| Setting | Description | Default |
|---|---|---|
| rawchance | Raw chance of encountering the salesman (5-100) | 50 |
| costperlevel | Gold per level to buy from salesman | 25 |
| carrydk | Do max hitpoints gained/lost carry across DKs? | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seentoday | Has the player encountered the salesman today | No |
| hascoin | Does the player have the rare gold coin | No |
| extrahps | How many extra hitpoints has the user gained/lost | (none) |

## Hooks
- `inn` (event hook): the encounter; chance is `rawchance`, or 0 if seen today.
- `newday`: clears `seentoday`.

## Database & files
None.

## Notes
- `carrydk` (and `globalhp`'s `carrydk`) only change the wording "permanently"/"temporarily". The module tracks `extrahps` but has no `hprecalc`/dragonkill hook, so nothing actually carries HP across a dragon kill or removes it.
- `hascoin` is never used for anything except removing rolls 49-50; the header comment says it was meant for future use.
- The bad-ale turn loss does not check for 0 turns, so turns can go negative.
- `salesman_install()` has no `return true`.
- A purchase is logged with `debuglog`; most outcomes are not.
