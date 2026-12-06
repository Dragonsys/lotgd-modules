<?php

function bazaargcprof_getmoduleinfo(){
	$info = array(
		"name"=>"Bazaar GC Prof",
		"version"=>"0.9.3",
		"author"=>"Derek",
		"category"=>"Bazaar",
		"download"=>"http://www.green-dragon.uni.cc/BazaarPack.zip",
		"requires"=>array(
			"bazaar"=>"0.9.3|By Derek",
		),
		"settings"=>array(
			"Bazaar GC Prof Settings,title",
			"Please do not uninstall any other Bazaar module unless EVERYONE has sold all of their items for that module or they will be lost,note",
			"enabledores"=>"Can players put raw materials up for sale at the Bazaar? (players can still buy the ones remaining or they can be removed),bool|1",
			"enabledbars"=>"Can players put refined items up for sale at the Bazaar? (players can still buy the ones remaining or they can be removed),bool|1",
			"PLEASE NOTE that you MUST configure the following setting unless you're using the default mining profession. Make sure that you enter the exact file name of the profession module you're using (without the '.php'),note",
			"gpmod"=>"Which GC Professions module should be used in the Bazaar?|gcherblore",
		),
		//the prefs are used to store not only the cost of each item but the number currently in the shop.
		"prefs"=>array(
			"Bazaar GC Prof User Preferences,title",
			"metal1number"=>"How much of Metal 1 does this player have up for sale?|0",
			"metal1numbercost"=>"How much gold does it cost to purchase Metal 1?|0",
			"metal2number"=>"How much of Metal 2 does this player have up for sale?|0",
			"metal2numbercost"=>"How much gold does it cost to purchase Metal 2?|0",
			"metal3number"=>"How much of Metal 3 does this player have up for sale?|0",
			"metal3numbercost"=>"How much gold does it cost to purchase Metal 3?|0",
			"metal4number"=>"How much of Metal 4 does this player have up for sale?|0",
			"metal4numbercost"=>"How much gold does it cost to purchase Metal 4?|0",
			"metal5number"=>"How much of Metal 5 does this player have up for sale?|0",
			"metal5numbercost"=>"How much gold does it cost to purchase Metal 5?|0",
			"metal6number"=>"How much of Metal 6 does this player have up for sale?|0",
			"metal6numbercost"=>"How much gold does it cost to purchase Metal 6?|0",
			"metal7number"=>"How much of Metal 7 does this player have up for sale?|0",
			"metal7numbercost"=>"How much gold does it cost to purchase Metal 7?|0",
			"metal8number"=>"How much of Metal 8 does this player have up for sale?|0",
			"metal8numbercost"=>"How much gold does it cost to purchase Metal 8?|0",
			"metal9number"=>"How much of Metal 9 does this player have up for sale?|0",
			"metal9numbercost"=>"How much gold does it cost to purchase Metal 9?|0",
			"metal10number"=>"How much of Metal 10 does this player have up for sale?|0",
			"metal10numbercost"=>"How much gold does it cost to purchase Metal 10?|0",
			"bar1number"=>"How much of Bar 1 does this player have up for sale?|0",
			"bar1numbercost"=>"How much gold does it cost to purchase Bar 1?|0",
			"bar2number"=>"How much of Bar 2 does this player have up for sale?|0",
			"bar2numbercost"=>"How much gold does it cost to purchase Bar 2?|0",
			"bar3number"=>"How much of Bar 3 does this player have up for sale?|0",
			"bar3numbercost"=>"How much gold does it cost to purchase Bar 3?|0",
			"bar4number"=>"How much of Bar 4 does this player have up for sale?|0",
			"bar4numbercost"=>"How much gold does it cost to purchase Bar 4?|0",
			"bar5number"=>"How much of Bar 5 does this player have up for sale?|0",
			"bar5numbercost"=>"How much gold does it cost to purchase Bar 5?|0",
			"bar6number"=>"How much of Bar 6 does this player have up for sale?|0",
			"bar6numbercost"=>"How much gold does it cost to purchase Bar 6?|0",
			"bar7number"=>"How much of Bar 7 does this player have up for sale?|0",
			"bar7numbercost"=>"How much gold does it cost to purchase Bar 7?|0",
			"bar8number"=>"How much of Bar 8 does this player have up for sale?|0",
			"bar8numbercost"=>"How much gold does it cost to purchase Bar 8?|0",
			"bar9number"=>"How much of Bar 9 does this player have up for sale?|0",
			"bar9numbercost"=>"How much gold does it cost to purchase Bar 9?|0",
			"bar10number"=>"How much of Bar 10 does this player have up for sale?|0",
			"bar10numbercost"=>"How much gold does it cost to purchase Bar 10?|0",
		),
	);
	return $info;
}

