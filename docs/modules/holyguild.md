# Holy Redeemer's Guild

`classic-lotgd/holyguild.php` · **Category:** Village · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None
**Source:** holyguild.zip from dragonprime-reborn.ca

## Summary
A joinable guild shop in one village. Members earn "merits" for forest kills of creatures flagged as graveyard souls and spend them on specialty uses, gems, or one-time attack/defense/max HP boosts per dragon kill. Killing "innocent" creatures costs hitpoints and can kill the player.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- **Village nav** "Holy Redeemer's Guild" (market nav section) in the `holyloc` village for players with at least `mindk` dragon kills. Hidden if the player is a member of the Slayer Guild (`slayerguild` module).
- **Joining:** needs more than 1 gem; Seraph takes half the player's gems (stored as `manygems`). If the `alignment` module is active, alignment +50.
- **Earning merits** (`battle-victory`, forest fights only, while under `maxhold`): if the defeated creature has a `graveyard` flag, +1 merit (and +1 alignment). Otherwise the player loses `hploss` HP; if HP falls to `hploss` or below, the player dies and is redirected to the guild's death page.
- **Chambers** (spend merits):
  - Increase specialty uses – `special` merits: +1 `uses` and +3 `skill` pref of the player's specialty module.
  - Forge a gem – `gems` merits for 1 gem.
  - Increase attack / defense (+1) or max hitpoints (+`hpgain`) – `atkdef` merits each, each once until the next dragon kill.
- **Leave the Guild:** after confirmation all merits are removed and the gems paid on joining are returned. If the player had no merits left they are killed.
- A "Merits" line in the character stats (Personal Info) if the player's `user_showmerit` pref is on; bios say the player is a member.

## Settings
| Setting | Description | Default |
|---|---|---|
| hploss | How much HP is lost to redeem a creature's soul | 1 |
| maxhold | Total merits allowed on a single person | 30 |
| special | Merits to increase specialty uses | 3 |
| gems | Merits to forge a gem | 7 |
| atkdef | Merits to increase Attack/Defense/Hitpoints | 20 |
| hpgain | How much HP is gained at trade-in | 5 |
| mindk | Minimum DK before the shop appears | 0 |
| holyloc | Village where the guild appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| holyguild_prefs | Serialized array: manygems, merits, apply, atk, def, hp (view only) | empty |
| explanation | View-only help text for the array keys | – |
| user_showmerit | Show merits in character stats (player-editable) | 1 |

## Hooks
- `village` – guild nav.
- `battle-victory` – merit gain or HP loss/death.
- `bioinfo` – membership line.
- `newday` – registered but does nothing.
- `charstats` – merits stat.
- `dragonkilltext` – resets the once-per-DK atk/def/hp flags.

## Database & files
No tables; all state is in the serialized `holyguild_prefs` pref. Optional integration with `modules/alignment/func.php` and the `slayerguild` module's prefs.

## Notes
- Normal forest creatures have no `graveyard` field, so unless another module sets it, every forest win costs HP rather than earning merits.
- The `changesetting` case (village rename) exists but the hook is never registered, so renaming the village leaves `holyloc` stale.
- In the `dead` op `$op2` is never read from the URL, so the death explanation text is never shown. The gem op outputs undefined `$gem` (blank merit count). `$cost` is unused.
- Leaving returns all gems paid on joining, so joining is effectively free apart from the death risk.
- The specialty op adds +3 to a `skill` pref of the specialty module, which most specialty modules do not use.
