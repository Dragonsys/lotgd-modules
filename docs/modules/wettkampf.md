# PdV - Der Platz der Völker

`classic-lotgd/wettkampf.php` · **Category:** Der Platz der Voelker · **Version:** 1.0 · **Author:** Oliver Wellinghoff
**Requires:** fertigkeiten 1.0
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
German-language "Square of the Peoples": the hub of the Fertigkeiten (skills) system. Between festivals, players pay instructors to raise their seven skills; during a periodic "Festival of the Peoples" they enter seven skill-based contests, and the winners receive rotating trophy items with daily bonuses. It is large, needs `fertigkeiten` and `lib/fert.php`, and has several fatal PHP-compatibility problems on modern PHP (see Notes).

## Resurrection compatibility
**Not planned for conversion.** I'm not converting this skills hub.

## What it does
- **Location**: a "Platz der Völker" link in the village (tavern nav section) of the city set by `wettkampfloc`. The square has a chat area (commentary section `wettkampf`), a statue, a "Meine Werte" (my stats) page, and for SU_EDIT_COMMENTS staff a Moderation link.
- **Festival cycle**: every game day `tage` counts down. When it reaches 0 the state flips: a festival (`dauer1` days, default 5) starts, or ends and the next one is scheduled in `dauer0` days (default 10). News entries announce the start, the last day and the end.
- **Training (no festival)**: seven instructors (archery, climbing, cooking, music, riding, sneaking, swimming). Price base is `grund` (default 150) x player level, multiplied by the lesson type and current skill band:
  - Skill < 25: talk (x0.66, 50% chance of +1), normal lesson (x1, +1), intensive double lesson (x1.66 + 1 gem).
  - 25–49: talk (x1), normal (x1.33 + 1 gem), intensive (x2 + 2 gems). 50–74: normal x2, intensive x2.66; 75–84: normal x2.66, intensive x3.33.
  - 85+: only intensive (x4.66 + 2 gems), and only if no other raise was used that day. 95 is the cap.
  - Daily attempts and raises per dragon kill are limited by the `fertigkeiten` module's `steigerung`/`dklimit`.
- **Contests (during a festival)**: each costs `teilnahme` (default 15) x level gold and can be entered once per festival. Results come from skill checks (`probe()`): archery (mounted, blind and rapid shooting, max 1700 points), climbing (metres), cooking (pick a difficulty, the dish name is recorded), music and singing (choose instrument and song; audience and mood), riding (race and bull riding), sneaking and hiding (an interactive hide-and-seek map against two guards, Irog and Tha, whose perception is set by `fwirog`/`fwtha`) and swimming/diving. Personal results and all-time records are kept in prefs; the "Meine Werte" page shows skill ranks and results.
- **Market stalls**: during a festival other modules can add stalls via the `pdvstände` hook (e.g. hspieler).
- **Festival end**: the leader of each contest is mailed, gets a news entry (and a bio line if `bioextension` is active) and becomes holder of one of eight trophy items (assignment rotates randomly). Holder bonuses at each new day:
  1. +1 forest fight; 2. +10 favour with Ramius; 3. +1% experience (min 5); 4. a talking pouch with random effects (+/-1 turn, +/-1 charm, gold, or chatter); 5. a strange key: in the gardens a "strange door" appears with 1-in-7 chance, which gives +20% experience once and removes the key; 6–8. +1–2 uses of a configured specialty (default Waffenmeister, Dunkle Künste, Mystische Kräfte).
  All trophies are taken back when the next festival starts.
- **Statue**: read the inscription or lay flowers for 50 gold (max 5 times per festival), with small alignment changes if the `alignment` module is active.
- **Hall of Fame**: "Der Platz der Völker" section with best lists for every contest.

