# Der Fremde (The Stranger)

`classic-lotgd/derfremde.php` · **Category:** Forest Specials · **Version:** 1.32 · **Author:** Oliver Wellinghoff
**Requires:** None (optional: `alignment`)
**Source:** derfremde098.zip from dragonprime-reborn.ca

## Summary
A German-language forest event in which a hooded stranger (Ramius in disguise) confronts the player. Depending on the player's choice it can give gems, charm, stats or favor, kill them, or make them "Ramius' Slave" (a title with daily bonuses or penalties). All text is German; the source file is ISO-8859-1 encoded.

## What it does
Forest special event (chance 100). In a dark, rainy part of the forest a black-robed figure raises its arm, something glowing red in its sleeve. The player chooses:

- **Run away:** the player faints. With 5+ dragon kills this is called cowardly: alignment −1 (5–8 DKs), −3 plus a news entry and village comment (9–13), or −5 plus news and comment (14+). Loses 0–2 forest fights.
- **Reach out a hand:** 50% gain 1 gem; 20% lose 1 forest fight and, if max HP is above level×10, 1 permanent HP; 30% meet Elra, a ghostly elf: +2 charm, −1 forest fight.
- **Demand respect:** the player boasts (text depends on DKs). 30% killed (lose all gold, 8% experience); 30% killed and insulted (lose all gold, 7% experience); 20% +1 attack, −1 fight; 20% +2 max HP but HP drops to 1, −1 fight. Deaths post news and a Shades comment.
- **Kneel (not Vanthira):** the player praises the god of their race (configurable texts). Vampires (race "Vampir") are offered slavery or can refuse (refusal: −3 fights, lose all gold, wake naked in the village, alignment −5, news and comment). Other races: 20% +1 defense, 40% nothing, 40% +50–250 favor with Ramius; each costs 1 fight.
- **Greet Ramius (Vanthira race only):** a short farewell, nothing else.
- **Attack:** 40% nothing happens; otherwise the player is asked whether to continue. "No": lose 2–5 forest fights, alignment −2. "Yes": 50% HP set to 1, −1 fight and possibly −1 permanent HP; 20% lose 1–3 permanent HP (or die if max HP ≤ level×10); 30% die (lose all gold, 15% experience, all grave fights) but gain +1 attack and +1 defense, with favor capped at 99.
- **Ignore:** 20% nothing; 10% Ramius rewards willpower with 500–1500 × level gold (−1 fight); 20% wake naked in the village (−2 fights, lose all gold, alignment −3, news and comment); 50% Ramius offers a reward:
  - become his slave (not Vanthira),
  - gain 50–250 favor,
  - give up your life (die and lose all gold; Vanthira follow him "out of curiosity"),
  - want nothing (alignment +5, news).
- **Slavery:** the custom title becomes "Ramius' Sklave/Sklavin" (news entry). Afterwards this event instead shows Elra, who offers to break the curse for 5 gems (Vampires 8 shown, 10 charged). Accepting removes the custom title (the player has to recreate any earlier custom title).
- **Slave new-day effects** (only if the `alignment` module is active): evil players get "special grace" (+`ramius1_turn` fights, HP × `ramius1_hp`, attack buff); good players get "special wrath" (fights lost, attack-reducing buff); neutral players get a 50/50 roll between grace (`ramius2_*`) and wrath (`ramius3_*`, fights lost, HP and defense reduced).

## Settings
| Setting | Description | Default |
|---|---|---|
| Gott_1 | Race for deity 1 | Troll |
| Anpreisung_1 | Praise for deity 1 | Crogh-Uuuhl, Beleber der Sümpfe, Herr der Trolle - Gott der Götter! |
| Gott_2 | Race for deity 2 | Elf |
| Anpreisung_2 | Praise for deity 2 | Chara, Herrin der Wälder, … - Göttin der Götter! |
| Gott_3 | Race for deity 3 | Human |
| Anpreisung_3 | Praise for deity 3 | einäugiger Odin, Herr der Asen und der Menschen - Gott der Götter! |
| Gott_4 | Race for deity 4 | Dwarf |
| Anpreisung_4 | Praise for deity 4 | Zrarek, Allmächtiger, … - Gott der Götter! |
| Gott_5 | Race for deity 5 | Echse |
| Anpreisung_5 | Praise for deity 5 | Sssslassarrr, … - Göttin der Götter! |
| Gott_6 | Race for deity 6 | Felyne |
| Anpreisung_6 | Praise for deity 6 | Thei'gra, … - Göttin der Götter! |
| Gott_7 | Race for deity 7 | Vampir |
| Anpreisung_7 | Praise for deity 7 | Ramius, … - Gott der Götter! |
| Gott_8 – Gott_10 | Races for deities 8–10 | Frei. (unused) |
| Anpreisung_8 – Anpreisung_10 | Praise texts 8–10 | Frei. |
| ramius1_turn | Special grace/wrath: forest fights gained/lost | 2 |
| ramius1_hp | Special grace: HP multiplier | 1.15 |
| ramius1_rounds | Special grace/wrath: buff rounds | 200 |
| ramius1_attkmod | Special grace: attack modifier (wrath uses 2 − value) | 1.15 |
| ramius2_turn | Grace: forest fights gained | 2 |
| ramius2_hp | Grace: HP multiplier | 1.10 |
| ramius2_rounds | Grace: buff rounds | 150 |
| ramius2_attkmod | Grace: attack modifier | 1.1 |
| ramius3_turn | Wrath: forest fights lost | 2 |
| ramius3_hp | Wrath: HP multiplier | 0.9 |
| ramius3_rounds | Wrath: buff rounds | 200 |
| ramius3_defmod | Wrath: defense modifier | 0.9 |

## Player preferences
None.

## Hooks
- `forest` (event hook, chance 100) – the encounter.
- `newday` – daily grace/wrath for players with the slave title.

## Database & files
No tables. Changes the player's `ctitle`/`name` (via `lib/names.php`), gold, gems, charm, attack, defense, HP, turns, `deathpower`, `gravefights`, experience; posts news and village/Shades commentary with `injectcommentary`.

## Notes
- Race names are hard-coded German/custom race names ("Vampir", "Vanthira", "Echse", "Felyne"); on a standard English server only the Troll/Elf/Human/Dwarf praise texts apply. If the player's race matches no deity, the praise line is left unfinished.
- Uses bare-word constants (`$session[user][race]==Vanthira`), a fatal error on PHP 8.
- Calls `get_align()` and `align()` from `modules/alignment/func.php` without including it; it only works if that file was already loaded in the same request.
- The cure costs 8 gems for Vampires in the check and the text, but 10 are taken, so a Vampire with 8–9 gems ends up with negative gems.
- "Special wrath" applies `2 − ramius1_hp` and then multiplies HP by `2 −` that value, so HP actually go up instead of down. Several messages say "2 forest fights" regardless of the settings.
- Slave effects only happen when the `alignment` module is active; without it the title has no effect.
- The slave title is a hard-coded ISO-8859-1 string; on a UTF-8 site the `´` character may display wrongly. Any custom title is overwritten when becoming a slave.
