# Shaman Shawn's

`classic-lotgd/shawns.php` · **Category:** Village · **Version:** 1.1 · **Author:** Gary Hartzell
**Requires:** None
**Source:** lotgd-archivist/logd_modules

## Summary
A replacement healer for the EarthGoneWrong setting: a chain of shaman tents that heals hit points for gold. It hides the core healer's hut and charges a flat price per hit point based on level.

## Resurrection compatibility
**Not planned for conversion.** The core healer already does this.

## What it does
- **Village** (market/fight nav section) and **forest** ("Other"): adds "Shaman Shawn's" and hides the core `healer.php` link. Also adds a link on the `broakland_eastend` page of the Broakland module.
- Each new day a random employee is picked to serve the player (bored teenage elf, talkative fairy, retired witch, rusty robot or drooling half-ogre).
- Price: `round(level × 0.75)` gold per hit point (1 gold at levels 1–2, up to 11 at level 15).
- If wounded:
  - Not enough gold for even one hit point: the player leaves.
  - Enough for some but not all: **Purchase partial healing** heals floor(gold / price) hit points for that much gold.
  - Enough for all: **Purchase complete healing** heals to full.
- At full health the employee sends the player away.
- If the `item_healing_potion` module is active, a "Purchase <potion name>" link to it is added.
- Leave goes back to Broakland if the player is there, otherwise to `village.php` ("Return to Lost Angeles").

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| employee | Employee assisting the player today | rotting corpse |
| cost | Cost per hit point (recalculated on each visit) | (empty) |
| partial_heal | Hit points the player can afford to heal | (empty) |

## Hooks
- `newday` – picks today's employee.
- `village` – adds the nav, blocks `healer.php`.
- `forest` – adds the nav, blocks `healer.php`.
- `broakland_eastend` – adds the nav on Broakland's East End.

Also calls `modulehook("shawns_main")` on the main page for other modules.

## Database & files
None.

## Notes
- Setting-specific text: the tent is in "Lost Angeles" and the return link is labelled that way.
- Visiting from the forest still returns the player to the village, not the forest.
- It sets a pref `where` on a module named `custom` before linking to `item_healing_potion`; this only makes sense with those EGW modules.
- Purchases rely on the nav flow: the heal ops do not recheck the player's gold, so gold could go negative only if the player's gold changed between the offer and the click.
