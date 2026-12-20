# Race Customise Text

`classic-lotgd/race_customisetext.php` · **Category:** Races · **Version:** 1.0.0 · **Author:** MarcTheSlayer
**Requires:** race_creator 1.0.0
**Source:** Races__race_creator_v1.0.0beta.zip from dragonprime-reborn.ca

## Summary
An add-on for race_creator that lets staff replace the village, stables, armour shop, weapon shop and mercenary camp text for each created race. The custom text appears only while a player of that race is in the race's home village.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Add-on that only works for race_creator races, which cannot be used. Details: Requires race_creator, whose created races fail lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll; the add-on has no purpose without them. (File paths are in the Resurrection v1.1.0 source.)

## What it does
- It adds a large block of per-race fields to the race editor in race_creator, using race object prefs. Long fields use race_creator's `racetextarea` form type, which keeps `` `n `` as typed.
- On `villagetext`, `stabletext`, `armortext`, `weaponstext` and `mercenarycamptext`, it looks up the player's race (the `raceid` pref of race_creator). If text is not disabled for that race and the player is in the race's `racevillage`, every non-empty field whose name starts with the place prefix (`vill`, `stab`, `arm`, `weap`, `merc`) replaces the matching key in the hook args. It also sets the translation schema to `module-race_customisetext_<raceid>`.
- Special handling:
  - The stable description gets the lad/lass word filled in.
  - "Fine mount" lines are split into an array, one entry per line.
  - The trade-in text gets the trade-in value (weapon or armour value times the race's trade-in percentage) and the item name.
  - Titles have HTML tags removed.
  - For the village, it reads the cities module's "newest player" for the current city and picks the "you" or "them" newest-player line.
- Note that the trade-in percentage only changes the text that is shown. The shops still pay their normal trade-in amount.
- On `moderate`, it is meant to add each race's custom chat section to the moderation list. On `raceinvalidatecache`, it clears its cached text for that race.

## Settings
None. All options are per-race prefs, set in the race_creator editor:

| Group | Fields |
|---|---|
| Allow/Disable | `disable` (default yes, so the custom text is off until a race is switched on) |
| Village | title, description, clock line, newest player (you/them), chat line, say line, chat section, the six nav headings, and the inn, stable, mercenary camp, armour shop and weapon shop names |
| Stables | title, description, lass/lad words, and the messages for each stable action |
| Armour / Weapon shop | title, description, trade-in, no such item, try again, not enough gold, paid |
| Trade in cost | `tradeinweap`, `tradeinarm` (0-100, default 75; affects the displayed text only) |
| Mercenary camp | title, description, buy and heal navs, heal messages, companion offer lines |

## Player preferences
None.

## Hooks
- `villagetext`, `stabletext`, `armortext`, `weaponstext`, `mercenarycamptext` (priority 70): replace text
- `moderate`: list custom chat sections
- `raceinvalidatecache`: clear the cache

## Database & files
- No tables of its own. It reads `races` and `module_objprefs`, and `accounts` for the newest player's name.
- It caches each race's text for 24 hours under `race_customisetext-<raceid>`.

## Notes
- **Cache key bug:** every place (village, stables, armour, weapons, camp) uses the same cache key, even though each one runs a different query (`setting LIKE 'vill%'`, `'stab%'` and so on). Whichever page is visited first fills the cache. For up to 24 hours, the other places then get the wrong rows, so their custom text does not appear.
- **`moderate` is broken:** it reads `villsection` from the `cities` module's object prefs instead of its own, so custom chat sections never show up in moderation.
- The check `$hookname != 'moderate' || $hookname != 'raceinvalidatecache'` is always true. On the cache-clear and moderate hooks, it does a harmless but useless prefs lookup and can return early.
- The chat-section field is documented in the editor, but nothing in this module changes the village chat section.
- The stored text comes only from staff with race-edit access and is shown unescaped (it supports colour codes and HTML).
