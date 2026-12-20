# Daily Contracts

`game: modules/contracts.php` · **Category:** Village · **Version:** 1.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **Bundled with Resurrection Enhanced.** Daily Contracts is a new module I wrote for [Legend of the Green Dragon Resurrection Enhanced](https://github.com/Dragonsys/lotgd-resurrection-enhanced). The game ships it from version 1.8.0, which is still in development. Its code lives in the game's repository, not here, and it is never on the compatible module list. A fresh install switches it on, and so does the upgrade from an earlier version. Staff can switch it off on the Modules page.

## Summary
A contract board in the village. Each new game day it gives every player a few goals, such as winning forest fights or depositing gold. Each finished goal is collected at the board for gold and experience, and finishing every goal of the day pays a bonus gem.

## What it does
- **Daily goals:** at each player's new day, the board draws a number of different goals (default 3, from 1 to 5). The goals are drawn at random from these kinds:
  - win forest fights (default 5);
  - win a thrillseeking fight;
  - win a suicidal fight;
  - find a forest event;
  - deposit gold in the bank (default 50 gold for each level of the player);
  - win a PvP fight;
  - collect a bounty at Dag Durnick's table.
- **Only goals the player can meet:** a goal that can't be met in the game as it is set up is never drawn. For example, there are no PvP goals while PvP is off, no bounty goals without Dag Durnick's module, and no suicidal-search goals below the Dragon kills that search needs.
- **Rewards:** a finished goal is collected at the board for gold and experience scaled by the player's level (defaults: 20 gold and 8 experience for each level). Collecting the last goal of the day also pays a bonus gem.
- **Settings:** staff can switch each kind of goal on or off, set each target, and set the number of goals, the rewards and the bonus.
- **Fair counting:** progress is counted on the server as it happens, and only for the goals drawn that day. Each day starts afresh, and the bank goal counts how much the player's bank balance has risen since the goals were drawn.
