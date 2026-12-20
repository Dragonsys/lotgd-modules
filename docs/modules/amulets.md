# Amulets

`classic-lotgd/amulets.php` · **Category:** PQcomp · **Version:** 2.37 · **Author:** Lonny Luberts
**Requires:** None (some amulets use alignment, secondweapon, drinks, trading or cities if present)
**Source:** amulets0.zip from dragonprime-reborn.ca

## Summary
Twenty unique amulets, each held by at most one player at a time, handed out by a god in a forest or travel event. Each gives a daily bonus; other players can randomly take an amulet from its current holder.

## What it does
- **Event**: forest event (weight 100) and travel event (weight 33). Only for players without an amulet, and only `findperc`% of the time (default 33); otherwise the event silently redirects back to forest search / travel. When it fires, one of 20 amulets is picked at random:
  - unowned: the player gets it (news line);
  - owned: with `takeperc`% chance (default 33) it is taken from the holder and given to the player (news, attempted mail to the old holder), otherwise the player is "found unworthy" (news).
  - Artemis and Bastet only go to female characters, Thor only to male; otherwise it fades.
  - The new amulet's new-day effect is applied at once.
- **Daily (newday) effects**:
  - Heart, Bastet: +1 charm. Pegasus: +3 turns. Star of Solomon: +500 gold.
  - Unicorn / Phoenix: 200/300-round regeneration buff of level / 2×level HP per round.
  - Flying Dragon, Artemis, Thor: 200-round ×1.5 attack buff.
  - Yin Yang: raises the lower of attack/defense to equal the higher (permanent stat change).
  - Salamander: 200-round buff lowering the enemy's attack.
  - Cross: +2 alignment (alignment module); Apollo: +5 second-weapon skill (secondweapon); Dionysos: drunkenness set to 66 (drinks); Hermes: +10 daily trades (trading). If the needed module is inactive, each instead doubles current hitpoints.
  - Shamrock, Triquetra, Ankh, Horace, Anubis: message only.
- **Other effects**: Shamrock +25% gold from forest victories; Ankh fully heals after a forest victory; Horace and Anubis give a 1-round ×1.5 attack buff when specialties are applied while dead; Triquetra adds a nav in the Shades that brings the player back to life with 1 HP.
- **Hall of Fame**: "Amulet Holders" page lists all 20 amulets and their owners.
- **Dragon kill**: if `dragloose` is off the player loses the amulet.
- Character stats show the held amulet under Equipment Info.

## Settings
| Setting | Description | Default |
|---|---|---|
| godname | Name of the God who gives Amulets | Zeus |
| findperc | Percent chance the event awards an amulet | 33 |
| takeperc | Percent chance an owned amulet is taken from its holder | 33 |
| dragloose | Does player keep amulet after Dragon Kill? | Yes |
| shamrock … hermes | Owner account id for each of the 20 amulets (shamrock, triquetra, heart, cross, ankh, pegasus, unicorn, phoenix, dragon, yinyang, artemis, horace, star, salamander, bastet, thor, anubis, apollo, dionysos, hermes) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| amulet | Has Amulet (view only; amulet key name) | (empty) |

## Hooks
- `charstats`: shows the amulet.
- `newday`: daily amulet effect.
- `newday-runonce`: clears prefs of players who are no longer the recorded owner.
- `battle-victory`: Shamrock gold bonus, Ankh heal.
- `footer-hof`: Amulet Holders nav.
- `apply-specialties`: Horace / Anubis buffs while dead.
- `shades`: Triquetra resurrection nav.
- `dragonkill`: removes the amulet if `dragloose` is off.
- Event hooks `forest` (100) and `travel` (33).

## Database & files
No tables. Ownership is stored in module settings; holders in module prefs. Helper files `modules/amulets/amulets.php` (HoF list and Triquetra resurrection) and `modules/amulets/amulets_event.php` (the event).

## Notes
- **Triquetra** gives unlimited free resurrection from the Shades (no favor, no limit), which is very strong.
- The owner check in `newday` is mis-parenthesised (`get_module_setting($amulet != acctid)`), so it never clears a stale amulet there. The `newday-runonce` cleanup loop starts at 1 and skips one row.
- `amulets_takeamulet()` passes the old holder's name instead of account id to `systemmail()`, so the "Your Amulet has been taken" mail is not delivered.
- The Salamander buff uses the global `$badguy` at new day, when there is no enemy, so its `badguyatkmod` is just `-(2×level)`, a negative multiplier.
- Wrong flavour text: Yin Yang says "Flying Dragon", Thor says "Apollo".
- With weight 100 and a redirect on failure, the forest event is chosen often and then silently re-runs the search.
- The event calls the newday hook with an undefined `$args`.
