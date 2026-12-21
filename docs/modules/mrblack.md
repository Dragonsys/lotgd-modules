# Mr. Black - The Black Rat

`classic-lotgd/mrblack.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** ladyerwin 1.06
**Source:** mrblack (2).zip from dragonprime-reborn.ca

## Summary
A companion event to Lady Erwin: a black rat in the forest who can bless, reward or curse the player, and who hunts down anyone who once kicked Lady Erwin. Kicking him starts a very hard fight.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Twin Rats](twinrats.md) (`twinrats`), replaces it together with its companion [ladyerwin](ladyerwin.md): a new module for Resurrection Enhanced with the same idea, in [enhanced/twinrats/](../../enhanced/twinrats/README.md).

## What it does
Forest special event (chance 100).
- **If the player kicked Lady Erwin before** (`kicked` pref of the ladyerwin module): Mr. Black attacks; the flag is cleared and the player must fight.
- Otherwise the player can **Pet**, **Feed**, **Kick** or **Walk away**.
- **Pet / Feed**: roll 1–10, +1 if the player is evil and -1 if good (alignment module):
  - 1: +5 alignment and an "invulnerable" buff for `bufflast` rounds.
  - 2: 1 to `maxgems` gems.
  - 3: buff (+20% attack, regenerate level HP per round) and full heal.
  - 4–6: nothing.
  - 7–8: curse buff (-20% attack).
  - 9–10: lose 1 forest fight, 50% chance to lose a gem, and the curse buff.
- **Walk away**: 50% chance to find a skeleton, an apple (full heal), 1 to level x 30 gold, or nothing.
- **Kick** (or revenge): fight Mr. Black (level +5, 1.33 x attack, 1.95 x defense, about 1.5 x max HP). If `suspendbuffs`, buffs not allowed in training are suspended during the fight. Win: news, no experience. Lose: `experienceloss` percent of experience and all gold lost, news, link to the shades.

## Settings
| Setting | Description | Default |
|---|---|---|
| suspendbuffs | Suspend buffs not allowed in training during the fight | 1 |
| maxgems | Maximum gems to win | 3 |
| experienceloss | Percent experience lost when killed | 10 |
| bufflast | Buff duration in rounds | 15 |
| buffsurvives | Do buffs survive new days | 0 |

## Player preferences
None (uses ladyerwin's `kicked` pref).

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None. Includes `modules/alignment/func.php` when the alignment module is active.

## Notes
- On defeat the module never sets `alive` to false or hitpoints to 0 explicitly, relying on the battle having brought HP to 0 or below.
- The fight HP formula has a typo, `e_rand(1.80)` instead of `e_rand(1,80)`.
- The file starts with a tab before `<?php`, which sends output before headers and can cause "headers already sent" warnings.
- The settings header still says "Lady Erwin - Preferences"; most of the settings block is commented out code copied from ladyerwin, and `maxhp` is read but not defined.
- The invulnerability buff (1 in 10 on pet/feed for neutral players) is strong for a chance-100 event.
- Superusers with Developer flag get an "Escape to Village" link during the fight.
