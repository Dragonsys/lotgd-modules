<?php

function bazaar_getmoduleinfo(){
	$info = array(
		"name"=>"The Bazaar",
		"version"=>"0.9.3",
		"author"=>"Derek",
		"category"=>"Bazaar",
		"download"=>"http://www.green-dragon.uni.cc/BazaarPack.zip",
		"settings"=>array(
			"Bazaar Settings,title",
			"Please do not uninstall any other Bazaar module unless EVERYONE has sold all of their items for that module or they will be lost,note",
			"enabled"=>"Are Bazaars enabled?,bool|1",
		),
		"prefs"=>array(
			"Bazaar User Preferences,title",
			"name"=>"What is the name of this player's shop?|",
			"revenue"=>"How much gold has this player gotten from his/her sales, that he/she hasn't received yet?|0",
			"open"=>"Is this user's Bazaar open?,bool|0",
			"location"=>"Where is this player's shop?,location|".getsetting("villagename", LOCATION_FIELDS),
			"user_mail"=>"Do you wish to receive a mail when someone purchases somthing at you stall?,bool|1",
		),
	);
	return $info;
}

function bazaar_install(){
	module_addhook("village");
	return true;
}

function bazaar_uninstall(){
	return true;
}

function bazaar_dohook($hookname,$args){

	addnav($args["marketnav"]);
	addnav("The Bazaar","runmodule.php?module=bazaar");

	return $args;
}

