# Violet Pond

`classic-lotgd/violetpond.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** violetpond098.zip from dragonprime-reborn.ca

## Summary
A one-screen forest event: the player catches Violet (or Seth, for female players) skinny dipping in a pond, is caught watching, and loses 1 charm.

## Resurrection compatibility
**Not planned for conversion.** A small penalty or joke screen with almost no text.

## What it does
- Forest event, chance 100.
- Male players see the `female` name, female players the `male` name, and lose 1 charm either way. Charm can go negative.

## Settings
| Setting | Description | Default |
|---|---|---|
| male | Name female players see in the pond | Seth |
| female | Name male players see in the pond | Violet |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Uses `$session[user][sex]` and `$session[user][charm]` with unquoted keys. PHP 7 accepts this with warnings; PHP 8 throws an error, so the event breaks there.
- Both settings are declared without a field type (`",|Seth"`).
