# Quests: Rohit the Robot

`improbable-island/modules/quest_rohit.php` · **Category:** Quests · **Version:** 2010-10-05 · **Author:** Dan Hall / Emily Hall
**Requires:** None declared; uses worldmapen
**Source:** lotgd-archivist/Improbable-Island

## Summary
The first two steps of an unfinished comic quest about a Robot ("Rohit") studying humans. The player gets one free cigarette (gem) and a dialogue; the story stops there.

## What it does
- **Plot point 1** – village random event in `Cyber City 404` (chance 100 when eligible) for non-Robot players who have not seen it. A Robot offers a cigarette for "a simple experiment".
  - **Sure!** – +1 gem, sets `plotpoint1`.
  - **No, thanks!** – nothing; the event can come back later.
- **Plot point 2** – after accepting, each world map page view has about a 10% chance to redirect the player to a scene where the Robot is watching them relieve themselves in the bushes and asks whether they will help. Sets `plotpoint2` on display.
  - **Yes** – a short dialogue; sets `plotpoint2_response` (friends with Rohit).
  - **No** – the Robot plays a mislabelled sound file.
  - Both return to the world map (`worldmapen&op=continue`).
- Nothing further uses `plotpoint2_response`.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| plotpoint1 | Player has been offered (and took) the cigarette | 0 |
| plotpoint2 | Player has talked with Rohit | 0 |
| plotpoint2_response | Player is now friends with Rohit | 0 |

## Hooks
- `worldnav` – random redirect to plot point 2 (worldmapen hook).
- Event hook `village` – plot point 1, via `quest_rohit_test()`.

## Database & files
None.

## Notes
- Needs a location named `Cyber City 404` and Improbable Island's `worldmapen` (the `worldnav` hook and the map return link). The quest was never continued past plot point 2.
- Robots (race `Robot`) are excluded from both steps.
