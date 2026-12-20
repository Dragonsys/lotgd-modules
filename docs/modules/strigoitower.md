# Strigoi Tower

`classic-lotgd/strigoitower.php` · **Category:** Forest Specials · **Version:** 3.06 · **Author:** DaveS, HoF by Arieswind
**Requires:** None (optionally uses potions and drinks)
**Source:** strigoitower0.zip from dragonprime-reborn.ca

## Summary
A multi-visit forest quest (at least six visits, one per game day) through a vampire's tower: find a stake, fight an Obliviax, search the library and bedroom for keys and clues, clear the bats, and finally kill Strigoi the Vampire for gold, gems, experience and a bio title.

## What it does
- Forest special, chance 100 once per day for players with at least `dksneeeded` dragon kills. Progress is stored in `visitnum`:
  0. **The Tower** – take the quest: +1 forest fight.
  1. **The Stake** – fight the Obliviax (tree monster).
  2. **The Library** – read the note (randomly names the key's hiding place and a booby-trapped spot), then search bookcase/desk/bear rug/wine. Wrong choices cost 1/4 HP or trigger falling books or a bear; the right one gives the key and a Hellhound fight. Desk and grape-juice choices give a gem; the right wine gives a 10-round +10% buff and +10 drunkenness (drinks module).
  3. **The Bedroom** – windows (crystal), under the bed (wolf fight, key), dresser (music box clue), closet. Optional "Super Fun Slide" gives +1 turn.
  4. **The Closet** – push the heart: fall into the basement and fight bats (bites drain HP). Declining 8 times is an easter egg: 1000 gold and an optional "Persistent" title.
  5. **Vampire's Den** – final fight with Strigoi (level+1, attack/defense +2 + 10% of DKs, 130% of your max HP, life-draining bites). Win: 500–1000 gold, 2–4 gems, level x 60–65 + 7 x DKs experience, `completednum` +1, news; quest restarts.
- Each win along the way grants experience (scaled by level and DKs); intermediate visits end with "To Be Continued".
- Death: lose all gold and 3–10% experience (Obliviax: `percentloss`%, and the armor is renamed "T-Shirt"); fights cannot be auto-fought for bats and Strigoi.
- Optional bio title by completions (Ghoul Vanquisher ... Destroyer of Elder Vampires at 11+) and two HoF pages ("Vampire Slayers", "Vampire Quest Status").
- Images: `modules/strigoitower/*.jpg/gif` are referenced directly from that folder; nothing to copy.

## Settings
| Setting | Description | Default |
|---|---|---|
| dksneeeded | DKs needed before encountering this special | 0 |
| percentloss | Percent experience lost if killed by Obliviax | 7 |
| usepics | Use images? | 1 |
| bio | Show title in bio? | 0 |
| hof | Use HoF? | 0 |
| pp | Players per HoF page | 25 |
| translation | Make translation ready for non-English (plain text instead of HTML glow effects) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| towercheck | Been to the tower this new day? | 0 |
| visitnum | Current phase (0 Tower … 5 Vampire's Den) | 0 |
| monsternum | Monster fought last (1 Obliviax … 7 Vampire) | 1 |
| completednum | Times the quest was completed | 0 |
| goodlib | Where the bedroom key is hidden | 0 |
| badlib | Which library spot is booby-trapped | 0 |
| gotkey | Has player found the key? | 0 |
| bedroom | Bedroom area searched last | 0 |
| searchbed | Killed the wolf without getting the key? | 0 |
| searchdresser | Searched the dresser? | 0 |
| searchcloset | Searched the closet? | 0 |
| pushheart | Times declined pushing the heart | 0 |

## Hooks
- `newday` – resets `towercheck`.
- `footer-hof` – HoF links (if `hof`).
- `bioinfo` – Vampire Slayer title (if `bio`).
- `potions` – registered if potions is active, but not handled.
- Event hook `forest` – `strigoitower_chance()`.

## Database & files
No tables; HoF queries `module_userprefs` joined with `accounts`. Helper files: `modules/strigoitower/strigoitower.php` (quest pages and fights), `modules/strigoitower/strigoitower_hof.php`. Images in `modules/strigoitower/`.

## Notes
- The quest pages run under `runmodule.php` while `specialinc` is set, rather than on forest.php.
- The "Quest Status" HoF page uses an undefined `$page`, so it always shows page 1.
- After some fights the player is partly healed "by a potion"; if the potions module is active, one potion is deducted.
- The Hellhound death resets the library clues; other deaths keep progress, so the player retries the same step.
