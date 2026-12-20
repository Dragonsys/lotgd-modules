<?php
	//add a diffent trading post to each village
	$town = $session['user']['location'];
	tlschema($args['schemas']['marketnav']);
    addnav($args['marketnav']);
    tlschema();
	addnav(array("%s Trading Post",$town),"runmodule.php?module=trading");
?>