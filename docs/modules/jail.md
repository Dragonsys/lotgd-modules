# The Jail

`classic-lotgd/jail.php` · **Category:** Jail · **Version:** 20061231 · **Author:** Sixf00t4, Niksolo, Lonny, and RPGee.com
**Requires:** alignment 1.0
**Source:** jail.zip from dragonprime-reborn.ca

## Summary
A jail and court system for wanted or evil characters. The sheriff arrests them in the forest, and in jail they can pay bond, wait it out, or get a barrister and two witnesses (other players) to take them to court. Other modules (jailbreak, jailvisit, jailinator) build on it.

## Resurrection compatibility
**Not planned for conversion.** A jail and court system built around arresting and punishing players doesn't fit the game, and its add-ons are left out with it.

## What it does
- **Arrest (forest special event, chance 100):** the sheriff arrests the player if their `wantedlevel` pref is above 0 (and `usewanted` is on), or if their alignment is below `minevil` (and `useevil` is on). Otherwise he walks past. Arrested players get a "To jail" nav and a news line.
- **Village:** a jailed player who enters the village is sent to the jail. Everyone else sees a Jail nav in the market section (only in `jailloc` if `oneloc` is set). The village description mentions prisoners.
- **Inside the jail** (cell commentary area, optional link to the forum module):
  - **Pay Bond:** level × `baillvl` × DK × `baildk`, capped at `maxbond`. Paying frees the player and lowers their evil by `bailevil`%.
  - **Use your town cry:** posts a message into a chosen village's commentary. Limited to `towncries` per day (reset to `maxtowncries`).
  - **Get a court date:** shown once a barrister and two witnesses have signed up. The verdict is random, weighted by alignment and level. A win frees the player; a loss keeps them in jail. Only once per day.
  - **Attempt suicide:** 20% chance to lose all gold in hand and in the bank, 10% chance to die, otherwise survives. Repeat attempts give the title "Suicidal".
  - **Soup:** 1 gem for +5 HP. **Twiddle your thumbs** (flavour). **Go to sleep** logs the player out.
  - Superusers with grotto access get a Newday link.
  - If `moredays` is on, the player stays in for `manydays` days and is shown the number of days left.
- **Outside the jail:**
  - **Talk to the sheriff:** a wanted or evil player is caught. They can give up (jailed) or flee (20% chance to escape, with HP set to 1).
  - **Bail out a friend:** pay level × `baillvl` + DK × `baildk` gold to free a prisoner.
  - **Represent a prisoner:** a barrister must have at least `bardk` more DKs than the prisoner. It costs `turnbar` turns and gives the title "Barrister". Witnesses must be at least level `minlvl` and pay `turnwit` turns.
- **New day:** a jailed player is held in the cell (village and news navs blocked). Depending on `moredays`/`runonce`, they are released, their alignment is moved `evilremoved`% towards good, wanted level drops by 1, and the court prefs and town cries are reset.
- **Hall of Fame:** a "Most Wanted" page ranks players by wanted level, with titles from "Purse Snatcher" up to "Terrorist".

## Settings
| Setting | Description | Default |
|---|---|---|
| oneloc | Does the jail only show in one village? | 0 |
| jailloc | If yes, where does the jail appear? | game's village name |
| sheriffname | Name of sheriff | Andy Griffith |
| bond | Bond price per DK (not used by the code) | 3000 |
| maxbond | Max bond price | 50000 |
| baillvl | Bail per level | 3000 |
| baildk | Bail per DK | 1 |
| bailevil | Percent of evil removed on bail or bond | 1 |
| maxtowncries | Town cries per new day | 1 |
| evilremoved | Percent of evil removed on new-day release | 10 |
| usewanted | Use wanted status for arrest | 1 |
| useevil | Use evil for arrest | 1 |
| minevil | Alignment below which a player is arrested | 20 |
| showforum | Show forum in jail | 1 |
| moredays | Hold prisoners for more than one day | 0 |
| manydays | How many days they stay in | 3 |
| runonce | Count days down only on the server-generated new day | 1 |
| eventid | Account number of the village events NPC | 0 |
| turnwit | Turns it costs to be a witness | 3 |
| turnbar | Turns it costs to be a barrister | 5 |
| bardk | DKs above the prisoner needed to be a barrister | 3 |
| minlvl | Minimum level to take part in trials | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| injail | Is player in jail? | 0 |
| wantedlevel | Player's wanted level | 0 |
| playerloc | Where they logged off (view only) | |
| village | Village of the jail they are in | |
| daysin | Days until released | 0 |
| barrister | ID of barrister | 0 |
| wenttocourt | Went to court today? | 0 |
| witness1 | ID of first witness | 0 |
| witness2 | ID of second witness | 0 |
| suicideattempts | Suicide attempts | 0 |
| towncries | Town cries left | 1 |

## Hooks
- `village` – sends jailed players to the jail; adds the Jail nav.
- `village-desc` – jail line in the village description.
- `newday` – keeps prisoners in the cell; handles release and resets.
- `newday-runonce` – with `runonce`, counts `daysin` down for everyone, or clears `injail` for everyone (by direct SQL on module_userprefs).
- `footer-hof` – "Most Wanted" Hall of Fame link.
- `changesetting` – updates `jailloc` when a village is renamed.
- `forest` event hook (chance 100) – the sheriff arrest event.
- Fires its own hooks `injail` (navs inside the cell, used by jailbreak) and `sheriff-jail` (used by jailvisit).

## Database & files
- No tables of its own. It uses `accounts`, `commentary` (town cries), and `module_userprefs` (direct updates on the new day).
- The code is split into `modules/jail/getmoduleinfo.php`, `install.php`, `dohook/<hook>.php` and `run/case_<op>.php`.

## Notes
- Every file uses short `<?` open tags. They will not run unless `short_open_tag` is on.
- `case_barrep` and `case_witrep` use bare `$session[user]` keys, which is a fatal error on PHP 8.
- With the default settings (`runonce` on, `moredays` off), the `newday` hook has no branch that does anything. `newday-runonce` only clears `injail`, so wanted level, alignment improvement, court prefs and town cries are never reset.
- Bail for yourself and bail for a friend use different formulas, and the `bond` setting is unused. `case_bailout` checks the rescuer's own wanted level rather than the prisoner's.
- Undefined variables: `$user` in the forest arrest news line, `$name`/`$daysin` in the verdict, and `$playername` in the court date text.
- `case_towncry2` puts the player name into the commentary INSERT unescaped. A name with a quote breaks the query; the name is not normally player-controlled. The page uses `die(db_error(LINK))` on errors.
- The superuser check `$session['user']['superuser'] &~ SU_DOESNT_GIVE_GROTTO` is true for almost any superuser flag.
- Sleep sets `restorepage` to `village.php`, while `newday` sends prisoners back to their cell.
- The HoF page calls `get_module_pref('wantedlevel', acctid)` with the arguments in the wrong order, so the per-row lookup is wrong.
- Player IDs in the bail and represent flows come from the query string. Forced navigation protects them; the module does not re-check them.
