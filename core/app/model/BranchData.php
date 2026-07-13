<?php
class BranchData {
	public static $tablename = "branch";
	public $id;
	public $name;
	public $address;
	public $phone;
	public $is_active;
	public $created_at;

	public function __construct(){
		$this->name = "";
		$this->address = "";
		$this->phone = "";
		$this->is_active = 1;
		$this->created_at = "NOW()";
	}

	public function add(){
		$sql = "insert into ".self::$tablename." (name,address,phone,is_active,created_at) ";
		$sql .= "values (".Executor::quote($this->name).",".Executor::quote($this->address).",".Executor::quote($this->phone).",$this->is_active,$this->created_at)";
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

	public function update(){
		$sql = "update ".self::$tablename." set name=".Executor::quote($this->name).",address=".Executor::quote($this->address).",phone=".Executor::quote($this->phone).",is_active=$this->is_active where id=$this->id";
		Executor::doit($sql);
	}

	public static function getById($id){
		$sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new BranchData());
	}

	public static function getAll(){
		$sql = "select * from ".self::$tablename." order by created_at desc";
		$query = Executor::doit($sql);
		return Model::many($query[0],new BranchData());
	}

	public static function getAllActive(){
		$sql = "select * from ".self::$tablename." where is_active=1 order by name asc";
		$query = Executor::doit($sql);
		return Model::many($query[0],new BranchData());
	}

	public static function getLike($q){
		$sql = "select * from ".self::$tablename." where name like '%$q%'";
		$query = Executor::doit($sql);
		return Model::many($query[0],new BranchData());
	}
}