function bazaargcprof_install(){
	//hook this module into the Bazaar module
	module_addhook("bazaar-shop");
	module_addhook("bazaar-create");
	return true;
}

function bazaargcprof_uninstall(){
	return true;
}

function bazaargcprof_dohook($hookname,$args){

	global $session;
	switch ($hookname) {
		case "bazaar-shop":
			//this is when a user is browsing an other player's shop
			//**the args are:**
			//$args['nav'], which is the nav that needs to be used. You do have to add this module's file name at the end, so it knows that the link is for this module.
			//$args['id'], which is the player whose shop this player is currently browsing. This isn't needed, but can be used to get info like the name of the 

			//check to make sure the player running the shop has some items in the shop for the player to purchase.
			$hasitem = false;
			for ($i=1;$i<=10;$i++) {
				if (get_module_pref("metal".$i."number","bazaargcprof",$args['id']) > 0) {
					$hasitem = true;
				}
				if (get_module_pref("bar".$i."number","bazaargcprof",$args['id']) > 0) {
					$hasitem = true;
				}
			}
			if ($hasitem) {

				//add the nav to this specific shelf, making sure to add the "bazaargcprof" onto the end because that is the name of this file.
				addnav(get_module_setting("skillname",get_module_setting("gpmod","bazaargcprof"))." Shelf",$args['nav']."bazaargcprof");

				//and output text so the player knows what this shelf sells.
					output("You look at the shelf of the stall named '%s'. There are many items that you can use in your profession, and you wonder if you should buy some.`n`n",get_module_setting("skillname",get_module_setting("gpmod","bazaargcprof")));

			}
		break;

		case "bazaar-create":
			//this is when the player is creating his/her shop
			//**the args are:**
			//$args['addtext'] and $args['removetext'], which are the names of the groups for the navs. Use this instead of "Add an Item" and "Remove an Item".
			//$args['navadd'] and $args['navremove'], which are the navs that needs to be used for adding and removing items to this player's shop. You do have to add this module's file name at the end, so it knows that the link is for this module.

			//check to make sure the user is allowed to add more
			if (get_module_setting("enabledores") == 1 || get_module_setting("enabledbars") == 1) {
				//add the nav to this shelf's options, making sure to add the "bazaargcprof" onto the end because that is the name of this file.
				addnav($args['addtext']);
				addnav(get_module_setting("skillname",get_module_setting("gpmod","bazaargcprof"))." Shelf",$args['navadd']."bazaargcprof");
			}

			//first, check to make sure the player has items to remove
			output("You currently have ");
			$hasitem = false;
			for ($i=1;$i<=10;$i++) {
				if (get_module_pref("metal".$i."number","bazaargcprof") > 0) {
					output("%s %ss, ",get_module_pref("metal".$i."number","bazaargcprof"),get_module_setting("metal".$i,get_module_setting("gpmod","bazaargcprof")));
					$hasitem = true;
				}
				if (get_module_pref("bar".$i."number","bazaargcprof") > 0) {
					output("%s %ss, ",get_module_pref("bar".$i."number","bazaargcprof"),get_module_setting("bar".$i,get_module_setting("gpmod","bazaargcprof")));
					$hasitem = true;
				}
			}
			if ($hasitem) {
				//and if so, add the link to remove them.
				addnav($args['removetext']);
				addnav(get_module_setting("skillname",get_module_setting("gpmod","bazaargcprof"))." Shelf",$args['navremove']."bazaargcprof");
			} else {
				output("no %s or %s ",get_module_setting("metalname",get_module_setting("gpmod","bazaargcprof")),get_module_setting("barname",get_module_setting("gpmod","bazaargcprof")));
			}

			//also output how many items the player has in the shop.
			output("up for sale.`n`n");
		break;

	}

	return $args;
}

