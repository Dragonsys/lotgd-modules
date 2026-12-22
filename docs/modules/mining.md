# Mining Basics

`classic-lotgd/mining.php` · **Category:** Skills · **Version:** 1.0.0 · **Author:** Jeffrey Hoegee
**Requires:** skills 1.1.0; inventory (optional, for ore and skillcape items); a namespaced LotGD core, see Notes
**Source:** lotgd-archivist/lotgd_avanae (modules)

## Summary
A RuneScape-style Mining skill for the Avanae server: players mine ores at a village mine for skill experience (levels 1–99), with a chance of gems, mine collapses, a members-only Mining Guild at level 60 and a buyable skillcape at 99. Ores go into the `inventory` module as items. It needs the `skills` module and is written for a modernised core (`Lotgd\…` classes), so it will not run on stock 1.1.x without porting.

## Resurrection compatibility
**Not planned for conversion.** It stores its ores as items in the Inventory system (`inventory`), and that system is not converted.

## What it does
- **Village:** "Mine Entrance" in the City Gates nav section.
- **The Mine:** lists a "Mine <ore>" nav for every ore the player's level allows: Copper and Tin (level 1), Iron (15), Silver (20), Coal (30), Gold (40). Shows current level and experience.
- **Mining an ore:** costs 1 forest turn if `deduct_turns` is on (no turns left = cannot mine). Success chance is 35% + 5% per level above the ore's level, capped at 95%.
  - Success: full experience (Copper/Tin 17.5, Iron 35, Silver 40, Coal 50, Gold 65, Mithril 80, Adamantite 95, Runite 125), one "<Ore> Ore" item into the inventory (created in the item table on first use), and, if `gem_drop_enabled`, a `gem_drop_chance`% chance of 1–`gem_drop_max` gems.
  - Failure: half experience.
  - Collapse (outside the guild only, if `collapse_enabled`): 10% chance per swing, checked before the success roll; the player loses `collapse_damage_percent`% of max HP (never below 1 HP) and gets half experience.
- Levels follow the RuneScape experience table (level 99 at 13,034,431 XP). Fractional experience is carried in a hidden `experience_remainder` pref. Level-up messages announce guild access at 60 and mastery at 99.
- **Mining Guild** (level 60+; guards turn lower levels away): Mithril, Adamantite and Runite can only be mined here (Mithril is listed at level 55 but needs guild access, so effectively 60). No collapses in the guild.
- **Gadrin (guild quartermaster):** at level 99, if `skillcape_enabled`, sells the "Mining Skillcape" item for `skillcape_cost_gold` gold and `skillcape_cost_gems` gems (refunded if the item cannot be added; needs `inventory`).
- **Skills page:** contributes a "Mining: Level N (X XP)" entry via the `skilldisplay` hook.

## Settings
| Setting | Description | Default |
|---|---|---|
| deduct_turns | Lose a forest turn when mining? | Yes |
| collapse_enabled | Enable mine collapse events? | Yes |
| collapse_damage_percent | Percent of max hitpoints lost per collapse (10–80) | 10 |
| gem_drop_enabled | Chance to find gems while mining? | Yes |
| gem_drop_chance | Percent chance to find gems on success (5–20) | 10 |
| gem_drop_max | Maximum gems per successful mine | 3 |
| skillcape_enabled | Allow purchasing the Mining skillcape? | Yes |
| skillcape_cost_gold | Gold cost for the skillcape | 150000 |
| skillcape_cost_gems | Gem cost for the skillcape | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Current mining rank (not used; the level lives in the skills table) | 0 |
| heat | Reserved for compatibility | 0 |
| skillcape_owned | Has purchased the Mining skillcape | 0 |

Also uses an undeclared pref `experience_remainder`.

## Hooks
- `skilldisplay` – adds the Mining line to the skills overview.
- `village` – mine entrance nav.
- `skillguildnav` – handled in code (guild nav with level requirement) but never registered in `mining_install()`; the `skills` module adds its own Mining Guild nav instead.

## Database & files
- Writes `mining_experience`/`mining_level` in the `skills` module's `skills` table.
- Creates "Copper Ore" … "Runite Ore" and "Mining Skillcape" rows in the inventory module's `item` table and adds them to `inventory`, via `modules/inventory/lib/itemhandler.php` (`get_item_by_name`, `inject_item`, `add_item_by_id`).

## Notes
- **Not stock 1.1.x:** uses `Lotgd\Nav`, `Lotgd\Http`, `Lotgd\Output`, `Lotgd\MySQL\Database`, `Lotgd\Modules\ModuleManager`.
- The repo's `itemhandler.php` is the Shinobi Legends version: the functions it calls exist, but `inject_item()` uses `each()`, which was removed in PHP 8, so creating a new ore or skillcape item fatals on PHP 8. Pre-creating the items with items.sql or porting `inject_item()` avoids it.
- With `deduct_turns` off, mining is unlimited, and so are the gem drops.
- If inventory is full, the ore is reported as dropped; experience is still awarded.
