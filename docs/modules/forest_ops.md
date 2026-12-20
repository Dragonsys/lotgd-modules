# Forest Special Ops(=call events)

`classic-lotgd/forest_ops.php` · **Category:** Forest · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None declared (needs the named forest event modules)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Gives players a daily "Special Mission" link in the forest that starts a chosen forest special event directly instead of waiting for it to come up at random.

## What it does
- Each new day one mission type (1–5) is picked at random and stored for the player.
- In the forest, while uses remain (`dailyuses`, default 1), a "Special Missions (N left)" section shows one link:
  - Exploration: `abandoncastle`, `goldmine` or `keykeeper`
  - Lost Pets: `mrblack` or `ladyerwin`
  - Search & Rescue: `tsunade` or `distress`
  - Strategy: `riddles`
  - Hunt!: `rabidwerewolf` or `fuujinraijin`
- Clicking it counts a use, sets `specialinc` to a random event module from that group and redirects to `forest.php`, which then runs that event.

## Settings
| Setting | Description | Default |
|---|---|---|
| dailyuses | How many daily uses | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| used | Uses today | 0 |

Undeclared pref `event_today` stores today's mission type.

## Hooks
- `forest`: mission link.
- `newday`: resets uses and picks the mission type.

## Database & files
None.

## Notes
- The event module names are hard-coded (all exist in this repo). If a chosen module is not installed and active, the redirect leaves a `specialinc` pointing at a missing module.
- A new player sees no link until their first new day sets `event_today`.
- Every run counts a use, whatever the op.
