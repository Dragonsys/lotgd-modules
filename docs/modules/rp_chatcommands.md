# RP Chat Commands

`classic-lotgd/rp_chatcommands.php` · **Category:** Chat · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (needs Shinobi Legends' `gmcommentarea` commentary hook)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds a `::start_rp` chat command that replaces the player's comment with a randomly generated roleplay prompt. Depends on a commentary hook that only the Shinobi Legends core provides.

## Resurrection compatibility
**Not planned for conversion.** It needs a hook that only Shinobi Legends has.

## What it does
- **Commentary**: if a comment is exactly `::start_rp` (or contains `"/start_rp"`), it is replaced with "RP Start: ..." followed by a generated sentence, e.g. who approaches/lures/threatens whom (a random player active in the last 10 days, or "Obi Wan Kenobi" if none), where they were last seen (a random village), and a rumour that a Naruto character plans an assassination/seduction/fight etc.
- **Dark Horse Tavern bartender**: adds "Learn about RP Chatcommands"; choosing it lists the available command.

## Settings
None (the settings block only contains commented-out entries).

## Player preferences
None.

## Hooks
- `gmcommentarea` – rewrites the comment text. This hook is not in stock 1.1.x commentary code.
- `darkhorse-learning` – bartender help link and text (expects a Dark Horse version that fires this hook).

## Database & files
Reads `accounts` (random recently active player). No tables.

## Notes
- The village list comes from the `validlocation` hook; if no module answers it, `array_rand()` on an empty array raises an error.
- The `$whom` list of characters is built but unused (the line using it is commented out); the target is always the random player.
- Defines a global helper `rp_rand()` without a module prefix, which could clash with another module.
