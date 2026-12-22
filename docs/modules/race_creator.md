# Race Creator

`classic-lotgd/race_creator.php` · **Category:** Races · **Version:** 1.0.0 · **Author:** MarcTheSlayer
**Requires:** None (uses cities if active)
**Source:** Races__race_creator_v1.0.0beta.zip from dragonprime-reborn.ca

## Summary
A database-driven replacement for individual race modules: staff create, edit, activate and delete races in the Grotto, including per-race newday buffs and optional raw PHP hook code. Companion add-ons (race_customisetext, race_minedeathchance, race_weaponarmour, race_prerequisites) extend it. Powerful, but it runs stored PHP with `eval()` and needs PHP 5-era `mysql_*` functions in places.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. It creates new races from the Grotto, and players of those races cannot get a new day. Each race writes a new `accounts.race`, and `resurrection_newday_validate()` (`lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source) throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll.

## What it does
- Grotto > Actions > Creators > **Race Creator** (users with `SU_EDIT_USERS`).
- **Main page**: table of races (name, home city, requirements column from add-ons, author, number of owners) with Edit, Activate/Deactivate, Delete (only when inactive) and Test links. Delete mails every player of that race, resets them to `RACE_UNKNOWN` and fires `racedeleted`. Test switches the admin to that race. "View Selection Page" clears the admin's race and sends them to the new-day race choice.
- **Install races**: one click inserts the four core races (Human, Elf, Dwarf, Troll) with Eric Stevens' texts and bonuses, inactive.
- **Edit form**: active flag, author, name, home village, colour, choose/set/newday texts, extra turns, travels, PvP fights and grave fights per day (negative values subtract), gem chance after fights, a newday buff (name, messages, rounds, attack/defense mods, regen, minions, damage, lifetap, damage shield, etc.), and raw PHP code for the `pvpadjust`, `creatureencounter`, `battle-victory` and `battle-defeat` hooks.
- **Owners** page: list of players of a race.
- **Players**: active races are offered on the new-day race selection (unless blocked by `raceprerequisite` add-ons); choosing one sets the home village as location and shows the set text. Each new day applies turn/PvP/grave-fight changes, the newday text and the race buff; travel and gem chance changes apply through `count-travels` and `alter-gemchance`. Race shown in Vital Info if the player's `user_showrace` pref is on.
- Optional `userview` setting turns the race box in the user editor into a dropdown of active races.
- On uninstall the table is dropped and every account's race is set to `RACE_UNKNOWN`.

## Settings
| Setting | Description | Default |
|---|---|---|
| userview | User editor race box becomes a dropdown of active races | (off) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| race | Current race name | (empty) |
| raceid | Current race ID | (empty) |
| user_showrace | Show race on stats | 1 |

## Hooks
- `header-superuser` (priority 49): Grotto link.
- `changesetting`: updates race villages when the capital is renamed.
- `raceinvalidatecache`: clears cached race data.
- `modifyuserview`: race dropdown in the user editor.
- `charstats`: race in Vital Info.
- `racenames`, `raceids`: lists active races.
- `chooserace` (priority 1): race selection navs and texts.
- `setrace`: sets location and prefs.
- `newday` (priority 1): turns, PvP, grave fights, text, buff.
- `count-travels`, `alter-gemchance`: travel and gem-chance changes.
- `pvpadjust`, `creatureencounter`, `battle-victory`, `battle-defeat`: run the race's stored PHP code.
- `showformextensions`: adds the `racetextarea` form field type.

Provides hooks `raceprerequisite`, `racerequirements`, `racedeleted`, `raceinvalidatecache`.

## Database & files
Creates/syncs table `races` (raceid, racename, raceauthor, raceactive, racevillage, racecolour, racechoose, raceset, racenewday, raceturns, racetravel, racepvp, racegrave, newdaybuff, pvpadjust, alter-gemchance, creatureencounter, battle-victory, battle-defeat, module). Uses object prefs of type `races`. Code in `modules/race_creator/race_creator_functions.php` and `modules/race_creator/run/case_*.php`.

## Notes
- **Security:** the four "Raw PHP Code" fields are stored in the database and executed with `eval()` on every matching hook, so anyone with `SU_EDIT_USERS` (normally not a code-level permission) can run arbitrary PHP on the server. Restrict access accordingly.
- **Table clash:** the older Race Editor module (`race`) also uses a table called `races` with a different layout; do not install both.
- `case_save.php` and the core-race installer use `mysql_real_escape_string()` (removed in PHP 7), so saving buffs and installing Elf/Troll fail on modern PHP.
- The run page loads `modules/race_creator/run/case_$op.php` from the `op` parameter; safe only because forced navigation restricts `op`, and the page itself has no superuser check.
- Renaming a race updates `accounts.race` with the unescaped new name.
