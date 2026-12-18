<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function nicecomments_dohook_private($hookname,$args){
	global $session;
	switch($hookname){
	case "commentary":
		$text = (string)($args['commentline'] ?? '');
		$his = translate_inline("his");
		$her = translate_inline("her");
		$o = ((int)($session['user']['sex'] ?? 0)?$her:$his);
		if (get_module_setting("do_emotes", "nicecomments")){
			$full_emotes = array(
				"hehe"=>":chuckles.",
				"haha"=>":laughs.",
				"lol"=>":laughs heartily!",
				"gtg"=>":needs to depart.",
				"bbiab"=>":will return momentarily.",
				"bbias"=>":will return momentarily.",
				"rot?fl"=>":plops right on the ground, laughing.",
				"lmao|rot?flmao"=>":laughs so hard, $o posterior falls off.",
				"wtf"=>":looks confused.",
			);
			$partial_emotes = array(
				"hehe"=>"That's funny",
				"haha"=>"That's funny",
				"bbl"=>"I'll be back later.",
				"omg"=>"Goodness!",
				"gtg"=>"I need to leave.",
				"wtf"=>"I'm confused",
				"omfg"=>"Wow!",
				"atm"=>"at the moment",
				"wb"=>"Welcome back",
				"omgwtf|wtfomg"=>"Oh my heavens!",
				"brb"=>"I'll be right back.",
				"bbias"=>"I'll be right back.",
				"bbiab"=>"I'll be right back.",
				"yom"=>"Ye Olde Mail",
				"motd"=>"Message of the Day",
				"dk"=>"dragon kill",
				"dks"=>"dragon kills",
				"ty"=>"thank you",
				"rng"=>"random number generator",
				"lvl"=>"level",
				"g2g"=>"got to go",
			);
			foreach ($full_emotes as $pattern=>$replacement){
				$text = nicecomments_replace("/^($pattern)(one|eleven|[.!1])*$/i",addcslashes($replacement,'\\$'),$text);
			}
			foreach ($partial_emotes as $pattern=>$replacement){
				$text = nicecomments_replace("/\\b($pattern)\\b/i",addcslashes("$replacement ",'\\$'),$text);
			}
		}
		if (get_module_setting("do_aol", "nicecomments")){
			$partial_emotes = array(
				"u"=>"you",
				"r"=>"are",
				"ur"=>"you are",
				"ru"=>"are you",
				"ne *1"=>"any one",
				"ne"=>"any",
				"(n[o0][o0]b|newb)"=>"new player",
				"a\\/?s\\/?l"=>"Tell me about yourself.",
				"(some?|sum) *(won|1)"=>"someone",
				"(som|sum)"=>"some",
				"wun"=>"one",
			);
			foreach ($partial_emotes as $pattern=>$replacement){
				$text = nicecomments_replace("/\\b($pattern)\\b/i",addcslashes("$replacement ",'\\$'),$text);
			}
		}
		if (get_module_setting("do_caps", "nicecomments")){
			//we don't force small caps on short text strings.
			if (strlen($text) > 5){
				//test to see if there are too many caps:
				$allletters = preg_replace("/[^a-zA-Z]/","",$text);
				$allcaps = preg_replace("/[a-z]/","",$allletters);
				if (strlen($allcaps) >= strlen($allletters)/2){
					//too many caps.
					$lowered = preg_replace_callback("/\\b([a-zA-Z0-9])([a-zA-Z0-9]*)\\b/",
						function ($m) { return $m[1].strtolower($m[2]); },$text);
					if ($lowered !== null) $text = $lowered;
				}
			}
		}
		// A line the game would refuse as too long (200 characters with its emote wrapper) is left as it was typed.
		$talk = (string)($args['commenttalk'] ?? 'says');
		$over = ($talk !== 'says') ? mb_strlen($talk, 'UTF-8') + 12 : 0;
		if (mb_strlen($text, 'UTF-8') + $over <= 200) $args['commentline'] = $text;
		break;
	}
	return $args;
}

/** preg_replace that keeps the text when the pattern cannot run. */
function nicecomments_replace($pattern,$replacement,$text){
	$new = preg_replace($pattern,$replacement,$text);
	return $new === null ? $text : $new;
}
