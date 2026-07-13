<?php
class PersonData {
	public static $tablename = "person";
	public $id;
	public $image;
	public $name;
	public $lastname;
	public $dni;
	public $ruc;
	public $company;
	public $address1;
	public $address2;
	public $phone1;
	public $phone2;
	public $email1;
	public $email2;
	public $kind;
	public $created_at;


	public function __construct(){
		$this->name = "";
		$this->lastname = "";
		$this->dni = "";
		$this->ruc = "";
		$this->company = "";
		$this->email1 = "";
		$this->image = "";
		$this->created_at = "NOW()";
	}

	public function add_client(){
		$sql = "insert into person (name,lastname,dni,address1,email1,phone1,kind,created_at) ";
		$sql .= "values (".Executor::quote($this->name).",".Executor::quote($this->lastname).",".Executor::quote($this->dni).",".Executor::quote($this->address1).",".Executor::quote($this->email1).",".Executor::quote($this->phone1).",1,$this->created_at)";;
		$r = Executor::doit($sql);
		return $r[1];
	}

	public function add_provider(){
		$sql = "insert into person (name,lastname,ruc,company,address1,email1,phone1,kind,created_at) ";
		$sql .= "values (".Executor::quote($this->name).",".Executor::quote($this->lastname).",".Executor::quote($this->ruc).",".Executor::quote($this->company).",".Executor::quote($this->address1).",".Executor::quote($this->email1).",".Executor::quote($this->phone1).",2,$this->created_at)";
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

// partiendo de que ya tenemos creado un objecto PersonData previamente utilizamos el contexto
	public function update(){
		$sql = "update ".self::$tablename." set name=".Executor::quote($this->name).",email1=".Executor::quote($this->email1).",address1=".Executor::quote($this->address1).",lastname=".Executor::quote($this->lastname).",phone1=".Executor::quote($this->phone1)." where id=$this->id";
		Executor::doit($sql);
	}

	public function update_client(){
		$sql = "update ".self::$tablename." set name=".Executor::quote($this->name).",dni=".Executor::quote($this->dni).",email1=".Executor::quote($this->email1).",address1=".Executor::quote($this->address1).",lastname=".Executor::quote($this->lastname).",phone1=".Executor::quote($this->phone1)." where id=$this->id";
		Executor::doit($sql);
	}

	public function update_provider(){
		$sql = "update ".self::$tablename." set name=".Executor::quote($this->name).",ruc=".Executor::quote($this->ruc).",company=".Executor::quote($this->company).",email1=".Executor::quote($this->email1).",address1=".Executor::quote($this->address1).",lastname=".Executor::quote($this->lastname).",phone1=".Executor::quote($this->phone1)." where id=$this->id";
		Executor::doit($sql);
	}

	public function update_passwd(){
		$sql = "update ".self::$tablename." set password=".Executor::quote($this->password)." where id=$this->id";
		Executor::doit($sql);
	}


	public static function getById($id){
		$sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new PersonData());
	}



	public static function getAll(){
		$sql = "select * from ".self::$tablename;
		$query = Executor::doit($sql);
		return Model::many($query[0],new PersonData());
	}

	public static function getClients(){
		$sql = "select * from ".self::$tablename." where kind=1 order by name,lastname";
		$query = Executor::doit($sql);
		return Model::many($query[0],new PersonData());
	}


	public static function getAllActive(){
		$sql = "select * from ".self::$tablename." where kind=1 order by name,lastname";
		$query = Executor::doit($sql);
		return Model::many($query[0],new PersonData());
	}


	public static function getProviders(){
		$sql = "select * from ".self::$tablename." where kind=2 order by name,lastname";
		$query = Executor::doit($sql);
		return Model::many($query[0],new PersonData());
	}

public static function getLike($q){
		$sql = "select * from ".self::$tablename." where name like '%$q%' or dni like '%$q%'";
		$query = Executor::doit($sql);
		return Model::many($query[0],new PersonData());
	}

	public static function getClientsByDni($dni){
		$sql = "select * from ".self::$tablename." where kind=1 and dni like '%$dni%' order by name,lastname";
		$query = Executor::doit($sql);
		return Model::many($query[0],new PersonData());
	}

	public static function getProvidersByRuc($ruc){
		$sql = "select * from ".self::$tablename." where kind=2 and ruc like '%$ruc%' order by name,lastname";
		$query = Executor::doit($sql);
		return Model::many($query[0],new PersonData());
	}

  }

