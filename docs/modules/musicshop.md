# Amleine's Music Shop

`classic-lotgd/musicshop.php` · **Category:** Village · **Version:** 5.23 · **Author:** DaveS, HoF idea by Arieswind
**Requires:** None (optional: allprefseditor for the admin editor)
**Source:** musicshop.zip from dragonprime-reborn.ca

## Summary
A long-term village shop where players study one of 15 music disciplines per dragon kill. Each discipline needs a paid lesson on at least 12 different levels, then a performance at level 15 for a discipline-specific reward. Mastering all 15 earns a bio title and a Hall of Fame rank, and the cycle can repeat.

## What it does
- "Amleine's Music Shop" appears in the market nav of `musicshoploc`.
- **First visit**: an introduction and the rules page. The player then picks one discipline from three groups (Performance: lute, fiddle, bagpipes, flute, kettledrums; Instrument Making: the same five; Composition: festival, madrigal, dirge, symphony, sonata). A discipline already mastered cannot be picked again until all 15 are done. The first lesson is free and gives +1 forest turn.
- **Lessons**: one per level, costing `goldlevel` x level gold. Each lesson rolls a random outcome by stage:
  - Lessons 1–5: nothing, +1 charm, +1 turn with an offer of the title "Maestro", -1 turn, or (1 in 35) the lesson does not count.
  - Lessons 6–8: nothing, a 5-round +3% attack buff, +1 turn and +1 charm, -1 charm, or (1 in 35) double the lesson fee back.
  - Lessons 9–11: nothing, +1 gem, +2 turns, -1 charm and -1 turn, or a 100-round -3% attack/defense debuff.
- If too few levels remain to reach 12 lessons, the shop tells the player they have fallen behind for this dragon kill.
- **Stories**: around lessons 3–5 Amleine offers her life story, and around lessons 9–11 the story of the bell. Each ends with a quiz (her pet's species, the race she fears, both randomised per player). A right answer gives +3 turns (pet) or +1 turn plus one lesson's worth of gold (race). A wrong answer costs charm and/or turns.
- **Award** (12+ lessons, at level 15, once): depends on the discipline:
  - Lute: +10 turns, +1 attack, +1 defense.
  - Fiddle: a 25-round buff (x1.5 attack/defense, regen 5).
  - Bagpipes: 5000–10000 gold and 5–15 gems.
  - Flute: an 8-round invulnerability buff.
  - Kettledrums: +5 charm, +2 turns, +2 defense.
  - Lute making: 2000 gold and a 5-round x2 attack buff.
  - Fiddle making: 500 gold and 5 gems.
  - Bagpipe making: +4 maximum HP (if `permhp`) and HP raised to max + 150.
  - Flute making: +5 attack.
  - Kettledrum making: +5 defense.
  - Festival: 2200 gold and 12 gems.
  - Madrigal: a 5-round minion damage buff.
  - Dirge: 1000 gold, 5 gems and +50 HP.
  - Symphony: 1000 gold, 10 gems, +1 charm, +1 max HP, +1 attack and +1 defense.
  - Sonata: 10000 gold.
- **Dragon kill**: resets the per-DK progress and drops any unfinished discipline. If all 15 are mastered, the player's "masterful" count rises (bio titles from "First Level Master of Music" up to "The Ultimate Supreme Grandmaster of Music" at 10+), with a news line, and all disciplines reset.
- **Bio**: shows the title and a "Musicbook" link listing mastered disciplines.
- **Hall of Fame**: "Talented Musicians", ranked by masterful x 15 + disciplines mastered.

## Settings
| Setting | Description | Default |
|---|---|---|
| musicshoploc | Where the Music Shop appears | game village name |
| goldlevel | Price per lesson times the player's level | 100 |
| musicbookbio | Show the Music Book link in bios | 1 |
| musicbio | Show the mastery title in bios | 1 |
| permhp | Allow permanent hitpoints as an award | 1 |
| nosuper | Exclude superusers from the HoF | 0 |
| hof | Show the HoF | 0 |
| pp | Players per HoF page | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized array of all progress (current choice, lesson count, levels practised, per-discipline state 0/1/2, mastery counts, story/quiz state) | (blank) |

## Hooks
- `village` – shop link.
- `changesetting` – follows a village rename.
- `dragonkill` – resets progress and counts full mastery.
- `footer-hof` – HoF link.
- `bioinfo` – title and Musicbook link.
- `allprefs`, `allprefnavs` – links into the Allprefs Editor (`allprefs` checks the Edit Users flag).

## Database & files
No tables. Code is split into `modules/musicshop/` (one file per hook under `dohook/`, plus a file per page and `musicshop_func.php`). `readme.txt` covers the conversion from pre-5.0 versions (see musicshopconvert).

## Notes
- Permanent stats add up over repeated cycles. One full 15-discipline cycle (15 dragon kills) gives +7 attack, +9 defense and +5 maximum HP. The symphony's +1 maximum HP ignores the `permhp` setting.
- The superuser editor (`op=superuser`) has no flag check of its own. It relies on forced navigation and on the `allprefs` hook link, and it needs `modules/allprefseditor.php`, otherwise it gives a fatal error.
- Every Hall of Fame view loads every account and unserializes its prefs, which is slow on large servers.
- Minor bugs:
  - In `musicshop_wrongrace()`, `elseif ($session['user']['turns']=0)` is an assignment, so the "lose 3 charm" branch never runs.
  - The composition page's "mastered all" message checks for state 1 instead of 2.
  - The unused `musicshop_mastercheck()` checks `mflute` twice and never `mlute`.
- The Musicbook link puts the login name in the URL unencoded.