## Settings
| Setting | Description | Default |
|---|---|---|
| wettkampfloc | City where the square is | game's village name |
| grund | Training base cost (x level x modifier up to 4.66) | 150 |
| dauer1 | Festival length in game days | 5 |
| dauer0 | Days until the next festival | 10 |
| fest | Festival currently running | 0 |
| tage | Days until the current festival ends / next starts | 1 |
| festzahl | Number of the next/current festival (view only) | 1 |
| statueblumen | Flower bouquets laid since last festival (view only) | (empty) |
| teilnahme | Contest entry fee (x level) | 15 |
| siegspeise / bestespeise | Best dish of the last contest / of all time (hidden) | (empty) |
| fwirog | Perception value of guard Irog (1–100) | 40 |
| fwtha | Perception value of guard Tha (1–100) | 65 |
| sbogen … sschwimmen | Last winner (acctid) of each contest (view only) | (empty) |
| gegenstand1–8 | Trophy names (1: +1 forest fight, 2: +10 favour, 3: +1% XP, 4: talking pouch, 5: strange key, 6–8: specialty uses) | ring, amulet, necklace, pouch, key, bracelet, staff, robe |
| bgegenstand1–8 | Current holder (acctid) of each trophy | (empty) |
| special_gegenstand6–8 / special_file_gegenstand6–8 | Specialty name and module file for trophies 6–8 | Waffenmeister/specialtywaffenmeister, Dunkle Künste/specialtydarkarts, Mystische Kräfte/specialtymysticpower |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| blumenniederlegen | Times flowers laid this cycle (max 5) | 0 |
| preis0 / preis1 / preis2 | Current price for talk / normal / intensive lesson | (empty) |
| wbogen0–3, wklettern0, wkochen, wmusik0–2, wreiten0–2, wschleichen0, wschwimm0–2 | Current festival results (10000 or -1 = not entered) | 10000 / -1 |
| bestbogen0–3, bestklettern0, bestkochen, bestmusik0–2, bestreiten0–2, bestschleichen0, bestschwimm0–2 | Personal records | 0 / -1 / 10000 |
| letztespeise / bestespeise | Last / best dish cooked | (empty) |
| schwierigkeit | Cooking difficulty chosen | (empty) |
| schleichenversuch | Sneaking attempts left | 2 |
| schleichenortspieler, schleichenortirog, schleichenorttha, schleichenversteckt, schleichenprobespieler, schleichengegenstand1/2 | Sneaking contest state | various |

Undeclared prefs `schleichenzeit` and `schleichen_wk_data` are also used.

## Hooks
- `village`: square link in the configured city.
- `gardens`: the strange door for the key holder (1 in 7).
- `biostat`: shows the player's best dish in their bio.
- `moderate`: adds the `wettkampf` commentary section.
- `newday-runonce`: festival day countdown, start/end processing.
- `newday`: resets the daily raise counter (`fertigkeiten` `usersteigerung`) and applies trophy bonuses.
- `footer-hof`: contest best lists.

Provides hooks `pdvanfang`, `pdv-desc`, `pdv-desc-keinfest`, `pdvstände` and `pdvnavsonstiges` for add-ons.

## Database & files
- No own tables; uses `module_userprefs` heavily (festival start/end run bulk UPDATEs on it; rankings join it four times per query).
- Helper folder `modules/wettkampf/` (about 110 files): `wettkampf_hooks_*.php` (one per hook), `wettkampf_lib.php` (festival start/end, winner queries, training prices), `wettkampf_a*.php` (instructors), `wettkampf_w*` (contests), `wettkampf_best*` (HoF lists), `wettkampf_statue*.php`, `wettkampf_tuer.php`, `wettkampf_werte.php`. `wettkampf_main.php` is an older combined version that nothing loads.
- Needs `lib/fert.php` from the `fertigkeiten` module (bundled at `modules/fertigkeiten/lib/fert.php`, must be copied to the game's `lib/`). Optional: `bioextension`, `alignment`, the three specialty modules.

## Notes
- **Breaks on modern PHP:**
  - `wettkampf_run()` passes a string to `call_user_func_array()` (`$args = $_GET[subop2]`). PHP 4 converted it; PHP 5.3+ rejects a non-array, so no sub-page is ever called and the player gets a page with no output or navs. The same pattern is in every dispatcher file (`wettkampf_wbogen.php` etc.).
  - `wettkampf_wschleichen_schleichen_wettkampf.php` uses call-time pass-by-reference (`&$arena`), a parse error since PHP 5.4.
  - Bareword array keys and constants everywhere (`$_GET[op1]`, `$session[user][gold]`, `sieger(bogen)`, `steigerung(bogen, gespräch, ...)`) are fatal Errors on PHP 8; `each()` is used in the contests (removed in PHP 8).
- The run dispatcher builds include paths from query values (`require_once("modules/wettkampf/wettkampf_".$op.".php")`). Forced navigation stops players from choosing arbitrary values, but nothing else restricts them.
- The gem cost of a lesson comes from the `subop` value in the offered link rather than being recomputed; this relies on forced navigation.
- The `biostat` hook puts the bio's `char` value into SQL unquoted (same as core bio.php at the time).
- The licence header asks anyone using or extending the system to publish their modules and email the authors.
