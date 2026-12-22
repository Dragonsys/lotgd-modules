# Race - Werewolf

`classic-lotgd/racewerewolf.php` · **Category:** Races · **Version:** 1.04 · **Author:** Enhas, based on caravan and dwarvenfight by Shannon Brown and Chris Vorndran
**Requires:** racehuman 1.0, moons 1.0, rabidwerewolf 1.01
**Source:** Races__racewerewolf.zip from dragonprime-reborn.ca

## Summary
A temporary race: Humans who have been infected (by the `rabidwerewolf` forest event) may turn into Werewolves on a full-moon new day. They stay Werewolves for a set number of game days with a strong attack buff, optionally with a bounty on their head, then turn back into Humans.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Infected Humans would turn into a Werewolf race, and the new day refuses that race. The module sets `accounts.race` to Werewolf for days at a time, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- Not offered on the race choice screen. A Human whose `cantransform` pref is set (by `rabidwerewolf`) has a 1-in-3 chance each new day of transforming when the moons are "full" (only one moon enabled and it is full, or at least two moons full; a moon counts as full when its position is below 62% of its cycle). Transforming clears `cantransform` and posts a news item.
- **While a Werewolf** (each new day):
  - Permanent buff "Werewolf Bloodlust": attack +≈2+floor(level/3), damage dealt ×1.15; works in PvP and training.
  - On the first day, if the `dag` bounty module is active and `canbounty` is on, a bounty of `bountyamount` gold (default 1500) is inserted for the player.
  - `playerdays` counts up; once it reaches `werewolfdays` (default 5), the player turns back into a Human and gets the Human +1 forest fight.
- **PvP:** a Werewolf defender gets +2+floor(level/3) attack, and the attacker takes ×1.15 damage (buff removed after the fight). `adjuststats` also adds the attack bonus.
- **Mine:** `minedeathchance`% (default 45).
- A dragon kill resets `playerdays`. Character stats show Race; registers "Werewolf" with `racenames`.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Werewolves to die in the mine | 45 |
| werewolfdays | Game days the player stays a Werewolf (1–10) | 5 |
| canbounty | Place a bounty on Werewolves when they transform | 1 |
| bountyamount | Bounty amount (500–2500) | 1500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| playerdays | Days the player has been a Werewolf | 0 |
| cantransform | Can this player transform into a Werewolf (if Human) | 0 |

## Hooks
- `newday` — moon check, transformation, reversion, bounty and buff.
- `pvpadjust`, `adjuststats` — defender bonuses.
- `battle-victory`, `battle-defeat` — remove the PvP attacker debuff.
- `header-dragon` — reset `playerdays`.
- `charstats` — Race line.
- `raceminedeath` — mine death chance.
- `racenames` — registers the race.

## Database & files
Inserts into the `bounty` table of the `dag` module (Dag Durnick's bounties). Reads `moons` module settings. Uninstall resets `accounts.race`.

## Notes
- The bounty code selects existing bounties but both branches insert a new row anyway; the select only changes the message.
- Because the race reverts at new day, a player who dragon-kills while a Werewolf chooses a new race normally and `playerdays` is reset.
- The `$moonNisfull` variables are only set when true, giving PHP notices otherwise.
