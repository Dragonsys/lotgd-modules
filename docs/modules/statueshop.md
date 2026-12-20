# Configurable Statue Shoppe

`classic-lotgd/statueshop.php` · **Category:** Village · **Version:** 1.26 · **Author:** Chris Vorndran
**Requires:** None
**Source:** statueshop.zip from dragonprime-reborn.ca

## Summary
Players find up to three named statues in the forest, get a small new-day bonus while carrying them, and can trade them in at a village shop for experience, gems or max HP (each with a drawback). Almost all names and texts are configurable; the defaults are joke placeholders (Boohbah, Teletubbie, Barney).

## What it does
- **Forest event** (weight 100, always): picks one of the three statues at random; if the player does not have it they find it, otherwise they are told they already have it.
- **New day:** one of the three statues is picked at random; if the player has it, it gives its `…new` reward: 2–10 HP (current, not max), 2–5 forest turns, or 2–500 gold. Then the daily trade counter resets.
- **Dragon kill:** all statues are lost (with the `dragonkill` text).
- **Shop** (in `shoploc`, for players with at least `mindk` DKs): only players holding a statue are let in; up to `max` trades per day. Trading a statue in gives its `…give` reward:
  - Experience: +10–20% of current experience, but defence permanently drops by level/7 and the armour name is changed to "Savage Book Incantation".
  - Gems: +2–5 gems, but lose (gems x level) HP (minimum 1 HP left).
  - Max HP: +2–5 max HP, but attack drops by level/7 and the weapon name is changed to "Faerie Wand Scar".

## Settings
| Setting | Description | Default |
|---|---|---|
| max | Times the shop can be used per day | 2 |
| color | Colour code used throughout | `2 |
| shoppe | Name of the shop | The Statue Shoppe |
| owner | Name of the owner | Celindra |
| sex | Gender of the owner (0 female, 1 male) | 1 |
| descrip | Description of the owner (start with an adjective) | fat pig |
| dragonkill | Text after a dragon kill | You lose your Statues! |
| open | Opening text in the shop | You enter the Shoppe. |
| nostatue | Message when the player has no statues | You have no Statues! |
| noleft | Message when daily uses are spent | You already did this! |
| next | Text in the next room | You proceed to the next section |
| onetrade / twotrade / threetrade | Trade-in messages | You trade in your First/Second/Third Statue |
| onegive / twogive / threegive | Trade reward: 0 Experience, 1 Gems, 2 Max HP | 1 / 0 / 2 |
| onehave / twohave / threehave | New-day messages | You have the First/Second/Third Statue |
| onenew / twonew / threenew | New-day reward: 0 Gold, 1 Turns, 2 Hitpoints | 2 / 1 / 0 |
| onename / twoname / threename | Statue names | Boohbah / Teletubbie / Barney |
| mindk | Minimum DK before the shop appears | 0 |
| shoploc | Where the shop appears | village name setting |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | Times used today | 0 |
| one / two / three | Has the first/second/third statue | 0 |

## Hooks
- Event hook `forest` – weight 100.
- `village` – shop link in the market section.
- `newday` – statue bonus and counter reset.
- `dragonkilltext` – removes statues.
- `changesetting` – follows a renamed capital.

## Database & files
None.

## Notes
- The forest event always has weight 100, even when the player already has all three statues, so it can crowd out other forest events.
- The experience and max-HP trades permanently lower defence/attack and rename the player's armour/weapon without changing their stat values; buying new gear later uses the reduced base.
- New-day messages for statue one show the second/third statue's name for the turns/gold rewards; statue three's `threehave` text is never shown.
- Only one random statue is checked per new day, so holding all three does not give three bonuses.
- The default owner description "fat pig" will be shown to players unless changed.
