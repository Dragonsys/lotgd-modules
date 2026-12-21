# The Mount Swap

`mountswap.php` · **Category:** Forest Specials · **Version:** 1.0.0 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Needs Resurrection Enhanced 1.8.0 or later. It replaces the old Exhausted Traveller module (`extrav`), which is not converted.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/mountswap/mountswap.zip>

## What it does
A forest and travel special event. A weary stranger leading a mount hidden under a blanket offers to swap it for the player's
own, sight unseen. It is a pure gamble: no gold or gems change hands.

- **Who is offered it:** only a player who has a mount, and only while at least one other mount is flagged swappable (see
  "Which mounts he may offer"). For anybody else the event is not drawn at all, so it never takes the place of another event.
- **The offer:** the page describes the stranger and shows two buttons, "Swap mounts" and "Decline". The mount under the
  blanket is chosen when the offer is first shown and kept while the event is open (in the player's `specialmisc`, as
  `mountswap:<mount ID>`), so reloading the page does not change it and a choice is always about the mount that was held.
- **Swap:** the player gets that mount. The old mount leaves with the stranger. The player's mount buff is replaced the way
  the stables replace it (the new mount's buff and name, the old ones gone), and the game's `stable-mount` and `boughtmount`
  hooks run, so modules that name or track mounts see the change. Gold, gems and the day's feeding are not touched. The page
  shows the new mount with its description and says whether it is better or worse than the old one: a mount counts as better
  when it costs more (its gold price plus 100 gold for each gem). A debuglog line records the swap.
- **Decline:** the stranger shrugs and leaves, and the player keeps the mount. With the setting `reveal` on he lifts the
  blanket for a moment, so the player sees which mount was turned down (the one that was held).
- **Which mounts he may offer:** a mount is a candidate when it is switched on, flagged swappable, not the player's own and,
  with the setting `respectdk` on, does not need more dragon kills than the player has (the mount's own dragon kill
  requirement, as the stables apply it). Mounts are drawn with equal chances.
- **Where it happens:** the forest, and the Villages module's roads (the `travel` event). Each has its own chance setting.
- **F.A.Q.:** its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=mountswap`, titled "The Mount Swap:
  Frequently Asked Questions", with three questions: who the stranger is, what happens if the player swaps and what happens if
  the player says no. The answers follow the settings `respectdk` and `reveal`.
- **Banner:** the event page shows a banner (`assets/mountswap/scene.webp`) when the picture is there; the module works
  without it.

## Which mounts he may offer
The staff flag mounts in the Mount Editor: open a mount, choose the module's section in the mount's preferences and turn on
"The stranger may have this mount under his blanket". The Mount Editor's list shows "Swappable: Yes" or "No" for each mount.
No mount is flagged when the module is installed, so nothing happens until the staff flag at least two mounts (a player needs
a mount of their own and one other flagged mount).

## Pages
The module has no page of its own. The event runs under the forest (`forest.php`) and the Villages travel page.

## Design
### The chance
The game takes only a plain number as a module's event chance, so the module registers its two events with the chances 10
(forest) and 20 (travel), which only tell them apart, and its `collect-events` hook gives the event the value of the setting
`forestchance` or `travelchance` on every draw, and 0 when no swap is possible for that player. The hook then shares the draw
out among the events again, as the game does. The chance is a weight among the special events of the place: `100` is as
likely as most of the other events, `0` turns the event off.

### Safe against repeated and forged requests
- The event only runs while the game has it open for the player (`specialinc`, set when a search or a journey draws it), so a
  request made when no event is open does nothing.
- The offer's page changes nothing. A GET of the swap or decline address shows the offer again.
- "Swap mounts" and "Decline" are forms with a POST, the game's form token and a one-use action token of their own
  (`resurrection_consume_action`). The token is bound to the player, the choice, the address the event runs under (forest or
  road), the player's mount and the mount held, so a form made for the forest does not work on a road, a form of one choice
  does not carry out the other, a form used once is refused when it is sent again, and a form is refused when the player's mount
  changed after it was shown. A refused request changes nothing and ends on the game's refusal page, with a way back.
- The change itself is made in the game's player mutation (`resurrection_player_mutation`): one transaction that locks the
  account and the mount's row, refuses to run if the account changed since the page was loaded (two clicks at once), and checks
  everything again (the mount is switched on, flagged, not the player's own and allowed by the dragon kill rule) before it
  writes the mount, the buff and the cleared event state together.

## Installing on Resurrection
1. Unzip `mountswap.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `mountswap.php` in `modules/`, `lib/mountswap.php` in `modules/lib/`, its `LICENSE` in `assets/mountswap/` and this README
   in `docs/mountswap/README.md`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mountswap` is on the game's compatible
   module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside). On Resurrection itself, which installs only its bundled modules, add `'mountswap'` to
   `resurrection_bundled_modules()` and `'mountswap' => '1.0.0'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. Then flag the mounts
   in the Mount Editor.

I used the game's `collect-events` hook for the chance, `mountfeatures` for the Mount Editor's list and `scene` for the banner.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| forestchance | Chance of the stranger among the forest's special events (0 turns it off; 100 is as likely as most of them) | int 0 to 100 | 25 |
| travelchance | Chance of the stranger among the special events on the roads between villages (0 turns it off) | int 0 to 100 | 25 |
| reveal | When a player declines the swap the stranger shows what was under the blanket | bool | on |
| respectdk | A swap never gives a mount that needs more dragon kills than the player has | bool | on |

## Mount preferences
| Preference | Description |
|---|---|
| swappable | The stranger may have this mount under his blanket (a swap can give it to a player). Off by default. |

## Tables
None. The module stores its flags in the game's object preferences of mounts, and the mount held for an open offer in the
player's `specialmisc` while the event is open. Uninstalling the module removes the settings and the flags with it.

## Limits on Resurrection
- A dragon kill changes nothing the module keeps: the player's mount stays, and a swap respects the dragon kill rule of the
  mounts only while `respectdk` is on.
- Mounts that the stables offer only in some places (a mount's stable location) can still be swapped in: the stranger meets
  the player anywhere.
- The module needs nothing else: without the Villages module there are no travel events, and the forest event works alone.

## Credits
The idea comes from the Exhausted Traveller module by Chris Vorndran (`extrav`, version 0.66), a forest and travel special in
which a traveller offers to swap a blanket-covered mount for the player's own, sight unseen. This is a new module, not a
conversion: I wrote it from that description alone, and no code, text or template of the original is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license
([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share
or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner
picture (`assets/mountswap/scene.webp`) is generated by Dragonsys and licensed CC BY-SA 4.0; see
`assets/mountswap/LICENSE`.
