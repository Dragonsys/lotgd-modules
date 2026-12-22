# Menos

`classic-lotgd/menos.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (written for Shinobi Legends' "Wind Country" village)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A flavour village event where a cultist praises "Menos Grande". A server-wide counter of sightings slowly darkens the description of the Wind Country village and drains hitpoints there.

## Resurrection compatibility
**Not planned for conversion.** It is a flavour event tied to Shinobi Legends (a Naruto-themed server) and its Wind Country village, so it is only useful there.

## What it does
- **Village event** (weight 25): a dark-clothed figure shouts about Menos Grande. Each sighting adds 1 to the global `seen` counter. Choices:
  - **Praise Menos Grande**: 50% chance of -1 charm.
  - **Take your leave**: 50% chance of +1 charm.
- **Wind Country village** (`village-Wind Country` hook), driven by the server-wide `seen` count:
  - over 300: a black fog text, and -1 hitpoint on each village view;
  - over 700: extra text;
  - over 1200: extra text, and another -1 hitpoint (so -2 per view);
  - over 2000: the fog is gone and only a closing text shows.

## Settings
| Setting | Description | Default |
|---|---|---|
| seen | Overall times seen | 0 |

## Player preferences
None.

## Hooks
- `village-Wind Country`: the fog text and hitpoint drain.
- `newday`: registered, but there is no handler for it.
- Event hook `village`: chance 25.

## Database & files
None.

## Notes
- The village hook name is tied to a city called "Wind Country", which exists only on Shinobi Legends (or with a matching cities setup).
- The hitpoint drain happens on every village page load and has no lower bound, so a player loitering there can go to 0 or below HP while in the village.
