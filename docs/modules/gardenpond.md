# Garden Pond

`classic-lotgd/gardenpond.php` · **Category:** Gardens · **Version:** 1.09 · **Author:** Jake Taft (Zanzaras), based on Shawn Strider's Lily Pond
**Requires:** None
**Source:** GardenPond Module.zip from dragonprime-reborn.ca

## Summary
A pond in the gardens where players can relax or swim once a day each for random small rewards or mishaps (turns, healing, gold, gems, short buffs, hitpoint and charm losses). Includes a hidden cave with a chat wall.

## What it does
- Adds **The Pond** under "Explore the Garden" in the gardens.
- **Enjoy the Scenery** (`relaxesallowed` per day, default 1). One of ten results, 10% each:
  bee sting (5 rounds attack x0.9); +1 turn; meditation (+`turnsgained` turns and 5 rounds attack x1.1); find `goldgained` gold; nap (5 rounds attack x1.1); frog sighting; elf maiden sighting; flee from the "Master of the Realm" (news line); flower scent (5 rounds defence x1.1); fall in and lose `charmlost` charm (news line). After the daily limit, the scenery text has no effect.
- **Take a swim** (`swimsallowed` per day, default 1), then pick one:
  - **Wade in**: 60% heal `hitpointsgained`% of current HP (capped at max); 40% turtle bite for `turtlebite`% of current HP (min 1).
  - **Rope swing**: 1/6 miss the rope (lose `hitpointslost`% of current HP plus a 10-round Wounded Leg, attack/defence x0.85); 1/6 rope snaps (no effect); 3/6 gain `turnsgained` turns and spirits set to 2; 1/6 find `goldgained` gold.
  - **Go over the falls**: 3/12 fall while climbing (lose HP% and `turnslost` turns); 3/12 thrown into the rocks (same losses); 4/12 gain `turnsgained` turns; 2/12 knocked into a hidden cave and find `gemsgained` gems, with an option to **Examine the cave wall** (a commentary area, section `gardenwaterfallcave`).
- HP never drops below 1 and turns never below 0. Counters reset at each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| relaxesallowed | Times per day a player may relax by the pond | 1 |
| swimsallowed | Times per day a player may swim | 1 |
| hitpointsgained | Percent of current hitpoints healed in the pond (5–50) | 30 |
| hitpointslost | Percent of current hitpoints lost from falling/diving (5–50) | 30 |
| turtlebite | Percent of current hitpoints a turtle bite does (5–30) | 10 |
| turnsgained | Turns gained from relaxing/swimming (1–5) | 2 |
| turnslost | Turns lost while unconscious (1–5) | 2 |
| charmlost | Charm lost to the frogs (1–5) | 2 |
| gemsgained | Gems found in the cave | 5 |
| goldgained | Gold found in the pond ("multiplied by player's level") | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| relaxes | Times relaxed at the pond today | 0 |
| swims | Times swum in the pond today | 0 |

## Hooks
- `gardens`: adds the pond link.
- `newday`: resets `relaxes` and `swims`.
- `moderate`: registers the "Garden Waterfall Cave" commentary section.

## Database & files
Uses the core `commentary` table (section `gardenwaterfallcave`). No tables of its own.

## Notes
- The file starts with the short open tag `<?`; on servers with `short_open_tag` off (the production php.ini default) the module will not load. It also has a trailing newline after `?>`.
- The `goldgained` setting text says it is multiplied by player level, but the code gives the flat amount.
- Charm loss from the frogs can take charm below 0.
- The swim limit is checked only on the "Take a swim" page; so the three swim choices depend on the links that lead to them.
