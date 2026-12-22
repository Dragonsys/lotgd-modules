# Akatsuki Souls

`classic-lotgd/akasoul.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** slayerguild 1.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A short village event that gives members of the Slayer Guild (themed as Akatsuki on Shinobi Legends) free souls. Other players just see a flavour message.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving Akatsuki Souls in the archive rather than converting it.

## What it does
- Random village event. Weight is `max(1, dragonkills * 5)`, so it becomes more common the more dragon kills the player has (5 at 1 DK, 100 at 20 DK, and so on with no cap).
- If the player has joined the Slayer Guild (`slayerguild` pref `apply`) and has room (`holding + souls <= slayerguild maxhold`), they gain 1 to `maxsouls` souls (default up to 5), added to the guild's `holding` pref.
- Otherwise they meet an ugly old woman and nothing happens.
- No choices, no daily limit.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxsouls | Maximum souls per encounter (randomised 1 to this, range 1–10) | 5 |

## Player preferences
None (writes the `slayerguild` pref `holding`).

## Hooks
- Event hook `village` – chance `max(1, dragonkills*5)`.

## Database & files
None.

## Notes
- Because the chance grows without limit, on a server with high dragon-kill players this event can crowd out other village events.
- The `dohook` function is empty; a commented-out location setting is unused.
