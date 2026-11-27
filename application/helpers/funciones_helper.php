<?php
function path()
{
 	$url = & get_instance();
	return $url->config->item('base_url');
}

function active($a)
	{

		if(substr_count($_SERVER['REQUEST_URI'], $a) > 0)
		{
			return ' active';
		}
	}

function base(){
	$ci =& get_instance();
	return $ci->config->item('base_url');
}

function suffix(){
	$ci =& get_instance();
	return $ci->config->item('url_suffix');
}
?>
