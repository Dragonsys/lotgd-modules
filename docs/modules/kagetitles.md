# Kagetitles

`classic-lotgd/kagetitles.php` · **Category:** Titles · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Replaces dragon-kill titles from 50 DKs upward with race-specific Kage titles (Hokage, Kazekage, Mizukage, Tsuchikage, Raikage) and lets players switch their title to Japanese kanji at the Veterans' rock. Depends on Shinobi Legends race names and DK title names.

## Resurrection compatibility
**Not planned for conversion.** Only useful on Shinobi Legends (a Naruto-themed server): Kage titles and kanji built on that server's races and ninja ranks.

## What it does
- **On dragon kill and on race selection:** sets the player's title from the normal DK title, overridden by:
  - 50–80 DKs: the race's Kage title (Sand → Kazekage, Mist → Mizukage, Leaf → Hokage, Rock → Tsuchikage, Lightning → Raikage, other → Hokage).
  - 81–99: "Master <Kage>"; 100–499: "Grand <Kage>"; 500+: "Daimyō".
- **At the rock ("Tetsubo"):** "Title Change to Japanese" shows the kanji version of the player's current title (e.g. Genin → 下忍, Jounin → 上忍, Kage → 影) and changes it if the player still has the standard title. An overview page lists the romaji and kanji titles.

## Settings
None.

## Player preferences
None.

## Hooks
- `dragonkilltext` – sets the title after a dragon kill (after core has set its own).
- `setrace` (priority INT_MAX) – sets the title when the race is chosen.
- `rock` – adds the Japanese-title link.

## Database & files
None.

## Notes
- The title is overwritten on every dragon kill and race change, so a Japanese title reverts to romaji at the next DK.
- The kanji replacements assume Shinobi Legends DK titles (Genin, Chuunin, Jounin, Hunter Nin, Anbu, Anbu Captain, Sannin). DK 20 and 25 fall into gaps and keep the romaji title; 30–49 becomes plain "影". The Hunter Nin kanji has a stray comma.
- Kanji output needs the game to run with a UTF-8 charset.
