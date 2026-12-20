<?php
page_header("The Secret Cave");
output("`c`t~~~ `1T`lhe `1S`lecret `1C`lave `t~~~`c`n`n");
addnav("Leave...");
addnav("Leave the cave","forest.php");
addnav("Actions");
$subop=httpget('subop');
switch ($subop) {
	case "confirm":
		$module=httpget('item');
		modulehook("circulum-chosen",array("chosen"=>$module));
		//execute here the module and what it needs to do after it was selected, there is a hook alter in the reset also
		output("`%The old man starts to chant something you don't understand and forms quick hand symbols, too fast for your eye, even though you thought you already are almost godlike...`n`n");
		output("Your mind wents blank and you close your eyes... sleep, thicker and blacker than any you experienced conquers you... is forcing himself into your head.`n`n");
		output("`c`\$You are reborn`c`n`n`%");
		require_once("modules/circulum/func/circulum_reset.php");
		$name=$session['user']['name'];
		circulum_do_reset();
		//give a new day
		$sql = "UPDATE ".db_prefix('accounts')." SET lasthit='0000-00-00 00:00:00' WHERE acctid='{$session['user']['acctid']}'";
		db_query($sql);
		blocknav("forest.php");
		require_once("lib/debuglog.php");
		debuglog($name." has chosen the benefit of module $module");
		addnav("");
		addnav("It is a new day!","newday.php?continue=village");
		addnews("%s`\$ was reborn!`0",$name);
		break;
	case "preconfirm":
		output("`%The old man says: `n\"`3Are you really really sure to be reborn? Mind that you will lose:`n`n");
		output("`b`i`@`n*gems`n*gold`n*mount`n*companion`n*charm`n*stats`n*weapon`n*armor`n*skillpoints`n*curse seal`n*seven star tattoo `n*all tattoos`n*playerkills`n*rasengan`n*and more`i`b");
		output("`n`nYou will keep for sure:`n`b`i`2*alignment`n*spouse/fiancee`n*dwellings(though you might not have access to certain cities anymore)`n*all donation point related things like avatar, coloured name, title`n*and more`n");
		addnav("`\$Yes","runmodule.php?module=circulum&op=hiddencave&subop=confirm&item=".httpget('item'));
		addnav("No","runmodule.php?module=circulum&op=hiddencave");
		break;
	case "view":
		output("`%You decide to let the old man go on and ask him to show what he has.`n`n");
		
		output("`i`@(Note: You will lose everything: gems, gold, mount, companion. You will keep selected things like your clan, your rank there, your marriage, title, donation points,any items you have.)`i`%`n`n");
		// translate it suing the ingame translator if you want to add something or leave out something in your game
		
		$args=modulehook('circulum-items',array());
		//if not set to active, you may put different prerequisites into the description, i.e. you might want to make some stackable and some not, it's up to you to determine in your module. view the example module delivered with this package to see how you work with this hook.
		addnav("Choose wisely...");
		if ($args===array()) {
			output("`%\"`3Sorry, I have nothing to offer right now. May the gods offer you something soon!`%\"");
		} else {
			foreach ($args as $gift) {
				output("`0`c`@~~~~~~~~~~~~~~~~~~~~~~~~`0`c`4");
				output_notl($gift['description']);
				if ($gift['active']) {
					addnav_notl($gift['nav'],"runmodule.php?module=circulum&op=hiddencave&subop=preconfirm&item=".$gift['modulename']);
					} else {
						addnav_notl($gift['nav'],""); //display inactive nav
					}
			}
			output("`0`c`@~~~~~~~~~~~~~~~~~~~~~~~~`0`c`4");
		}
		break;
	
	default:
		output("`%You stroll through the forest as you come up to a hidden cave. You are almost sure there was no cave before... but how... well... you decide to take a look.`n");
		output("As you enter, you can see sealing symbols written in an ancient languages all over the place. This must be what hides this cave, but how were you now able to find it?`n");
		output("`n`nAs you ponder about that, suddenly a white-haired old man steps out of the dark: `n\"`3Hello there... I greet you, my name is nothing of your concern, let me just welcome you to the `1S`lecret `1C`lave`3 only few know about.`n`nWhat you are going to see here might be strange, and not really understandable.`n`n");
		output("You can here exchange, `\$`bat the cost of almost everything you know of`b`3, you are or you have, things that are truly unique. They cannot be bought with any wealth *coughcough*or donation points *coughcough*. Do you wish to see the benefits you might enjoy for giving up everything?`%\"`n`n");
		output("`n`n`i`b`xBluntly said, you will lose all your gold, gems, killpoints, charm, abilities, mount, everything. Things like your dwelling or other things stay.`b`i");
		addnav("`\$Let's see it","runmodule.php?module=circulum&op=hiddencave&op=hiddencave&subop=view");
		break;

}
page_footer();

?>