# Secret Cave

`classic-lotgd/jonescave.php` · **Category:** Forest Specials · **Version:** 3.22 · **Author:** DaveS
**Requires:** None
**Source:** jonescave0.zip from dragonprime-reborn.ca

## Summary
A three-part forest adventure, a parody of the opening of an Indiana Jones film: hire two guides, reach a cave, fight spiders, swing over a pit and escape a boulder with an artifact. Ten different artifacts with different rewards are collected in turn; collecting all ten gives a bio title.

## What it does
- Forest event (weight 100 when eligible), at most once a day, for players at or above `minlevel` and `mindk`. During the adventure the player's weapon and armor *names* are swapped to "Whip" and "Fedora" and restored at the end (stats are not changed).
- **Stage 1** – hire Barca and Zatipolio, then choose:
  - Fight the statue (a fight scaled to the player).
  - Turn and whip (or hide from the "bird", costing a turn and 1 charm, or 2 charm if no turns) – reaches the cave entrance; stage 1 done.
  - Leave – random outcomes: nothing, Barca steals the map, -1 charm, -5 HP (can kill), or lose all gold. Some outcomes mean Barca must be fought next time.
- **Stage 2** – fight spiders, then swing across a pit (25% success per try; failures may cost a turn or 2 charm). Leaving makes Zatipolio demand 1000 gold, 2 gems or 3 charm next time.
- **Stage 3** – grab the artifact, dodge arrows (a fight), Zatipolio steals the artifact, jump the pit (1 in 6 per try), catch up, outrun the boulder (a fight). Dying to the boulder loses the artifact (skips to the next one) and 10% experience.
- Deaths in the cave cost 3–7% experience and all gold.
- **Rewards** by artifact number (settings): 1 – 800 gold + 3 gems; 2 – 5 turns; 3 – +2 attack, 900 gold; 4 – +2 defense, -1 charm; 5 – lose 75% of gold but a 15-round +20% attack/defense buff; 6 – 2000 gold for 2 turns (half for 1 turn); 7 – a permanent "Zebra" companion buff; 8 – +5 max HP (or 50 temp HP) and 1000 gold; 9 – +2 charm, +2 turns, 2000 gold; 10 – +1 attack, +1 defense, 2500 gold and an archaeology title level (`artfinder`), after which the cycle restarts.
- After finishing, the player can post in the `lastwordcave` commentary.
- Bio: optional title line and a "Museum of Artifacts" page listing artifacts found. Optional Hall of Fame page "Famous Archaeologists".

## Settings
| Setting | Description | Default |
|---|---|---|
| minlevel | Minimum level before encountering the cave | 0 |
| mindk | Minimum DKs before encountering the cave | 0 |
| jonesbookbio | Show Museum of Artifacts link in bio | 1 |
| jonesbio | Show archaeology title in bio | 1 |
| hof | Use HoF | 0 |
| pp | Players per HoF page | 25 |
| cfirstt … ctentht | Names of the ten artifacts | Ancient Quill of Evad, Narmyan's Sundial, … Magic Beans of Giantdom |
| firstgold / firstgem | Gold / gems for item 1 | 800 / 3 |
| secondturns | Turns for item 2 | 5 |
| thirdattack / thirdgold | Attack / gold for item 3 | 2 / 900 |
| fourthdefense / fourthcharm | Defense gained / charm lost for item 4 | 2 / 1 |
| fifthgold | Percent of gold lost for item 5 (10/25/75/95/100) | 75 |
| sixthgold | Gold for item 6 | 2000 |
| giveperm / eighthhps / eighthgold | Permanent HP (if >0), else temp HP, and gold for item 8 | 5 / 50 / 1000 |
| ninethcharm / ninethturns / ninethgold | Item 9 rewards | 2 / 2 / 2000 |
| tenthdefense / tenthattack / tenthgold | Item 10 rewards | 1 / 1 / 2500 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| cavetried | Been to the cave this newday | 0 |
| cavestage | Stage of the event (0–2) | 0 |
| tempweapon / temparmor | Saved weapon and armor names | 0 |
| monsternum | Which fight is in progress (1–5) | 1 |
| treasurenum | Which artifact is being sought (0–10) | 0 |
| treasurehof | Total artifacts found | 0 |
| cchicken | Stage at which the player backed out (0–3) | 0 |
| artfinder | Times all artifacts were found | 0 |

## Hooks
- Event hook `forest` – chance 100 or 0.
- `newday` – resets `cavetried`.
- `footer-hof` – HoF nav if `hof` is on.
- `bioinfo` – title and museum link.
- `footer-prefs` – registered but not handled.

## Database & files
Commentary section `lastwordcave`. Code in `modules/jonescave/jonescave.php` (adventure, fights, rewards, museum) and `modules/jonescave/jonescave_hof.php` (paged HoF from `module_userprefs`).

## Notes
- Artifact 7's reward adds an undefined `$gold` (0); the zebra buff is the only reward. Several debuglog messages name the wrong artifact.
- `cfinish` clears a misspelled pref `cchiken`, not `cchicken` (no practical effect because it is cleared elsewhere).
- If the boulder kills the player on the 10th artifact, `treasurenum` becomes 10 and is not wrapped to 0, so later runs have no artifact name or reward.
- The Museum list only prints artifacts 1–9.
- Charm can go below zero from the various penalties.
