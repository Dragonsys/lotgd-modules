# countrywar

`classic-lotgd/countrywar.php` · **Category:** Village Specials · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Flavour event that builds up rumours of a coming war between Fire Country and Rice Field Country (Shinobi Legends city names). No rewards or penalties.

## Resurrection compatibility
**Not planned for conversion.** It is only useful on Shinobi Legends, a Naruto-themed server, where it is a flavour event about a war between that server's countries, with no rewards.

## What it does
- Random village event (weight 5). The player overhears locals fearing an attack; if they are in Fire Country or Rice Field Country the rumour is about their own city.
- After the event has been seen more than 1300 times in total, the text in those two cities adds that the war is near.
- Choices: **Pursue one** (a commoner explains the rumour and leaves) or **Take your leave**.
- Each time the event starts, the global `seen` counter goes up by 1. After more than 5000 sightings, the village page of Rice Field Country shows ANBU patrols and people arming themselves.

## Settings
| Setting | Description | Default |
|---|---|---|
| seen | Overall times the event was seen | 0 |

## Player preferences
None.

## Hooks
- `village-Fire Country`, `village-Rice Field Country` – city-specific village hooks for the tension text.
- Event hook `village` – chance 5.

## Database & files
None.

## Notes
- The city names are hard-coded for Shinobi Legends.
- It registers `village-Fire Country` but the handler checks `village-Wind Country`, so the tension text only ever appears in Rice Field Country.
