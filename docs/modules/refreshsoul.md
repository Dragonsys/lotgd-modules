# Restore Soul from Ancient Halls

`classic-lotgd/refreshsoul.php` · **Category:** Valhalla Specials · **Version:** 1.0 · **Author:** SexyCook, Valhalla modifications by Kalisiin
**Requires:** `valhalla` (not declared; it uses that module's `ancienthall` hook and pages)
**Source:** ValhallaTenPack.zip from dragonprime-reborn.ca

## Summary
The Valhalla equivalent of Ramius' "restore soul": in the Ancient Halls, dead players can pay favour to Odin to refill their soul points.

## Resurrection compatibility
**Not planned for conversion.** I have no plans to convert this Valhalla soul refill.

## What it does
- In the Ancient Hall (`valhalla` module), when soul points are below maximum, a nav "Restore Your Soul (N favor)" appears. Max soul points = level × 5 + 50; cost = round(10 × missing / max), so at most 10 favour.
- With enough favour, soul points are set to max and the favour is deducted. Otherwise Odin throws the player out. If already full, Odin mocks them.
- Navs back: look for someone to exchange stories with (if grave fights remain), List Warriors, Return to Valhalla, Enter the Ancient Hall.

## Settings
None.

## Player preferences
None.

## Hooks
- `ancienthall` — restore link.

## Database & files
None.

## Notes
- Only useful with the `valhalla` module installed; the navs link to its pages.
