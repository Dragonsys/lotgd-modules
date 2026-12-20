# The Wedgie Man!

`classic-lotgd/wedgieman.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** ShinobiIceSlayer
**Requires:** None declared (uses Shinobi Legends attribute stats and the `inventory` module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A joke forest event in which a bully, the "Wedgie Man", pranks the player. Outcomes are meant to depend on attribute checks (dexterity, constitution, intelligence, strength), but a bug makes every check fail.

## Resurrection compatibility
**Not planned for conversion.** A bug makes every check fail.

## What it does
Forest event (weight 100). **Check out the Noise** or **Continue on**. Checking it out picks one of four outcomes, different for male and female characters. Each was meant to have a "pass" and "fail" result from a d20 attribute test (`attribute − 10 + d20 + (3 − turns left) > difficulty`):

| Roll | Male: pass / fail | Female: pass / fail |
|---|---|---|
| 1 (dexterity) | +10% experience / lose 1/3 of HP (non-lethal) | +1 forest fight / "Wedgie Man" debuff, attack ×0.8 for 30 rounds |
| 2 (constitution) | "Proudness" attack and defense ×1.1 for 20 rounds / "Wet Ear" attack ×0.8 for 30 rounds | random item (Scroll of Demons, Health Elixir 6, Specialty Elixir, Talisman of Defense) / –1–5 charm |
| 3 (intelligence) | random item (Scroll of Wind, Health Elixir 4, Specialty Elixir, Talisman of Attack) / lose 1/2–1/4 of gold | +5 HP / –1 `charisma` |
| 4 (strength) | lose a forest fight / `level × 30` gold and 1–2 gems | lose a forest fight / 20–`level × 30` gold and 1–2 gems |

Because the attribute check always fails (see Notes), in practice only the "fail" column happens.

## Settings
| Setting | Description | Default |
|---|---|---|
| name | Coloured name of the Wedgie Man | `` `QW`qedgie `kM`lan `` |
| dexterity | Dexterity needed to avoid punishment | 35 |
| constitution | Constitution needed to avoid punishment | 35 |
| intelligence | Intelligence needed to avoid punishment | 20 |
| strength | Difficulty of the strength test | 40 |

## Player preferences
None.

## Hooks
- Event hook `forest` – weight 100.

## Database & files
Uses `modules/inventory/lib/itemhandler.php` (`add_item_by_name`); the named items must exist in the inventory `item` table.

## Notes
- **All checks fail:** `attributeSkillCheck()` tests `in_array($attributename, $this->user)`, which searches the user's *values* rather than keys, so it returns false. As a result the "strength" outcome always gives the gold-and-gems sack, and the other outcomes are always the bad ones.
- Even with that fixed, the `dexterity`, `constitution`, `intelligence` and `strength` fields are Shinobi Legends stats not present in a stock core; `charisma` (female roll 3) does not exist in any core and the decrement has no effect.
- The file calls `require_once("common.php")` at load time and declares a global class named `myuser`, which could clash with other code.