//this function is called when a player buys something on this specific shelf. The $id variable is the ID of the player whose shop you're perusing, and the $args variable is normally used to tell what item has been bought, based on which link is clicked in the _shop function.
function bazaargcprof_buy($id,$args) {
	global $session;

	if ($session['user']['gold'] < get_module_pref($args."cost","bazaargcprof",$id)) {
		output("You do not have enough money to purchase that item!");
	} else {
		//since the player has bought an item, take it out of the shop, and add it to his/her inventory.
		set_module_pref($args,get_module_pref($args,"bazaargcprof",$id)-1,"bazaargcprof",$id);
		set_module_pref($args,get_module_pref($args,get_module_setting("gpmod","bazaargcprof"))+1,get_module_setting("gpmod","bazaargcprof"));

		//and remove the gold cost from the player, and give it to the seller.
		$session['user']['gold'] -= get_module_pref($args."cost","bazaargcprof",$id);
		set_module_pref("revenue",get_module_pref("revenue","bazaar",$id)+get_module_pref($args."cost","bazaargcprof",$id),"bazaar",$id);
	}

}

//this function is called when a player is perusing this module specifically, which we call a "shelf". The $id variable is the ID of the player whose shop you're perusing, and the $nav variable holds the base nav for which to link, save the item that they're buying.
function bazaargcprof_shop($id,$nav) {
	global $session;

	//add the nav for buying an item. For a more complicated module, you would add different navs for each item to buy, placing the name of the item on the end of the $nav variable. Since there is only one item, I use it for the quantity.
	//Also note the 'get_module_pref("itemcost","bazaargcprof",$id)' This is getting the cost of the item to place into the nav. Please note that you need the "bazaargcprof" AND the $id, or it will not function correctly.

	for ($i=1;$i<=10;$i++) {
		if (get_module_pref("metal".$i."number","bazaargcprof",$id) > 0) {
			addnav(get_module_setting("metalname",get_module_setting("gpmod","bazaargcprofbazaargcprof")));
			addnav("Buy ".get_module_setting("metal".$i,get_module_setting("gpmod","bazaargcprof"))." (".get_module_pref("metal".$i."numbercost","bazaargcprof",$id)." gold)",$nav."metal".$i."number");
		}
			addnav(get_module_setting("barname",get_module_setting("gpmod","bazaargcprof")));
		if (get_module_pref("bar".$i."number","bazaargcprof",$id) > 0) {
			addnav("Buy ".get_module_setting("bar".$i,get_module_setting("gpmod","bazaargcprof"))." (".get_module_pref("bar".$i."numbercost","bazaargcprof",$id)." gold)",$nav."bar".$i."number");
		}
	}

	//and output some text describing the shelf
	output("You look at the shelf of the stall named '%s'. There are many items that you can use in your profession, and you wonder if you should buy some.`n`n",get_module_setting("skillname",get_module_setting("gpmod","bazaargcprof")));
}

//this function runs when the player adds an item to his shop on this shelf. The $args holds the item's name, the $gold holds the gold, and the $num holds the number of items.
function bazaargcprof_add($args,$gold,$num) {
	global $session;
	set_module_pref($args,get_module_pref($args,"bazaargcprof")+$num,"bazaargcprof");
	set_module_pref($args,get_module_pref($args,get_module_setting("gpmod","bazaargcprof"))-$num,get_module_setting("gpmod","bazaargcprof"));
	set_module_pref($args."cost",$gold,"bazaargcprof");
}

