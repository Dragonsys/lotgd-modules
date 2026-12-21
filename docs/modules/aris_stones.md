# Aris' Stones

`classic-lotgd/aris_stones.php` · **Category:** Forest Specials · **Version:** 1.3.2 · **Author:** Excalibur converted by Dragon89, modified by MarcTheSlayer
**Requires:** None (Cedrik Stone uses drinks if active)
**Source:** aris_stones_v1.3.2.zip from dragonprime-reborn.ca

## Summary
Twenty unique magic stones found at a forest/travel spring, each owned by one player at a time and giving a bonus every new day (one is cursed). A rewrite of the older `stones` module, which it converts and uninstalls.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Rune Stones](runestones.md) (`runestones`), replaces it: a new module for Resurrection Enhanced with the same idea, in [enhanced/runestones/](../../enhanced/runestones/README.md).

## What it does
- **Event** (forest chance `forestodds`, default 75; travel `travelodds`, default 35):
  - Player without a stone: **Push the Button** picks a random stone 1–20.
    - Unowned: the player gets it (news). Stone 1 is the Cursed Stone.
    - Owned: with `takeperc`% (default 35) it is taken from its holder (news, mail to the old holder); otherwise the player gets 5 forest turns instead.
  - **Leave the Spring**: lose half current hitpoints.
  - Player who already owns a stone: loses 1 turn (if any), is fully healed (or gains 2 × level HP if already full), and a news line is posted.
- **New-day rewards** by stone:
  - Cursed: -1 turn, -1 gem, -2 charm, -300..1000 gold, and loses 90% of current HP.
  - Love +1 charm; Friendship +1 turn; King's +500 gold; Queen's +300–1000 gold; Imperator's +800–2000; Gold +1000–3200.
  - MightyE / Excalibur: ×1.5 attack buff (200 / 500 rounds); Pegasus ×1.5 defense (200); Aris ×1.3 attack and defense (300); Power ×1.5 both (200); Cedrik ×1.5 attack (150) and random drunkenness.
  - Luke: +1 specialty use; Ramius: +200 favor; Honour +3 turns; Purity +2; Light +1; Diamond +1 gem.
  - Poker: 50/50 good or bad day with various turn, gem, charm and gold gains or losses.
- **Dragon kill**: the stone is lost unless `dklose` is on (default off).
- **Character stats**: shows the stone under Equipment Info (player can hide it with `user_stone`).
- **Hall of Fame**: "Stone Owners" page lists every stone and its holder. Developers (`SU_DEVELOPER`) also get a dropdown there to set their stone for testing.
- **Install**: if the old `stones` module is active, its owners are copied into prefs and `stones` and `stones_hof` are uninstalled.

## Settings
| Setting | Description | Default |
|---|---|---|
| forestodds | Base chance of forest event (0–100) | 75 |
| travelodds | Base chance of travel event (0–100) | 35 |
| takeperc | Chance a stone is taken from its holder (%) | 35 |
| dklose | Does player keep stone after Dragon Kill? | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| stone | Which stone the player has (enum, shows which are available) | 0 |
| user_stone | Show your stone under equipment info? | Yes |

## Hooks
- `charstats`: stone display.
- `newday`: daily reward.
- `dragonkill`: stone loss.
- `footer-hof`: Stone Owners nav.
- Event hooks `forest` and `travel`.

## Database & files
No tables of its own. Ownership is stored in `module_userprefs`; on install it reads the old `stones` table if present.

## Notes
- **Security:** `aris_stones_run()` accepts a POSTed `stone` value from **any** player, not only developers (the `SU_DEVELOPER` check only hides the form). A player can POST `stone=N` to the Stone Owners page, which is reachable from the Hall of Fame, to give themselves any stone and receive its new-day reward immediately, as often as they like.
- The Cursed Stone comment says "Take 10%" but the code removes 90% of current HP.
- Poker Stone's "lose 2 forest fights" can leave turns negative.
- The `stone` pref's enum list is built with a database query every time the module info is read.
