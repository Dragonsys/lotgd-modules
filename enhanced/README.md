# New modules for Resurrection Enhanced

This folder holds the modules I write only for
[Legend of the Green Dragon Resurrection Enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced): new
modules, and clean-room rewrites of old ones. It is for work that is not a conversion. A module converted from an
original in `classic-lotgd/` goes in [converted/](../converted/README.md) instead. These are the modules so far:

- [Quest Hall](questhall/README.md) (`questhall`) is a rewrite of `questbasics`, and the first module here.
- [The Lost Bean](lostbean/README.md) (`lostbean`) is a rewrite of `quest_beanquest`, a quest that runs on Quest Hall.
- [The Ronin's Oath](roninoath/README.md) (`roninoath`) is a clean-room rewrite of `fallensam` and `fallensam2`, a quest on Quest Hall that starts with a dead swordsman in the forest and ends with a choice about his sword.
- [The Would-Be Knight](wouldbeknight/README.md) (`wouldbeknight`) is a clean-room rewrite of `wannabe1` and `wannabe2`, a quest on Quest Hall about a young man who calls himself a knight, ambushes players in the forest and ends up in a duel at his camp.
- [Taproom Tales](taproomtales/README.md) (`taproomtales`) is a clean-room rewrite of `innchat` and `backdoor`, new things for the inn's patrons to gossip about and a back door to the yard with sixteen small scenes.
- [Cartographer](mapmaker/README.md) (`mapmaker`) is a new module that lets players find villages and roads and see them on a map.
- [The Mount Swap](mountswap/README.md) (`mountswap`) is a clean-room rewrite of `extrav`. In this forest and travel special, a stranger offers to swap a mount hidden under a blanket for the player's own.
- [The Dragon Hunts](dragonhunt/README.md) (`dragonhunt`) is a new module and a rewrite of `dragonattack`. It warns players who linger at level 15, then has the Green Dragon carry them to its cave.
- [The Wishing Fountain](fountain/README.md) (`fountain`) is a clean-room rewrite of `wishingwell` and `wellenutorf`. In this forest and travel special, a player may make a wish (one per game day by default) and throw in gems to improve the odds.
- [The Twin Rats](twinrats/README.md) (`twinrats`) is a new module and a clean-room rewrite of `ladyerwin` and `mrblack`. It is a forest special in two linked parts: a small white rat the player may pet, feed, kick or leave alone, and her twin, a great black rat, who answers later with a blessing or a hunt.
- [The Rune Stones](runestones/README.md) (`runestones`) is a clean-room rewrite of `aris_stones` and `stones_hof`. In this forest and travel special, twenty unique rune stones lie in a spring. Each is held by one player at a time and gives a small gift every new day, and two of them are cursed. There is also a Hall of Fame page.
- [Stat Panel](statpanel/README.md) (`statpanel`) is a clean-room rewrite of ten stat display modules (`displaycp`, `age`, `bankedgold`, `goldbank`, `showcharm`, `charmdisplay`, `dragonkills`, `drunkdisp`, `drnknsbar` and `extrastats`). It adds optional lines to the character stats: age, gold in the bank, charm, dragon kills, drunkenness and more, which the admin allows and each player chooses.

Each module has its own folder and the same layout as in `converted/`:

- `enhanced/<module>/<module>.php`, the module file;
- an optional `lib/` folder, for files that go into the game's `modules/lib/`;
- an optional `<module>/` folder, for files that go into the game's `modules/<module>/`;
- `README.md`, which covers what the module does, how to install it, its settings and what does not work on
  Resurrection;
- `<module>.zip`, the download: everything in `enhanced/<module>/`, laid out like the game's folder (see
  [Downloading one](#downloading-one)), rebuilt whenever the module changes.

## Rules for a module here

- It has a new lower-case name that clashes with no module in `classic-lotgd/`, `converted/` or `improbable-island/`,
  and with none of the modules bundled with the game.
- It is my own code. A clean-room rewrite means I read the old module only to learn what it does; no code and no text
  is copied from it. A rewrite of an old module is not a conversion, so its README names the module it replaces and
  does not list changes from it.
- Its files follow the same code rules as the converted modules: every PHP file starts with Resurrection's entry
  guard, none ends with a closing `?>`, none uses PHP removed in PHP 8 or anything Resurrection refuses (inline
  scripts and styles, event attributes, `javascript:` links, `<font>`, `bgcolor`), and every value in its SQL is bound
  as a parameter. [scripts/check-converted.py](../scripts/check-converted.py) checks these in `enhanced/` as it does in
  `converted/`, and the PHP lint in the checks runs on both.
- It has a page in [docs/modules/](../docs/README.md), `docs/modules/<module>.md`, and a row in the table in
  `docs/README.md` with ✨ **New or Rewritten** in the Conversion column. A rewrite's original keeps its own row,
  marked ❌ Not Planned, with a Summary that points to the new module.
- A module that ships bundled with the game is never put here or on the compatible module list. The game refuses the
  whole list if it names a bundled module.

## License

The modules here are my own work and are released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0
International license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in
[LICENSE](../LICENSE). If you share or change one, keep its credits, do not use it for commercial gain, and share your
version under the same license.

## The compatible module list

A module here that has been tested for Resurrection Enhanced is on the same
[compatible module list](../converted/README.md#the-compatible-module-list) as the converted ones, with its version and
the SHA-256 of every PHP file it ships, so the game installs it only while its files are exactly the tested ones.
[scripts/build-compatible-modules.py](../scripts/build-compatible-modules.py) takes it from the table row's ✨ in the
Conversion column, reads its files from `enhanced/<module>/` and gives them the same paths in the game folder as a
converted module's: `<module>.php` is `modules/<module>.php`, `lib/<file>.php` is `modules/lib/<file>.php` and
`<module>/...` is `modules/<module>/...`.

Games before 2.0.0 read `compatible-modules.json`. Games from 2.0.0 on read `compatible-modules-2.json`, which lists the
same versions and adds the folder each module comes from and, for a module here, the path and SHA-256 of its zip. A
version with a zip also carries the module's `name`, `author`, `category` and `description`, read from its
`getmoduleinfo()` array as plain text (colour codes and HTML tags removed, a description of at most 1000 characters), so
keep those four short and plain. A module whose description is too long stops the list build.

The game does not copy the files from a checkout. It installs one of these modules by downloading the module's zip
from GitHub at the commit the list names for that version, then checking the zip against the hash the list holds for it
before it unpacks anything. That is why a module's zip has to match its files at that commit exactly: rebuild it with
`rezip.py` whenever the files change, and commit the new zip together with them. A version whose zip is missing is not offered, and one whose zip does
not match is refused.

## Downloading one

Each module's zip is at

`https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/<module>/<module>.zip`

and its README links to it. Unzip it into the game's folder (the folder that holds `modules/` and `assets/`) and leave
the files exactly as they are; the game checks them against the compatible module list, and refuses a module whose
files have been edited. The zip is laid out like the game's folder:

- `<module>.php` is `modules/<module>.php`;
- `lib/<file>` is `modules/lib/<file>`;
- `<module>/...` is `modules/<module>/...`;
- `assets/...` and `images/...` stay where they are;
- `README.md` is `docs/<module>/README.md`, so it never replaces the game's own README.