//this function is used to show whatever method of selecting the item to add. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'
function bazaargcprof_addform() {
	global $session;
	output("Which item would you like to add?`n`n");

	//add a form named "args", for the player to choose which item to add

	if (get_module_setting("enabledores","bazaargcprof") == 1) {
		rawoutput("<input type='radio' name='args' value='metal1number' checked>
".get_module_setting("metal1",get_module_setting("gpmod","bazaargcprof"))."<br>");
		for ($i=2;$i<=10;$i++) {
			if (get_module_setting("metal".$i,get_module_setting("gpmod","bazaargcprof")) != "") {
				rawoutput("<input type='radio' name='args' value='metal".$i."number'> ".get_module_setting("metal".$i,get_module_setting("gpmod","bazaargcprof"))."<br>");
			}
		}
	}

	if (get_module_setting("enabledbars","bazaargcprof") == 1) {
		if (get_module_setting("enabledores","bazaargcprof") == 1) {
			rawoutput("<br>");
			rawoutput("<input type='radio' name='args' value='bar1number'> ".get_module_setting("bar1",get_module_setting("gpmod","bazaargcprof"))."<br>");
		} else {
			rawoutput("<br>");
			rawoutput("<input type='radio' name='args' value='bar1number' checked> ".get_module_setting("bar1",get_module_setting("gpmod","bazaargcprof"))."<br>");
		}

		for ($i=2;$i<=10;$i++) {
			if (get_module_setting("bar".$i,get_module_setting("gpmod","bazaargcprof")) != "") {
				rawoutput("<input type='radio' name='args' value='bar".$i."number'> ".get_module_setting("bar".$i,get_module_setting("gpmod","bazaargcprof"))."<br>");
			}
		}
	}

}

//this function runs when the player removes an item from his shop on this shelf. The $args holds the item to remove. 
function bazaargcprof_remove($args,$num) {
	global $session;
	set_module_pref($args,get_module_pref($args,"bazaargcprof")-$num,"bazaargcprof");
	set_module_pref($args,get_module_pref($args,get_module_setting("gpmod","bazaargcprof"))+$num,get_module_setting("gpmod","bazaargcprof"));
}

//this function is used to show whatever method of selecting the item to remove. Since this module only has one item, there is nothing needed here. If you have multiple items you need the user to select from, add a radio or selection box here, and name it 'args'. You may also only want to put options for items that the player already has in the shop.
function bazaargcprof_removeform() {
	global $session;
	output("Which item would you like to add?`n`n");

	//add a form named "args", for the player to choose which item to remove
	//also check to make sure the player has them in the shop before removing them.
	//also, I am storing them in a temporary variable, then replacing the first occurrence of ">" with "checked>" to make sure that the first one there is always checked.
	$out = "";
	for ($i=1;$i<=10;$i++) {
		if (get_module_pref("metal".$i."number","bazaargcprof") > 0) {
			$out .= "<input type='radio' name='args' value='metal".$i."number'> ".get_module_setting("metal".$i,get_module_setting("gpmod","bazaargcprof"))."<br>";
		}
	}

	for ($i=1;$i<=10;$i++) {
		if (get_module_pref("bar".$i."number","bazaargcprof") > 0) {
			$out .= "<input type='radio' name='args' value='bar".$i."number'> ".get_module_setting("bar".$i,get_module_setting("gpmod","bazaargcprof"))."<br>";
		}
	}

	rawoutput(preg_replace ("/>/","checked>",$out,1));

}


//this function is used to make sure the player is not adding more items then he/she has on his/her person. $q is the number the player is trying to take out.
function bazaargcprof_checkadd($q,$args) {
	global $session;
	if ($q > get_module_pref($args,get_module_setting("gpmod","bazaargcprof"))) {
		return false;
	}
	return true;
}

//this function is used to make sure the player is not removing more items then he/she has in the shop. $q is the number the player is trying to take out.
function bazaargcprof_checkremove($q,$args) {
	global $session;
	if ($q > get_module_pref($args,"bazaargcprof")) {
		return false;
	}
	return true;
}
?>