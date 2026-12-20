# Clan War System

`classic-lotgd/clanwar.php` · **Category:** Clan · **Version:** 2.0 · **Author:** CortalUX
**Requires:** None (optional: magicmirror, house, darkportal)
**Source:** Clans__clanwarpack.zip from dragonprime-reborn.ca

## Summary
An admin-run war between two named factions. Clans align with side one or side two, and members' forest wins, master wins, dragon kills and PvP earn (or lose) points for their side. It also restricts sleeping in the inn/houses and the dark portal during a war. It has serious access-control holes because it disables forced navigation (see Notes).

## What it does
- **Admin** (superusers with Edit Users): "Clan War" in the grotto lists clans and their alignment (with align/unalign links per clan) and opens the setup page, which moves the war through three states:
  - **0 – no war**: optional archive of the last war; ending a war offers a form to post an MoTD with the final scores.
  - **1 – preparations**: side points reset, clans can align; the village shows a "warily awaiting" message.
  - **2 – war**: points count, village and new-day pages show who leads.
  Both side names must be set in the settings first.
- **Clan hall**: during preparations, leaders can align to side one or two or unalign (popup links; once aligned they cannot change unless `turnCoat` is on). Members see their alignment. During the war, members get "View the War Status"; after it, "View the archive of the last War" if `archive` is on.
- **Points** (per aligned clan member): forest win +`ffights` (1), master win +`master` (10), dragon kill +`dk` (50). If `slose` is on, forest, master and PvP defeats subtract the same amounts, tracked per clan as "lost points". Other modules can add point types via the `clanwar-points` hook and `clanwar_module_pointinc()`.
- **Restrictions while at war** (state 2): no inn rooms unless `innsleep` (the inn redirects and Cedrik says it's a war), house entry blocked unless `housesleep`, dark portal blocked unless `darkuse`. Each can be limited to aligned clans only (`innRes`, `houseRes`, `darkRes`). Turning `housesleep`/`innsleep` on in the settings logs out players sleeping there.
- **Magic Mirror**: if the magicmirror module is installed, a charstats link opens a popup chat per side (`clanwar-1`, `clanwar-2`) showing the side message `sideoneMsg`/`sidetwoMsg`.
- The war state changes post news lines.

## Settings
| Setting | Description | Default |
|---|---|---|
| magicmirrorEach | Clan sides have their own Magic Mirror system | 1 |
| magicmirrorWithoro | Anyone with or without the mirror can view it | 1 |
| sideoneMsg | Side one's message | empty |
| sidetwoMsg | Side two's message | empty |
| housesleep | Can users sleep in houses while a war is on? | 0 |
| houseRes | Restrict only aligned clans (houses) | 0 |
| innsleep | Can users sleep in the inn while a war is on? | 0 |
| innRes | Restrict only aligned clans (inn) | 0 |
| darkuse | Can users use the dark portal while a war is on? | 0 |
| darkRes | Restrict only aligned clans (dark portal) | 0 |
| sideone | Name of side one | empty |
| sidetwo | Name of side two | empty |
| sideonep | Side one points | 0 |
| sidetwop | Side two points | 0 |
| warstat | War status (hidden) | 0 |
| archive | Show archive of last war | 0 |
| turnCoat | Clans can change sides once chosen | 0 |
| slose | Losing takes away points | 1 |
| master | Points for defeating your master | 10 |
| ffights | Points for forest fights | 1 |
| pvp | Points for PvP | 100 |
| dk | Points for dragon kills | 50 |

## Player preferences
None. Clan objprefs (`prefs-clans`): `alignto` (Unaligned / Side One / Side Two), `ffights`, `pvp`, `dk`, `master`, `slose` (point tallies), `ald` (existed during war).

## Hooks
- `changesetting`: logs out house/inn sleepers when sleeping is re-allowed.
- `superuser`: grotto nav.
- `footer-clan`: alignment navs and status.
- `newday`, `village`: war status, house/dark-portal restrictions.
- `dragonkill`, `battle-victory`, `battle-defeat`: points.
- `charstats`: Magic Mirror link.
- `innrooms`, `footer-inn`: blocks inn rooms.

Provides `clanwar-points`.

## Database & files
No tables; module settings and clan objprefs; inserts into `motd`; deletes clans with no members when the list is viewed; updates `accounts` to log out sleepers. The pack's readme is in `modules/clanwar/clanwarpack/readme.txt`; it also contains images for a separate war-potion add-on (`modules/clanwar/clanwarpack/images/warpotion_addon/`).

## Notes
- **Security:** `override_forced_nav` is set and `run` has no superuser check. Any logged-in player can request `op=setup&seti=0|1|2` to start or end the war, `op=align&align=N&cl=<id>` to set any clan's side, and `op=motd` to post a Message of the Day.
- **Security:** `op=motd` inserts POST `subject` and `body` into SQL unescaped (SQL injection), reachable by any player because of the above.
- Starting preparations is meant to reset clan tallies and alignments, but the SQL is never executed (`$result` undefined), so old alignments and tallies carry over.
- Points are awarded whenever the clan is aligned, regardless of war state, so they also accrue during preparations and after a war.
- The `pvpwin` case is never registered as a hook (dead code; its logic is also inverted).
- In the list, per-clan point columns always say "not earnt" (`clanwar_pshow` uses an undefined `$row`).
- The `houseRes`/`innRes` logout query appends `,clanid<>0` to the WHERE clause, which is invalid SQL.
- Uses `each()` (removed in PHP 8).
