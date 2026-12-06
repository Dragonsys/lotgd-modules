<?php
function display_table ($title, $sql, $none = false, $foot = false, $data_header = false, $tag = false, $translate = false){
	global $session, $from, $to, $page, $playersperpage, $totalplayers;
	
	$title = translate_inline($title);
	if ($foot !== false)
		$foot = translate_inline($foot);
	if ($none !== false)
		$none = translate_inline($none); else
		$none = translate_inline("No players found.");
	if ($data_header !== false) {
		$data_header = translate_inline($data_header);
		reset($data_header);
	}
	if ($tag !== false)
		$tag = translate_inline($tag);
	$rank = translate_inline("Rank");
	$name = translate_inline("Name");
	
	if ($totalplayers > $playersperpage) {
		output("`c`b`^%s`0`b `7(Page %s: %s-%s of %s)`0`c`n", $title, $page, $from, $to, $totalplayers);
	} else {
		output("`c`b`^%s`0`b`c`n", $title);
	}
	rawoutput("<table cellspacing='0' cellpadding='2' align='center'>");
	rawoutput("<tr class='trhead'>");
	output_notl("<td>`b$rank`b</td><td>`b$name`b</td>", true);
	if ($data_header !== false) {
		for ($i = 0; $i < count($data_header); $i ++) {
			output_notl("<td>`b{$data_header[$i]}`b</td>", true);
		}
	}
	$result = db_query($sql);
	if (db_num_rows($result) == 0) {
		$size = ($data_header === false) ? 2 : 2 + count($data_header);
		output_notl("<tr class='trlight'><td colspan='$size' align='center'>`&$none`0</td></tr>", true);
	} else {
		$i = - 1;
		while ($row = db_fetch_assoc($result)) {
			$i ++;
			if ($row['name'] == $session['user']['name']) {
				rawoutput("<tr class='hilight'>");
			} else {
				rawoutput("<tr class='" . ($i % 2 ? "trlight" : "trdark") . "'>");
			}
			output_notl("<td>%s</td><td>`&%s`0</td>", ($i + $from), $row['name'], true);
			if ($data_header !== false) {
				for ($j = 0; $j < count($data_header); $j ++) {
					$id = "data" . ($j + 1);
					$val = $row[$id];
					if (isset($translate[$id]) && $translate[$id] == 1 && ! is_numeric($val)) {
						$val = translate_inline($val);
					}
					if ($tag !== false)
						$val = $val . " " . $tag[$j];
					output_notl("<td align='right'>%s</td>", $val, true);
				}
			}
			rawoutput("</tr>");
		}
	}
	rawoutput("</table>");
	if ($foot !== false)
		output_notl("`n`c%s`c", $foot);
}
?>