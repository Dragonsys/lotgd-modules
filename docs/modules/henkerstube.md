# Die Henkerstube und der Galgen (The Executioner's Room and the Gallows)

`classic-lotgd/henkerstube.php` · **Category:** Stadttor · **Version:** 1.0 · **Author:** BansheeElhayn
**Requires:** stadttor 1.7, richtplatz 1.0 (optional: battlearena, alignment; reads the `bounty` table of the dag module)
**Source:** stadttor-pack.zip from dragonprime-reborn.ca

## Summary
A German-language add-on for the execution square (`richtplatz`) at the city gate. The executioner's room lets players pay off bounties, buy a race change, trade arena points for goods, or fight the executioner. The gallows is a random event page tied to alignment. Several outcomes are very unbalanced: free level-ups past 15, permanent stat gains, and large bank payouts.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving this one out. It is an add-on for the Stadttor pack, which is not planned either. It would have worked on Resurrection v1.1.0 apart from its race change, which offers non-bundled races (Felyne, Storm), so a player who picks one can no longer start a new day. The race-change navigation includes `rasse=Felyne` and `rasse=Storm` (`henkerstube.php` around lines 276-283) and applies the choice at new day (`henkerstube.php:137-150`), but `lib/newday_daily.php:96-97` in the Resurrection v1.1.0 source refuses any race except Human, Elf, Dwarf and Troll. The bounties, arena goods and executioner fight are not affected, and neither are the four bundled races.

## What it does
All text is German. The executioner's name comes from `henkername`. Helper pages are in `modules/stadttor/` (`henker_main.php`, `galgen.php`, `kopfgeld.php`, `rechja.php`, `rechnein.php`, `arena.php`, `arena_handel.php`).

