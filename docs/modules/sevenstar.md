# Seven Star Tattoo

`classic-lotgd/sevenstar.php` · **Category:** Extraordinary Abilities · **Version:** 1.0 · **Author:** Chris Vorndran
**Requires:** petra 1.0 (Petra the Tattoo Artist), inventory 1.0 (XChrisX)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A long quest for good-aligned, experienced players: beat a masked Seven Star Warrior in the forest, earn a mark, and have Petra ink the seven-part tattoo one star at a time (10 gems, max HP and a "Special Ink" item per star). The finished tattoo gives a permanent combat buff and a once-per-day "chakra doubling" fight skill. Built for Shinobi Legends and tied to its versions of alignment, petra, inventory, curse_seal and the specialty system.

## Resurrection compatibility
**Not planned for conversion.** It is built for Shinobi Legends and tied to that server's versions of alignment, petra, inventory, curse_seal and the specialty system.

## What it does
**Forest event (getting the mark)**
- Only for players with at least `min-dk` dragon kills (default 8) who do not have the mark. Event chance is alignment − 60, clamped to 3–45.
- A masked shinobi seals your chakra; **Battle** or **Flee**. The enemy has your attack/defence + level and 1.5× your current HP.
- **Defeat**: all gold lost, −20% experience, and the player dies.
- **Victory**: you may **Touch the Tattoo** (unless you already have the mark or a promise):
  - not good-aligned: evil players die (gold lost, −10% experience); neutral players are just dazed. No mark.
  - good-aligned: `chance`% (default 10) to receive the mark, unless they bear the curse seal; otherwise gold is stolen and −10% experience.

**Petra's tattoo parlour**
- With the mark and no promise, Petra's shop shows "Show Seven Star Tattoo". **Extort for Gems** destroys the mark. **Keep the Secret** sets `promise`; if the player has no other Petra tattoos, work can start.
- Each star costs 10 gems plus one "Special Ink" inventory item, and is refused to curse-seal holders. Stars 1–6 cost 5 max HP (only if max HP stays at least level×10+5) and need 3 days (stars 1–3) or 6 days (4–6) to heal. Star 7 costs 10 max HP and 9 days. Current HP drops to 20%.
- While healing, new days cut HP to 10% (stages 1–5) and Petra will not work.
- Promise-holders cannot buy ordinary Petra tattoos (Petra's "yes" nav is blocked).

**Getting Special Ink** (only while the tattoo is in progress and the player has no ink):
- Ero-Sennin event: an "Ask him about the tattoo" nav. 1 in 56 he gives ink; otherwise excuses, or (1 in 5 of the rest) a Greater Frog Warrior fight.
- Lady Erwin event: 1 in 51 a vial appears in a bush.
- Stumble event: 1 in 56 you dig ink out of the bunny hideout.
- Fairy event: 1 in 51 when giving a gem.

**Completed tattoo (stage 7, healed)**
- Each new day: charm +1 (spirits 1–2), ±1 at random (spirits 0), or −1 (spirits −1/−2), and a permanent "Energy" buff with ×1.25 attack and defence while spirits are above 0.
- Fight navs: the tattoo skill (level 1) once per day: doubles the player's remaining specialty-system chakra and doubles the `uses` pref of every other specialty module. Level 2 "Enhanced" (stage 7, after level 1): the same plus a minion buff; from the second use per day it permanently costs 1–N max HP and 1 attack.
- Bio shows "Tattoo: Seven Star Tattoo" (with "enhanced" at stage 7).
- Removing any star tattoo through Petra's tattoo removal (`tattoo_b_gone`) resets the whole quest.

## Settings
| Setting | Description | Default |
|---|---|---|
| npc-name | NPC's name | `^Delighted `$Petra |
| chance | Chance the tattoo is transferred (%) | 10 |
| name | Name of the tattoo | Seven Star Tattoo (coloured) |
| min-dk | Minimum dragon kills to meet the warrior | 8 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| tattoo-stage | Stage of the tattoo (0 none – 7 complete) | 0 |
| days | Days left to heal | 0 |
| hastat | Does the player have the mark? | 0 |
| promise | Is the player ready for the tattoo? | 0 |
| todaylevel2 | How often level 2 was used today | 0 |

## Hooks
- `newday` – healing countdown, healing pain, charm change and Energy buff.
- `footer-petra` – parlour navs and messages; blocks Petra's normal tattoo purchase for promise holders.
- `petracolor` – coloured names for the "1star"–"7star" tattoos.
- `tattoo_b_gone` – resets the quest when a star tattoo is removed.
- `bioinfo` (priority 20) – bio line.
- `fightnav-specialties` (priority 1) – tattoo skill navs.
- `apply-specialties` – tattoo skill effects.
- Event hook `forest` – chance from `sevenstar/chance.php`.
- `runevent_ladyerwin`, `runevent_erosennin`, `runevent_stumble`, `runevent_fairy` (priority 50, handled by `sevenstar_specialdohook`) – ink sources inside other modules' events.

## Database & files
- `modules/sevenstar/` – `chance.php` (event chance), `runevent.php` (forest event), `runpetra.php` (parlour), `dohook/<hook>.php` (one file per hook).
- Writes Petra's `tatnumber` and `tatname` prefs.
- The header comment of `sevenstar.php` contains an `INSERT INTO item` statement for the "Special Ink" quest item; the item name must be exactly "Special Ink".
- Uses `modules/inventory/lib/itemhandler.php` and `modules/specialtysystem/functions.php`.

## Notes
- Expects the Shinobi Legends `modules/alignment/func.php`, which provides `get_align()`, `is_good()` and `is_evil()`. The repo already had a different `modules/alignment/func.php` that has no `is_good()`/`is_evil()`, so touching the tattoo would fail with it. `chance.php` loads the alignment file even if the alignment module is inactive.
- Expects the Shinobi Legends `modules/petra.php` (hooks `footer-petra`, `petracolor`, `tattoo_b_gone`); the repo already had a different `petra.php`.
- The `runevent_<module>` hooks are fired by Shinobi Legends' event code, not by stock 1.1.x.
- The bio hook rewrites the viewed player's Petra `tatname` pref on every bio view; at stage 0 it adds a "0star" entry.
- If the inventory module is inactive, inking still calls `remove_item_by_name()` from the inventory helper.
- `$battle` is read undefined on non-fight ops of the event (notice only).
- The tattoo skill's `UPDATE module_userprefs ... value=value*2` doubles every non-specialtysystem specialty's `uses` for the player each time it is used.
