# Assassins

`classic-lotgd/assassins.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** None declared (uses the `alignment` module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A forest event with a wandering ninja who will, for gold and gems, hunt down another player. Marked players are attacked by the ninja on their next encounter and receive the buyer's note. Contains a serious price-tampering and SQL injection problem.

## What it does
- Forest event, chance 100.
- **If the player is marked**, the ninja reads out the buyer's note and attacks at once.
- Otherwise the player can **Address the Ninja**, **Kill the Ninja** (fight) or **Leave**.
- **Take Offer:** search players by name or login (up to 25 results). Each unmarked target shows a price: gold = target level × `gold_var` (500); gems = DKs × `gem_var` (2) + 1, with a slower log curve above 25 DKs. Already marked targets show "We don't take contract". The buyer adds a note and submits.
- With the `alignment` module active, players below the `chaosalign` alignment setting are refused, and good players (`goodalign` or more) are refused `chance_fail` % of the time (default 90).
- If the buyer has more gold and gems than the price, the target is marked and the note stored.
- **The fight:** ninja level +1, attack and defence +1–3 over the player's, HP = max HP + 10–100. Each round there is a 40% chance of a one-round damage buff (shurikens, lightning, kunai or fireball, scaling with level and DKs).
  - **Win while marked:** the mark is cleared; choose **Get Revenge** (half-price contract, lowers demeanor), **Kill** (lower alignment and demeanor), **Heal** (raise alignment), **Arrest** (raise demeanor) or leave.
  - **Win otherwise:** +5% experience.
  - **Lose:** -10% experience, all gold lost, die; the mark is cleared.
- Developers get an "Escape to Village" link in the fight.

## Settings
| Setting | Description | Default |
|---|---|---|
| gold_var | Gold cost = target level × this | 500 |
| gem_var | Gem cost = target dragon kills × this | 2 |
| chance_fail | Chance (%) the ninja refuses a good player | 90 |
| badguy-name | Name of the ninja | `~Rogue `)Shinobi |
| badguy-weapon | Weapon of the ninja | `)Shurikens |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| marked | Player has been marked to be killed | 0 |
| note | Signed note the victim gets | (empty) |

## Hooks
- Event hook `forest` – chance 100.

## Database & files
- `modules/assassins/runevent.php` – all event logic.
- Reads `accounts` and `module_userprefs`.

## Notes
- **Security – price tampering:** the chosen target and its price are sent back in the radio value `acctid|gold|gems` and trusted. A player can post any target id (including staff or themselves) with a price of 0, or a negative price, which marks the target for free and actually adds gold and gems to the buyer.
- **Security – SQL injection:** the search name (POST `name`) is inserted unescaped into the `LIKE` clauses.
- Calls `align()`, `demeanor()`, `get_demeanor()` from `modules/alignment/func.php`. The repo's version of that file only has `align`/`get_align`/`set_align`; the Shinobi Legends version is needed, otherwise the contract, revenge and Kill/Arrest choices fatal. The Kill/Heal/Arrest choices include it even when the alignment module is inactive.
- The price check uses `>` so exactly enough gold or gems is refused.