**Execution square**: adds "Henkerstube" (executioner's room) and "Galgen untersuchen" (inspect gallows), plus a description line.

**Executioner's room** (`henker_main.php`):
- If the player beat the executioner today (`henkerkampf`), nothing more happens.
- If the player stole his purse at the gallows earlier, he kills them on sight:
  - they lose 5% experience and all gold;
  - he collects any bounty on them (it is cleared);
  - with alignment active, alignment +2.
- Otherwise the options are:
  - **Kopfgeld abzahlen (pay off bounty)**: shows the sum of open bounties on the player plus `henkergebuehr`% (20) for the executioner and `scheriffgebuehr`% (25) for the sheriff.
    - Paying clears all bounties.
    - Refusing (or having no bounty) gives a random reaction: flee, a fight with the executioner, or being hanged (death, all gold lost, news line, the player becomes the "current hanged man" setting `gspieler`).
  - **Rasse wechseln (change race)**: for `rassenkostgold` gold (7500) and `rassenkostedel` gems (3), pick a race that takes effect at the next new day:
    - always offered: Dwarf, Elf, Human, Troll;
    - Felyne (racecat) and Storm Giant (racestorm) when those modules allow it;
    - up to 15 extra races configured in the settings, each with a DK minimum.
    - With `immer` off the change is meant to last one day only. Not enough money: the same random flee/fight/hang reaction.
  - **Arenapunkte einsetzen** (battlearena active): trade arena points for:
    - level x 500 gold (`goldkost` + DKs);
    - 1 gem (`edelsteinkost` + DKs);
    - 25% of the experience needed for the next level (`erfahrungskost` + DKs);
    - a weapon or armor one point better (`waffenkost` / `ruestkost` + DKs).
  - **Einfach gehen (just leave)**: 3/4 leave safely, 1/4 forced fight.
  - **Ziehe Deine Waffe (draw your weapon)**: fight.
- **Executioner fight**:
  - Executioner stats: level +1; attack and defense = the player's +5; HP = (`minleben`–`maxleben`) x level, +10 per DK if `dk` is on.
  - Win: +5% experience (min 1), news, then 1/3 chance of a full heal; alignment +3 if alignment is active. Marks `henkerkampf` for the day.
  - Lose: death, all gold and 10% experience lost; the executioner collects (clears) the player's bounties.

**Gallows** (`galgen.php`, up to 3 visits per day). The outcome depends on alignment (`alignment` module, or a random 1–100 roll if it is not installed; evil below 33, good from 66):
- **Evil**:
  - 30% escape;
  - 20% steal the executioner's purse (sets `henkerbestohlen`, alignment -3; no gold is actually given);
  - 20% hit in the back (HP x0.1);
  - 20% fight the executioner;
  - 10% hanged: death, 5% experience and all gold lost, bounties cleared.
- **Neutral**:
  - 30% nothing;
  - 20% laughed at (alignment or charm -1);
  - 40% asked to sharpen the axe / stand in as executioner. The intended gold and gem rewards are never paid (see Notes).
  - 10% fatal accident: death, gold lost.
- **Good** (cut down a hanged man and bury him):
  - 30% alignment/charm up (2/3 of the time also -15 favor);
  - 20% charm -2 and HP x0.3;
  - 20% inherit level x 1000 gold into the bank;
  - 20%: 2/3 HP x0.3, 1/3 eaten alive by vultures (death, gold lost);
  - 10% an angel appears and the player gains a level: experience set to what the next level needs, +1 attack/defense, +1 specialty.

## Settings
| Setting | Description | Default |
|---|---|---|
| henkername | Executioner's name | (empty) |
| gspieler | Who currently hangs on the gallows | Gulthaz |
| henkergebuehr | Executioner's fee on bounty payoff (%) | 20 |
| scheriffgebuehr | Sheriff's commission on bounty payoff (%) | 25 |
| minleben | Executioner min HP per player level | 10 |
| maxleben | Executioner max HP per player level | 15 |
| dk | Executioner gets stronger with each player DK | Yes |
| goldkost | Arena points for level x 500 gold (+DKs) | 15 |
| edelsteinkost | Arena points for 1 gem (+DKs) | 15 |
| erfahrungskost | Arena points for 25% of next-level exp (+DKs) | 25 |
| waffenkost | Arena points for a better weapon (+DKs) | 30 |
| ruestkost | Arena points for better armor (+DKs) | 30 |
| immer | Race change is permanent for the current DK | No |
| rassenkostgold | Gold cost of a race change | 7500 |
| rassenkostedel | Gem cost of a race change | 3 |
| zusatzrasse1–15 | Name of extra race N (must match the race module's name) | (empty) |
| minimumdk1–15 | DKs needed for extra race N | 1 |
| zusatz1aktiv–15aktiv | Extra race N enabled | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| henkerbestohlen | Player stole from the executioner | No |
| hatengel | Player saw the angel today | No |
| besuchgalgen | Gallows visits today | 0 |
| henkerkampf | Attacked the executioner in his room today | No |

Undeclared prefs also used: `tage`, `msg`, `neuerasse`, `alterasse`, `rbetrag`.

## Hooks
- `richtplatz`: room and gallows links.
- `richtplatz_beschreibung`: description line on the square.
- `newday`: resets daily prefs and applies the purchased race.

## Database & files
Reads and updates the `bounty` table (status = 1 to clear bounties). Reads `weapons` and `armor` for upgrades. Writes `battlearena` and `alignment` prefs. Helper files in `modules/stadttor/`.

## Notes
- **Permanent stat gain:** the executioner's stats are built with `$session['user']['attack'] += 5` and `['defense'] += 5`. Every executioner fight (win or lose) permanently adds 5 attack and 5 defense to the player.
- **Free levels:** `hatengel` is never set to 1, so the angel (10% of good-alignment gallows visits, up to 3 visits a day) always grants a level, even at level 15, pushing players to level 16+.
- Good players can also get level x 1000 bank gold on 20% of gallows visits, up to 3 times a day.
- Bounty payoff checks only that gold covers the bounty, then deducts bounty plus fees, so gold can go negative.
- Arena trades:
  - the experience trade checks the gem price instead of the experience price;
  - the weapon upgrade compares the player's **armor** value with the best weapon damage;
  - the armor upgrade's conditions contradict each other (`armordef > max` and then `< max`), so a normal player is always told they already have the best armor;
  - the "+2 attack/defense instead" branches deduct points without checking the balance.
- Neutral gallows rewards switch on `$zuffi1` while the roll is stored in `$zuffi`, so the gold, gems and alignment for standing in as executioner are never paid.
- The temporary race is never reverted: newday clears `msg` when applying the race, and the revert branch requires `msg == 1`. Races are set as a plain string without calling the race module's hooks.
- `$row[amount]` (unquoted key) is fatal on PHP 8; the bounty query uses `or die(sql_error())`. The `henkergebuehr`/`scheriffgebuehr` settings use the malformed type `range5,100,5`. Text contains broken non-UTF-8 umlauts.
- `galgen.php` ends with `page_footer;` (no parentheses), which does nothing; the main file calls `page_footer()` afterwards.
