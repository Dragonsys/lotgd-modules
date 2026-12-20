# Specialty - Melee

`classic-lotgd/specialtymelee.php` · **Category:** Specialties · **Version:** 1.0 · **Author:** Avanae
**Requires:** None
**Source:** lotgd-archivist/lotgd_avanae (modules)

## Summary
A simple fist-fighting specialty from the Avanae server with three direct-damage attacks. It uses the namespaced `Database` class, so it needs Avanae's newer core, and it has a bug that interferes with every other specialty.

## Resurrection compatibility
**Not planned for conversion.** The game's specialty list is fixed to its three bundled specialties (Dark Arts, Mystic Powers and Thieving Skills), so a Melee specialty could never be chosen. Its uninstall would also reset players of the other specialties.

## What it does
- **Choosing**: "Training to be one of the greatest warriors (Melee)" on the specialty selection page, followed by a backstory text.
- **New day**: Melee players get 1 + floor(dragonkills / 2) + floor(level / 5) + the core `specialtybonus` setting uses for the day.
- **Skill gains**: each specialty level-up raises `skill`; every third level gives one extra use (until the next new day resets uses).
- **Combat** (navs shown when uses > 0):
  - Warstrike – one hit of 6–12 damage (shown as costing 2).
  - Judgement – one hit of 10–18 damage (shown as costing 3).
  - Blood Sacrifice – one hit of 20–35 damage (shown as costing 5).
  - The code actually deducts 1, 2 or 3 uses (the skill number), not the cost shown.
- **Dragon kill**: resets `uses` and `skill` to 0.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| skill | Skill points in Melee | 0 |
| uses | Uses of Melee allowed | 0 |

## Hooks
- `choose-specialty`, `set-specialty`, `specialtynames`, `specialtycolor`, `specialtymodules` – registration and selection.
- `newday` – sets today's uses.
- `incrementspecialty` – skill gain and bonus uses.
- `fightnav-specialties` – combat navs.
- `apply-specialties` – applies the attack.
- `dragonkill` – resets prefs.

## Database & files
None. Uninstall clears specialty `ME` from all accounts.

## Notes
- Uses `Lotgd\MySQL\Database::prefix()/query()` in uninstall and `??`; stock 1.1.x lacks the `Database` class, so uninstall fatals there (the rest uses classic functions).
- **Bug:** in `apply-specialties` the "Exhausted, you try your specialty…" buff is applied whenever the skill is not Melee or uses are too low, so using any other specialty's skill also triggers this message.
- The displayed costs (2/3/5) do not match the uses deducted (1/2/3), and the nav thresholds use the displayed costs.
- The combat navs are shown to any player with Melee uses left, even if their current specialty is not Melee.
- Attack damage is fixed and does not scale with level or dragon kills.
