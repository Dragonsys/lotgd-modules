# Deck of Many Things

`classic-lotgd/deckofmanythings.php` · **Category:** Forest Specials · **Version:** 5.2 · **Author:** DaveS
**Requires:** None (optional: `moons`, `potions`; the admin editor needs `allprefseditor`)
**Source:** deckmanythings.zip from dragonprime-reborn.ca

## Summary
A once-per-day forest event with an old gypsy who, for a price, lets the player draw one of 20 tarot-style cards (inspired by the D&D artifact and NetHack). Cards range from wishes and big rewards to monster fights, curses and near-death. Card images are included.

## What it does
- Forest event, chance 100, once per game day, for players with at least `dksneeeded` dragon kills (default 0).
- The gypsy asks for 400 gold, or 1 gem if the player has less, or otherwise 2 charm (the gypsy's own charm setting rises, and resets after 30). The player can also:
  - **Fight her:** she first halves the player's HP and applies a 10-round ×0.9 attack/defence curse; she has the player's attack/defence +2. Win: exp, 800–2000 gold, 1–4 gems. Lose: die, lose 10% exp and all gold.
  - **Back away:** lose `penavt` turns, a gold penalty (`penavg`) and `penavge` gems.
- **The 20 cards (equal chance):**
  1. Fool – lose all gold and 10% of gems.
  2. Magician – fight the Wizard of Yendor (no auto-fight); win exp but HP drops to 1.
  3. High Priestess – +3 permanent max HP and HP to max+10 (or max+50 if `givepermhp` off).
  4. Oracle – look up any player and see their stats, gold and gems.
  5. Lovers – fight a Succubus/Incubus that may steal your armour mid-fight, or (with `deckseduction`) pay 500 gold to "spend quality time" for a random result (HP/defence/turn/exp loss, a debuff, full heal, +1 attack and defence, +3 turns and gold back, exp, or a buff). Win the fight: exp and +1 turn; lose: die (5% exp, keep gold) and lose the removed armour for good.
  6. Chariot – teleported to the capital's inn.
  7. Strength – +1 attack permanently and a 10-round +25% attack buff.
  8. Hermit – 15-round invisibility (+25% defence).
  9. Wheel of Fortune – a second 1–9 spin: full healing potions/+1 max HP/+20 HP; 50-round fear debuff; a dog minion (male) or 5 gems (female); −5 max HP and HP stuck at 1 for 5 new days; −50% HP +4 charm; specialty increment; gold multiplied (×20/×3/×2); "Bright" gear and +5 turns; or "mostly dead" (5% exp, 1 HP, no gold, −25% turns).
  10. Justice – fight an Erinys; win exp and full heal; lose: die, lose 10% exp and all gold.
  11. Punishment – 50-round ball and chain (defence ×0.75).
  12. Devil – fight Asmodeus (level 16, 1.5× stats); win big exp, 10 gems and optional title "Slayer"; losing leaves the player alive at 1 HP with +500 gold.
  13. Sorcery – a pebble-in-shoe debuff, or +750 gold and a +10% buff.
  14. Death – lose 7% exp, all gold, half of turns; HP to 1.
  15. Tower – optional fight with a Vampire; win exp and 4 gems; lose: die, lose 10% exp, all gold, 2 max HP, and title becomes "Undead".
  16. Star – gold equal to the current month's birthstone value (×1 or ×2).
  17. Moon – tells the moon phase (uses `moons` if installed).
  18. Sun – +3 turns.
  19. Judgement – tell the crows a joke: +4 turns, nothing, or −2 turns.
  20. Infinity – if the player has under 1000 gold: +1000 gold, +1 gem, +2 charm; otherwise pay 1000 gold for a wish: 15,000 gold, 30 gems, 10 turns, 20 rounds of invulnerability, exp, 12 charm, or 8 permanent max HP.
- Admins with `SU_EDIT_USERS` get a "Deck of Many Things" editor for the player's stored state through the Allprefs Editor.
- Readme (`modules/deckofmanythings/readme.txt`): uninstall any version before 5.0 before installing this one.

## Settings
| Setting | Description | Default |
|---|---|---|
| dksneeeded | DKs needed before the event appears | 0 |
| usepics | Use card images | 1 |
| gypsycharm | Gypsy's current charm (changes in play) | 0 |
| penavt | Turns lost for avoiding the gypsy (0–4) | 2 |
| penavg | Gold lost for avoiding the gypsy (none, 100, 500, 1000, 10%, 25%, 50%, 100%) | 0 (none) |
| penavge | Gems lost for avoiding the gypsy (0–4) | 0 |
| givepermhp | Allow permanent HP to be given or lost | 1 |
| deckseduction | Allow the Succubus/Incubus encounter option (PG content) | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized state: `deckcheck` (used today), `monsternum`, `deckseduced`, `decktemparmor`, `decktempdefense`, `deckpain` | (empty) |

## Hooks
- `newday` – resets the daily check; counts down `deckpain` (HP set to 1 each day while active).
- `allprefs`, `allprefnavs` – admin editor link.
- Event hook `forest` – chance from `deckofmanythings_chance()` (100, or 0 if used today / not enough DKs).

## Database & files
- Helper code in `modules/deckofmanythings/`: `deckofmanythings.php` (run ops and fights), `_carddraw.php`, `_deckoracle.php`, `_deckwheel.php`, `_payment.php`, `_exitstageleft.php`.
- Card images `modules/deckofmanythings/dmt*.jpg`, loaded directly from that folder (no copying needed).
- `modules/deckofmanythings/deckofmanythings/` is an identical duplicate from the archive and is not used.

## Notes
- **SQL injection (POST):** the Oracle's player search puts the posted name into `name LIKE '...'` without escaping (with `%` inserted between characters).
- The Oracle shows any unlocked player's gold, gems and stats, which some servers may consider private.
- The admin editor op (`op=superuser`) has no permission check of its own; it relies on the link only being shown to user editors (forced navigation) and fails if `allprefseditor` is not installed.
- In the Wizard fight `$phase==4` is a typo for `$phrase`, so one of the summon-minion taunts never summons.
- The Lovers "payment" option can drive turns to −1 (one branch subtracts 1 turn without a floor).
