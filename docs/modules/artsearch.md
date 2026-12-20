# Artifact Quest

`classic-lotgd/artsearch.php` · **Category:** Quest · **Version:** 1.11 · **Author:** Lightbringer, debugged by DaveS
**Requires:** lament 1.1 (Lightbringer's shrine)
**Source:** artsearch.zip from dragonprime-reborn.ca

## Summary
A once-per-dragon-kill quest given at Lightbringer's Shrine (lament module): explore the dungeons near the old cemetery, beat a flesh golem and claim a named artifact plus gold and gems.

## Resurrection compatibility
**Not planned for conversion.** Dead without the unconverted `lament` shrine.

## What it does
- **Shrine** (lament module page): "Enquire about the <artifact>" while the quest has not been taken. Players between `artminlevel` and `artmaxlevel` (default 5–9) can accept ("Sally forth!"), which gives them the map.
- **Village** (capital only): "Explore the Dungeons (1 turn)" while the quest is active and the player has a turn. Each visit costs 1 turn and rolls 1–10:
  - 1–2: nothing found, 15-round ×0.95 defense "Dejectedness" debuff.
  - 3–4: find a dying man, nothing happens.
  - 5: find 1 gem.
  - 6: fight a Minotaur (player's attack, 80% defense, 90% max HP). Win: +1–2% experience. Lose: die, lose all gold and 10% experience.
  - 7–10: fight a Flesh Golem (115% attack, 90% defense, 120% max HP, plus a 20-round "Flailing Fists" buff that hits the player up to 3 times per round for up to their level in damage).
    - Win: experience × (`artexperience` - 1) (default +4%), `artrewardgold` gold (1000) and `artrewardgems` gems (2); the player's weapon is renamed to the artifact; quest complete.
    - Lose: die, lose all gold and 10% experience; the quest is failed until the next dragon kill.
- If a player on the quest levels past `artmaxlevel`, at the next new day they learn someone else found it (quest closed).
- Quest state resets on dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| artrewardgold | Gold reward | 1000 |
| artrewardgems | Gem reward | 2 |
| artexperience | Quest experience multiplier (1.01–1.1) | 1.04 |
| artminlevel | Minimum level for this quest | 5 |
| artmaxlevel | Maximum level for this quest | 9 |
| artname | Name of the artifact | Lightbringer's Lance |
| artatkmod | Attack multiplier of the artifact | 1.02 |
| artdefmod | Defence multiplier of the artifact | 1.01 |
| cansell | Is the artifact sellable? | No |
| sellgold | Gold the player gets on sale | 2000 |
| sellgems | Gems the player gets on sale | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| artstatus | Quest progress (0 none, 1 active, 2 done, 3 failed, 4 closed) | 0 |
| hasmap | Does the player have a map to the location? | No |

## Hooks
- `village`: dungeon nav.
- `dragonkilltext`: resets quest.
- `newday`: closes the quest for over-level players.
- `footer-runmodule`: adds the enquiry nav on the lament shrine page.

## Database & files
None.

## Notes
- `$artatkmod` / `$artdefmod` are never read from settings, and `atkmod`/`defmod` are not account fields, so the artifact gives **no** stat bonus; it only renames the weapon (weapon damage is unchanged).
- The `cansell` / `sellgold` / `sellgems` settings are effectively unused: the sale message only shows when there is no gold or gem reward, and nothing is paid.
- The weapon rename is lost at the next weapon purchase.
- Small text bugs: gem plural is inverted, `$artname` is undefined in the golem defeat text, the debuglog says "minotaur" for the golem.
