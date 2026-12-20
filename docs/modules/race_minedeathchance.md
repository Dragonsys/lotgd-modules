# Race Mine Death Chance

`classic-lotgd/race_minedeathchance.php` · **Category:** Races · **Version:** 1.0.0 · **Author:** MarcTheSlayer
**Requires:** race_creator 1.0.0, metalmine 5.0
**Source:** Races__race_creator_v1.0.0beta.zip from dragonprime-reborn.ca

## Summary
Adds a "Mine Death Chance" tab to the race_creator editor. It sets each created race's chance of dying in a mine accident and the message shown when the player survives.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. Add-on that only works for race_creator races, which cannot be used. Details: Requires race_creator, whose created races fail lib/newday_daily.php:96-97 resurrection_newday_validate() throws "Invalid bundled identity" for any race other than Human/Elf/Dwarf/Troll; the add-on has no purpose without them. (File paths are in the Resurrection v1.1.0 source.)

## What it does
On the `raceminedeath` hook, it reads the player's race_creator race ID and sets three values in the args: `chance` (from the race pref), `racesave` (the custom text, or "Fortunately you're able to escape unscathed by the skin of your teeth."), and the translation schema.

## Settings
None. Per-race prefs in the race editor:

| Setting | Description | Default |
|---|---|---|
| chance | Chance to die in the mine (0-100) | 0 |
| savetext | Text shown when the player is saved | blank (the default text is used) |

## Player preferences
None.

## Hooks
- `raceminedeath`

## Database & files
None. It uses race object prefs only.

## Notes
- It always overwrites `chance`, even for players whose race comes from a normal race module (such as racehuman), and for races with no value set (the result is a blank chance, which works as 0). Depending on hook order, this can cancel another race module's mine death chance.
- The default text has a trailing `` `n ``, but custom text does not get one.
