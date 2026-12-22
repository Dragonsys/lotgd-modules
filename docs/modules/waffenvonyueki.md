# Yueki's kleines Waffenlädchen (Yueki's little weapon shop)

`classic-lotgd/waffenvonyueki.php` · **Category:** Village · **Version:** 1.0 · **Author:** Daisuke
**Requires:** None declared (location comes from the `villagekioto` module)
**Source:** lotgd-archivist/1.x_modules (anpera)

## Summary
A German-language village shop run by the elf Yueki that sells five combat buffs for gold and gems. A precedence bug means buyers are charged only 1 gold, and the shop only appears with the `villagekioto` module installed.

## Resurrection compatibility
**Not planned for conversion.** A module it requires, `villagekioto`, can't be found anywhere: it isn't in this repo or any archive I have searched, so the shop can never be reached.

## What it does
- **Village**: "Yueki's kleines Waffenlädchen" in the market section, shown only when the player's location equals the `villagename` setting of the `villagekioto` module.
- Five items, each a 15-round buff that survives new day:

| Item | Effect | Gold / gems (default) |
|---|---|---|
| Slomogift (slow poison) | Enemy defense ×0.5 | 5200 / 5 |
| Schleifstein (whetstone) | Attack ×1.2 | 5200 / 5 |
| Dolch (dagger) | Attack ×1.1, enemy defense ×0.9 | 3000 / 3 |
| Handschutz (hand guard) | Defense ×1.3 | 5200 / 5 |
| Rüstungspolitur (armor polish) | Enemy attack ×0.85 | 5500 / 6 |

- If the player lacks gold and/or gems, Yueki points at the price.
- Buying again just refreshes the buff.

## Settings
| Setting | Description | Default |
|---|---|---|
| yuekiloc | Where should the shop appear? (unused, see Notes) | game's default village |
| goldcost1 / gemcost1 | Slomogift price | 5200 / 5 |
| goldcost2 / gemcost2 | Schleifstein price | 5200 / 5 |
| goldcost3 / gemcost3 | Dolch price | 3000 / 3 |
| goldcost4 / gemcost4 | Handschutz price | 5200 / 5 |
| goldcost5 / gemcost5 | Rüstungspolitur price | 5500 / 6 |

## Player preferences
None.

## Hooks
- `village` – adds the shop link.

## Database & files
None.

## Notes
- **Payment bug:** each purchase does `$gold -= $goldcost && $gems -= $gemcost;`. PHP parses this as `$gold -= ($goldcost && ($gems -= $gemcost))`, so the gems are taken but only 1 gold is deducted. The gold check still applies, so players need the gold but keep it.
- The village hook reads `get_module_setting("villagename","villagekioto")` instead of its own `yuekiloc`; without the `villagekioto` module (not in this repo) the shop never appears.
- The file is Latin-1 encoded German; the "rüst" op name contains a non-ASCII character in the URL, which can break on UTF-8 servers.
- Several purchase texts are copy-pasted ("gives you the Slomogift" for the hand guard and armor polish), and the hand guard check uses `goldcost4` but deducts against `goldcost1`.
