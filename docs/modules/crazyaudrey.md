# Crazy Audrey's Petting Zoo

`modules/crazyaudrey.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
A forest special and occasional village visitor: Crazy Audrey and her baskets of kittens (the animal is configurable). Players can pet the animals for a tiny buff, and play her basket game to win or lose forest fights.

## What it does
- **Forest event** (weight 100): the player finds three baskets and can **Play** or **Run away**.
- **Village:** each village description has a `villagepercent`% chance (default 20) that Audrey is there; a market nav "Pet Crazy Audrey's <animals> (cost gold)" appears. Petting costs `cost` gold (default 5), adds it to Audrey's `profit`, and gives a buff (named `buffname`, defence x1.05 for 5 rounds). Afterwards the player can look at the baskets and play once per day (in the village only).
- **Basket game:** three animals of random colour (Calico, Tiger, Ginger, White) emerge:
  - 1 in 20: three hedgehogs – +5 forest fights.
  - all three the same colour (about 6%) – +2 forest fights.
  - exactly two alike (about 53%) – +1 forest fight.
  - all different (about 36%) – lose 1 forest fight, or 1 charm if no fights left.
- **Temporary animals:** an admin can set a different animal and a `gamedaysremaining` count; when it reaches 0 the animal name, plural, sound and buff name revert to the defaults.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Gold to pet | 5 |
| animal | Animal name, singular | Kitten |
| animals | Animal name, plural | Kittens |
| lanimal | Lowercase singular | kitten |
| lanimals | Lowercase plural | kittens |
| sound | Sound the animal makes | mew |
| buffname | Name of the petting buff | Warm Fuzzies |
| gamedaysremaining | Game days before reverting to the default animal (-1 = indefinite) | -1 |
| defaultanimal | Default animal, singular | Kitten |
| defaultanimals | Default animal, plural | Kittens |
| defaultsound | Default sound | mew |
| defaultbuffname | Default buff name | Warm Fuzzies |
| profit | Gold Audrey has collected | 5 |
| villagepercent | Chance (%) Audrey is in the village | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| played | Played the baskets today (village only) | 0 |

## Hooks
- `village-desc` – random appearance text and the pet nav (falls through into the `village` case).
- `village` – adds the pet nav when flagged.
- `newday` – resets `played`.
- `newday-runonce` – counts down and reverts a temporary animal.
- Event hook `forest` – always chance 100.

## Database & files
None.

## Notes
- The forest version has no daily limit; only the village game sets `played`.
- The revert only resets `animal`, `animals`, `sound` and `buffname`; the lowercase names (`lanimal`, `lanimals`), which most of the text uses, are not reverted and have no default settings.
- Petting can be repeated any number of times while she is present.
