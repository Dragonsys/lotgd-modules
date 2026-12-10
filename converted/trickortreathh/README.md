# Trick or Treat - Haunted House

`trickortreathh.php` · **Category:** Haunted House · **Version:** 2.0.1 · **Author:** Kalazaar Incorporated, Edited, and Cloned by KainStrider

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Behind the locked door upstairs in the Haunted House (`hauntedhouse`), one of nine monsters says "Trick or Treat" and
the player gets a random trick or treat. Tricks range from losing gold or charm, an attack penalty or the mount's buff,
to losing the armour, being fired into the bank with money gone, or dying. Treats include attack buffs, a new weapon,
charm, protection, and bonus experience on the next forest wins. The monster names can be changed.

## Installing on Resurrection
Install and activate **Haunted House** (`hauntedhouse`) first.

1. Copy `trickortreathh.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `trickortreathh` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'trickortreathh'` to `resurrection_bundled_modules()` and
   `'trickortreathh' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| perday | Knocks on the locked door per day | 1 |
| staff1 to staff9 | Names of the nine monsters | Vampire, Zombie, Werewolf, Ghost, Basilisk, Minotaur, Witch, Jason, Freddy Kruegar |
| weapon | Damage of the weapon treat | 20 |
| gold | Bank gold the cannon trick takes | 100 |
| exp | Bonus experience per forest win from Jason's treat | 20 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/trickortreathh/trickortreathh.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Declares that it needs `hauntedhouse`, so the game won't install it alone.
- **One knock a day** by default (`perday`). The original had no limit, so its charm, weapon and buff treats could be
  farmed endlessly.
- Removed the village hooks: they announced a "strange door in the centre of the village" whose link was commented
  out, so players saw a door they could not use. The `villagepercent` setting went with them.
- The protection treat now really protects (its buff key was misspelt `invulnerabile`).
- The broomstick treat no longer takes all the player's gold (copied by mistake from the matching trick).
- The mount trick strips the mount's buff without reading an undefined `$playermount`.
- The drunkenness trick only touches the `drinks` module's drunkenness when that module is active.
- Jason's experience bonus is paid once per forest fight, not once per enemy.
- The monster names are text settings (they were declared as numbers).
