# PdV - Missionar

`classic-lotgd/pdvmissionar.php` · **Category:** Der Platz der Voelker · **Version:** 1.2 · **Author:** Oliver Wellinghoff
**Requires:** wettkampf (Platz der Voelker), racevanthira
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
German festival stall for the Vanthira race: a "missionary" converts players of other races into Vanthira by killing them, and frees "slaves of Ramius" for gems. Text is German only.

## Resurrection compatibility
**Incompatible with Resurrection v1.1.0**, so it is not planned for conversion. The missionary turns players into Vanthira, which stops their new day, and the module also requires `racevanthira`. `pdvmissionar/pdvmissionar_bekehrt.php:21` sets `race="Vanthira"` and `pdvmissionar.php:54` declares the requirement, while `lib/newday_daily.php:96-97` throws "Invalid bundled identity" for any race other than Human, Elf, Dwarf or Troll. The paths are in the Resurrection v1.1.0 source.

## What it does
- Appears on the Platz der Voelker during a festival when the daily roll against `chance` (default 75%) succeeds, or when `appear` is forced on.
- **Slaves of Ramius** (players whose title is "Ramius' Sklave/Sklavin", set by the Vanthira race module): offered freedom for 10 gems (the link appears at 7 gems or more). Freedom clears the title and posts news.
- **Non-Vanthira with at least the racevanthira `mindk` dragon kills**: may "give their life". The player is knocked out and dies (alive = false, HP 0), their race is set to Vanthira, a news line and a shades comment ("returned as <race> to become a Vanthira") are posted.
- Non-Vanthira below `mindk`: told they are not ready. Vanthira: greeted as brother/sister.

## Settings
| Setting | Description | Default |
|---|---|---|
| chance | Chance (%) the missionary appears during a festival | 75 |
| appear | Missionary is present now | 0 |

## Player preferences
None.

## Hooks
- `pdvstände`: registers the stall.
- `newday-runonce`: rolls whether the missionary appears (only while a festival runs).

## Database & files
No tables. Code in `modules/pdvmissionar/`.

## Notes
- Freeing costs 10 gems but is offered from 7 gems, so gems can go negative.
- The race is changed by writing `race` directly; race-module hooks (racial buffs, setup) do not run until the next new day.
- `bekehrt` uses bare words (`$session[user][...]`, `injectcommentary(shade, ...)`), fatal on PHP 8. `change_player_ctitle()` is called without loading `lib/names.php`.
- Hook-file include uses the Latin-1 hook name `pdvstände`; see pdvapfelschuss for the file-name encoding problem.
