# Dragon Eggs Jail

`classic-lotgd/djail.php` · **Category:** Dragon Expansion · **Version:** 1.0 · **Author:** Sixf00t4, Lonny, RPGee. DaveS Re-write
**Requires:** dragoneggs 1.0 (also uses the `dragoneggpoints` module's points; works alongside `jail` and `sheldon` if active)
**Source:** dragoneggs0.zip from dragonprime-reborn.ca

## Summary
Part of the Dragon Eggs expansion: a forest sheriff who may arrest players, a village jail (used only when the separate `jail` module is not installed), and a paid "Deputy" job that protects the player from arrest and gives extra turns.

## What it does
- **Forest event – the sheriff** (once per day, chance `chance` = 75, only for players with at least the `dragoneggs` module's `mindk` dragon kills):
  - Without the `jail` module (roll 1–3): on 1 a non-deputy is arrested (news line, sent to jail); 2–3 nothing, except a 1 in 25 chance a deputy is fired.
  - With the `jail` module (roll 4–6): on 4 a non-deputy is let go after paying 200 gold, or 2 turns, or 1 gem, or losing 2 charm (first one they can afford); arrests are not made. 5–6 as above.
  - A deputy who would be arrested instead loses one day of their deputy term.
- **Jail** (only without `jail`): "<Village> Jail" nav in the market section of every village, or only in `jailloc` if `oneloc` is on. Jailed players are redirected there from the village. In a cell a player can chat, twiddle thumbs, sleep (logs out inside the jail), buy soup (1 gem, +5 HP), or pay bail:
  - Money: `baillvl` × level + `baildk` × DKs (300 each by default), capped at `maxbail` (5000); taken from hand and then the bank.
  - Gems: ceil(level / 3).
  - 5 turns of community service.
  - 1 dragon egg point.
  - If none of these is affordable: give up all gold, bank gold, gems and turns; if the player has nothing at all, they are let go.
  - A new day releases the prisoner (with a "To Your Cell" wake-up page first).
- Visitors who are not jailed see the deputy list and can look at the cells, bail out a friend (same level/DK formula, but not capped by `maxbail`; the prisoner gets a system mail), read Sheldon Gang "want ads" (if `sheldon` is active; shows one of eight wanted-poster images), or apply to be a deputy.
- **Deputy job**: costs 1 dragon egg point plus `deputycost` (100) donation points (the player needs more than that amount). The number of deputy slots depends on the number of accounts (1 under 25 accounts, up to 5 at 300+). A deputy gets the title "Deputy", +2 forest turns each new day and is immune to arrest. The term ends after 25 days or at the next dragon kill; afterwards the player cannot reapply until the next dragon kill. If the `jail` module is installed, the deputy links are added to its "talk" page instead.

## Settings
| Setting | Description | Default |
|---|---|---|
| deputycost | How many lodge (donation) points the deputy position costs | 100 |
| daysdep | How many days a player may be deputy if no DK | 25 |
| oneloc | Does the jail only show in one village? (no `jail` module) | 0 |
| jailloc | Where does the jail appear? (no `jail` module) | Main village name |
| sheriffname | Name of sheriff | Andy Griffith |
| baildk | Bail price per DK | 300 |
| baillvl | Bail per level | 300 |
| maxbail | Max bail price | 5000 |
| chance | Chance to encounter the sheriff in the forest (0–100) | 75 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| deputy | Is the player a deputy? | 0 |
| daysdeputy | How many days the player has been a deputy | 0 |
| wasdeputy | Was the player recently a deputy? | 0 |
| sheriff | Seen the sheriff today? | 0 |
| injail | Is player in jail? (no `jail` module) | 0 |
| playerloc | Where did they log off? (view only) | |

Undeclared prefs `village` and `daysin` are also written.

## Hooks
- `village` – jail nav; redirects jailed players to the jail.
- `newday` – releases prisoners, resets `sheriff`, ends finished deputy terms, gives deputies +2 turns.
- `dragonkill` – ends the deputy job / clears `wasdeputy`.
- `newday-runonce` – adds one day to every active `daysdeputy`.
- `changesetting` – follows village renames for `jailloc`.
- `footer-jail` – adds deputy navs and list to the `jail` module's page.
- Event hook `forest` – the sheriff, chance from `djail_chance()`.
- Calls the `sheriff-jail` hook on the cell-viewing page.

## Database & files
- Hook code is in `modules/djail/dohook/*.php` (one file per hook).
- Wanted-poster images `modules/djail/wanted1.gif`–`wanted8.gif`.
- Reads/updates `module_userprefs` and `accounts`; commentary section `djail`.

## Notes
- The `daysdep` setting is never used; 25 days is hardcoded.
- When a term ends `daysdeputy` is reset to 0, and the runonce counter only increments non-zero values, so `wasdeputy` is never cleared by time; former deputies must kill the dragon before reapplying, despite the "wait N days" message.
- The "bail out a friend" list selects every `injail` pref without filtering by module name, so prisoners of other modules can appear, but bailing only clears this module's pref.
- Bailing out a friend is not capped by `maxbail`, unlike paying your own bail.
- The `wakeup` page sets `alive = 1`.
- Bail amounts and the player id travel in nav URLs; this relies on nav flow rather than re-checking. `player` is used unquoted in SQL.
- All files except `footer-jail.php` use the short `<?` open tag, which fails where `short_open_tag` is off.
- Becoming deputy permanently replaces the player's title with "Deputy".
