# Stables addon

`classic-lotgd/stablesaddon.php` · **Category:** Cities · **Version:** 20070207 · **Author:** Sixf00t4, with help from XChrisX
**Requires:** cityprefs 20051110
**Source:** stablesaddon0.zip from dragonprime-reborn.ca

## Summary
Lets an admin turn on the core stables (mount shop) in any village managed by `cityprefs`, with per-village stable name and all the stable-keeper texts customisable.

## What it does
- In the cityprefs editor each city gets "Turn on the stable in this village?" plus the stable name and about 20 text fields (description, lad/lass words, purchase/sale/feeding messages).
- **Village:** if the stable is on for the player's current city, the stable name is set, the gate nav header is set to "Village Gates", and `stables.php` is unblocked so the stables link appears.
- **Stables page:** replaces the stable texts with that city's custom texts.
- **Mount locations:** adds every city with the stable turned on to the list of locations where mounts can be sold ("The Village of X").

## Settings
None.

## Player preferences
None. City preferences (`prefs-city`):

| City pref | Description | Default |
|---|---|---|
| addstable | Turn on the stable in this village | 0 |
| stabletitle | Name of the stable | Bertold's Bestiary |
| stablelad / stablelass | Words used for male/female players | lad / lass |
| stabledesc | Description | Bertold's training area text |
| stablenosuchbeast | No such beast message | Bertold apologises |
| stablefinebeast1–5 | Five "fine beast" boasts | Bertold's lines |
| stabletoolittle | Too little money message | price reminder |
| stablerepmount | Replace mount message | hand over old mount |
| stablenewmount | New mount message | receive new mount |
| stablenofeed | No feed message | "I don't stock feed here" |
| stablenothungry / stablehalfhungry / stablehungry | Feeding results | Bertold's lines |
| stablemountfull | Mount full message | "come back tomorrow" |
| stablenofeedgold | Not enough gold for feed | Bertold turns away |
| stablemountsold | Mount sold message | single tear |
| stableconfirmsale | Confirm sale message | "Are you quite sure?" |
| stableoffer | Offer message | Bertold's offer |

## Hooks
- `villagetext` – sets stable name and gate nav, unblocks `stables.php`.
- `stabletext` – loads the city's custom texts.
- `stablelocs` – lists cities with the stable on.

## Database & files
Reads `module_objprefs` (objtype `city`) directly in `stablelocs`. Uses `modules/cityprefs/lib.php`.

## Notes
- Three texts are read under the wrong pref names (`stablenobeast`, `stablereplacemount`, `stablegold` instead of `stablenosuchbeast`, `stablerepmount`, `stablenofeedgold`), so those stable messages come out empty in enabled cities.
- In `stabletext`, `$module` is undefined, so the translation schemas become `module-`.
- The `villagetext` hook overwrites the gate nav header for the city even if another module set it.
