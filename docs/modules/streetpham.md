# Street Pharmacist

`classic-lotgd/streetpham.php` · **Category:** Village · **Version:** 1.01 · **Author:** Mr Zone
**Requires:** theflu (The Flu by Mr Zone)
**Source:** streetpham0.zip from dragonprime-reborn.ca

## Summary
A village shop selling herbal buffs and flu cures (for The Flu module), plus a service to infect another player with the flu. Contains a serious balance bug and SQL injection; see Notes.

## Resurrection compatibility
**Not planned for conversion.** Requires `theflu`, which is not planned (`getflu`, its successor, is not planned either).

## What it does
- "The Street Pharmacist" nav in the tavern section of the village set in `streetphamloc`.
- Items (price = setting x player level, each with a confirm screen):
  - Ginseng Roots: buff atk x1.03 for 20 rounds.
  - Dragon Weed: def x1.05, atk x1.02 for 25 rounds.
  - Herbal Ale: **max hitpoints x1.15 (permanent)**, 79% chance of +1 forest fight, def x1.1 / atk x1.09 for 25 rounds.
  - Mushroom Ale: heals to full, 60% chance of +1 forest fight, def x1.09 / atk x1.11 for 30 rounds.
  - Immune Boost grades C/B/A (only if theflu is active; cost x1, x1.2, x1.5): only works if the player has the flu (otherwise refunded); 58/75/100% chance to cure via `modules/lib/flu.php`, else a permanent-round buff offsetting the flu penalties; same chance of +1 forest fight.
- **Poison a Foe**: search for a player by name, click a name to pay `poison1` gold; `plyfluchance`% chance the victim is infected (via `theflu_poison()` in `modules/lib/flu.php`).

## Settings
| Setting | Description | Default |
|---|---|---|
| costroots | Cost of Ginseng Roots x level | 25 |
| costweed | Cost of Dragon Weed x level | 50 |
| costherbale | Cost of Herbal Ale x level | 125 |
| costmushale | Cost of Mushroom Elixir x level | 155 |
| costcure | Base cost of flu cure x level | 420 |
| plyInfect | Allow players to infect each other? | 1 |
| poison1 | Cost to cast the flu upon another player | 10000 |
| plyfluchance | Chance the player will be infected (20–100) | 70 |
| streetphamloc | Where the Street Pharmacist sets up shop | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| poisinedtoday | Has user poisoned today? | 0 |

## Hooks
- `village` – shop nav in the configured village.
- `changesetting` – follows a village rename.
- `newday` – resets a non-existent pref `scaretoday` (does nothing useful).
- `everyfooter` – registered but not handled.

## Database & files
Reads `accounts` for the victim search. Uses `modules/lib/flu.php` and prefs/settings of `theflu`.

## Notes
- **SQL injection:** the victim search puts POST field `txtsearch` unescaped into a `LIKE '%...%'` query.
- **Balance:** Herbal Ale multiplies max hitpoints by 1.15 permanently with no daily limit; repeated purchases grow max HP without bound until the next dragon kill.
- `plyInfect` and `poisinedtoday` are never checked: poisoning has no daily limit and cannot be disabled.
- The "victim already sick/immune" check reads the buyer's own flu prefs, not the victim's.
- `case root:` etc. use bare constants as case labels: fatal on PHP 8.
- Prices are carried in the query string; this relies on the nav flow rather than recomputing the price.
