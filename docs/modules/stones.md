# Aris Stones

`classic-lotgd/stones.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Excalibur, converted by Dragon89
**Requires:** None
**Source:** stones.zip from dragonprime-reborn.ca

## Summary
A forest event at "Aris' Spring" where players can win one of 20 unique magic stones; each stone gives its owner a daily new-day effect (mostly good, one cursed). Only one player can hold each stone, and a later finder may take it from its owner. Old code: its table creation fails on modern MySQL and several queries ignore the table prefix.

## Resurrection compatibility
**Not planned for conversion.** An older version of `aris_stones`, MarcTheSlayer's rewrite of the same Magic Stones with settings, a Hall of Fame and bug fixes.

## What it does
- **Forest event** (weight 100, always).
- **Players without a stone:** choose **Leave the Spring** (a water jet knocks off half their current HP) or **Push the Button**. A random stone 1–20 is drawn:
  - If nobody owns it, the player gets it.
  - If someone owns it, 50/50: the voice either grants +5 forest turns instead, or takes the stone from its owner and gives it to the player (the old owner gets a system mail).
- **Players who already own a stone:** lose 1 forest turn and are fully healed.
- **New day effects** by stone:
  1. Poker's – lose 1 forest fight (cursed)
  2. Love's – +1 charm
  3. Friendship's – +1 forest fight
  4. King's – +500 gold
  5. Mighty's – attack x1.5 buff, 1000 rounds
  6. Pegasus' – defence x1.5 buff, 1000 rounds
  7. Aris' – attack and defence x1.3, 300 rounds
  8. Excalibur's – attack x1.5, 500 rounds
  9. Luke's – +1 specialty skill level
  10. Innocence's – 50/50 +2 or -2 forest fights
  11. Queen's – +300–1000 gold
  12. Imperator's – +800–2000 gold
  13. Gold's – +1000–3200 gold
  14. Power's – attack and defence x1.5, 1000 rounds
  15. Ramius' – +200 favor
  16. Cedrik's – attack x1.5, 100 rounds ("drunk")
  17. Honour's – +3 forest fights
  18. Purity's – +2 forest fights
  19. Light's – +1 forest fight
  20. Diamond's – +1 gem
- Stones are kept forever (not lost on dragon kill).

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` – weight 100.
- `newday` – applies the owned stone's effect.

## Database & files
Creates table `stones` (stone, owner); dropped on uninstall.

## Notes
- **Install fails on MySQL 5.5+:** the CREATE TABLE uses `TYPE=MyISAM`. The existence check also uses the unprefixed name `stones`.
- The event's queries use the raw table names `stones` and `accounts` without `db_prefix()`, so the module breaks on installs with a table prefix (despite the v1.1 note).
- The cursed-stone checks compare the stone-name array to 1 (`$stone == 1`) instead of the drawn number, so the Poker's Stone warning and immediate turn loss never trigger, and the "lucky/unlucky" wording when taking a stone is always "unlucky".
- Several stones are very strong long-lasting buffs (x1.5 attack/defence for 1000 rounds every day). The event has weight 100 permanently.
- `page_header`/`page_footer` are called inside the event handler, which is unusual for a forest event.
