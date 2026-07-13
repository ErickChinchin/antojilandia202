<?php
class UserData {
	public static $tablename = "user";
	public $id;
	public $name;
	public $lastname;
	public $username;
	public $email;
	public $password;
	public $image;
	public $is_active;
	public $is_admin;
	public $kind;
	public $branch_id;
	public $created_at;




	public function __construct(){
		$this->name = "";
		$this->lastname = "";
		$this->email = "";
		$this->image = "";
		$this->password = "";
		$this->kind = 0;
		$this->branch_id = null;
		$this->created_at = "NOW()";
	}

	public function add(){
		$sql = "insert into user (name,lastname,username,email,is_admin,kind,branch_id,password,created_at) ";
		$sql .= "values (".Executor::quote($this->name).",".Executor::quote($this->lastname).",".Executor::quote($this->username).",".Executor::quote($this->email).",".Executor::quote($this->is_admin).",".Executor::quote($this->kind).",". ($this->branch_id ? $this->branch_id : "NULL") . ",".Executor::quote($this->password).",$this->created_at)";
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

// partiendo de que ya tenemos creado un objecto UserData previamente utilizamos el contexto
	public function update(){
		$sql = "update ".self::$tablename." set name=".Executor::quote($this->name).",email=".Executor::quote($this->email).",username=".Executor::quote($this->username).",lastname=".Executor::quote($this->lastname).",is_active=".Executor::quote($this->is_active).",is_admin=".Executor::quote($this->is_admin).",kind=".Executor::quote($this->kind).",branch_id=" . ($this->branch_id ? $this->branch_id : "NULL") . " where id=$this->id";
		Executor::doit($sql);
	}

	public function update_passwd(){
		$sql = "update ".self::$tablename." set password=".Executor::quote($this->password)." where id=$this->id";
		Executor::doit($sql);
	}


	public static function getById($id){
		$sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new UserData());

	}

	public static function getByMail($mail){
		$sql = "select * from ".self::$tablename." where email=\"$mail\"";
		$query = Executor::doit($sql);
		return Model::one($query[0],new UserData());

	}


	public static function getAll(){
		$sql = "select * from ".self::$tablename;
		$query = Executor::doit($sql);
		return Model::many($query[0],new UserData());
	}


	public static function getLike($q){
		$sql = "select * from ".self::$tablename." where name like '%$q%'";
		$query = Executor::doit($sql);
		return Model::many($query[0],new UserData());

	}

	public function getBranch(){
		if($this->branch_id != null){
			return BranchData::getById($this->branch_id);
		}
		return null;
	}


}

