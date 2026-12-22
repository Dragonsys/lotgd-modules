# Lonny's Castle

`classic-lotgd/lonnycastle.php` · **Category:** PQcomp · **Version:** 2.03 · **Author:** Lonny Luberts, contributions by Hex
**Requires:** None (optional integration with trading, alignment, usechow, drinks, bladder, odor, morgue and the specialty modules)
**Source:** lonnycastle98.zip from dragonprime-reborn.ca

## Summary
A large explorable castle reached from one village. Players walk through about twenty rooms, spend a daily allowance of "searches" looking for loot, and trigger one-per-day "special" events (ghosts, a confessional, a magic mirror, a feast, books, a baby bottle) that can raise or lower stats, hand out joke titles, or kill the player. It is a flavour module with sizeable permanent stat rewards and several bugs.

## What it does
- **Entry.** In the village set by `castleloc`, a "<Town> Castle" link is added under the tavern nav heading. The Great Hall lists other online players currently in the hall, shows `images/castle.gif` and a link to pqcomp.com, and offers 17 rooms plus "Return to Village". The Attic and Basement are reached through the Storage Room.
- **Daily resources.** Each new day sets `searches` to `dsearch` (default 20) and `pqspecial` to 1. Most "special" actions (spirits, mirror, feast, books, statue, weapons, jump) require `pqspecial` and clear it, so a player normally gets one special per day across the whole castle (some outcomes turn it back on, see Notes).
- **Searching** (garbage, beds, cribs, room searches; costs 1 search). Success chance is 10–26% depending on room (`e_rand(1,100) > 74/77/82`).
  - A successful find calls `find()`: a roll from 13–35 (1–35 if the trading module is active). 1–12 give a trading item (fox pelt, fish eye, worm, etc.) if the trading inventory is under 50; 13 gives 1–100 gold; 14 gives 1 gem; 32 and 34 are a rat/spider bite that halves HP; 35 runs the usechow event if active; the rest are junk. Each find also lowers alignment by 1 if the alignment module is active.
  - Garbage searches in the chapel, drawing room and bathroom have a 10% chance (library 15%) of -1 charm and a news line. The nursery garbage is free and only produces a news line.
- **Spirits.** In most rooms there is a 10% chance per visit (ballroom 30%) while `pqspecial` is set to "Call out to the Spirit". A d10 decides: nothing, death (two of ten outcomes in most rooms, `alive=0`, news, morgue entry), -1 or -2 charm, +2 charm, ±2 turns, -1 turn, +1 attack and +1 defense, or +2 weapon value.
- **Room specials:**
  - *Chapel:* with alignment active, lists every account with a goodness label. "Confess your sins" costs 5 turns, gives +10 alignment, and grants the title **Saint** if alignment is over 100.
  - *Library:* "Read a Book" (requires turns). Battle/Defense for Dummies: 2 turns for +1 attack or +1 defense (permanent). Comics: 1 turn, -1 attack and -1 defense. Bible: +2 alignment. Robin Hood / Hunting / Book of Shadows: +3 skill and +1 use in Thief Skills / Dark Arts / Mystical Powers. Grooming or Seduction: +1 charm. Other modules can add books via `castlelibbook`.
  - *Drawing Room:* commentary area `<town>drawroom`; "Rest here" fully heals for 1 turn (unlimited).
  - *Bedroom / Guest Room:* "Take a nap" fully heals for 1 turn (unlimited). Bed and mattress searches never succeed (see Notes).
  - *Bathroom:* the mirror describes your charm; with the special, ask who is the fairest/ugliest (scans all accounts). "Tinkle" (needs bladder module) empties the bladder and reduces drinks drunkenness by 10%, costing a search.
  - *Ballroom:* spirit dance outcomes as above.
  - *Dining Room:* "Pig Out!" eats 1–10 dishes; the count decides the result: full heal, +5 searches, special re-enabled, +1 turn, heal +1 turn, -5 searches, -1 turn, -5 searches -1 turn, -2 turns, or the title **Pig**. Lowers usechow hunger.
  - *Kitchen:* "Lick the Pipe" costs 1 turn, removes the **VillageIdiot** title from whoever holds it (direct UPDATE) and gives it to the player. "Cook a feast" (50% chance offered) rolls 1–10: charm/HP loss, thrown out of the castle at half HP, 1–500 gold, 1–5 gems, 250–750 gold, 3–8 gems, or titles **Chef** (+1 charm, +20 HP, +500 gold, +2 gems) / **MasterChef** (+2 charm, +30 HP, +750 gold, +4 gems).
  - *Keep:* "Pick up a weapon": 10% -1 defense, 10% -1 attack, 10% +1 defense, 10% +1 attack, 10% +5 attack, +5 defense and the title **Posessed**, 50% nothing. Not offered while the title is already Posessed.
  - *Nursery:* "Sample Baby Bottle" d20: HP changes, +1 max HP, +1 defense, +1 turn, full heal, -1 charm, titles **Infant** (5%) or **Baby** (20%), or death (5%).
  - *Basement:* "Sample the Wine" adds 33 drinks drunkenness (refused above 79), applies a 10-round 1.25x attack buff, gives +10% max HP or +1 turn, -2 alignment. A failed search may reveal a dungeon door (40% while special is set); the dungeon spirit can behead you, crush your skull, give +1/+1, or make you **Undead** (title, -20 charm, 500-round 1.5x attack/defense buff).
  - *Gardens:* pick a flower (nothing), rest (full heal for 1 turn), or smash the cherub statue: nothing, 1–500 gold, 1 gem, -1 charm, title **Vandal**, or thrown out at half HP.
  - *Attic:* spirit (10%), search, or "Climb out the Window": 20% chance of falling to 0 HP.
  - *Towers (N/S/E/W):* show who is in the other towers and who is standing in the village below, a shared commentary area `<town>tower`, "Dump water on those Below" and "Jump". Dumping water picks one random online player in the same village (with no pending event message), posts news, queues an event message for them, and resets their odor pref. Jumping: lands on a random player in the village (news, message, and their HP set to 75% by direct UPDATE), then d10: broken bones (HP x0.5, x0.25, x0.75, or 1) or death (10%).
