# Die Burg

`classic-lotgd/burg.php` · **Category:** Burg · **Version:** 1.2 · **Author:** Apollon
**Requires:** None
**Source:** Burgpack.zip from dragonprime-reborn.ca

## Summary
German-language castle location above one village, with a chat courtyard, a tower that gives charm (or kills you), and a tavern selling food and drink for gold. It is also the base for German add-ons (Rittersaal, Wolkeninsel) that attach via its hooks. An English version of the same module is `castle`.

## Resurrection compatibility
**Not planned for conversion.** The German version of `castle`, which is the author's English translation.

## What it does
- Village nav "Zur Burg" (fight section) and a village description line (`bube`) in `burgloc`. The castle is named `buna` (default Drakenstein).
- **Courtyard:** description, commentary section `burg`, navs to the tower and tavern; other modules can add navs via the `burg` hook.
- **Tower (Turm):** 9/12 nice view, 2/12 +1 charm, 1/12 the player falls and dies (gold lost, 3% experience lost, +15 favor, news entry).
- **Tavern (Burgschenke):** prices scale with level. Requires at least one forest fight left.
  - Maisbrei (11 × level): +1 turn, -1 turn or nothing.
  - Rebhuhn (25 × level): ±1 turn and heal 2.5 × level HP.
  - Wildschwein (35 × level): ±1 turn and hitpoints set to max × 1.02 or max × 1.01 (see Notes).
  - Water (8 × level): 20% heal 2.5 × level HP.
  - Grape juice (10 × level): 20% hitpoints to max × 1.01 (see Notes).
  - Milk (12 × level): 20% "more sober" (see Notes).
- The readme (`modules/burg/readme.txt`, German) describes the Burgpack; only the castle module is in this repo.

## Settings
| Setting | Description | Default |
|---|---|---|
| burgloc | Village where the castle appears | default village |
| bube | Text added to the village description | Hoch ueber der Stadt liegt die Burg... |
| buna | Name of the castle | Drakenstein |

## Player preferences
None.

## Hooks
- `village`: "Zur Burg" nav in `burgloc`.
- `village-desc`: adds `bube` to the village description.
- `moderate`: adds the `burg` commentary section to the moderation list.
- Provides `burg_beschreibung` (courtyard description) and `burg` (courtyard navs) for add-on modules.

## Database & files
Commentary section `burg`. Readme: `modules/burg/readme.txt`.

## Notes
- **Exploit:** the Wildschwein (second outcome) and grape juice use `maxhitpoints *= 1.01`, which permanently raises the player's maximum hitpoints by 1% every time. Repeated purchases grow max HP without limit.
- Wildschwein checks the player can afford 25 × level but charges 35 × level, so gold can go negative.
- Milk lowers `drunkeness` (misspelled; the core field is `drunkenness`), so it has no effect.
- After dying in the tower the only nav is the Daily News.
- The `village-desc` case has no `break` and falls into `moderate`; harmless.
- Both this module and `castle` add their own "Zur Burg" nav to their village; see the castle doc.
