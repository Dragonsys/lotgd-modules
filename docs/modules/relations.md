# Relations

`classic-lotgd/relations.php` · **Category:** Diplomacy · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None (uses the `cities` module's `homecity` pref)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Flavour text showing diplomatic relations between the Shinobi Legends villages. The village names and relations are hard-coded, so it is only useful on a server with exactly those villages.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): the village names and relations it shows are hard-coded.

## What it does
- **Village**: when the player is in a village other than their home city, a centred line says how the current village relates to their home (e.g. "Konohagakure is hostile towards Otogakure").
- **Login page (index)**: lists Konohagakure's relations to every other village.
- Hard-coded relation table: Ninja Central is neutral to all; Konohagakure–Sunagakure allied; Konohagakure–Kirigakure and Kirigakure–Sunagakure unfriendly; Konohagakure–Otogakure and Sunagakure–Otogakure hostile; Kirigakure–Otogakure neutral. The code also defines "friendly" and "war" levels that are not used.
- Nothing can be changed in-game; relations are fixed in the `warmatrix` class constructor.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` (priority 1) – relation line between current location and home city.
- `index` (priority 1) – Konohagakure's relations list.

## Database & files
None.

## Notes
- Villages not in the table (any name other than Ninja Central, Konohagakure, Kirigakure, Sunagakure, Otogakure) produce no output.
- Reads `homecity` from the `cities` module without declaring it as a requirement.
