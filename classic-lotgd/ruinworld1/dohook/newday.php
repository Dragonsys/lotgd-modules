<?php
	global $session;
	$allprefs=unserialize(get_module_pref('allprefs'));
	if ($allprefs['purchased']==1){
		output("`n`4You pick up your %s`4 and get ready to face the day. You suddenly notice that you're out of ammo! This weapon is useless!",$session['user']['weapon']);
		if (get_module_setting("weaplose")==1){
			$ndweapon=get_module_setting("ndweapon");
			output("`\$You remember that you had to leave your old weapon behind in the %s shop and now you've got to resort to your `0trusty %s`\$.`n",get_module_setting("shopname"),$ndweapon);
			$session['user']['attack']-=$session['user']['weapondmg'];
			$session['user']['weapon']=$ndweapon;
			$session['user']['weaponvalue']=0;
			$session['user']['weapondmg'] = 0;
		}else{
			$oldweapon=$allprefs['oldweapon'];
			output("`@Luckily you held onto your %s`@!`n",$oldweapon);
			$session['user']['weapon']=$oldweapon;
		}
		$allprefs['hearprice']=0;
		$allprefs['purchased']=0;
		$allprefs['weaponbuy']=0;
		$allprefs['practice']=0;
		set_module_pref('allprefs',serialize($allprefs));
		apply_buff("gunbuff", array());
	}
?>