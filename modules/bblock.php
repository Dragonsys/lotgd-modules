<?php
/*	Version Info:
	1.0	-	Official release on 8th April 2005
	1.1	-	9th April 2005
			After hearing from first occurences, where Brendan met his new nemesis, I decided to
			inform admins that they have been visited
	1.5	-	Same Day
			After reciveing information about a second IP address seeming to be Brendan, I updated
			the module to block more than one IP or ID at a time.,
			Also other permanently blocked players will get their message!
*/

function bblock_getmoduleinfo(){
    $info = array(
        "name"=>"Brendan Blocker",
        "author"=>"Christian Rutsch",
        "version"=>"1.5",
        "category"=>"Administrative",
        "download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1245",
        "allowanonymous" => 1,
        "settings" => array(
            "Brendan Blocker - Brendan´s Infos, title",
            "brendan_ip" => "Brendan's IP addresses (seperated by semicolons), |195.173.16.65;107.74.19.172;212.250.7.20;213.171.218.186;213.171.218.220;71.130.198.95;72.8.109.226;72.36.201.226;217.160.230.180;212.219.249.5;",
            "brendan_id" => "Brendan's IDs (seperated by semicolons), |2d81f1f8ce5646e48de29abcff7d1ce3",
            "Brendan Blocker - Admin Settings, title",
            "notify" => "Notify server admin about Brendan having been there?, bool|1",
            "<br><br>, note",
            "permabans" => "Also block permanently blocked players?, bool|1",
            "This will only affect ID bans or bans where the IP exactly matched the banned IP (not filters!), note",
        ),
    );
    return $info;
}

function bblock_install(){
    module_addhook("index");
    return true;
}

function bblock_uninstall(){
    return true;
}

function bblock_dohook($hookname, $args){
    global $session;
    define("ALLOW_ANONYMOUS",true);

    switch($hookname) {
        case "index":
        	$ip = get_module_setting("brendan_ip");
        	$ips = explode(";", $ips);
        	$id = get_module_setting("brendan_id");
        	$ids = explode(";", $ids);
        	$isthere = (int)in_array($session['user']['lastip'], $ips) + (int)in_array($session['user']['uniqueid'], $ids);
        	if ($isthere > 0)
        		redirect("runmodule.php?module=bblock&brendan=yes");
        	$count = db_num_rows(db_query("SELECT * FROM ".db_prefix("bans")." WHERE (uniqueid = '{$session['user']['uniqueid']}' OR ipfilter = '{$session['user']['lastip']}') AND banexpire = '0000-00-00 00:00'"));
        	if (get_module_setting("permabans") && $count > 0)
        		redirect("runmodule.php?module=bblock&brendan=no");
            break;
    }
    return $args;
}

function bblock_run() {
	global $session;
	define("ALLOW_ANONYMOUS",true);

	page_header("Get a life, kid!");

	rawoutput("<font size='+7'>");

	if (httpget('brendan') == 'yes') {
		output("Brendan, GET A LIFE!!!");
		if ((bool)get_module_setting("notify") === true)
			mail(getsetting("gameadminemail","postmaster@localhost.com"),"Brendan has been there!", "Just at this very moment, Brendan is getting very upset, because we did not let him use our site!");
	} else {
		output("You have been permanently banned from this site!");
		if ((bool)get_module_setting("notify") === true)
			mail(getsetting("gameadminemail","postmaster@localhost.com"),"A permanently blocked user has been there!", "Just at this very moment, one user is getting very upset, because we did not let him use our site!");
	}
	rawoutput("</font>");

	page_footer();
}
?>