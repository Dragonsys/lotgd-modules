# Vampire Lord's Bride

`classic-lotgd/vampirelord_bride.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** vampirelord 1.1
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A forest event in which the player stumbles onto the wedding scene of the Vampire Lord's bride. Depending on alignment and choices she rewards the player, resets their alignment with a kiss, or fights them with a scripted AI. Tied to Shinobi Legends (alignment, curse seal, inventory, Bleach/Naruto names).

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
Forest event (weight 50). Images from the module folder are shown if the `addimages` module is active and the player has its `user_addimages` pref on.
- **Eat the cake** – the bride appears angry and attacks (fight with difficulty factor 3).
- **Run away** – nothing.
- **Stand and wait** – result depends on alignment (from the `alignment` module):
  - **Evil**: she calls you an evil intruder. If the player has the `curse_seal` module's seal, she asks whether you fight her husband (Orochimaru): **Yes** leads to a reward choice, **No** to a fight, **Who are you?** introduces her (`name` setting). Without the seal: fight.
  - **Neutral**: she vanishes; nothing happens.
  - **Good**: she attacks (difficulty factor 2).
- **Rewards** (after "Yes"):
  - **The Bag** – with `inventory` active, up to 3 random items of class Loot or Potion, 1–3 each; otherwise gold.
  - **The Gold** – `rand(32–35) × rand(3–min(50, intelligence)) × 2` gold.
  - **The Kiss** – confirm to have alignment reset to the midpoint between the evil and good thresholds (neutral), with a news entry. On October 31 and November 1 the kiss instead triggers a "Halloween" fight against a stronger variant (attack and HP doubled, HP hidden).
- **Fight**: the bride's attack/defense/HP scale with level, dragon kills and a random bonus (50% chance of a much stronger roll based on max HP and dragon kills). Her AI script (`modules/vampirelord_bride/script.php`) gives her jutsu points (level + 3) for players with 8+ dragon kills, used for "Mizuchi" (2–4 hits over 3 rounds), "Genbu" (player attack ×0.7, her attack ×1.3 for 4 rounds) or "Suzaku" (burn damage for 2 rounds).
  - **Win**: no experience; with `inventory` active, up to 3 random Loot/Scroll items. News entry.
  - **Lose**: lose `experienceloss` percent (10%) of experience and all gold, news entry, link to the Shades.
- Developers (`SU_DEVELOPER`) get an "Escape to Village" link during the fight.

## Settings
| Setting | Description | Default |
|---|---|---|
| level | Level at which the player might escape (2–15) | 10 |
| overwhelm | 1 in x chance they are really strong | 6 |
| weapon | Name of her weapon | `` `QTen`qro `` |
| name | Name of the bride | `` `!S`^asam`!i `` |
| experienceloss | Percent of experience lost after a lost fight | 10 |

## Player preferences
None.

## Hooks
- Event hook `forest` – weight 50.

## Database & files
- `modules/vampirelord_bride/script.php` – creature AI script (run through core's `creatureaiscript` support).
- Images in `modules/vampirelord_bride/`: `wedding_0/1/3/4.jpg`, `wedding_angry.jpg`, `wedding_bride.jpg`, `wedding_casual.jpg`, `wedding_dinner.jpg`, `wedding_fight.jpg`, `wedding_kiss.jpg`, `release.jpg`.
- Reads the `item` table and uses `modules/inventory/lib/itemhandler.php` when `inventory` is active.

## Notes
- Includes `modules/alignment/func.php` (`set_align`); it expects the Shinobi Legends version of that file, which was not copied because the repo already has a different `modules/alignment/func.php`.
- Uses Shinobi Legends player stats `intelligence` (gold reward) and `strength` (Suzaku damage); on a stock core these fields do not exist.
- Account id 7 is hard-coded as always treated as evil and as having the curse seal (a leftover admin test bypass).
- The `level` and `overwhelm` settings are never used.
- In both item loops the first row is fetched and thrown away, so at most 3 of the 4 selected items are given; `uniqueforplayer` is not selected, so unique items are not protected from duplicates.
- On defeat the module does not set `alive=false` itself; it relies on battle handling.
