# Ero Sennin - Rasengan Extension

`classic-lotgd/erosennin_rasengan.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** erosennin 1.03, specialtysystem_rasengan 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Extends the Ero Sennin (Jiraiya) forest encounter with a three-stage training quest that teaches the Rasengan jutsu from the Shinobi Legends specialty system. Naruto-themed, with comic and mildly suggestive text.

## Resurrection compatibility
**Not planned for conversion.** Naruto or Bleach content for a system that is not converted or not planned.

## What it does
- When the Ero Sennin event shows its favour options (`erosennin_favours` hook), players with at least 1 DK see either:
  - "Fall to your knees before Ero-Sennin" if their favour is above `needed` (default 100) and they have not started, or
  - "Resume Training" if they are on stages 1–3.
- **Convincing him:** offering gold or gems fails. If `specialtysystem_basic` is active, a male player with chakra left can use Henge (transform into a girl); others choose "I am a beautiful girl!". Each succeeds 1 time in 4 (stage set to 1); a failed "show" costs 1 charm. If the alignment module is active the intro text depends on whether the player is evil.
- **Training stages** (each try: success 1 in 5 for stages 1–2, 1 in 6 for stage 3):
  1. Water balloon: needs the inventory items Water Bottle and Balloon (if inventory is active). Success or failure uses them up.
  2. Rubber ball: needs a Rubber ball item; used up either way.
  3. Full Rasengan: no item. Success grants the Rasengan specialty with `necessarychakra` skill points.
- Success advances the stage; after stage 3 the stage is 4 (done).
- On dragon kill (hook priority INT_MAX, so after other resets) players at stage 4 get the Rasengan skill points set again, so the technique survives the DK.

## Settings
| Setting | Description | Default |
|---|---|---|
| needed | Favour needed to try for the Rasengan | 100 |
| necessarychakra | Skill points one Rasengan costs to execute | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stage | Rasengan training stage (0–4) | 0 |
| tries | Tries for this stage (not used) | 0 |

## Hooks
- `erosennin_favours`: adds the start/resume links (hook provided by the `erosennin` module).
- `dragonkill` (priority INT_MAX): restores the Rasengan for finished players.

## Database & files
- Images are loaded from `modules/erosennin/images/` (belongs to the erosennin module).
- Uses `modules/specialtysystem/datafunctions.php`, `modules/specialtysystem/functions.php`, `modules/inventory/lib/itemhandler.php`, and `modules/alignment/func.php`.

## Notes
- Expects the Shinobi Legends `modules/alignment/func.php` (`is_evil()`); the repo has a different file at that path.
- The curse-seal check reads `get_module_pref('hasseal')` without a module name, so it reads this module's (non-existent) pref and never blocks anyone.
- The `tries` pref and `httpget('tries')` are never really used; stage 1 always shows the intro text.
- `go` doesn't check the stage or items again; it trusts the navigation links that lead to it.
- Henge success prints the henge image and "surprised" line twice.
