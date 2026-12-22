# ScrapBots

`improbable-island/modules/scrapbots.php` · **Category:** Improbable · **Version:** 2009-02-12 · **Author:** Dan Hall
**Requires:** None declared; needs staminasystem (Improbable Island)
**Source:** lotgd-archivist/Improbable-Island

## Summary
An unfinished test build of a robot-building minigame: players scavenge scrap, refine it into parts, build small robots, upgrade them, send them to fight or scavenge overnight, and battle other players' robot armies. The page is titled "ScrapBots testing" and still has debug links. It depends on Improbable Island's stamina system and will not parse on PHP 7+. Not suitable for a live server as is.

## What it does
**Access.** Every village gets a "ScrapBots Testing" link for every player. Dead players only get a link to the news.

**Scavenging.** "Scavenge x 1" / "x 10" uses the stamina action "Scavenging for Scrap" per item. If a roll of 1–100 exceeds the player's stamina percent they fall in and lose up to half their max HP; at 0 HP they die and lose all gold. Each scavenge gives one of 16 "normal" scrap items (rare and very rare drops are coded but the chances are set so they never happen).

**Refining and assembling.** The main page lists what can be made, each with a nav:
- Normal scrap → parts (axle, steel plate, girders, motherboard, ROM chip, servo, wiring harness, wheels, CMOS sensor, lens, drive motor) using the Metalworking, Soldering or Programming stamina actions. Recharging a battery or repairing a punctured wheel costs 40 gold instead.
- Parts → assemblies: two small girders from a large one (and back), five plates from three small girders, armour, chassis, servo limb, camera eye.
- Each attempt can fail when the player is tired (roll above stamina %), destroying the input.

**Building a robot.** Needs armour, chassis, servo limb, camera eye, 2 axles, motherboard, ROM chip, wiring harness, battery, 4 wheels and a drive motor. Uses all three crafting actions and creates a bot with a random silly name, 10 HP and level 1 Brains/Brawn/Briskness, deactivated.

**Managing a robot.** Per bot: activate (permanent), repair 10 HP per Metalworking action, upgrade Brains, Brawn or Briskness to level 10 using parts, set a retreat-HP percentage (Brains 2+), and toggle jungle fighting (Brains 3+) or scrapyard scavenging (Brains 4+). Max HP is Brawn × 10.

**New day.** Activated bots act for their owner:
- Jungle fighters (Brains 3+) fight Briskness monsters, each doing 1–12 damage and giving 1–15 gold; a bot reaching 0 HP is destroyed (deleted); bots retreat below their retreat threshold.
- Scavengers (Brains 4+) bring back Briskness random normal scrap items.
- Bots with Brains 5+ repair themselves to full.

**Battles.** "Search for an Opponent" finds players by name; picking one runs an automatic battle (`battle-2.php`) between both players' activated bots. Bots pair off, attack based on Briskness/Brawn, may flee, and bots with Brains above 5 can "reprogram" an enemy bot, transferring its ownership. Destroyed bots are deleted and the winner gets 50–100% of their parts as scrap. The defender takes no part and is not notified.

## Settings
| Setting | Description | Default |
|---|---|---|
| scrap | Scrap items array (view only, unused) | none |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| scrap | Player's scrap and parts (serialized array) | none |
| gentleman | Player is subject to the Gentleman's Agreement (unused) | 0 |
| retreatpct | Whole army flees if more than this % of its bots are out of the fight | 0 |

## Hooks
- `village` – adds the "ScrapBots Testing" link.
- `newday` – runs overnight healing, jungle fighting and scavenging.

## Database & files
- Creates table `scrapbots` (id, owner, name, activated, hitpoints, brains, brawn, briskness, junglefighter, retreathp). Uninstall does not drop it.
- Installs four stamina actions: Scavenging for Scrap, Metalworking, Soldering, Programming (removed on uninstall).
- Helper folder `modules/scrapbots/`:
  - `lib.php` – scrap names, scavenging, new-day routines, page listings and nav building.
  - `battle-2.php` – the battle engine in use. `battle.php` is an older unfinished version that nothing includes.
  - `requirements.php` – a requirements table that nothing includes.
  - `run/case_*.php` – page handlers included by `op` (buildrobot, combinescrap, managescrapbot, listscrapbots, findopponent, findopponent2, findopponent3).
- Needs `modules/staminasystem/lib/lib.php` (present), which loads Improbable Island's core `lib/stamina/stamina.php` (not in this repo).

## Notes
- **Will not load on PHP 7+:** `scrapbots_run()` has a `break` outside any loop or switch (compile error), and `case_buildrobot.php` uses `mysql_real_escape_string()`, removed in PHP 7.
- **SQL injection (POST):** in `case_managescrapbot.php` the retreat form value `pct` is checked only with loose `> 0` and `< 100` comparisons and then placed unquoted in `UPDATE … SET retreathp = $pct WHERE id = $botid`. A value such as `1, owner=<id>` passes the checks, so a player can rewrite any column, change other rows (e.g. take ownership of other players' bots with a comment-out of the WHERE) or run subqueries.
- The page includes `scrapbots/run/case_$op.php` from the query string; forced navigation keeps `op` to offered values, but there is no whitelist.
- Bot ids, repair counts and upgrade levels come from query strings and nothing checks that the bot belongs to the player or that the parts are still there, so each page trusts whatever link was followed.
- Debug navs remain: "Clear Scrap array" and "Fight against playerid 96". Any player can attack any other player's bots at any time, with no limit; bots can be stolen by reprogramming.
- New-day jungle fighting does not reset its `$destroyed` flag between bots, so after one bot is destroyed every later bot in the list is also reported destroyed and deleted. The total is computed with `=+` instead of `+=`, so the summary shows only the last bot's gold.
- In `battle-2.php` one hit-chance formula subtracts the attacker's Briskness from itself (always 0).
- Needs Improbable Island's staminasystem; otherwise only stock functions. Would need substantial finishing and fixing to use anywhere.
