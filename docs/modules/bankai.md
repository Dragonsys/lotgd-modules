# Bankai

`classic-lotgd/bankai.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A one-time flavour forest event: a Bleach-style swordsman shouts the player's name and "Ban Kai!", and the player wakes up thinking it was a dream. Almost no game effect.

## Resurrection compatibility
**Not planned for conversion.** A one-time shout with almost no effect.

## What it does
- Forest event with chance 10, once per character (never again after the player has seen the swordsman).
- Choices:
  - **Turn around** – the swordsman appears and shouts the player's login and "BanKai!" in large text; the player wakes with a bump. Marks the event as seen.
  - **Run away at maximum speed** – nothing happens.
  - **Stand still** – the player blacks out and loses 1 forest fight (if they have one).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hadevent | Has the user had this event | 0 |

## Hooks
- Event hook `forest` – chance 10 until `hadevent` is set.

## Database & files
None.

## Notes
- Only the "Turn around" choice sets `hadevent`; players who run or stand still can meet it again.
- Uses inline HTML font styling for the shout.
