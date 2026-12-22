# Fighting Zone Chatroom

`classic-lotgd/fightingzone.php` · **Category:** Village · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A set of role-play chat rooms where players describe their fights in text ("zone fighting"). One main zone plus themed arenas, with extra arenas unlocked by dragon kills. Naruto-themed descriptions.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert the fighting zone.

## What it does
- "Fighting Zone" link in the village's fight nav section (hook priority 50), reachable from every village.
- Each zone shows a short rules reminder (fight with words only, no rude language), a scene description, and a commentary area ("Shout out your actions", 20 lines).
- Zones:
  - Main Zone (commentary section `fightingzone`).
  - Fighting Grounds #1–#11: Desert, Wetlands, Lightning Plains, Fire Valley, Green Lands, Plains, Iceland, Font of Darkness, Empty Town, Sleepy Hollow, Death Valley.
  - Sannin Level (25+ DKs): Desert, Wetlands, Lightning Plains, Dark Cave.
  - Hokage Level (50+ DKs): Plains, Iceland, Death Valley, Empty Town, Valley of the End.
- Each ground uses commentary section `fightingzone-<number>` and, if the player has the addimages pref on, shows a picture from `modules/fightingzone/`.
- A "Rules for the Zone" link opens `http://wiki.shinobilegends.com/index.php/How_to_Zone_Fight` in a new window.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` (priority 50): adds the link.

Hook it fires: `fightingzones` (lets other modules add zones).

## Database & files
- Commentary sections `fightingzone` and `fightingzone-N`.
- Images in `modules/fightingzone/*.gif` (some, such as cave2–4 and fire2–6, are not used by the code).
- Includes `modules/addimages/addimages_func.php`; images only show if the `addimages` module is active and the player enabled it.

## Notes
- Ground #8 is labelled "Font of Darkness" in the nav but shows the Death Valley text and picture (shared with #11).
- The zones gated by dragon kills are only hidden in the navigation; access itself is not checked.
- The rules URL points to the defunct Shinobi Legends wiki.
