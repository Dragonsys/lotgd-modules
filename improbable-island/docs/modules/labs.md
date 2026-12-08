# Improbable Labs

`improbable-island/modules/labs.php` · **Category:** Improbable Labs · **Version:** 2010-01-22 · **Author:** Dan Hall
**Requires:** None
**Source:** lotgd-archivist/Improbable-Island

## Summary
A container page for experimental "Labs" content: it adds one district nav per Improbable Island town and shows whatever other modules attach to that town's labs hook. On its own it shows empty pages. It is hard-coded to Improbable Island's town names, but otherwise uses only stock features.

## What it does
- **Village nav** (tavern section), named per town:
  - NewHome: The Compound (`labs-nh`)
  - New Pittsburgh: The Braining Grounds (`labs-np`)
  - Kittania: The Grove (`labs-ki`)
  - Squat Hole: Mash Street (`labs-sq`)
  - Pleasantville: The Den of Creation (`labs-pl`)
  - Cyber City 404: Robot-Generated Content Zone (`labs-cc`)
  - AceHigh: Lucky Dip Lane (`labs-ah`)
  - Improbable Central: Labs Boulevard (`labs-ic`)
- The page raises the matching hook so other modules can add text and navs, plus a "Back to the Outpost" nav.
- In any other town no nav is shown.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – district nav for the current town.

Raises `labs-nh`, `labs-np`, `labs-ki`, `labs-sq`, `labs-pl`, `labs-cc`, `labs-ah`, `labs-ic`.

## Database & files
None.

## Notes
- **Bug:** the Squat Hole branch calls `apage_header()` (typo for `page_header`), an undefined function, so visiting Mash Street gives a fatal error.
- Town names are hard-coded; on another server you would need to edit them to match your villages.
