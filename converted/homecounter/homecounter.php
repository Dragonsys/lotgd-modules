<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }

function homecounter_getmoduleinfo(){
	$info = array(
	    "name"=>"Homecounter",
		"version"=>"2.0.1",
		"author"=>"Oliver Brendel<br>Converted by Eric Baugh",
		"category"=>"Administrative",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/homecounter/homecounter.zip",
		"settings"=>array(
		"Homecounter - Preferences,title",
		"year"=>"Year of the event,int,2005,3000|2006",
		"month"=>"Month of the event,int,1,12|7",
		"day"=>"Day of the event,int,1,31|14",
		"Time is 24h a day,note",
		"hour"=>"Hour of the event,int,0,24|18",
		"minute"=>"Minute of the event,int,0,60|6",
		"second"=>"Second of the event,int,0,60|24",
		"You may use colours and the like in this text (leave empty if you don't want to display the counter),note",
		"Text"=>"What text should be shown?,text|Judgement day is in",
		"Leave this empty if you want to have 0 years 0 month...etc... shown,note",
		"Overtext"=>"What text should be shown when the time is over (no colours),text|YES... JUDGEMENT DAY!!!",
		"Now replace the tags for years-months-etc according to your language or just for fun (singular),note",
		"nameyear"=>"What is the name for year,text|year",
		"namemonth"=>"What is the name for month,text|month",
		"nameday"=>"What is the name for day,text|day",
		"namehour"=>"What is the name for hour,text|hour",
		"nameminute"=>"What is the name for minute,text|minute",
		"namesecond"=>"What is the name for second,text|second",
		"...and now plural,note",
		"pnameyear"=>"What is the name for years,text|years",
		"pnamemonth"=>"What is the name for months,text|months",
		"pnameday"=>"What is the name for days,text|days",
		"pnamehour"=>"What is the name for hours,text|hours",
		"pnameminute"=>"What is the name for minutes,text|minutes",
		"pnamesecond"=>"What is the name for seconds,text|seconds",
		"seperator"=>"What word will seperate the last part (usually 'and'),text|and",
		"Check here what values you want to show,note",
		"showyear"=>"Show the year?,bool|1",
		"showmonth"=>"Show the month?,bool|1",
		"showday"=>"Show the day?,bool|1",
		"showhour"=>"Show the hour?,bool|1",
		"showminute"=>"Show the minute?,bool|1",
		"showsecond"=>"Show the second?,bool|1",
		),
		);
    return $info;
}

function homecounter_install(){
	module_addhook("index");
	if (is_module_active("Homecounter")) output_notl("`c`b`$ Module Homecounter updated`b`c`n`n");

	return true;
}

function homecounter_uninstall()
{
  output ("Thank you for using!`n`n");

  return true;
}

/**
 * The time left until the event as text, worked out on the server when the page is built (the original counted down
 * live in JavaScript, which the game's Content Security Policy blocks). The event time is read in the server's time
 * zone. A date that does not exist (day 31 of a 30-day month, hour 24) rolls over as the original's JavaScript Date did.
 *
 * @return string "" when no unit is shown, else e.g. "1 year, 2 months, 3 days, 4 hours, 5 minutes and 06 seconds";
 *                the time-over text (or all zeros, when that is empty) once the event has passed
 */
function homecounter_remaining(): string {
	$now = new DateTimeImmutable('now');
	$target = $now->setDate((int)get_module_setting("year"), (int)get_module_setting("month"), (int)get_module_setting("day"))
		->setTime((int)get_module_setting("hour"), (int)get_module_setting("minute"), (int)get_module_setting("second"));
	$over = $now >= $target;
	if ($over && (string)get_module_setting("Overtext") !== "") {
		return (string)get_module_setting("Overtext");
	}
	$diff = $over ? null : $now->diff($target);
	$parts = array();
	foreach (array("year"=>"y", "month"=>"m", "day"=>"d", "hour"=>"h", "minute"=>"i", "second"=>"s") as $unit => $field) {
		if (!get_module_setting("show".$unit)) continue;
		$n = $diff === null ? 0 : (int)$diff->$field;
		// Seconds are always two digits, as in the original.
		$shown = $unit === "second" ? sprintf("%02d", $n) : (string)$n;
		$parts[] = $shown . " " . get_module_setting(($n === 1 ? "name" : "pname").$unit);
	}
	if (count($parts) > 1) {
		$last = array_pop($parts);
		return implode(", ", $parts) . " " . get_module_setting("seperator") . " " . $last;
	}
	return implode(", ", $parts);
}

function homecounter_dohook($hookname, $args){
	switch ($hookname)
	{
	case "index":
		$text=(string)get_module_setting("Text");
		if ($text === "") break;
		output_notl("%s %s`0`n", $text, homecounter_remaining());
		break;
	}
	return $args;
}

function homecounter_run(){
}
