<?php
class OperationTypeData {
	public static $tablename = "operation_type";
	public $id;
	public $name;


	public function __construct(){
		$this->name = "";
	}

	public function add(){
		$sql = "insert into ".self::$tablename." (name) ";
		$sql .= "values (".Executor::quote($this->name).")";;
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


	public static function getById($id){
		 $sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new OperationTypeData());
	}

	public static function getByName($name){
		 $sql = "select * from ".self::$tablename." where name=".Executor::quote($name);
		$query = Executor::doit($sql);
		return Model::one($query[0],new OperationTypeData());
	}


	public static function getAll(){
		$sql = "select * from ".self::$tablename." order by created_at desc";
		$query = Executor::doit($sql);
		return Model::many($query[0],new OperationTypeData());
	}


}