- **Event messages.** Messages queued for another player (`pqevent`) are shown at the top of their next page via the `everyhit` hook.
- **Village idiot display.** The holder of the VillageIdiot title is shown in the village description and, if `indexstats` is on, on the login page.
- **Undead.** Each new day, a player whose title is "Undead" gets the 500-round 1.5x attack/defense buff again.
- **Install:** per the readme, upload `modules/lib/lonnycastle*.php` into `modules/lib/` and `lonnycastle.php` into `modules/`. The castle picture is in `modules/lonnycastle/images/castle.gif` and must be copied to the game's `images/` folder for the Great Hall image to show.

## Settings
| Setting | Description | Default |
|---|---|---|
| castleloc | Village where the castle appears | game's `villagename` |
| dsearch | Daily searches | 20 |
| indexstats | Show Village Idiot on login screen | 1 (yes) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| lonnycastle | Castle level (unused in code) | 0 |
| commons | Current castle location: 0 village, 11 Great Hall/rooms, 12–15 N/S/W/E tower | 0 |
| searches | Searches left today | 20 |
| pqevent | Pending event message shown on next page | (empty) |
| pqspecial | Daily special still available | 1 |
| superuser | If set, specials are restored on every castle visit | 0 |

## Hooks
- `village` – adds the castle link in the configured village and resets `commons` to 0.
- `village-desc` – shows the current VillageIdiot.
- `index` – shows the VillageIdiot on the login page if `indexstats` is on.
- `newday` – resets `pqspecial` and `searches`; reapplies the Undead buff.
- `everyhit` – shows and clears `pqevent`; also declares the global `find()` function used by the room files.
- `charstats`, `biostat` – registered but not handled.

The module also fires its own hooks for other modules to add content: `castlelib`, `castlelibbook`, `castlechapel`, `castledrawroom`, `castlebedroom`, `castlediningroom`, `castlebathroom`, `castlekitchen`, `castlestorage`, `castlenursery`, `castlekeep`, `castleguestroom`, `castlentower`, `castlestower`, `castlewtower`, `castleetower`, `castlegardens`, `castleballroom`, `castleattic`, `castlebasement`.

## Database & files
- No tables of its own. Reads `accounts` (many full-table scans) and `module_userprefs` (to find who is in which castle area). Writes `accounts` directly in the kitchen (title/name) and jump (another player's hitpoints).
- Writes prefs of other modules: trading (items), alignment, drinks (drunkeness), bladder, odor (other player), usechow (hunger), morgue (died, killdate), specialtythiefskills / specialtydarkarts / specialtymysticpower (skill, uses).
- Commentary sections `<town>drawroom` and `<town>tower`.
- Room files: `modules/lib/lonnycastle<room>.php` (21 files), included by `op`.
- Bundled: `modules/lonnycastle/readme.txt`, `modules/lonnycastle/images/castle.gif`.
- Links to http://www.pqcomp.com (output only).

## Notes
- No POST input and no `override_forced_nav`; all actions go through offered navs. No direct injection found. The kitchen UPDATE builds SQL from existing account `name`/`title` values inside double quotes without escaping, so a name containing `"` would break the query (low risk).
- **Death without dying:** the attic window fall and the nursery bottle deaths (cases 4 and 20) set HP to 0 but never set `alive=0`. The attic window also adds both a "Continue" to the shades and a "Continue" back to the attic, so the player can keep playing at 0 HP.
- **Jump** changes another player's HP with a direct `UPDATE accounts` while that player may be online; it only checks `laston`, not `loggedin`, and loads every account ordered by RAND.
- **PHP 8:** `$row[laston]` in `lonnycastlejump.php` and `$row[loggedin]`/`$row[laston]` in `lonnycastlewtower.php` are bare constants, a fatal error on PHP 8 (warning on 7.x).
- `find()` is declared inside the `everyhit` hook as a global function named `find`; any other code defining `find()` causes a fatal "cannot redeclare" error.
- `find()` result 13 prints "13 gold" instead of the amount actually given.
- Bed and mattress searches in the bedroom and guest room test `$bedfind`/`$mattressfind`, which are never set, so they always find nothing (but still use a search).
- `set_module_pref('hunger','usechow',...)` in the dining room and basement has its arguments in the wrong order, so usechow hunger is never actually changed.
- Morgue kill dates use `date("Y-m-D h:m:s")` (day name and month in place of minutes).
- Guest room spirit outcome 5 subtracts 2 turns without a floor; kitchen "Lick the Pipe" subtracts 1 turn without a check. Turns can go negative.
- Balance: unlimited full heals for 1 turn (rests/naps), permanent +5/+5 from the Keep, a permanent daily Undead buff, and the dining room outcome that re-enables the daily special.
- The bathroom mirror has no message for charm 0 or 7.
- `uninstall` does nothing beyond a message (core removes the module's prefs).
