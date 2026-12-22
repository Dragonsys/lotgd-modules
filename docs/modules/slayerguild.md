# Dark Slayer's Guild

`classic-lotgd/slayerguild.php` · **Category:** Village · **Version:** 1.51 · **Author:** Chris Vorndran
**Requires:** None (uses alignment if active; hidden for holyguild members)
**Source:** slayerguild.zip from dragonprime-reborn.ca

## Summary
An evil-aligned village guild: members collect the souls of "graveyard" creatures they kill in the forest and trade them for specialty uses, gems, and permanent attack/defense/max HP. Killing ordinary ("innocent") creatures costs members HP, and held souls cost them bank gold each day.

## Resurrection compatibility
**Not planned for conversion.** I am leaving the Dark Slayer's Guild in the archive.

## What it does
- **Joining:** **Dark Slayer's Guild** in the market section of `slayerloc` (players with at least `mindk` DKs, not members of holyguild). Joining requires at least 2 gems and takes half of the player's gems (alignment -50 if active).
- **Collecting souls:** after each forest victory, members holding fewer than `maxhold` souls get +1 soul if the creature is flagged as a graveyard creature (alignment -1). Otherwise they "spilt the blood of an innocent" and lose `hploss` HP; if that leaves them at or below `hploss` HP they die.
- **Upkeep:** at each new day, if the player has at least souls x `mult` gold in the bank, that much is taken ("damages to the town"). Set `mult` to 0 to disable.
- **Inner Hollows** (spend souls):
  - `special` souls (3): +3 skill and +1 use in the current specialty.
  - `gems` souls (7): +1 gem.
  - `atkdef` souls (20): +1 attack or +1 defense (each once per dragon kill), or +`hpgain` max HP (5).
- **Give up:** returns the gems taken at joining; if the player holds no souls, they die.
- Bio shows guild membership; stats can show the soul count (player pref).
- Old installs: at new day, old separate prefs are converted into the serialized `slayerguild_prefs` and the old rows are deleted.

## Settings
| Setting | Description | Default |
|---|---|---|
| hploss | HP lost if an innocent is killed | 1 |
| maxhold | Max souls held | 30 |
| mult | Gold per soul taken from the bank at new day (0 = off) | 100 |
| special | Souls to increase specialty uses | 3 |
| gems | Souls to forge a gem | 7 |
| atkdef | Souls to increase attack/defense/hitpoints | 20 |
| hpgain | Max HP gained at trade-in | 5 |
| mindk | Minimum DK before the guild appears | 0 |
| slayerloc | Where the guild appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| convert | Converted to the new pref system | 0 |
| slayerguild_prefs | Serialized data: manygems, holding, apply, atk, def, hitpoint (view only) | empty |
| explanation | Explains the fields above (view only) | text |
| user_showsoul | Show soul count in stats | 1 |

## Hooks
- `village`: guild link.
- `changesetting`: follows a village rename.
- `battle-victory`: soul collection / innocent penalty.
- `bioinfo`: membership line.
- `newday`: pref conversion and soul upkeep.
- `charstats`: soul count.
- `dragonkilltext`: re-allows the attack/defense/HP purchase.

## Database & files
Uses `module_userprefs` (deletes old pref rows during conversion).

## Notes
- **Bug:** the max HP option checks the old pref `get_module_pref("hitpoint")`, which is deleted after conversion, so it is always offered: max HP can be bought every 20 souls without limit.
- The charstats code computes "Not a Member" but displays the raw `holding` value instead.
- The upkeep is skipped entirely (not partially taken) when bank gold is short, so keeping the bank low avoids it.
- `joining` writes old-style prefs `manygems`/`apply` that the conversion later deletes; harmless.
