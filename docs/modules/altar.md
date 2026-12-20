# Altar

`classic-lotgd/altar.php` · **Category:** Forest Specials · **Version:** 2.4 · **Author:** Unknown; converted for 1.x.x and modified by ShadowRaven
**Requires:** None
**Source:** altar.zip from dragonprime-reborn.ca

## Summary
A forest event with an altar holding six items. The player grabs one for a 50/50 good or bad effect on max HP, favor, charm, gold/gems or experience/turns. The Crystal Lightning Bolt has bigger rewards and can kill.

## What it does
Forest event (chance 100). Every grab costs 1 forest fight.
- **Dagger:** +`daggergain` (3) or −`daggerlose` (2) max hitpoints.
- **Skull:** +`skullgain` (5) favor, or favor × `skulllose` (0.90).
- **Jeweled Wand:** +`wandgain` (5) or −`wandlose` (3) charm.
- **Abacus:** level × `abacusgold1`…level × `abacusgold2` gold plus 1–`abacusgems` gems, or level × `abacusgold3` gold.
- **Book:** experience × `bookexp` (2%), or 1–`bookff` (3) forest fights.
- **Crystal Lightning Bolt** (8 outcomes): nothing; +`fgain` (20) favor; favor × `flose` (0.75); +`hpgain` (5) max HP and full heal; +`attdef` (2) attack and defense; +`expgain` (15%) experience; −`explose` (15%) experience; or, if `death` is on, death with all gold and 5% experience lost.
- **Leave the Altar undisturbed:** +`lgems` (2) gems if `leave` is on.

## Settings
| Setting | Description | Default |
|---|---|---|
| leave | Gems for ignoring the altar | Yes |
| lgems | Gems found when leaving | 2 |
| daggergain | Max HP gained (dagger) | 3 |
| daggerlose | Max HP lost (dagger) | 2 |
| skullgain | Favor gained (skull) | 5 |
| skulllose | Favor multiplier on loss (skull) | .90 |
| wandgain | Charm gained (wand) | 5 |
| wandlose | Charm lost (wand) | 3 |
| abacusgold1 | Gold per level, outcome 1 low end | 10 |
| abacusgold2 | Gold per level, outcome 1 high end | 10 |
| abacusgems | Max gems, outcome 1 | 3 |
| abacusgold3 | Gold per level, outcome 2 | 10 |
| bookexp | Fraction of experience gained (book) | .02 |
| bookff | Max forest fights gained (book) | 3 |
| fgain | Favor gained (bolt) | 20 |
| flose | Favor multiplier on loss (bolt) | .75 |
| hpgain | Max HP gained (bolt) | 5 |
| attdef | Attack/defense gained (bolt) | 2 |
| expgain | Fraction of experience gained (bolt) | .15 |
| explose | Fraction of experience lost (bolt) | .15 |
| death | Players can die (bolt) | Yes |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- The file opens with the short tag `<?`. If `short_open_tag` is off (the default on modern PHP), the code is printed instead of run.
- If `leave` is off, "Leave the Altar undisturbed" never clears `specialinc` and adds no nav, so the player keeps landing back on the altar.
- The fractional settings (`skulllose`, `bookexp`, etc.) are declared `int`. The settings form may round or reject decimals when saved.
- Max HP from the dagger can drop with no lower limit. Favor and experience results are not rounded (fractional values).
- The event fires at weight 100 with no daily limit.
