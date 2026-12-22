# valhalla

`classic-lotgd/valhalla.php` · **Category:** Underworld · **Version:** 20050909b · **Author:** Sixf00t4 (with Niksolo)
**Requires:** alignment 1.0
**Source:** valhalla.zip from dragonprime-reborn.ca

## Summary
An alternative afterlife for good-aligned players. Instead of the Shades and Graveyard, dead players with high enough alignment go to Valhalla and its Ancient Hall, ruled by Odin, which mirrors the core graveyard: fight spirits for favour, restore the soul, haunt players, or be resurrected.

## Resurrection compatibility
**Not planned for conversion.** I'm leaving Valhalla's alternative afterlife out of the conversion.

## What it does
- A dead player whose alignment is at least `howgood` (default 66) and whose race is not Vampire:
  - On the news page, gets "Ascend to Valhalla" instead of the shades/graveyard links.
  - Is redirected from the Shades to Valhalla, and from the Graveyard to the Ancient Hall (the graveyard redirect does not check race).
  - On the warrior list, gets "Return to Valhalla".
- **Land of Valhalla** (`location=valhalla`): a commentary area (section `valhalla`) with the game time, links to the Ancient Halls, news and logout, plus superuser links.
- **Ancient Hall** (`location=ancienthall`), the graveyard equivalent:
  - **Look for someone to exchange stories with**: costs a grave fight and starts a fight with a random creature flagged for Valhalla (or from the EZ creatures2 table with `location='valhalla'` if `useez` is on). Uses soul points as HP and level-based attack/defence. Winning gives 10-20 (+level/3) favour; losing ends grave fights for the day. Fleeing has a 1 in 3 chance and may cost favour.
  - Random Ancient Hall events can trigger while searching (core `gravechance` setting), e.g. urda.
  - **Enter the Ancient Hall / Temple**: restore soul points for favour (up to 10, scaled by missing soul points); question Odin. With 25+ favour the player can **haunt** another player (search by name, 25 favour, success if a random roll on the player's level beats one on the target's). With 100+ favour, **Resurrection** sends the player to `newday.php?resurrection=true`.

## Settings
| Setting | Description | Default |
|---|---|---|
| howgood | Alignment needed to go to Valhalla | 66 |
| useez | Use EZ creatures2 format | 0 |

## Player preferences
None. Per creature (`prefs-creatures`):

| Preference | Description | Default |
|---|---|---|
| valhalla | Does this creature exist in Valhalla | 0 |

## Hooks
- `footer-news`: Valhalla link for good dead players.
- `footer-shades`: redirect to Valhalla.
- `footer-graveyard`: redirect to the Ancient Hall.
- `footer-list`: "Return to Valhalla" link.
- `charstats`: registered but does nothing.
- Event location `ancienthall` (for event modules such as urda); provides hooks `ancienthall`, `ancienthall-desc`, `Temple` and `Odinfavors`.

## Database & files
Reads `creatures` joined with `module_objprefs`, or `creatures2` when `useez` is on. Updates `accounts.hauntedby`. Uses commentary section `valhalla`.

## Notes
- At least one creature must be flagged `valhalla` (or exist in creatures2), otherwise searching starts a fight with an empty creature.
- The haunt form escapes the POSTed name with `addslashes`; the haunt target login comes from links the page offers.
- The haunt and resurrection steps subtract favour without checking the balance again; that depends on the links being shown only when enough favour exists. The resurrection favour cost itself is left to core `newday.php`.
- Related modules from the same pack add Ancient Hall events (see urda).
