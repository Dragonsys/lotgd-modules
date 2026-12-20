<?php
function ruinworld2_sendfl(){
	global $session;
	$allprefs=unserialize(get_module_pref('allprefs'));
	output("`#`c`bFlowers`c`b`n`3");
	$who = httpget('who');
	if ($who==""){
		output("`nWho will receive the flower?`n`n");
		$subop = httpget('subop');
		if ($subop!="search"){
			$search = translate_inline("Search");
			rawoutput("<form action='runmodule.php?module=ruinworld2&op=sendfl&subop=search' method='POST'><input name='name' id='name'><input type='submit' class='button' value='$search'></form>");
			addnav("","runmodule.php?module=ruinworld2&op=sendfl&subop=search");
			addnav("Search","runmodule.php?module=ruinworld2&op=sendfl");
			rawoutput("<script language='JavaScript'>document.getElementById('name').focus();</script>");
		}else{
			addnav("Search Again","runmodule.php?module=ruinworld2&op=sendfl");
			$search = "%";
			$name = httppost('name');
			for ($i=0;$i<strlen($name);$i++){
				$search.=substr($name,$i,1)."%";
			}
			$sql = "SELECT name,level,login FROM " . db_prefix("accounts") . " WHERE (locked=0 AND name LIKE '$search') ORDER BY level DESC";
			$result = db_query($sql);
			$max = db_num_rows($result);
			if ($max > 100) {
				output("`n`nPlease choose from this list of names:");
				$max = 100;
			}
			$n = translate_inline("");
			rawoutput("<table border=0 cellpadding=0><tr><td>$n</td></tr>");
			for ($i=0;$i<$max;$i++){
				$row = db_fetch_assoc($result);
				rawoutput("<tr><td><a href='runmodule.php?module=ruinworld2&op=sendfl&who=".rawurlencode($row['login'])."'>");
				output_notl("%s", $row['name']);
				rawoutput("</a></td></tr>");
				addnav("","runmodule.php?module=ruinworld2&op=sendfl&who=".rawurlencode($row['login']));
			}
		rawoutput("</table>");
		}
	}else{
		$sql = "SELECT name,acctid FROM " . db_prefix("accounts") . " WHERE login='$who'";
		$result = db_query($sql);
		if (db_num_rows($result)>0){
			$row = db_fetch_assoc($result);
			$id = $row['acctid'];
			$name = $row['name'];
			addnav("Continue","runmodule.php?module=ruinworld2&op=exit");
			if ($name==$session['user']['name']) output("Well, that's cute.  You've decided to send yourself a flower!");
			else output("You decide to send your flower to %s`3. That was very nice of you!",$name);
			require_once("lib/systemmail.php");
			$subj = sprintf("`5A `#Gift`5 from the World of Dinosaurs");
			$body = sprintf("`^Dear %s`^,`n`n`3You have received a beautiful and `#exotic `5f`2l`5o`2w`5e`2r`3 from `^%s`3. May it bring you adventure and luck!",$name,$session['user']['name']);
			systemmail($id,$subj,$body);
		}else{
			output("There is nobody with that name.");
        }
	}
}
?>