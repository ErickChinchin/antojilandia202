<?php
function il_autoload($modelname){
	if(Model::exists($modelname)){
		include Model::getFullpath($modelname);
	}
}
spl_autoload_register("il_autoload");