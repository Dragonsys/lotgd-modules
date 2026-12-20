Module Name:  bakery.php
Category:  Village
Worktitle:  Hara's Bakery
Author:  DaveS  with help from Niksolo
Additional Modules for full function:  jail.php
Module will function without jail.php installed.

NOTE: If you are upgrading to 5.0 from a lower number, please UNINSTALL the old version first.

Credits:
Thanks to my wife; the pastry shop is a "replica" of a pastry shop we visited in Italy.
Thanks to Sarah for pastry ideas.
Thanks to Sixf00t4 for the module concept and test server use.
Thanks to Niksolo with help on the hook to jail.php.
Pastry information comes from wikipedia.org.

Description:
This is a two prong module.

The first is a simple bakery that offers several types of pastries.  Each pastry has a range of random results
that can give improvements or penalties to attack, defense, ffs, charm, and gold.  In addition, some give 
certain buffs.  Each pastry has a chance of good or bad; but in general favors the player.  No pastry type has
only "good" outcomes or "bad" outcomes.  One pastry per day.

The second is a "special cake" (which has a file baked into it).  The cake has a setting for price; one cake per day.
It can be eaten for a powerful buff (Iron Fortified). If it is not eaten, it can be brought to the jail.  By talking 
to the sheriff, a player can get a private visit with a prisoner.  If they don't have the cake, a YoM is sent informing 
the prisoner that they had a visitor.  If they have the cake, it gives the following results (each with a YoM sent to
the prisoner):
20%  The file is discoverd by the sheriff and the player is jailed
40%  The file is not noticed and nothing happens
40%  The file is used successfully to help the prisoner escape
The player may only have one private visit a day.  The cake is discarded if not used by the end of the day.

Goal:
This module was designed for a fun little riddle about "what the special cake does" in addition to giving players
a cheaper (although risky) way of getting a player out of jail.  Also, the pastries are kinda fun extra possible
bonuses.

Allprefs Editor:
If you would like to make it easier to edit the allprefs, please use the Allprefs Editor.

v1.1  Fixed defense points so it actually works!
v3.0 	Cleaned up code a little and added vertxtloc
v5.0	Efficiency upgrade
v5.2	Allprefs Editor Code added