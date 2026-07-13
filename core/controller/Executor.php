<?php

class Executor {

	public static function doit($sql){
		$con = Database::getCon();
		if(Core::$debug_sql){
			print "<pre>".$sql."</pre>";
		}
		return array($con->query($sql),$con->insert_id);
	}

	public static function quote($value){
		$con = Database::getCon();
		if(is_null($value)){
			return "NULL";
		}
		if(is_numeric($value) && !is_string($value)){
			return $value;
		}
		return "'".$con->real_escape_string($value)."'";
	}
}
