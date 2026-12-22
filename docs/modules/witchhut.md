# Witch Hut

`classic-lotgd/witchhut.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Anpera, conversion by Christian Rutsch
**Requires:** None (optional: drinks, lovers, outhouse, lottery)
**Source:** witchhut.zip from dragonprime-reborn.ca

## Summary
German-language forest shop ("Das Hexenhaus") where a witch sells extra forest fights, a guaranteed forest special, a random potion, and gem-priced resets of once-per-day actions (master challenge, dragon search, flirting, outhouse, bard, lottery). It appears only when the player is nearly out of turns.

## What it does
- A "Hexenhaus" link appears in the forest when the player has 1 or fewer turns left (always for superusers).
- The witch lets the player in `witchvisits` times per day (default 3); after that she sends them away. On each allowed visit:
  - **Buy a forest fight**: level x `wkcost` gold (default 300 per level) for +1 turn.
  - **Buy a special event** (only with turns left): level x `spcost` gold (default 150) triggers a random forest special immediately.
  - **Mysterious potion**: `potion` gems (default 2, not multiplied by level despite the label). Roll 1–100: 1 +5 permanent max HP; 2–5 +2–3 max HP; 6–10 very drunk (`drinks` module); 11–14 +1 turn; 15–18 damage-reflecting glow for 20 rounds; 19–22 burning skin, takes 3–6 x level damage per round for 5 rounds; 23–26 +2 turns; 27–36 mount buff restored, or hitpoints set to 125% of max if no mount; 37–100 vomit, lose 2–3 charm.
  - **Other witchcraft** (gems, called "Scheine"; each shown only when relevant): reset the master challenge (1 gem), a new dragon search at level 15+ (3 gems), flirt again with `lovers` (1 gem), use the outhouse again plus 30 drunkenness (1 gem), reset the bard (1 gem), re-pick lottery numbers (1 gem).
  - Not enough gold for a fight or special: thrown out, -10% hitpoints.
- `seenwitch` resets at new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| wkcost | Gold per level for a forest fight | 300 |
| spcost | Gold per level for a special event | 150 |
| potion | Gems for a random potion (flat, despite "per level") | 2 |
| witchvisits | Visits allowed per day | 3 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seenwitch | How often the witch was seen today | 0 |

## Hooks
- `forest`: hut link when turns <= 1.
- `newday`: resets `seenwitch`.

## Database & files
None. Writes prefs of `drinks`, `lovers`, `outhouse` and `lottery`.

## Notes
- **Source download:** the file starts with `if ($_GET['op']=="download") { echo file("witchhut.php") }`. Requesting `modules/witchhut.php?op=download` directly prints the module source; when the game includes the module during a request whose `op` is `download`, the module's functions are not defined, causing fatal errors on that page.
- Bareword keys (`$session[user][gold]`) are used throughout: fatal Errors on PHP 8.
- `witchhut_install()` returns nothing instead of `true`.
- "Dragon search" resets `seendragon` but the witch still requires the player to be level 15; the master reset subtracts a gem without checking the balance again on the action page; that depends on the nav only being offered when the player has a gem.
