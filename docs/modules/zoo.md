# Noswal's Zoo

`classic-lotgd/zoo.php` · **Category:** Village · **Version:** 1.1 · **Author:** Zach Lawson
**Requires:** None
**Source:** zoo.zip from dragonprime-reborn.ca

## Summary
A village zoo, either a permanent shop in one city or a random village event, where players pay a small fee to visit one animal enclosure for a chance at a short combat buff, charm or an extra forest fight (or the opposite).

## What it does
- **Permanent shop**: "Noswal's Zoo (X gold)" in the market section of the village set by `zooloc`. Entry costs level x 10 gold.
- **Random event** (if `random` is on): a village event that appears with `zoochance` percent (default 25) on top of the event roll and offers Enter / Don't enter.
- Daily visits are limited by `visits` (default 1; 0 = unlimited). Without enough gold the player is thrown out and loses 10% of current hitpoints.
- Inside, the player picks one enclosure (roll 1–100):
  - **Gorillas**: `strength`% (75) attack buff of +`sbuffamt`% (10%) for `buffturns` rounds (10); top `sfail`% (10) a matching attack debuff; otherwise asleep.
  - **Elephants**: same with defense (`defense`, `dfail`, `dbuffamt`).
  - **Peacocks**: `charm`% (75) +`charmamt` charm (1); top `cfail`% (10) -`charmamt` charm.
  - **Reptile house**: +1 forest fight when the roll is at least `turn` (default 50), so about 51%; the intended `tfail` turn loss can never happen (see Notes).

## Settings
| Setting | Description | Default |
|---|---|---|
| zooloc | Village where the zoo appears (if not random) | game's village name |
| random | Zoo is a random event | 0 |
| zoochance | Chance the zoo appears as a random event (0 = off) | 25 |
| strength / sfail / sbuffamt | Gorilla buff chance / debuff chance / percent | 75 / 10 / 10 |
| defense / dfail / dbuffamt | Elephant buff chance / debuff chance / percent | 75 / 10 / 10 |
| buffturns | Buff length in rounds | 10 |
| charm / cfail / charmamt | Peacock gain chance / loss chance / amount | 75 / 10 / 1 |
| turn / tfail / turnamt | Reptile house gain chance / loss chance / turns | 50 / 10 / 1 |
| visits | Visits per day (0 = infinite) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| been | Visits today | 0 |

## Hooks
- `village`: zoo link in `zooloc` (added even when `random` is on).
- `newday`: resets `been`.
- `changesetting`: follows a village rename.
- Event hook `village`: chance 100; the event only shows something when `random` is on and the `zoochance` roll succeeds.

## Database & files
None.

## Notes
- The reptile house checks `turn <= roll` for success, which also covers every roll that the `tfail` branch would need, so the turn-loss outcome is unreachable; `turnamt` is ignored (always +1).
- `zoo_runevent()` does not declare `global $session`, so the event text shows the price as 0 gold (the real charge on entry is level x 10).
- Peacock charm loss can take charm below 0.
