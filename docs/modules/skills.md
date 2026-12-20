# Skill Core Module

`classic-lotgd/skills.php` · **Category:** Skills · **Version:** 1.1.0 · **Author:** Jeffrey Hoegee
**Requires:** None
**Source:** lotgd-archivist/lotgd_avanae (modules)

## Summary
Core of the Avanae server's RuneScape-style skill system: 14 gathering/crafting skills, each trainable to level 99, stored in a `skills` table and shown in the character stats. It also adds "Artisan Square" and "Guild Halls" sections to the village. It is written for a newer namespaced core and will not run on stock 1.1.x.

## Resurrection compatibility
**Not planned for conversion.** Only matters with the Inventory system (`inventory`), which is not converted.

## What it does
- **Character stats**: a "Skills" block listing each enabled skill as "Level N (X XP)". Skill modules can replace the label or value through the `skilldisplay` hook.
- **Skills**: Construction, Cooking, Crafting, Farming, Firemaking, Fishing, Fletching, Herblore, Hunter, Mining, Runecrafting, Smithing, Summoning, Woodcutting. Levels are clamped to 0–99 and experience to 0–13,034,431 (the RuneScape level-99 cap). Every skill starts at level 1, 0 XP.
- A player's row is created automatically the first time their stats are shown.
- **Village**: adds two nav sections, moved to sit after the market section (or after "Tavern Street"):
  - *Artisan Square*: The Iron Anvil and Blacksmith's Furnace (smithing), Jeweler's Bench, Potter's Kiln, Runesmith's Table, The Green Mortar (herblore), Oakshaft Fletchery – each only if its module is active.
  - *Guild Halls*: Cooking, Crafting, Mining, Farming, Fishing, Magic, Ranging, Warriors and Woodcutting Guilds – always shown.
- The module itself awards no experience; skill modules (e.g. `mining`) call its helper functions (`skills_load_player_data`, `skills_create_player_row`, `skills_clamp_level`, `skills_clamp_experience`, `skills_get_max_experience`).

## Settings
One "Show <skill> skill in character stats" bool per skill, all default 1:

| Setting | Description | Default |
|---|---|---|
| enable_construction … enable_woodcutting | Show that skill in character stats (one per skill listed above) | 1 |

## Player preferences
None.

## Hooks
- `charstats` – Skills block.
- `village` – Artisan Square and Guild Halls navs.

Provides the `skilldisplay` hook.

## Database & files
Creates table `skills` (InnoDB, utf8mb4): `userid` primary key with a foreign key to `accounts.acctid` (ON DELETE CASCADE), `<skill>_level` and `<skill>_experience` for each skill, `updated_at`. Uninstall does not drop it.

## Notes
- Uses `Lotgd\Nav`, `Lotgd\Output`, `Lotgd\Translator` and `Lotgd\MySQL\Database` classes and PHP 7+ type declarations; stock 1.1.x has none of these classes, so the module fatals there. The village nav reordering reaches into `Nav`'s private `sections` property by reflection.
- The foreign key needs `accounts` to be InnoDB; on a MyISAM `accounts` table the CREATE TABLE fails.
- Of the linked modules, only `mining` and `jeweler` are in this repo. The jeweler link checks `is_module_active('jeweller')` but links to `module=jeweler`, so it never appears. The Guild Halls links are always shown even though the guild modules (cookingguild, craftingguild, farmingguild, etc.) are not in the repo, and the two smithing navs point to the same page.
- The file starts with a UTF-8 byte-order mark, which can cause "headers already sent" problems.