function bazaar_run(){

	global $session;
	$op = httpget('op');
	$act = httpget('act');
	$id = httpget('id');
	$shelf = httpget('shelf');
	$httpargs = httppost('args');
	$gold = httppost('gold');
	$num = httppost('number');

	if (get_module_pref("revenue") > 0) {
		output("You have sold something while you were away, and now you will collect your reward!");
		output("You gain %s gold!`n`n",get_module_pref("revenue"));
		$session['user']['gold'] += get_module_pref("revenue");
		set_module_pref("revenue",0);
	}

	switch ($op){
		case "peruse":
			page_header("The Bazaar");
			switch ($act){
				case "shelves":
					addnav("Shelves");
					$bazaarargs = array(
						"id"=>$id,
						"nav"=>"runmodule.php?module=bazaar&op=shop&id=".$id."&shelf=",
					);
					modulehook("bazaar-shop",$bazaarargs);
				break;

				default:
					addnav("Shops");
					$empty = true;

					$sql = "SELECT acctid,name FROM " . db_prefix("accounts");
					$result = db_query($sql);
					for ($i=0;$i<db_num_rows($result);$i++){
						$row=db_fetch_assoc($result);
						if (get_module_pref("open",false,$row['acctid']) == 1 && get_module_pref("location",false,$row['acctid']) == $session['user']['location'] && $session['user']['acctid'] != $row['acctid']) {
							addnav(get_module_pref("name",false,$row['acctid']),"runmodule.php?module=bazaar&op=peruse&act=shelves&id=".$row['acctid']);
							output("%s has a shop stall named %s`n`n",$row['name'],get_module_pref("name",false,$row['acctid']));
							$empty = false;
						}
					}

					if ($empty == true) {
						output("This Bazaar seems to be empty and deserted. Perhaps you should try a Bazaar somewhere else?");
					}
				break;
			}

			addnav("Return");
			addnav("Return to Bazaar","runmodule.php?module=bazaar");
		break;

		case "shop":
			page_header(get_module_pref("name",false,$id));
			switch ($act){
				case "buy":
					require_once($shelf.".php");
					$fname = $shelf."_buy";
					$fname($id,$_GET['args']);
					if (get_module_pref("user_mail",false,$id)) {
						require_once("lib/systemmail.php");
						systemmail($id,"You have sold somthing!","Someone has just bought something from your stall in the Bazaar! Go to the Bazaar to collect your gold.`n`nPlease note that you can turn off these mails in your Preferences");
					}
				break;

				default:
					addnav("Actions");
					require_once($shelf.".php");
					$fname = $shelf."_shop";
					$fname($id,"runmodule.php?module=bazaar&op=shop&id=".$id."&shelf=".$shelf."&act=buy&args=");
				break;
			}

			addnav("Return");
			addnav("Return to Stall","runmodule.php?module=bazaar&op=peruse&act=shelves&id=".$id);
			addnav("Return to Bazaar","runmodule.php?module=bazaar");

		break;

		case "create":
			page_header("Set up Shop");
			switch ($act){
				case "open":
					if (get_module_pref("name") == "") {
						output("You must name your shop before opening it!");
					} else {
						output("Your shop is now open in %s. It is named %s and will now appear to other players.",$session['user']['location'],get_module_pref("name"));
						set_module_pref("open",1);
						set_module_pref("location",$session['user']['location']);
					}
				break;

				case "close":
					set_module_pref("open",0);
					output("Your shop is now closed. It will now not appear to other players.");
				break;

				case "name":
					if (isset($_POST['args'])) {
						set_module_pref("name",$httpargs);
						output("You have successfully change the name of your shop to %s.",$httpargs);
					} else {
						addnav("","runmodule.php?module=bazaar&op=create&act=name");
						output("Here you can rename your shop at the Bazaar. Please enter your desired shop name below and click 'Set'");
						rawoutput("<form action='runmodule.php?module=bazaar&op=create&act=name' method='POST'><input name='args' value='My Bazaar'><input type='submit' value='Set'></form>");
					}
				break;

				case "add":

					if (isset($_POST['args'])) {
						require_once($shelf.".php");
						$fname = $shelf."_checkadd";
						if ($fname($num,$httpargs)) {
							output("The item has been added to your stall.");
							$fname = $shelf."_add";
							$fname($httpargs,$gold,$num);
						} else {
							output("You don't have that many items on your person!");
						}
					} else {
						output("Please enter what item you wish to put up for sale.");
					addnav("","runmodule.php?module=bazaar&op=create&act=add&shelf=".$shelf);
						rawoutput("<form action='runmodule.php?module=bazaar&op=create&act=add&shelf=".$shelf."' method='POST'>");
						require_once($shelf.".php");
						$fname = $shelf."_addform";
						$fname();
						rawoutput("<br>Cost in Gold: <input type='text' name='gold' value='0'><br>(Cost in gold will override the old costs if you're adding an item that is already in the shop, though the quantity WILL increase)<br>Quantity to add: <input type='text' name='number' value='1'><br>(This specifies how many of this item to add to the shop, added on to what's already there)<br>");
						rawoutput("<br><input type='submit' value='Add'></form>");
					}
				break;

				case "remove":

					if (isset($_POST['args'])) {
						require_once($shelf.".php");
						$fname = $shelf."_checkremove";
						if ($fname($num,$httpargs)) {
							output("The item has been removed to your stall.");
							$fname = $shelf."_remove";
							$fname($httpargs,$num);
						} else {
							output("You don't have that many items in your stall!");
						}
					} else {
						output("Please enter what item you wish to remove from you stall.");
					addnav("","runmodule.php?module=bazaar&op=create&act=remove&shelf=".$shelf);
						rawoutput("<form action='runmodule.php?module=bazaar&op=create&act=remove&shelf=".$shelf."' method='POST'>");
						require_once($shelf.".php");
						$fname = $shelf."_removeform";
						$fname();
						rawoutput("<br>Quantity to remove: <input type='text' name='number' value='1'><br>(This specifies how many of this item to remove from the shop)<br>");
						rawoutput("<br><input type='submit' value='Remove'></form>");
					}
				break;

				default:
					addnav("Actions");
					addnav("Name Shop","runmodule.php?module=bazaar&op=create&act=name");
					if (get_module_pref("open") == 0) {
						addnav("Open Shop","runmodule.php?module=bazaar&op=create&act=open");
					} elseif (get_module_pref("location") != $session['user']['location']) {
						addnav("Move Shop","runmodule.php?module=bazaar&op=create&act=open");
					} else {
						addnav("Close Shop","runmodule.php?module=bazaar&op=create&act=close");
					}
					$bazaarargs = array(
						"addtext"=>"Add an Item",
						"removetext"=>"Remove an Item",
						"navadd"=>"runmodule.php?module=bazaar&op=create&act=add&shelf=",
						"navremove"=>"runmodule.php?module=bazaar&op=create&act=remove&shelf=",
					);
					modulehook("bazaar-create",$bazaarargs);
				break;
			}

			addnav("Return");
			addnav("Return to your stall","runmodule.php?module=bazaar&op=create");
			addnav("Return to Bazaar","runmodule.php?module=bazaar");
		break;

		default:
			page_header("The Bazaar");
			addnav("Actions");
			addnav("Peruse","runmodule.php?module=bazaar&op=peruse");
			addnav("Set up your stall","runmodule.php?module=bazaar&op=create");
		break;
	}

	addnav("Leave");
	require_once("lib/villagenav.php");
	villagenav();
	page_footer();


}
?>
