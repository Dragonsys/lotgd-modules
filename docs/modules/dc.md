# Dead City

`classic-lotgd/dc.php` · **Category:** Graveyard · **Version:** 1.01 · **Author:** Chris Vorndran
**Requires:** drinks (Exotic Drinks, core download)
**Source:** dc.zip from dragonprime-reborn.ca

## Summary
Adds a "dead city" reachable from the Shades for players with enough dragon kills: rent a Poe guide with favour, visit a gypsy for a random boon or curse, chat in the Killing Fields, and drink at a tavern. Mostly a social/flavour location with hooks for other modules.

## What it does
- **Shades:** players with at least `dk` dragon kills (default 5) get "Journey to <vname>".
- **Entrance:** without a Poe, only "Rent a Poe" (costs `pcost` favour, default 5). With a Poe the city opens:
  - **The Gypsy's Tent** (Esmerelda), once per day, 1–4: lose a torment (or 1–10 favour if none left); gain a torment; soul points set to 1; or she dispels your Poe.
  - **Killing Fields:** a chat area (section `dc-kfield`, 15 lines), with a link to the tavern.
  - **Tavern** (`iname`): three free drinks, each adding 1–20 drunkenness (drinks module). Refused when drunkenness is above `dval` (default 60).
- The Poe is lost at every new day; the gypsy boon resets.

## Settings
| Setting | Description | Default |
|---|---|---|
| dk | Dragon kills needed for the dead city | 5 |
| pcost | Cost of a Poe (favour) | 5 |
| vname | Name of the dead city | Wolfenstein |
| iname | Name of the tavern | Ghouls and Goblies |
| dval | Drunkenness above which no more drinks are served | 60 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| poe | Has rented a Poe | 0 |
| poe-color | Colour of the Poe and its text | `Q |
| booned | Visited Esmerelda today | 0 |

## Hooks
- `footer-shades` – link to the city.
- `newday` – removes the Poe, resets `booned`.
- `moderate` – registers the `dc-kfield` chat section.

Provides hooks `dc-gray` (Gray Avenue), `dc-black` (Black Terrace) and `dc-ghoul` (Ghoulish Haunts) for other modules to add locations.

## Database & files
No tables. Uninstall deletes all `dc-kfield` commentary.

## Notes
- The random Poe colour is saved to a pref named `p-color`, but the code reads `poe-color`, so the Poe is always the default colour.
- Favour can go negative from Esmerelda's favour loss.
- Drinks are free and have no effect other than raising drunkenness.
