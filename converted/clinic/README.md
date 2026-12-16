# Apothecary/Clinic

`clinic.php` · **Category:** Village · **Version:** 1.0.1 · **Author:** ShadowRaven

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
After a won fight a player who is not sick has a `random`% chance to catch poison ivy: attack and defense x0.98 until
cured, kept through new days. A won fight also has a `chance`% to find one of 16 herbs for a pouch (shown in the
character stats). The apothecary, among the City Gates links, treats a sick player for a fee (`gold`, `gems` or both,
by `cost`). With `cure` off the fee cures at once; with `cure` on the apothecary names three ingredients the player must
find, the ones already in the pouch count, and "Give your Ingredients" then "Drink Elixir" cures the player and uses
up one of each. An untreated itch wears off after `days` game days. A dragon kill puts the buff back on a player who is
still sick.

## Installing on Resurrection
1. Copy `clinic.php` and the `clinic/` folder into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `clinic` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'clinic'` to `resurrection_bundled_modules()` and
   `'clinic' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| clinicname | What the clinic is called | string, 50 | Apothecary |
| aploc | Where it is (village name) | string, 25 | the village's name |
| cost | Currency of a visit: Gold, Gems or Both | enum | Gold |
| gold | Gold a visit costs (flat, not per level) | int | 5 |
| gems | Gems a visit costs | int | 2 |
| cure | Make players find ingredients for the cure | bool | 1 |
| chance | Chance (%) of finding an ingredient after a won fight | range 0 to 100 | 12 |
| random | Chance (%) of catching poison ivy after a won fight | range 0 to 100 | 5 |
| days | Days an untreated itch lasts | range 0 to 10 | 5 |

| Preference | Description | Type | Default |
|---|---|---|---|
| sick | Does the player have an infliction | bool | 0 |
| what | Which infliction | text | (empty) |
| user_showpouch | Show the pouch in the character stats | bool | 1 |
| have | Does the player have any ingredients | bool | 0 |
| amount1 to amount16 | How many of each of the 16 ingredients | int | 0 |
| target1 to target3 | The three ingredients now needed | text | (empty) |
| got | How many of the needed ingredients are in the pouch | int | 0 |
| daysleft | Days left until the itch goes by itself | viewonly | (empty) |

## Changes from the original
- Version raised from 0.8 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/clinic/clinic.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard to both files; dropped the closing `?>`. The page code in the support file `clinic/clinic.php`
  is now in functions (`clinic_main()` and helpers) instead of running at file level, and the module's run function loads
  it and calls `clinic_main()`.
- `aploc` was a `location` setting, which Resurrection refuses; it is now a `string` of 25 characters with the same
  default. **The village rename bug is fixed:** the `changesetting` hook stored the new name in a setting called
  `hutloc` instead of `aploc`, so a renamed village lost the clinic.
- **The new-day cure removes the itch.** It took off a buff called `poison oak`, so the penalty stayed after the module
  marked the player healthy. It now removes the buff of the infliction named in `what` (poison ivy, and the other names
  the cure knows).
- **The fee follows the currency.** The original needed both enough gold and enough gems whatever `cost` was. Now only
  the chosen currency is checked and taken (Gold, Gems, or Both for both).
- **The cure can always be finished.** "Arrowleaf clover " had a trailing space in the forest, so it never counted
  toward a target; fixed. `got` is no longer a running tally that could pass 3 (Anise seeds were counted without a cap,
  so "Give your Ingredients" never appeared): it is worked out from the pouch as the number of different needed
  ingredients the player holds, so duplicates of one ingredient do not stand in for the other two. The three ingredients
  asked for are always three different ones (the `||`/`&&` slip in the old check is gone).
- **Buying the visit and drinking the elixir are POSTs.** Both changed the player on a GET (the fee, and the cure with
  the ingredients used up). They are now buttons in forms with the game's one-use action token, each with its own
  token scope (`clinic-check`, `clinic-drink`); "Give your Ingredients" is only a page. A bare GET of either address,
  or a form sent twice, changes nothing. Each press runs in `resurrection_player_mutation()` with the module's
  preference rows locked and checks again what the page checked (sick, three ingredients present, the fee). The
  ingredient counts never go below 0.
- The pouch link in the character stats is a plain link in the game's popup style (no inline script or style).
- The no-op `battle-defeat` registration is dropped (the module has no code for it).
- "How much gold does a visit cost" is the label of `gold` (the original said "per level" but charged a flat sum).
- Every `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module, and the settings and
  preferences are read as whole numbers. Random picks use `e_rand()`.

## Limits on Resurrection
- The itch and the finds come after any won fight (as in the original: forest, slumming, thrill-seeking and so on), not
  only the forest.
- When the player has no ingredients found yet (`got` 0) the pay button is offered again and picks three new targets
  (as the original did).
- `daysleft` goes down at each new day, and the player is cured at the new day that finds it at 0 (so the itch lasts
  `days` plus one new days, as in the original). `days` 0 means the itch never ends by itself.
- Other inflictions (Poison Oak, Small Pox and the rest) are only cured here; nothing in this module gives them.

## Original
The unconverted module and its documentation: [`modules/clinic.php`](../../modules/clinic.php), its support folder
[`modules/clinic/`](../../modules/clinic/), [`docs/modules/clinic.md`](../../docs/modules/clinic.md).
