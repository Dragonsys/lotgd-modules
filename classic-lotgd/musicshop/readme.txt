/*
Module Name:  musicshop.php
Category:  Village
Worktitle:  Amleine's musicshop
Author:  DaveS
Date: October 5, 2005
Credits:
Thanks to Melanie for the idea!

Description:
Players can become musicians! Get the title Maestro!
Learn to Play, compose, or make instruments (15 different disciplines).  
The module was designed for significant replay value, with lots of little things changing as players progress.
Requires a player to visit the shop every level for at least 12 levels and then return at level 15 for an award, only
one discipline can be attempted per dk (so they have to at least do this for 15 dks to see all the awards).
If they miss too many, they can't complete the discipline.  Each award is specific to the area of study.
Optional setting to give a list of completed disciplines in the bio. Once all 15 are completed, they get additional
mention in the bio of their success.

Goal:
1.  If using cities, place in a low-traffic city to increase activity
2.  Replay value of the game; keep people interested in exploring new aspects of the module
3.  Use up gold.  Lessons cost a setting amount per level.  Too much gold in the game? make them pay a lot for lessons.

v1.15 typos fixed!
v1.16 It was a PENGUIN... not a duck.  bah.  darn it.
v1.17 grammar fixes
v3.0 added vertxtloc
v3.01 changed folder to musicshop instead of lib
v3.02 corrected lute/flute making mistakes (thanks NikSolo)
v3.11 Tweaked music book, improved translation readiness, randomized quiz questions
v3.12 Halfling answer fixed, Gold pay for listening to story fixed
v3.13 missing %s call, thanks Eth!
v3.14 missing %s call, thanks Scooter2!
v3.15 missing %s call, thanks Eph!
v3.16 arieswind's hof and fixes.
v5.0  Efficiency Upgrade
v5.03 HoF Update
v5.04 Gold Deduction fixed
v5.07 More debugging
v5.2  Added Allprefs editor ability
v5.23 Typos fixed

Allprefs Editor:
If you would like to make it easier to edit the allprefs, please use the Allprefs Editor.
http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1190

ABOUT CONVERSION:

If you were using the Old musicshop module (Any version before 5.0), please read on:

Why do you need the conversion?
There are 2 VERY important reasons why you want to use the converter:
1. I have revised the preferences to minimize the number used.  This will decrease the burden to your database. If you do not
use the converter, you will not gain the benefit from this minimization because you have to uninstall the old musicshop module
to remove those preferences from your database.

2. Using the converter will preserve your settings and preferences from the previous version.


PLEASE walk through this carefully because if you don't, it WILL NOT WORK. If you are confused by these directions, please 
address your concerns on dragonprime before you take these steps.

1. Place the converter in your modules folder
2. Install and Activate the Converter
3. Go and view ANY user's preferences for the Converter.  If you do not do this step, the converter will not copy the data from
the old preferences into the Converter.
4. Uninstall the old musicshop module.  After you've uninstalled it, remove the files from your module folder.
5. Put the new musicshop files from this upgrade into your modules folder.
6. Install and Activate the new musicshop module
7. In the grotto, go to -Converters- and choose "Convert musicshop".
8. Uninstall the musicshop converter.  Please be sure to uninstall the musicshop converter after you have finished since the module
has no further use and will just use up resources.
9. Review the settings to make sure the module is set to your liking.
