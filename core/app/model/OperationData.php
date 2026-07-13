<?php
class OperationData {
	public static $tablename = "operation";
	public $id;
	public $product_id;
	public $q;
	public $operation_type_id;
	public $sell_id;
	public $created_at;
	public $branch_id;

	public function __construct(){
		$this->product_id = "";
		$this->q = "";
		$this->operation_type_id = "";
		$this->branch_id = null;
		$this->created_at = "NOW()";
	}

	public function getBranch(){
		if($this->branch_id != null){
			return BranchData::getById($this->branch_id);
		}
		return null;
	}

	public function add(){
		$sql = "insert into ".self::$tablename." (product_id,q,operation_type_id,sell_id,branch_id,created_at) ";
		$sql .= "values (".Executor::quote($this->product_id).",".Executor::quote($this->q).",$this->operation_type_id,".($this->sell_id ? $this->sell_id : "NULL").",".($this->branch_id ? $this->branch_id : "NULL").",$this->created_at)";
		return Executor::doit($sql);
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
		$sql = "update ".self::$tablename." set product_id=".Executor::quote($this->product_id).",q=".Executor::quote($this->q)." where id=$this->id";
		Executor::doit($sql);
	}

	public static function getById($id){
		$sql = "select * from ".self::$tablename." where id=$id";
		$query = Executor::doit($sql);
		return Model::one($query[0],new OperationData());
	}

	public static function getAll(){
		$sql = "select * from ".self::$tablename;
		$query = Executor::doit($sql);
		return Model::many($query[0],new OperationData());
	}

	public function getProduct(){ return ProductData::getById($this->product_id); }
	public function getOperationtype(){ return OperationTypeData::getById($this->operation_type_id); }

	public static function getQYesF($product_id, $branch_id = null){
		$q = 0;
		$operations = self::getAllByProductId($product_id, $branch_id);
		$input_id = OperationTypeData::getByName("entrada")->id;
		$output_id = OperationTypeData::getByName("salida")->id;
		foreach($operations as $operation){
			if($operation->operation_type_id == $input_id){
				$q += $operation->q;
			} elseif($operation->operation_type_id == $output_id){
				$q -= $operation->q;
			}
		}
		return $q;
	}

	public static function getAllByProductId($product_id, $branch_id = null){
		$sql = "select * from ".self::$tablename." where product_id=$product_id";
		if($branch_id != null){
			$sql .= " and branch_id=$branch_id";
		}
		$sql .= " order by created_at desc";
		$query = Executor::doit($sql);
		return Model::many($query[0],new OperationData());
	}

	public static function getAllProductsBySellId($sell_id){
		$sql = "select * from ".self::$tablename." where sell_id=$sell_id order by created_at desc";
		$query = Executor::doit($sql);
		return Model::many($query[0],new OperationData());
	}

	public static function getOutputQYesF($product_id, $branch_id = null){
		$q = 0;
		$operations = self::getOutputByProductId($product_id, $branch_id);
		foreach($operations as $operation){
			$q += $operation->q;
		}
		return $q;
	}

	public static function getInputQYesF($product_id, $branch_id = null){
		$q = 0;
		$operations = self::getInputByProductId($product_id, $branch_id);
		foreach($operations as $operation){
			$q += $operation->q;
		}
		return $q;
	}

	public static function getOutputByProductId($product_id, $branch_id = null){
		$sql = "select * from ".self::$tablename." where product_id=$product_id and operation_type_id=2";
		if($branch_id != null){
			$sql .= " and branch_id=$branch_id";
		}
		$sql .= " order by created_at desc";
		$query = Executor::doit($sql);
		return Model::many($query[0],new OperationData());
	}

	public static function getInputByProductId($product_id, $branch_id = null){
		$sql = "select * from ".self::$tablename." where product_id=$product_id and operation_type_id=1";
		if($branch_id != null){
			$sql .= " and branch_id=$branch_id";
		}
		$sql .= " order by created_at desc";
		$query = Executor::doit($sql);
		return Model::many($query[0],new OperationData());
	}

	public static function getAllByDateOfficial($start, $end, $branch_id = null){
		$sql = "select * from ".self::$tablename." where date(created_at) >= \"$start\" and date(created_at) <= \"$end\"";
		if($branch_id != null){
			$sql .= " and branch_id=$branch_id";
		}
		$sql .= " order by created_at desc";
		$query = Executor::doit($sql);
		return Model::many($query[0],new OperationData());
	}

	public static function getAllByDateOfficialBP($product, $start, $end, $branch_id = null){
		$sql = "select * from ".self::$tablename." where date(created_at) >= \"$start\" and date(created_at) <= \"$end\" and product_id=$product";
		if($branch_id != null){
			$sql .= " and branch_id=$branch_id";
		}
		$sql .= " order by created_at desc";
		$query = Executor::doit($sql);
		return Model::many($query[0],new OperationData());
	}
}