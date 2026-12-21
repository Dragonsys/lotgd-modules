# Lady Erwin - The White Rat

`classic-lotgd/ladyerwin.php` · **Category:** Forest Specials · **Version:** 1.06 · **Author:** Oliver Brendel
**Requires:** None (supports alignment)
**Source:** ladyerwin0.zip from dragonprime-reborn.ca

## Summary
A forest event in which the player meets a white rat, "Lady Erwin", and can pet, feed, kick or walk away from her. Petting and feeding give random small rewards or curses; kicking starts a hard fight with her protector.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Twin Rats](twinrats.md) (`twinrats`), replaces it together with its companion [mrblack](mrblack.md): a new module for Resurrection Enhanced with the same idea, in [enhanced/twinrats/](../../enhanced/twinrats/README.md).

## What it does
Forest event with weight 100 and no daily limit. With the alignment module, evil players get a worse roll (+1 on a 1–10 scale) and good players a better one (-1).
- **Pet**: 10% – invulnerability buff for `bufflast` rounds, full heal, +1..`maxhp` max HP, +5 alignment. 10% – 1..`maxgems` gems. 30% – full heal and a +20% attack/regeneration buff. 20% – nothing. 10% – -20% attack curse. 20% – -1 turn, 50% chance to lose a gem, and the -20% curse.
- **Feed**: 10% – +1..`maxff` turns. 30% – 1..`maxgold` gold. 30% – nothing. 10% – -50% attack curse. 20% – lose 1..`maxff` turns.
- **Walk away**: 50% chance to trip and lose 1..max HP hitpoints (never below 1).
- **Kick**: -5 alignment. Starts a fight with her protector (`protectorname`), level +5, with attack/defense/HP equal to the player's times the multipliers. Buffs not allowed in training are suspended if `suspendbuffs` is on. Winning gives no experience, only a news line. Losing costs `experienceloss`% experience and all gold, with a news line. Also uses up one PvP fight if the player has more than one.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxgems | Maximum gems to win | 3 |
| maxgold | Maximum gold to win | 300 |
| maxhp | Maximum HP to gain | 3 |
| carrydk | Do max hitpoints gained carry across DKs? | 1 |
| maxff | Maximum forest fights to gain/lose | 3 |
| suspendbuffs | Protector suspends buffs not allowed in training | 1 |
| bufflast | Buff duration in rounds | 15 |
| buffsurvives | Do buffs survive new days | 0 |
| protectorname | Name of the protector | Oliver |
| protectorweapon | Protector's weapon | pure affection for the Lady |
| protectorattack | Attack multiplier of player's attack | 1.1 |
| protectordefense | Defense multiplier of player's defense | 1.1 |
| protectorhp | HP multiplier of player's max HP | 1.1 |
| experienceloss | Percent experience lost when killed by the protector | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| kicked | Tried to kick her once (view only) | 0 |

## Hooks
- Event hook `forest` – fixed chance 100.

## Database & files
None.

## Notes
- `carrydk` only changes the wording ("permanent"/"temporary"). The max-HP bonus is always added to `maxhitpoints` and is not tracked for removal at DK.
- Losing to the protector does not set the player dead; it only links to the Shades.
- `get_module_setting(maxff)` uses a bare constant (fatal on PHP 8), and `$buffsurvive` is a typo for `$buffsurvives` in one buff.
- The `kicked` pref is set but never used. `hptoaward` is read but does not exist.
- As in other modules by this author, loading it with `?op=download` echoes its own source.
- Turns can go negative from the feed penalty.
