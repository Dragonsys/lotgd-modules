# The Lost Ruins

`classic-lotgd/lostruins.php` · **Category:** Village · **Version:** 5.24 · **Author:** DaveS
**Requires:** None (optional tie-ins: quarry, ruinworld1, ruinworld2, ruinworld3, alignment, jail, hiklit, dianfall, romanbath, sweets, orchard, kitchen, weather, cityprefs, allprefseditor)
**Source:** lostruins.zip from dragonprime-reborn.ca

## Summary
A village location where players spend forest turns exploring ancient ruins, drawing one of 25 random events (gold, gems, buffs, fights, jokes, and a few player-versus-player pranks). It also acts as the "discovery" launcher for the Quarry and Ruin World 1–3 modules, which unlock after enough explorations.

## What it does
- A **Lost Ruins** link appears in the village gate nav section (every village, or only `ruinsloc` if `limitloc` is on).
- Each exploration costs 1 forest turn and 1 of the daily `exploreturns` (default 3). The counter resets on each player's new day, or on the system new day if `runonce` is set.
- Each exploration rolls 1–25 with equal odds:
  1. Entrance chat area (commentary section `ancientruins`).
  2. **Monkey's Paw** wish – choose 3000 gold (needs 7+ gems, costs 7 gems; below level `case2` (default 8) it is a random joke outcome: a "3000Gold" title, 300 gold, 600 gold, nothing, or the full 3000), 100 HP (costs 4 charm), 100 favor (costs 1 attack, needs attack > 24), 10% experience (costs 5 max HP, needs max HP > 250), 6 gems (costs 1 defense, needs defense > 24), or 1 charm (free).
  3. **Beggar** – give 1 gold / 1000 gold / 1 gem / 5 gems (alignment +1/+6/+3/+8; 5 gems has a 1 in 5 chance of returning 25 gems), refuse (1 in 5 he steals all your gold or a gem), or rob him (alignment -5; outcomes: Stone Golem fight, jailed by the King if `jail` is active or else lose all gold and drop to 1 HP, `case3g` gold + `case3ge` gems, or 35 gold + 1 gem).
  4. **Darkness** – gain 4 graveyard fights, 25 favor, both, or (1 in 4) be killed and sent to the graveyard with +100 favor.
  5. **Schrödinger's box** – open for a cat story, a weakening poison buff, or a strong cat ally buff; leave it for +1 attack, or a staring contest that sets turns to 0 or 2.
  6. **Transportation vortex** – sends the player to hiklit, dianfall, romanbath, sweets or orchard (moving their location to that module's city) if active, otherwise to the forest.
  7. **Fog** – kneel (Holy Hand Grenade one-round buff, offer of the "Penitent" title, or lose a turn), defy (8 damage, possibly fatal at ≤ 8 HP; or experience), do nothing (experience, 3 turns, or a trip to the kitchen module / lose 2 turns), or wave (`case7g` gold, nothing, or robbed of up to 350 gold).
  8. **Mummy** – cursed (lose all gold, 15-round 0.55 attack/defense debuff) or blessed (+2 turns, `case8g` gold).
  9. **Pick a number** – 1 in 5 for +3 turns, otherwise 1 gem.
  10. **Treasure map** – 1 in 6 large treasure (half to full `case10g` gold, gems per `case10ge`), 1 in 3 small treasure (`case10gs`/`case10ges`), otherwise nothing; can keep digging at 1 turn per dig.
  11. **Spring** – bottle and sell the water (+140 gold and the "ConArtist" title), poison it (see Notes), sell tours (lose up to 1000 gold, gain `case11g2`, or nothing), sip (+5 turns, +2 turns, or -2 turns), or run a lemonade stand (half to full `case11g3` gold).
  12. Armor chafe debuff (20 rounds, 0.9).
  13. Fake avalanche joke; nothing happens.
  14. **Stone Golem** fight (level +2, capped at 15). Win: 350 gold and experience; lose: die, lose all gold and 10% experience.
  15. Kiss a frog – nothing, -1 charm, or `case15g` gold.
  16. **Spinning wheel** – costs 200 gold: 1/3 lose it, 1/3 break even, 2/9 net +300, 1/9 net +800.
  17. **Evad the Scrivener** – pick `case17g` gold, `case17ge` gems, a 10-round buff, 2 charm or 2 turns.
  18. **Lakinne the Great** – search for another player, who gets `case18g` gold put in their bank plus a mail. Choosing yourself takes all your gold.
  19. **Inscription** – read it: 1 in 5 swaps the sex of a random living player (possibly yourself) for `sexchange` days (default 6); with `sexchange` 0 you get +25 HP instead. Refusing costs all remaining turns.
  20. Flower petals – 50-round defense buff of 1.07 or 0.97.
  21. Turtle – soup (good or bad buff), friend (bite for 10 HP, possibly fatal; 9-round invulnerability buff; or a gem for a turn), or leave to the forest.
  22–24. Increment the Ruin World 1/2/3 counters; when a counter reaches its trigger the player finds that world (link to `ruinworldN`), and its finder name and location are written into that module. Otherwise small events (one of each gold/gem/charm/turn; stone skipping ±1 charm; 75 gold for a turn).
  25. Increments the quarry counter; at `quarrytrig` the player discovers the Quarry (`qgold` gold, `qgems` gems, quarry settings reset, news). Otherwise a gem find per `case25ge`. If the quarry module is inactive or already found, nothing happens.
- Superusers with Edit Users get a "Lost Ruins" link in the Allprefs Editor to edit a player's stored values.
- **Upgrading from pre-5.0 versions** needs the `lostruinsconvert` module; the steps are in `modules/lostruins/readme.txt`.

## Settings
| Setting | Description | Default |
|---|---|---|
| exploreturns | Explorations allowed per day | 3 |
| runonce | Reset explorations on: 0 = player new day, 1 = system new day | 0 |
| poisoned | Allow the spring poisoning to hit a random real player | 1 |
| sexchange | Days a sex change lasts (0 disables the event) | 6 |
| limitloc | Limit the ruins to one city | 0 |
| ruinsloc | City used when limited | game's village name |
| case2 | Minimum level for a guaranteed 3000 gold from the Monkey's Paw | 8 |
| case3g | Gold for robbing the con-man beggar | 2154 |
| case3ge | Gems for robbing the con-man beggar | 3 |
| case7g | Gold for waving at the voice | 1225 |
| case8g | Gold from the blessed mummy | 350 |
| case10gs | Gold, small pirate treasure (max) | 100 |
| case10ges | Gems, small pirate treasure (max) | 2 |
| case10g | Gold, large pirate treasure (max) | 640 |
| case10ge | Gems, large pirate treasure (1: 1–2, 2: 2–3, 3: 3–5, 4: 5–10) | 2 |
| case11g | Gold from poisoning a knight (used when `poisoned` is off) | 1500 |
| case11g2 | Gold from Fountain of Youth tours | 1250 |
| case11g3 | Gold from the lemonade stand (max) | 800 |
| case15g | Gold from the frog prince/princess | 253 |
| case17g | Gold choice from Evad | 1000 |
| case17ge | Gem choice from Evad | 2 |
| case18g | Gold Lakinne gives to the chosen player | 1000 |
| case25ge | Gems when the quarry is not found (1: 1–2, 2: 2–3, 3: 3–5, 4: 5–10, 5: 0–1) | 3 |
| quarrytrig | Counters needed to find the quarry | 3 |
| quarrycount | Current quarry counter | 0 |
| quarryfound | Quarry has been found | 0 |
| qgold | Gold for finding the quarry | 1000 |
| qgems | Gems for finding the quarry | 5 |
| ruin1trig / ruin2trig / ruin3trig | Counters needed to find Ruin World 1/2/3 | 4 |
| ruin1count / ruin2count / ruin3count | Current counters | 0 |
| ruin1found / ruin2found / ruin3found | World has been found | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized array: `firstruin` (has visited), `usedexpts` (explorations today), `sexcount` (days left on a sex change) | empty |

## Hooks
- `village` – adds the Lost Ruins link to the gate nav (respecting `limitloc`).
- `newday` – resets explorations (unless `runonce`), counts down `sexcount` and flips the player's sex back when it reaches 0.
- `newday-runonce` – if `runonce`, resets `usedexpts` for every account.
- `allprefs` – adds the editor link for users with SU_EDIT_USERS.
- `allprefnavs` – adds the editor link in the Allprefs Editor nav.

## Database & files
- No tables. Writes directly to `accounts` (`goldinbank` for Lakinne's gift; `sex` for the inscription; `gold`/`hitpoints` for spring poisoning).
- Writes settings of other modules: `ruinworld1–3` (finder, location), `quarry` (finder, location, block count, etc.), `kitchen` pref `eatentoday`, `jail` pref `injail`, `alignment` pref.
- Helpers in `modules/lostruins/` (one file per event plus `dohook/`). `modules/lostruins/readme.txt` is install material.

## Notes
- **SQL injection (POST):** the Lakinne player search (`lostruins_goldgift.php`) puts `httppost('name')` into a `LIKE` query without escaping.
- Spring poisoning (with `poisoned` on) picks a random living account, halves its gold in the database, sets its HP to 1, and gives half of that gold to the player. The inscription similarly changes a random player's sex. Both can hit offline players without consent; turn off `poisoned` / set `sexchange` to 0 if unwanted. In both, `$id` is undefined when used in `acctid<>'$id'`, so the player can pick themselves.
- `op=superuser` (the allprefs editor) does no superuser check itself; it relies on the link only being shown in the Allprefs Editor. It also requires `modules/allprefseditor.php`.
- The lemonade form's POST fields (lemons, sugar, cups, signs, price) are never read; profit is just a random share of `case11g3`.
- Quarry discovery: `$info>=5.23` compares the module info array instead of `$version`, and the "return to %s" message uses an undefined `$location` (prints blank).
- `lostruins_tsoup()` uses `$session` without `global`, so the bad-soup buff's `maxgoodguydamage` is empty.
- Several texts don't match the numbers: the frog text says 263 gold but pays `case15g`; in the beggar's 5-gem "King" outcome the 5 gems are never deducted, so the player nets +25 gems.
