# Contributing

Thank you for helping with this collection of Legend of the Green Dragon (LotGD) modules. This repository is at
https://github.com/Dragonsys/lotgd-modules. Its issues and pull requests are there. The copy on git.dragonroost.org is
a read-only mirror, so do not send anything to it.

The four module folders have different rules. Find the folder your module belongs in, read its section, then read
[Rules for every pull request](#rules-for-every-pull-request) and the [checklist](#pull-request-checklist) at the end.

| Folder | What goes in it | Short rule |
|---|---|---|
| [classic-lotgd/](#classic-lotgd-and-improbable-island-the-archives) | Original LotGD 1.x modules, unchanged | Only a missing module, or a newer version than the one archived. Give the download source. |
| [improbable-island/](#classic-lotgd-and-improbable-island-the-archives) | Original Improbable Island modules, unchanged | Same as `classic-lotgd/`. |
| [converted/](#converted) | A `classic-lotgd/` module converted for Resurrection Enhanced | Not converted yet, and tested. Say what it was tested with. |
| [enhanced/](#enhanced) | A brand-new module for Resurrection Enhanced | Does not exist yet and duplicates nothing. Tested. Say what it was tested with. |

## Before you start

- Open an issue first, or find the one that already covers your module. Say which folder the module is for. This avoids
  two people doing the same work, and lets the maintainer tell you early if the module cannot go in.
- Send one module per pull request. Branch from `master` and open the pull request into `master`.
- Read [README.md](README.md) and the README of the folder you are adding to:
  [converted/README.md](converted/README.md), [enhanced/README.md](enhanced/README.md) and
  [improbable-island/README.md](improbable-island/README.md).

## classic-lotgd and improbable-island (the archives)

These two folders keep the original modules exactly as their authors published them, for old PHP versions. They are
never converted, fixed or tidied here, and the checks never run on them. The patched copies live in `converted/`.

Send a module here only if:

- it is **missing** from the archive (check `classic-lotgd/`, `improbable-island/modules/`, and the tables in
  [docs/README.md](docs/README.md) and [improbable-island/README.md](improbable-island/README.md)), or
- it is a **newer version** than the one already archived. Compare the version in the module's info array with the
  Version shown on its page in `docs/modules/`.

If it is neither, it will not be accepted.

A newer version **replaces** the archived copy: it does not sit beside it, so the folder never holds two versions of
one module. It replaces the old copy only once the maintainer has verified it, for example that it matches the
download source you gave. Until then the old copy stays, and your pull request waits.

The pull request has to say two things:

- **The download source.** Give the URL, or say exactly where the module came from (a repository and folder, an
  archive or zip file name and the site it was downloaded from, or the Wayback Machine address). Each module page names
  its source on a `**Source:**` line, for example `lotgd-archivist/1.x_modules (shinobi_legends)` or
  `grimms_library_books.zip from dragonprime-reborn.ca`.
- **The version** of the module, as it is in the file you are submitting, and the version it would replace if there is
  one.

Rules for the files:

- Keep the files as released. Do not edit the code, fix bugs, change the line endings or reformat. A module must be
  byte-for-byte what you downloaded.
- Keep every readme, image, SQL file and helper folder that came with the module, and keep the authors' credits and any
  licence the module names.
- Layout in `classic-lotgd/`: one `<module>.php`, with the module's own folder, `classic-lotgd/<module>/`, for any
  readmes, images, SQL or helper files from its download.
- Layout in `improbable-island/`: module files go in `improbable-island/modules/` with the same paths as in the
  Improbable Island repository, each module's helper folder beside it. Files that were in that repository's `lib/` go
  in `improbable-island/lib/`.
- Add or update the module's page, `docs/modules/<module>.md` (`improbable-island/docs/modules/<module>.md` for the
  Improbable Island ones), and its row in the table in [docs/README.md](docs/README.md) (or the list in
  [improbable-island/README.md](improbable-island/README.md)). Follow an existing page for the layout: the file path,
  Category, Version, Author, Requires and Source line, then Summary, what it does, settings, preferences, hooks,
  tables and files, and Notes. Put any bugs, security problems and PHP-version problems you find in the source under
  Notes; the Notes are the only place to say so. Do not change the module's code to fix them.
- Keep the module counts in [README.md](README.md) and [docs/README.md](docs/README.md) correct.

## converted

A converted module is a module from `classic-lotgd/` changed to run on
[Legend of the Green Dragon Resurrection Enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced). The
conversions are for that game only. They do not run on other LotGD versions, so do not describe them as updates for
1.1.2 DragonPrime Edition or later, or for any other core. See
[converted/README.md](converted/README.md#which-game-the-conversions-are-for).

Send a module here only if:

- it is a module from `classic-lotgd/` (not a new idea: those go in [enhanced/](#enhanced)) that has **not already been
  converted**. Check that `converted/<module>/` does not exist, and look at the module's Conversion column in
  [docs/README.md](docs/README.md). A module marked ✅ Converted or 🚧 Converted - Not Tested is taken. A module
  marked 📦 is already bundled with the game. A module marked ❌ Not Planned has a reason given in its Summary: ask in
  an issue before you convert it.
- you have **tested the converted module with Legend of the Green Dragon Resurrection Enhanced**, and you say what you
  tested with (see [Tested with](#tested-with)).

How to convert:

- Follow Resurrection's rules for modules, summed up in
  [converted/README.md](converted/README.md#what-a-conversion-changes): the entry guard at the top of every PHP file,
  no closing `?>`, no PHP warning, notice or deprecation, no inline script or style, every value in SQL bound as a
  parameter, and only setting types, hooks and event chances Resurrection supports. The game's own
  `docs/MODULE-AUTHOR-GUIDE.md` has the full rules.
- Use the module's original in `classic-lotgd/` as the starting point. Do not change the original.
- Keep the original authors' credits and copyright notices.

Layout of `converted/<module>/`:

- `<module>.php`, the module file;
- an optional `lib/` folder (files for the game's `modules/lib/`);
- an optional `<module>/` folder (files for the game's `modules/<module>/`);
- an optional `images/` folder (files for the game's `images/`);
- an optional `assets/<module>/` folder for the module's banner picture (see [Images](#images));
- `README.md`: what it does, how to install it, settings, every change from the original, and what does not work on
  Resurrection. Copy the layout of an existing module's README, such as [converted/abigail/README.md](converted/abigail/README.md);
- `<module>.zip`: everything in `converted/<module>/`, rebuilt whenever anything in the folder changes. It is laid out
  like the game's folder, so an administrator unzips it straight into the game's folder: `<module>.php` is
  `modules/<module>.php`, `lib/<file>` is `modules/lib/<file>`, `<module>/...` is `modules/<module>/...`, `assets/...`
  and `images/...` stay where they are, and `README.md` is `docs/<module>/README.md`. The README's install step 1 says
  so (copy it from an existing module's README), and nothing else may sit at the top of the zip.

Version and download link:

- The major version goes up by one and the rest resets to 0 (1.1 becomes 2.0, 0.0.5 becomes 1.0.0). A date version,
  such as 20070420, becomes 2.0.
- While you convert, the download link in the module info stays blank.
- When the conversion has passed its test, raise the last part of the version by one (2.0 becomes 2.0.1) and set the
  download link to
  `https://github.com/Dragonsys/lotgd-modules/raw/master/converted/<module>/<module>.zip`.
- Each change you make to the module's PHP after that raises the version again, and the README says what changed.

Also in the same pull request:

- Add the page `docs/modules/<module>.md` if it does not exist, and set the module's Conversion column in
  [docs/README.md](docs/README.md) to 🚧 Converted - Not Tested (also on the module's page, on its Conversion status
  line). Update the legend counts at the top of that file and the "modules converted" count in
  [README.md](README.md); the checks fail when they do not match.

Only the maintainer marks a module ✅ Converted. The ✅ in the Conversion column of [docs/README.md](docs/README.md)
means the maintainer has verified the module, and it is what puts the module on the compatible list. Do not set ✅
yourself, in the table or on the module's page. The maintainer changes 🚧 to ✅, and the counts with it, once the
module is verified.

## enhanced

[enhanced/](enhanced/README.md) is for modules written only for Resurrection Enhanced that are not conversions: new
modules, and clean-room rewrites of old ones. Read [enhanced/README.md](enhanced/README.md#rules-for-a-module-here).

Send a module here only if:

- it is a **brand-new module that does not already exist**. Search `classic-lotgd/`, `converted/`, `enhanced/`,
  `improbable-island/` and the modules bundled with the game. Its name is new, lower case, and the same as no other
  module's name; the checks fail if it clashes with one in `classic-lotgd/`, `converted/` or `improbable-island/`.
- it **does not duplicate** another module or a feature of the core game. If another module already does most of it,
  open an issue to talk about it first.
- it is your own code, and you have **tested it with Legend of the Green Dragon Resurrection Enhanced** and say what you
  tested with (see [Tested with](#tested-with)).

Clean-room rewrites: if your module reimplements an idea from an old module, you may read the old module only to
learn what it does. Write it from a description of that behaviour. Do not copy code or text from the old module. Name
the module it replaces in your README, and do not list "changes from the original": a rewrite is not a conversion. The
old module keeps its own row, marked ❌ Not Planned, and its Summary points to the new module.

Rules for the code are the same as for `converted/`: the entry guard, no closing `?>`, nothing removed in PHP 8 or
refused by Resurrection, and every value in SQL bound as a parameter. A module that is bundled with the game never goes
here.

Layout of `enhanced/<module>/` is the same as for `converted/<module>/` above: `<module>.php`, optional `lib/`,
optional `<module>/` and `assets/<module>/`, a `README.md` and `<module>.zip` (laid out like the game's folder, as
above). [enhanced/questhall/](enhanced/questhall/) is the model. Its README says what the module does, how to install
it, its settings and preferences, and what does not work on Resurrection, and its download link is
`https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/<module>/<module>.zip`.

The zip matters more here than for a converted module. The game installs an enhanced module by downloading this zip
from GitHub at the commit the compatible list names, and it checks the file against the hash the list holds for it.
So the zip has to hold exactly the module's files as they are at that commit. Whenever you change anything in
`enhanced/<module>/`, rebuild the zip with `rezip.py` in the same commit, or the game will refuse that version.

Also in the same pull request:

- Add the page `docs/modules/<module>.md` and a row in the table in [docs/README.md](docs/README.md) with 🚧 (not yet
  verified) in the Conversion column, and the same on the module's page. Update the legend counts at the top of that
  file.
- Raise the module's version in its info whenever you change its PHP after it has been tested.

Only the maintainer marks a module ✨ New or Rewritten. Like ✅ for a converted module, ✨ means the maintainer has
verified the module, and it is what puts the module on the compatible list. Do not set ✨ yourself, in the table or on
the module's page. The maintainer changes 🚧 to ✨, and the counts with it, once the module is verified.

## Tested with

For `converted/` and `enhanced/`, the pull request must say what you tested the module with. Put the same facts in
the module's README. The compatible list only names versions that were tested, so these facts matter.

- **Game version(s) and edition(s):** for example Legend of the Green Dragon Resurrection Enhanced 1.8.0. Give the
  exact version, and say which edition if there is more than one. Say how it was installed (a fresh install or an
  upgrade).
- **PHP version(s):** the exact version(s). Resurrection Enhanced supports PHP 8.4 and 8.5.
- **Database version(s):** whether it was MySQL or MariaDB, and the exact version(s).
- **What you tried:** install, activate, use each page and option, and uninstall. Say anything that did not work.

## Rules for every pull request

- **Licence.** The conversions, the new modules and the documentation are released under Creative Commons
  Attribution-NonCommercial-ShareAlike 4.0 International. By sending a pull request to `converted/`, `enhanced/` or
  `docs/` you agree that your work is shared on those terms. The archived originals keep the licence and credits they
  came with. See [LICENSE](LICENSE).
- **Only send what you have the right to send.** Do not send code, text or images you did not write or have no right to
  share. If a module names its own licence, keep it.
- **Credit.** Credit to the original authors goes in the module's README and docs page, and stays in the code
  comments where the original had it. Do not put credit in the text a player sees in the game: the module's name,
  description and About text say what the module is, not who wrote it.
- **No email addresses** in the docs, READMEs or module text you add. Use a name or a link to a repository or page.
- **Images and banners.** Only add pictures you may share. A module's banner picture goes in
  `assets/<module>/scene.webp` with a `LICENSE` file beside it that says who generated or supplied the picture, under what licence, and
  what credit to give (see [converted/abc/assets/abc/LICENSE](converted/abc/assets/abc/LICENSE)). If you generated the
  picture, say it was generated. Do not include the prompts used to generate it, in the files, the docs, the issue or
  the pull request. Pictures that came with an archived original are kept as they were.
- **Do not edit the compatible lists.** [compatible-modules.json](compatible-modules.json) (read by games before 2.0.0),
  [compatible-modules-2.json](compatible-modules-2.json) (read by games from 2.0.0 on, and also carrying each module's
  source folder, the hash of its zip and, for enhanced modules, the name, author, category and description from its
  `getmoduleinfo()`) and their `.sig` files are built and signed by the maintainer, with
  [scripts/build-compatible-modules.py](scripts/build-compatible-modules.py), once the maintainer has verified a module
  and marked it ✅ or ✨. Do not edit them, and do not run the build in your pull request: it needs a secret key you do
  not have. The list names each tested module's version and the SHA-256 of every PHP file, so the game installs a
  module only while its files are exactly the tested ones. For that reason a change to a tested module's PHP means a new
  version, and the maintainer rebuilds the list from the merged commit.
- **Security.** If you find a security problem in a module in `converted/` or `enhanced/`, report it privately: open the
  repository's **Security** tab and choose **Report a vulnerability**. Do not open a public issue or pull request for
  it until it is fixed. The archived originals in `classic-lotgd/` and `improbable-island/` are never patched, so their
  problems are not reported this way: read [docs/SECURITY.md](docs/SECURITY.md) for the ones already known, and add a
  new one to the module's Notes on its page. Do not fix the archived file.
- **Removal requests.** If you wrote a module and do not want it shared here, open an issue; see [LICENSE](LICENSE).

## Checks your pull request must pass

`classic-lotgd/` and `improbable-island/` are archived exactly as published, so no tests or checks are run on them,
and you do not run any for a module you add there. A pull request that changes only those two folders does not start
the GitHub Actions workflows at all.

Any other change (to `converted/`, `enhanced/`, `scripts/` or the docs) starts two GitHub Actions workflows,
[Checks](.github/workflows/check.yml) and [SonarQube Cloud](.github/workflows/sonarqube.yml). They check `converted/`,
`enhanced/` and `scripts/` only. If you add or change a module in `converted/` or `enhanced/`, run these two yourself
before you push:

```
php -l converted/<module>/<module>.php        # repeat for every PHP file you add; use PHP 8.4 or 8.5
python3 scripts/check-converted.py            # conversion rules, docs counts, module folders
```

- A PHP lint of every converted and enhanced file on PHP 8.4 and 8.5. Any output besides "No syntax errors detected",
  deprecations included, fails it.
- `scripts/check-converted.py`: the entry guard, no closing `?>`, no removed PHP functions or inline scripts and
  styles, every module folder has its `README.md`, `<module>.php` and `docs/modules/<module>.md`, the legend counts in
  `docs/README.md` match its table, and the "modules converted" count in `README.md` matches `converted/`.
- SonarQube Cloud scans `converted/`, `enhanced/` and `scripts/`.

## Pull request checklist

Copy this into your pull request and fill it in. Delete the sections for the folders you are not adding to.

```markdown
## What this adds

- Module name (`<module>`) and version:
- Folder: classic-lotgd / improbable-island / converted / enhanced
- Issue: Closes #

### For classic-lotgd and improbable-island

- [ ] The module is missing from the archive, or is a newer version than the one archived (version archived: )
- [ ] If it is a newer version, I know it replaces the archived copy only after the maintainer has verified it
- [ ] Download source (URL or where it came from):
- [ ] Version of the module:
- [ ] The files are exactly as released, with every readme, image and SQL file that came with them
- [ ] I added or updated `docs/modules/<module>.md` and its table row, with the Source line

### For converted

- [ ] The module is from `classic-lotgd/` and has not already been converted (not in `converted/`, not marked ✅, 🚧 or 📦)
- [ ] I tested it with Legend of the Green Dragon Resurrection Enhanced:
  - Game version(s) and edition(s):
  - PHP version(s):
  - Database (MySQL or MariaDB) and version(s):
- [ ] `converted/<module>/` has `<module>.php`, `README.md` (with every change from the original) and `<module>.zip`
- [ ] The version is raised and the download link is set to the module's zip
- [ ] Original authors' credits are kept; credit is in the README and docs only, not in the in-game text
- [ ] I added or updated `docs/modules/<module>.md`, set the Conversion column to 🚧 (not ✅: only the maintainer sets
  ✅, once the module is verified), and updated the counts
- [ ] `php -l` passes on every PHP file I added, and `python3 scripts/check-converted.py` reports 0 problems

### For enhanced

- [ ] The module is brand new: it does not already exist, and does not duplicate another module or a core game feature
- [ ] It is my own code; if it rewrites an old idea it is clean-room, with no code or text copied
- [ ] I tested it with Legend of the Green Dragon Resurrection Enhanced:
  - Game version(s) and edition(s):
  - PHP version(s):
  - Database (MySQL or MariaDB) and version(s):
- [ ] `enhanced/<module>/` has `<module>.php`, `README.md` and `<module>.zip`
- [ ] I added `docs/modules/<module>.md` and a table row marked 🚧 (not ✨: only the maintainer sets ✨, once the
  module is verified), and updated the counts
- [ ] `php -l` passes on every PHP file I added, and `python3 scripts/check-converted.py` reports 0 problems

### For every pull request

- [ ] One module in this pull request, branched from `master`
- [ ] I did not edit `compatible-modules.json`, `compatible-modules-2.json` or their `.sig` files
- [ ] I have the right to share everything I added, and I agree to the licence in `LICENSE`
- [ ] No email addresses in anything I added
- [ ] Any picture is one I may share; if generated, it is described as generated, with no prompts
```
