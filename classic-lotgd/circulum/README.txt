Congratulations on downloading the Circulum Vitae.

Make sure you understand one thing: it is a core system to provide a reset (gold,gems,mount,etc...settable) for your players so they can play on and on not having 1000 dks.

How does it work? Well, like dragon.php, it uses the code (modified).

It is safe only with 1.1.1  and up, no guarantee if you use an earlier version. You have to alter code to get it running.

Now, here is the critical part:
WORK... you have to make own modules that use the provided hooks to execute their job.

If you want to have a reset that gives the player a permanent mount -> program it.
If you want to have a reset that gives out 1 gem each new day -> program it.
...

It is up to you, as the possibilties are many.

So, use the example circulum_giveturns as a template to create your own modules (add original copyright to it if you do copy text and not only see how it works).

It is not that hard. What is NOT in the example is the reset of userprefs. You can make a module that hooks into it and inserts module names to be reset.

Simply hook into it and add:

$args[]="mymodule";

for every module that you want the prefs to be deleted. You may make ONE module that does it for all. I deliberately did not provide it in a game settings in the core package so you have more control over it. It won't execute often so you have not to worry too much about performance.

Have fun

Oliver Brendel
admin at shinobilegends dot com