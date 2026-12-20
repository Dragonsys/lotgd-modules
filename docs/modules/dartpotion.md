# Dart Potions

`classic-lotgd/dartpotion.php` · **Category:** Potions · **Version:** 1.81 · **Author:** CortalUX
**Requires:** potionshop 1.0 (CortalUX)
**Source:** dartpotion0.zip from dragonprime-reborn.ca

## Summary
Players buy dart vials in CortalUX's potion shop and "fire" them at other players for prank or helpful effects: talk in a giant or pixie voice, rainbow-coloured chat, Swedish-Chef text, farting in the village chat, extra turns, healing, buffs, resurrection and more. Each hit is announced in the news and by system mail.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** Ghost Dart resurrection link is refused; the other darts are fine. Details: redirect('newday.php?resurrection=true&type=ghostdart') fails lib/ramius_resurrection.php:26-28 (extra key 'type' -> 400) and the Ramius path needs 100 favor (src/Game/RamiusState.php:57). (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- **Potion shop:** "Buy a Dart Vial" for `pCost` gold (200), and optionally an "Anti-Dart" for `pCost` + `pCost15` gold, which the buyer injects immediately to clear all dart effects on themselves.
- **Firing:** owned vials appear as clickable potion icons in the character stats (only on non-module pages outside fights/events). Clicking summons the fey `fName`, who asks for a target name (search form), then lists the darts with their gold prices. Firing costs the dart's price and one vial, posts news, and mails the target.
- **Effects on the target** (applied on their next non-module page):
  - *Drunk* (500): sets drunkenness to 100 (needs the `drinks` module).
  - *SeeLike* (600): text passed through the `holiday` hook is "Swedish-Chef"-ified until new day.
  - *Giant's Voice* (700) / *Pixie Voice* (800): their chat lines are shown in large / small text until new day.
  - *Colour* (900): their chat lines are rainbow coloured until new day.
  - *Ugly* (1000): −1 charm (if `cLose`).
  - *Wind* (1100): up to four random "farts violently" posts in their village chat plus news lines.
  - *Energy* (500): +1 forest fight. *Heal* (600): full heal next time they are hurt. *Buff* (700): 15-round +5% attack or defence. *Pretty* (800): +1 charm. *Protection* (900) / *Aggression* (1000): +1 defence / attack until new day. *Ghost* (1100): resurrects them the next time they are dead.
  - *Anti* (500): clears all dart effects.
- **Limits:** `dLimit` darts fired per day (0 = unlimited; but see Notes). Superusers (any grotto flag) get a permanent free vial when `adminPotion` is on.
- **Install:** copy `modules/dartpotion/dartpotion/images/dartpotion/` (potion.gif, potionclear.gif) to the game's `images/dartpotion/` folder. Readme: `modules/dartpotion/dartpotion/readme.txt`.

## Settings
| Setting | Description | Default |
|---|---|---|
| datbuy | Allow users to buy dart potions | 1 |
| fName | Name of the fey | Xessa |
| cLose | Can users lose charm | 1 |
| antiBuy | Can users buy antidotes for themselves | 1 |
| dLimit | Dart limit per day (0 to disable) | 0 |
| pCost | Cost of the dart vial | 200 |
| pCost1–pCost7 | Drunk, SeeLike, Giant's Voice, Pixie Voice, Colour, Ugly, Wind dart costs | 500, 600, 700, 800, 900, 1000, 1100 |
| pCost8–pCost14 | Energy, Heal, Buff, Pretty, Protection, Aggression, Ghost dart costs | 500, 600, 700, 800, 900, 1000, 1100 |
| pCost15 | Anti dart cost | 500 |
| adminPotion | Admins have unlimited access to darts | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| datPot | Dart vials owned | 0 |
| datFire | Darts fired today | 0 |
| fireUpon | Fired upon by (acctid and dart name, pending notice) | (empty) |
| pot1–pot15 | Whether each dart's effect is active (pot13/pot14 have a "Done" state) | 0 |
| pot7F | Wind dart farts remaining (hidden) | 3 |

## Hooks
- `backpack` – shows the vial count in the potion shop backpack.
- `charstats` – clickable vial icons.
- `potionshop-list` – adds the dart and anti-dart products.
- `pre-newday` – handles the Ghost Dart resurrection.
- `newday` – clears daily effects, removes the temporary attack/defence point.
- `holiday` – SeeLike text effect.
- `commentary` (priority 1) – voice/colour effects on posted chat.
- `viewcommentary` (priority 1) – renders giant/pixie voice lines larger/smaller.
- `everyheader` – applies pending dart effects.

## Database & files
No tables. Reads `accounts`, inserts into `commentary` (Wind dart), sends system mail, writes other players' prefs. Images in `modules/dartpotion/dartpotion/images/dartpotion/` must be copied to `images/dartpotion/`.

## Notes
- **SQL injection (POST):** the target-name search puts the posted name into `name LIKE '...'` without escaping. A `%` is inserted between every character, which makes crafting an attack awkward, but quotes still break out of the string.
- The daily limit is inverted: with `dLimit` > 0, the fey refuses whenever fewer than `dLimit` darts were fired today, so players can never fire. Leave it at 0.
- An Anti Dart (bought or fired) clears the Protection/Aggression state before the new-day cleanup runs, so the +1 defence/attack becomes permanent.
- The system mail uses an undefined `$subject`, so dart mails have an empty subject; the Anti Dart's title says "Ghost Dart!!!".
- The admin free-dart check uses `superuser & ~SU_DOESNT_GIVE_GROTTO`, and gold is still deducted from most admins (only those with `SU_DOESNT_GIVE_GROTTO` are exempt), so admin gold can go negative.
