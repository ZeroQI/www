<?php

function translate($text)
{	switch ($text)
	{	case "":				$translated = "";					break;
		default:				$translated = $text;					break;
	}
	return $translated;
}

?>