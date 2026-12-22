# Gartenareale (Garden Areas)

`classic-lotgd/gardenareas.php` · **Category:** Gardens · **Version:** 1.02 · **Author:** Arvex
**Requires:** None
**Source:** gartenareale.zip from dragonprime-reborn.ca

## Summary
German-language module that adds four extra roleplay chat areas to the gardens, each with a short description and its own commentary section.

## Resurrection compatibility
**Not planned for conversion.** I decided not to convert this one.

## What it does
- Adds four links under "Wandern" (Wander) in the gardens:
  - **Der verzauberte See** (The Enchanted Lake), commentary section `see`
  - **Kastanie der Träume** (Chestnut Tree of Dreams), section `kast`
  - **Steingarten der Wünsche** (Rock Garden of Wishes), section `stein`
  - **Springbrunnen der Seelen** (Fountain of Souls), section `spring`
- Each page shows a scenic description, a fairy reminding players the area is for in-character roleplay only, and a 20-line commentary box ("Hier flüstern" / "flüstert" = whisper here / whispers). "Zurück zum Garten" returns to the gardens.
- Calls `checkday()` so a new day triggers correctly while in these areas.
- No gameplay effects. All text is German.

## Settings
None.

## Player preferences
None.

## Hooks
- `gardens`: adds the four area links.
- `moderate`: adds a "Gartenareale" entry to the commentary moderation list.

## Database & files
Uses the core `commentary` table (sections `see`, `kast`, `stein`, `spring`). Page code lives in `modules/arvex/gartenareale/` (one file per area plus the nav file). Version history (German) in `modules/gardenareas/arvex/gartenareale/gardenareas_versionhistory.txt`.

## Notes
- The `moderate` hook registers a section called `gardenareas`, but the comments are stored in sections `see`, `kast`, `stein` and `spring`, so the moderation link shows an empty section.
- The source files are ISO-8859-1 encoded (umlauts); on a UTF-8 server the German text will show garbled characters unless converted.
- Every area's fairy text says "the lake" is for roleplay, copied from the lake page.
