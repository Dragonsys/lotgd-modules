# The Little Old Lady

`littleoldlady.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Eth

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village random event, once a day per player: a little old lady with a bag of groceries comes towards the player, who
can help her, trip her, or do nothing. Helping (1 in 6 each): she whacks the player with a cane (-1 hitpoint when above
1, -1 charm); the player escorts her home; she ignores them; she yells "Pervert!" (-1 charm); the bag is full of dead
rats; or she drags the player into her house and the player dies (news line, sent to the Land of Shades, nothing else
lost). Tripping always costs 1 charm, then 1 in 3 each: she falls (news line); she hops over it (1 in 3 chance of a gem
she dropped); or she trips the player back and beats them (news line). Doing nothing is flavour text only.

## Installing on Resurrection
1. Unzip `littleoldlady.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `littleoldlady.php` in `modules/` and this README in `docs/littleoldlady/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `littleoldlady` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'littleoldlady'` to `resurrection_bundled_modules()` and
   `'littleoldlady' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| chance | Chance of seeing her | int (kept between 0 and 100) | 50 |

| Preference | Description | Type | Default |
|---|---|---|---|
| seenlittleoldlady | Has the player met her today | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/littleoldlady/littleoldlady.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file; added `require_once("lib/http.php")`.
- **`case village:` (breaking on PHP 8).** The event's `switch` used the bare word `village`, a fatal error on PHP 8. It
  is now the string `"village"`.
- **Event chance.** 1.1.2 registered the village event with a computed chance
  (`require_once(...); return littleoldlady_test();`), which Resurrection refuses at runtime. The event is now
  registered with `"return 50;"`, and a `collect-events` hook gives it, on every draw, what `littleoldlady_test()`
  gives (0 once the player has met her today, else the `chance` setting, kept between 0 and 100), then shares the draw
  out among the events again as the game's `module_collect_events()` does. A blocked event stays at 0.
- Charm lost to the cane, the "Pervert!" cry and tripping stops at 0 (`charm` is an unsigned column; the database
  refuses a negative value).
- `addnewS()` (a typo that worked only because PHP function names ignore case) is now `addnews()`.
- The `changesetting` hook was registered but never handled; the registration is removed.
- The setting and the preference are read as whole numbers and every `get_module_pref()`/`set_module_pref()` names the
  module.

## Limits on Resurrection
- The chance shown in the module's event list is the registered 50; the chance used is set by the `collect-events`
  hook from the `chance` setting.
- **Helping can kill.** One helping outcome in six sends the player to the Land of Shades with 0 hitpoints and no other
  loss, as in the original. The death page offers "Land of Shades" only.
- After the other outcomes the event shows no links of its own: the player is on the village page.

## Original
The unconverted module and its documentation: [`classic-lotgd/littleoldlady.php`](../../classic-lotgd/littleoldlady.php),
[`docs/modules/littleoldlady.md`](../../docs/modules/littleoldlady.md).
