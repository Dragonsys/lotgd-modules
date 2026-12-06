<?php

function book_fairies_getmoduleinfo(){
	$info = array(
		"name"=>"Fairies (Book)",
		"author"=>"Script by WebPixie. Author: Aelia",
		"version"=>"1.0",
		"category"=>"Library",
		"download"=>"",
		"requires"=>array(
			"cryingfairy"=>"Crying Fairy by Aelia",
			"library"=>"Library by Chris Vorndran",
		),
	);
	return $info;
}

function book_fairies_install(){
	module_addhook("library");
	return true;
}

function book_fairies_uninstall(){
	return true;
}

function book_fairies_dohook($hookname, $args){
	global $session;
	switch($hookname){
		case "library":
			if (get_module_pref("agreed","cryingfairy")>0) {
				addnav("Book Shelf");
				addnav("All About Fairies", "runmodule.php?module=book_fairies&op=start");
			}
		break;
		}
	return $args;
}

function book_fairies_run(){
	global $session;
	$op = httpget('op');
	page_header("Town Library");
	output("`%`c`bAll About Fairies`b`c`n");

	switch ($op){
	case "start":
		output("`%`bIntroduction`b`n");
		output("`5So you want to know more about fairies?  This book will help you learn how to recognize, interact, and respond to fairies appearing in your local municipality.");
		output("`n`nPerhaps the most important thing to know about fairies is that they are NOT cute and cuddly.  Please read this carefully:  If you ever encounter a fairy, do not run up to her and squeeze and hug her.");
		output("The author, publishers, and editors of this book are resolved of all responsibility for your pain, dismemberment, and general loss of life if you do this.");
		output("`n`nFairies are a unique species of magical creatures.  There are several races of fairies that can be distinguished by their wing types.");
		output("`n`nThe following are general descriptions of the Races of Fairies:");
		output("`n`n`@1.  Woodland Fairy: Friendly and focused on the protection of nature.  Wings:  Dragonfly");
		output("`n`%2.  Mountain Fairy:  Usually a tougher stock of fairies, they can be short tempered.  Wings: Bat");
		output("`n`#3.  Water Fairy:  Very shy and skittish.  They are rarely seen.  Wings: Swan");
		output("`n`\$4.  Fire Fairy:  Extremely aggressive and dangerous.  They are almost never seen around humans.  Wings: Spanned Reptile Scales");
		output("`n`^5.  Plains Fairy: Strange and elusive, but endearing and sweet.  Wings: Butterfly");
		output("`n`n`5Become familiar with your fairies.  If you take the wrong approach with a fairy, you may find yourself facing some very powerful magic.");
	break;
	case "1":
		output("`%`bMagic`b`n");
		output("`5Fairy magic is widely recognized as the strongest natural magic. The spells that fairies weave are not written in books; and in fact fairies do not necessarily specialize in magic as humans do in the case of Magic Users, Illusionists, and Mages.");
		output("This can make fairies particularly intimidating for they all have great powers that are not widely understood.  From time to time, fairies will create devices to assist in their spell casting.");
		output("Being in tune with nature, Fairies tend to recognize the natural powers of the elements, including the inherent powers found in `qwood`5, `)stone`5, `!water`5, `&earth metals`5, `#crystals`5, and `^sand`5.");
	break;
	case "2":
		output("`%`bDevelopment`b`n");
		output("`5The full life cycle of fairies is not completely understood.  They do not reproduce by standard mammalian methods.  Instead, it is believed that they are an incarnation of the life forces they are surrounded by.");
		output("There is some evidence that a fairy's life begins as a concentrated point of light called a `&Wisp`5.  Collections of these pre-matter fairies are seen in the forest as `&'Will o' Wisps'`5.  They can be mischievous but are clearly weak compared to a materialized fairy.");
		output("Since most `&Wisps`5 grow in their natural surroundings, they tend to embody the wild nature of their habitat.  Imprinting can occur when a `&Wisp`5 is raised by a sentient being.  This is rarely seen and has not been verified by any dependable source.");
		output("`n`nThe `&Wisp`5 will transition to a `%Young Fairy`5 as the environment allows.  Strong, healthy environments tend to create fast-growing groups of fairies.  Habitats that have been damaged cause the retardation of fairy growth.");
		output("Theoretically, a `&Wisp`5 bonded to a sentient being would mirror this development; hence a strong `&wisp`5 would develop from a strong individual; a weak `&wisp`5 from a weak individual.");
		output("`n`nFairies continue to grow and develop through adolescence and  and adulthood according to their environment.");
		output("`n`nThe life expectancy of a fairy is unknown.  The only reported case of a non-combat related ending of the life of a fairy resulted not in the death of the fairy but instead the reversion into the `&wisp`5 form.");
	break;
	case "3":
		output("`%`bAlignment`b`n");
		output("`5As hinted in earlier chapters, a fairy's power is closely tied to its environment. Harsh and difficult environments lead to groups of equally unpleasant fairies.");
		output("`5`n`nSince fairies have the ability to imprint on sentient beings, there is growing theory about the relationship between fairies and alignment.");
		output("`5`n`nIn cases of unexplained acts of evil, eye witness reports have documented the appearance of `)Dark Fairies`5.  All races of fairies have the predisposition to `\$Evil`5, but conversely there is solid evidence of their ability to be `@Good`5.");
		output("`5`n`nOnce a fairy travels down a path of good or evil, their powers can become bound to this base alignment.  A `)Dark Fairy`5 that is imprinted on an individual who is turning `@Good`5 will become weaker and weaker until their owner returns to the fairy's base alignment.");
		output("`5`n`nPowerful fairies practicing good will be bound to the most `@saintly`5 of individuals.  The `)Dark Fairies`5 with the greatest potential to harm will be found with the greatest `\$evil-doers`5 in the land.");
		break;
	}
	addnav("Return Book to Shelf","runmodule.php?module=library&op=shelves");
	addnav("Chapters");
	addnav("Introduction","runmodule.php?module=book_fairies&op=start");
	addnav("Magic","runmodule.php?module=book_fairies&op=1");
	addnav("Development","runmodule.php?module=book_fairies&op=2");
	addnav("Alignment","runmodule.php?module=book_fairies&op=3");	    
	page_footer();
}
?>