# Specialty System - Sage Mode

`classic-lotgd/specialtysystem_kekkei_genkai_sage.php` · **Category:** Specialty System · **Version:** 1.0 · **Author:** ShinobIceSlayer, based on work by Oliver Brendel
**Requires:** specialtysystem 1.0 (Specialty System by Oliver Brendel)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
The toad summoning and Sage Mode (Senjutsu) bloodline for the Shinobi Legends specialty system. Hidden and not selectable; players who earned it through `circulum_sage` can summon toad companions in combat, use toad combination jutsu, and enter Sage Mode.

## Resurrection compatibility
**Not planned for conversion.** Players earn this bloodline through `circulum_sage`, and the Circulum Vitae rebirth system is left unconverted.

## What it does
- Registered as "Kekkei Genkai Sage Mode" with DK minimum -1 and `noaddskillpoints` (uses total chakra). "stack" below is `circulum_sage`'s `stack` pref; DK = dragon kills.
- **Kuchiyose (stack ≥1)**: summon toad companions that stay between fights until killed (each only if not already present): Gamatatsu (1), Gamakichi (2), Gamahiro (6, DK >4), Gamaken (6, DK >4), Gamabunta (10, DK >9). Toad stats scale with level, DK and stack.
- **Stack ≥2**: Yatai Kuzushi (10, drops Gamahiro on the enemy: one hit of 2×DK+1 to 2×DK+level and Gamahiro joins), summon Shima (4, DK >5), Fukasaku (4, DK >5) or both elders (7, DK >9). Senjutsu combos: Fūton Gamayu Endan (5, needs Gamatatsu and Gamakichi), Katon Gamayu Endan (10, needs Gamabunta), Zessenbaku (5), Zessenzan (5), Kawazu Naki (7). The last three only work in Sage Mode with both elders present or after entering via Ryōsei.
- **Stack ≥3, Sage Mode**:
  - Gather Senjutsu Chakra (0): 30-round buff, own attack and defence ×0.1.
  - Enter Sage Mode (0) from gathered chakra: lasts min(20, rounds gathered)×stack rounds. Senpō: Ryōsei (0, both elders present): 15×stack+5 rounds, elders fuse to the player. Disperse Clone (0, if `circulum_sage`'s `clone` pref is set): 15×stack rounds plus any remaining.
  - Sage Mode gives temporary stat bonuses (strength/speed stack-2, dexterity/constitution stack/2-1, more at stack ≥5) and at stack ≥5 an extra attack ×2.5 / defence ×1.5 buff. The first entry each day refunds 5×stack-5 chakra (tracked by `circulum_sage`'s `bonus` pref).
  - In Sage Mode: Magen Gamarinshō (15, 5 rounds enemy attack/defence ×0.4/√stack), Senpō Goemon (20, 3 rounds, 2 area hits of DK×stack+1 to DK×stack+level), Exit Sage Mode (0).
- Combos used without the needed toads or mode fail with a message and cost nothing. Costs are added to spent chakra, reset each new day.

## Settings
None.

## Player preferences
None. Uses `circulum_sage`'s `stack`, `clone` and `bonus` prefs and changes `specialtysystem`'s `uses`.

## Hooks
- `specialtysystem-register` – registers the hidden bloodline record.

The core calls `..._fightnav()` and `..._apply()` directly.

## Database & files
- Uses the core's `specialtysystem` table.
- Helper `modules/sage/functions.php` (copied from Shinobi Legends): `check_toads()`, `summon_toad()` with the toad companion stats, and `sage_mode()`.

## Notes
- Depends on the Shinobi Legends `specialtysystem` core, `circulum_sage`, and Shinobi Legends' extra character stats (the `tempstat-*` buff fields for strength, dexterity, etc. are not stock 1.1.x).
- Bug: the uninstall function is misnamed (`specialtysystem_kekkei_genkai_sagespecialtysystem_kekkei_genkai_sage_uninstall`); on stock 1.1.x core uninstalling causes a fatal "undefined function" error.
- Zessenbaku, Zessenzan and Kawazu Naki are offered with only the toads present, but the apply step also requires Sage Mode, so outside Sage Mode they just fail.
- `summon_toad()` hard-codes `$pers=4`, so the 1-in-20 "summoned Gamakiri by mistake" mishap (for stack <3 and DK <11) never fires; if it did, it would look up `gamariki` while the array key is `gamakiri`, and the Gamakiri entry uses an undefined `$basehp`.
- The toad to summon comes from the link's `toad` value (forced navigation keeps it to offered links).
