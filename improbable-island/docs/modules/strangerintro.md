# Stranger Intro

`improbable-island/modules/strangerintro.php` · **Category:** Quests · **Version:** 2009-07-04 · **Author:** Dan Hall
**Requires:** None declared (needs watcher_quests)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A short scripted story scene in which a masked stranger confronts the player in the jungle, leaving them knocked out and waking in the hospital tent. It is part of Improbable Island's Watcher storyline and uses the DragonLeather template's images.

## What it does
- Trigger: entering the forest with Watcher plot point 3a done (`plotpoint3a` pref of watcher_quests), 10+ dragon kills, full hitpoints, and the scene not yet seen. The player is redirected into the scene.
- Steps 1–4: the player can keep talking or run. Each step lowers hitpoints (to 90%, 60%, 40%, then 0) and darkens the page (swaps the template logo to "strange" versions and the `sitecenter` CSS class to darker variants).
- Step 5: the player wakes in the hospital tent at full hitpoints; the scene is marked complete.
- **Run** ends the scene early; step 1 has already marked it as seen, so it does not come back.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| data | Serialized array of Stranger plot points (view only) | a:0:{} |

## Hooks
- `forest` – checks the trigger and redirects into the scene.
- `prerender` (priority 100) – rewrites the page HTML for the darker look and logo.

## Database & files
- Expects images under `templates/dragonleather/` (`mainbg-darker.jpg`, `mainbg-darkest.jpg`, `top-center-strange-*.png`) and `sitecenter-darker`/`sitecenter-darkest` CSS classes. These are not in this repository.

## Notes
- Depends on the watcher_quests module for the trigger.
- Only cosmetic and storyline effects; no rewards.
