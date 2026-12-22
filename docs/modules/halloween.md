# Halloween Surprise

`classic-lotgd/halloween.php` · **Category:** Holidays|Halloween · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A Halloween PvP free-for-all: everyone gets at least 30 PvP fights a day, every player can be attacked from anywhere, and some PvP attacks turn into a fight against a Halloween monster. There is no date check, so it is active whenever the module is enabled.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- **New day:** raises the player's PvP fights to 30 if they have fewer.
- **PvP target list:** replaces the normal list with every unlocked account that has at least 1 dragon kill or player kill, from all locations, ignoring the usual "alive", "logged out" and "not yourself" filters. Every row gets `pvpflag=0` and `anylocation=1`.
- **PvP attack:** with a 1 in 10 chance the target is swapped for a Halloween monster (Freddy Kruger, Pumpkin Man, Wicked Witch, "Naruto In A Leotard" and others, 10 in total). The monster has the attacker's level, 100–200% of the attacker's HP, 75–200% of the attacker's attack and the attacker's defence. The real target's `pvpflag` is cleared and the fight's `acctid` is set to 0 so the real player is not harmed.

## Settings
None.

## Player preferences
None.

## Hooks
- `newday` – PvP fights to at least 30.
- `pvpmodifytargets` – replaces the PvP target list.
- `pvpadjust` – 10% chance to replace the target with a monster.

## Database & files
Reads `accounts` and `clans`; updates `accounts.pvpflag` for the swapped target.

## Notes
- Enable it only for the Halloween period and disable it afterwards; nothing limits it to a date.
- The target query has no limit and no exclusion of the attacking player, dead players or online players (those lines are commented out), so a player can see and pick themselves.
- `anylocation` and fighting a row with `acctid=0` rely on Shinobi Legends core PvP changes (the comment mentions pvpsupport and pvplist location blockers); on stock core the cross-location targets may be refused.
