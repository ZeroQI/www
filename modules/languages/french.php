<?php

function translate($text)
{	switch ( strtolower($text) )
	{
		case "add":				$translated = "ajouter";				break;
		case "remove":				$translated = "supprimer";				break;
		case "update":				$translated = "modifier";				break;
		default:				$translated = $text."[Not translated]";			break;
	}
	if ( !( $text==strtolower($text) ) )
	{	if ( $text==ucfirst($text) )		$translated = ucfirst($translated);
		if ( $text==strtoupper($text) )		$translated = strtoupper($translated);
	}
	return $translated;
}

?>