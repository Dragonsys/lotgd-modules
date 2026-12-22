# Race - Adony

`classic-lotgd/raceadony.php` · **Category:** Races · **Version:** 1.02 · **Author:** Enhas, based on racecat by Shannon Brown
**Requires:** racehuman 1.0
**Source:** Races__raceadony.zip from dragonprime-reborn.ca

## Summary
A vain human offshoot race that lives in the human city. Adonys gain charm every day but lose the same number of forest fights, and take less damage in battle.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The module adds a playable race, but a player who picks it could never finish a new day. It writes the race to `accounts.race` through `chooserace`/`setrace`, and `resurrection_newday_validate()` (`lib/newday_daily.php`, lines 96-97 of the Resurrection v1.1.0 source) throws "Invalid bundled identity" for anything except Human, Elf, Dwarf or Troll.

## What it does
- **Choosing:** offered at race selection once the player has `mindk` dragon kills. Choosing it sets the player's home city to the racehuman village (via the cities module, if active). New characters are moved there and recorded as the city's newest player.
- **Newday:**
  - Corrects the home city if needed.
  - Rolls 1-3 charm (within the settings). The player gains that much charm and loses the same number of forest fights.
  - Applies a permanent buff, "Adony's Charm", that reduces enemy damage to `0.95 - charm/20` (0.90-0.80). The buff also applies in PvP and training.
- **PvP (`pvpadjust`):** an Adony defender gets 10% extra hit points.
- **`adjuststats`:** an Adony's max hit points are increased by 10% in adjusted stat displays.
- **Mine:** sets the mine death chance, with a custom survival message.
- **Character stats:** shows the race under Vital Info.

## Settings
| Setting | Description | Default |
|---|---|---|
| minedeathchance | Percent chance for Adonys to die in the mine | 35 |
| mindk | Dragon kills needed to choose this race | 3 |
| mincharmgain | Minimum charm gained per newday (1-3) | 1 |
| maxcharmgain | Maximum charm gained per newday (1-3) | 3 |

## Player preferences
None.

## Hooks
- `chooserace`, `setrace`, `racenames`, `charstats`
- `newday`, `raceminedeath`, `pvpadjust`, `adjuststats`

## Database & files
On uninstall, every Adony's race is reset to unknown.

## Notes
- The forest fight loss is not floored, so a player with very few turns (for example after other newday penalties) can end up with negative turns.
- The `setrace` text ends with a stray backtick (`` ` ``), which can swallow the next character of output.
- Install fails unless racehuman is installed.
- No PHP compatibility problems.
