<?php

/* To-do/bug list:
 * Update texts
 * Try to improve efficiency
 */

function buffmanage_getmoduleinfo() {
	$tosender = array(
		"author"=>"`4Th`\$ri`Qce`^bo`&r`^nP`Qho`\$en`4ix`0Suggested by DaveS",
		"category"=>"Administrative",
		"description"=>"Allows admins with the user editor privilege to remove or edit players' buffs.",
		"download"=>"http://dragonprime.net/index.php?topic=7405.0",
		"name"=>"Player Buff Manager",
		"version"=>"1.0",
	);
	return $tosender;
}

function buffmanage_install() {
	module_addhook("biostat");
	module_addhook("footer-user");
	return true;
}

function buffmanage_uninstall() {
	return true;
}

function buffmanage_dohook($hookname, $args) {
	global $session;

	if (($session['user']['superuser'] & SU_EDIT_USERS)) {
		if (httpget("userid")) {//User editor uses 'userid'. Bio uses 'char'. Both should use 'acctid' instead >_>
			$acctid = httpget("userid");
			addnavheader("Operations");
		}
		else {
			$acctid = $args['acctid'];
			addnavheader("Superuser");
		}

		if (($hookname == "biostat" || $hookname == "footer-user")) {
			addnav("Edit Buffs", "runmodule.php?module=buffmanage&op=view&acctid=" . $acctid);
		}

		if ($hookname == "biostat") {//Maybe make optional....
			$sql = "SELECT bufflist FROM " . db_prefix("accounts") . " WHERE acctid = " . $acctid;
			$result = db_query($sql);

			if (db_num_rows($result) > 0) {
				$row = db_fetch_assoc($result);
				$bufflist = unserialize($row['bufflist']);
				output("`^Buffs: `0");

				foreach($bufflist as $name => $ofbuff) {
					output_notl($bufflist[$name]['name'] . "`n");
				}
			}
		}
	}
	return $args;
}

function buffmanage_calc($value) {
	global $session;
	$value = preg_replace("/<([A-Za-z0-9]+)\\|([A-Za-z0-9]+)>/", "get_module_pref('\\2','\\1')", $value);
	$value = preg_replace("/<([A-Za-z0-9]+)>/", "\$session['user']['\\1']", $value);
	eval('$value='.$value.";");
	return $value;
}

function buffmanage_run() {
	page_header("Buff management");
	global $session;
	$acctid = httpget("acctid");
	$buff = httpget("buff");
	$op = httpget("op");

	/* If for some reason this is called from another module, there will be no ambiguity. */
	if (!$op) {
		$op = "view";
	}

	addnav("Return to Bio", "bio.php?char=" . $acctid);
	addnav("Edit user", "user.php?op=edit&userid=" . $acctid);
	addnav("View bufflist", "runmodule.php?module=buffmanage&op=view&acctid=" . $acctid);

	switch($op) {
		case "view":
			$sql = "SELECT name, bufflist FROM " . db_prefix("accounts") . " WHERE acctid=" . $acctid;
			$result = db_query($sql);
			$row = db_fetch_assoc($result);
			$bufflist = unserialize($row['bufflist']);

			if (is_array($bufflist) && count($bufflist) > 0) {
				output("`&Buffs for %s:`0`n`n", $row['name']);
				foreach($bufflist as $name => $ofbuff) {
					foreach($bufflist[$name] as $key => $val) {
						if (is_array($val)) {//Name is an array, which is bad. Unarray it.
							$val = str_replace("%s", $val[1], $val[0]);
							$bufflist[$name][$key] = $val;//Make it stick.
						}
						if ($key == "name") {
							addnavheader("Remove buffs");
							addnav(array("`4Remove`0 %s`0", $val), "runmodule.php?module=buffmanage&acctid=" . $acctid . "&op=remove&buff=" . $name);
							addnavheader("Edit buffs");
							addnav(array("`^Edit`0 %s`0", $val), "runmodule.php?module=buffmanage&acctid=" . $acctid . "&op=edit&buff=" . $name);
						}
						output("`b%s`b: %s`0`n", $key, $val, true);//Can't figure out why 'true' is required o_o?
					}
					output_notl("`n");
				}
				$session['tempbufflist'] = $bufflist;//Hack?
			}
			else {
				output("%s `0currently has no buffs.", $row['name']);
			}
		break;

		case "remove":
			$bufflist = $session['tempbufflist'];
			output("Removing the buff '" . $bufflist[$buff]['name'] . "`0'. Debuglog generated.");

			if ($acctid == $session['user']['acctid']) {
				debuglog("stripped" . $bufflist[$buff]['name'] . " from self");
				strip_buff($buff);
			}
			else {
				debuglog("had buff " . $bufflist[$buff]['name'] . " removed", $acctid);
				unset($bufflist[$buff]);
				$newbufflist = ($bufflist < 1 ? '' : serialize($bufflist));

				$sql = "UPDATE " . db_prefix("accounts") . " SET bufflist = '" . $newbufflist . "' WHERE acctid = $acctid";
				db_query($sql);
			}
		break;

		case "edit":
			$bufflist = $session['tempbufflist'];
			$keys = array();
			$vals = array();

			foreach($bufflist[$buff] as $a => $b) {
				$keys[$a] = $a;
				$vals[$a] = $b;
			}

			rawoutput("<form action=\"runmodule.php?module=buffmanage&op=save&buff=" . $buff . "&acctid=" . $acctid . "\" method=\"post\">");
			require_once("lib/showform.php");
			showform($keys, $vals);
			rawoutput("</form>");
			addnav("", "runmodule.php?module=buffmanage&op=save&buff=" . $buff . "&acctid=" . $acctid);
		break;

		case "save":
			$bufflist = $session['tempbufflist'];
			$newbuff = httpallpost();

			/* Fix slashes */
			while (list($key, $val) = each($newbuff)) {
				if ($val > "") {
					$newbuff[$key] = stripslashes($val);
				}
			}

			debuglog("buff " . $bufflist[$buff]['name'] . " `0was edited", $acctid);
			output("Edited the buff %s`0. Debuglog generated.", $bufflist[$buff]['name']);

			if ($acctid == $session['user']['acctid']) {
				apply_buff($buff, $newbuff);
			}
			else {
				/* Fix <replacement>'s? */
				while (list($key, $val) = each($newbuff)) {
					if (strpos($val, '<') || strpos($val, '>')) {
						$newbuff[$key] = buffmanage_calc($val);
					}
				}

				$bufflist[$buff] = $newbuff;
				$newbufflist = serialize($bufflist);

				$sql = "UPDATE " . db_prefix("accounts") . " SET bufflist = '" . $newbufflist . "' WHERE acctid = $acctid";
				db_query($sql);
			}
		break;
	}

	require_once("lib/superusernav.php");
	superusernav();
	page_footer();
}

?>