# Random Bandit Attack

`classic-lotgd/randombandit.php` · **Category:** Village Specials · **Version:** 1.31 · **Author:** Eth
**Requires:** None (`altcurrency` optional)
**Source:** randombandit.zip from dragonprime-reborn.ca

## Summary
A village event where a bandit attacks the player once a day. The player can fight, bribe or try to run. Winning gives gold and experience; losing does not kill but takes half the gold and some forest fights.

## Resurrection compatibility
**Not planned for conversion.** This random bandit attack is thin and adds little.

## What it does
- Village event with chance `banditchance` (default 50), in every village if `allcities` is on, otherwise only in `banditloc`. Not shown again the same day once `beenmugged` is set.
- **Choices:**
  - **Fight Bandit!** — a "Sinister Bandit" with attack/defence from a per-level table and HP equal to the player's max HP.
  - **Bribe** (only with at least `goldonhand` gold, default 500) — pay `goldbribe`% of gold on hand (default 15%).
  - **Run Away** — 1 in 5 chance to escape; otherwise the fight starts. During the fight, running has a 1-in-4 chance.
- **Victory:** level-based gold (36–531) with a 1-in-15 gem chance, or (if `altcurrency` and the setting are on) a random alternative currency instead; level-based experience (14–172), doubled by `newbiecoddle` and again by `increasebonus`. A flawless fight gives +1 turn if `allowbonus` is on.
- **Defeat:** HP set to 1, half the gold taken (if over 100), possibly some alternative currency, and forest fights multiplied by `turnloss`/100.
- News items for every outcome. `beenmugged` resets at new day. The `banditloc` setting follows village renames.

## Settings
| Setting | Description | Default |
|---|---|---|
| banditchance | Chance of encountering a bandit | 50 |
| goldbribe | Percentage of gold to bribe the bandit away | 15 |
| goldonhand | Gold player must have to be able to bribe | 500 |
| altcurrency | Let player find alternative currency? | 0 |
| allcities | Are bandits in all towns/cities? | 1 |
| allowbonus | Allow a bonus turn for flawless? | 0 |
| increasebonus | Increase the experience bonus? | 0 |
| newbiecoddle | Award 0 DK players extra experience bonus? | 1 |
| turnloss | Percentage of turns to lose | 50 |
| banditloc | Otherwise where do bandits appear? | main village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| beenmugged | Been mugged yet today? | 0 |

## Hooks
- Event hook `village` — chance from `randombandit_test()`.
- `newday` — resets `beenmugged`.
- `changesetting` — follows village renames.

## Database & files
Reads the `altcurrency` table if that module is active.

## Notes
- Bribing does not set `beenmugged`, so a player who bribes can be attacked again the same day.
- `newbiecoddle` doubles experience for every player, not only 0-DK players (no DK check).
- `turnloss` keeps that percentage of turns rather than removing it (only correct at 50).
- The bandit stat tables are indexed 0–14 but read by level 1–15, so a level-15 player faces a bandit with no attack/defence value.
- `changesetting` only updates `banditloc` when `allcities` is on, the opposite of when it matters.
