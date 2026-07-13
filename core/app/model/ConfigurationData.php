<?php
class ConfigurationData {
	public static $tablename = "configuration";
	public $id;
	public $short;
	public $name;
	public $kind;
	public $val;
	public $created_at;



	public function __construct(){
		$this->name = "";
		$this->kind = "";
		$this->val = "";
		$this->short = "";
		$this->created_at = "NOW()";
	}

	public function add(){
		$sql = "insert into ".self::$tablename." (short,name,kind,val) ";
		$sql .= "values (".Executor::quote($this->short).",".Executor::quote($this->name).",".Executor::quote($this->kind).",".Executor::quote($this->val).")";
		Executor::doit($sql);
	}

	public static function delById($id){
		$sql = "delete from ".self::$tablename." where id=$id";
		Executor::doit($sql);
	}
	public function del(){
		$sql = "delete from ".self::$tablename." where id=$this->id";
		Executor::doit($sql);
	}

// partiendo de que ya tenemos creado un objecto ConfigurationData previamente utilizamos el contexto
	public function update(){
		$sql = "update ".self::$tablename." set val=".Executor::quote($this->val)." where id=$this->id";
		Executor::doit($sql);
	}

	public static function getById($id){
		$sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new ConfigurationData());
	}

	public static function getByMail($mail){
		$sql = "select * from ".self::$tablename." where email=".Executor::quote($mail);
		$query = Executor::doit($sql);
		return Model::many($query[0],new ConfigurationData());
	}


	public static function getAll(){
		$sql = "select * from ".self::$tablename;
		$query = Executor::doit($sql);
		return Model::many($query[0],new ConfigurationData());
	}


	public static function getLike($q){
		$sql = "select * from ".self::$tablename." where name like '%$q%'";
		$query = Executor::doit($sql);
		return Model::many($query[0],new ConfigurationData());
	}

	public static function getByShort($short){
		$sql = "select * from ".self::$tablename." where short=".Executor::quote($short);
		$query = Executor::doit($sql);
		return Model::one($query[0],new ConfigurationData());
	}

}

