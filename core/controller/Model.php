<?php
// 10 de Octubre del 2014
// Model.php
// @brief agrego la clase Model para reducir las lineas de los modelos

class Model {

	public static function exists($modelname){
		return file_exists(self::getFullpath($modelname));
	}

	public static function getFullpath($modelname){
		return Core::$root."core/app/model/".$modelname.".php";
	}

	public static function many($query, $aclass){
		$array = array();
		while($r = $query->fetch_array()){
			$cnt = 0;
			$array[] = new $aclass;
			foreach ($r as $key => $v) {
				if($cnt++ % 2 == 1){
					$array[count($array)-1]->$key = $v;
				}
			}
		}
		return $array;
	}

	public static function one($query, $aclass){
		$found = null;
		while($r = $query->fetch_array()){
			$found = new $aclass;
			$cnt = 0;
			foreach ($r as $key => $v) {
				if($cnt++ % 2 == 1){
					$found->$key = $v;
				}
			}
			break;
		}
		return $found;
	}

}