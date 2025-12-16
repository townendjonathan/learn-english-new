<?php
class Model {
	
	protected $db = null;
	protected $dbConn = array();
	
	public $id = null;
	
	public $created_at = null;
    public $updated_at = null;
	public $deleted_at = null;
	
	
	public function __construct($row = null)
	{
		if(is_array($row))
		{
			$this->populateFromRow($row);
		}
	}
	
	public function displayRelatesTo($relates_to)
	{
	    if(isset(self::$relate_display[$relates_to]))
	    {
	        return $relate_display[$relates_to]; 
	    }
	    return '';
	}
	
	protected function populateFromRow($row)
	{
		foreach($row as $key => $field)
		{
			$this->$key = $field;
		}
	}
	
	public function setDb($db)
	{
        $this->db = $db;
		return $this;
	}
	
	public function getDb()
	{
	    if(!$this->db)
	    {
	        $this->db = DB::instance();
	    }
		return $this->db;
	}
	
	public function getId()
	{
	    return $this->id;
	}
	
	protected function setId($id)
	{
	    $this->id = $id;
	}
	
	public function delete()
	{
	    if(null !== $this->getId())
	    {
	        $this->deleted_at = $this->getTimestamp();
        }
        return $this;
	}
	
	public static function getTimestamp()
	{
	    return date('Y-m-d H:i:s');
	}
	
	
	public static function inTransaction($dbc)
	{
	    if($dbc->inTransaction())
	    {
		    return true;
	    }
	    else
	    {
		    return false;
	    }
	    /*
	    try 
	    {
	        // Try to begin a transaction
	        $dbc->beginTransaction();
	        // If no exception has been thrown by now, end the transaction and return false
	        $dbc->rollBack();
    	    return false;
	    }
	    catch(Exception $e)
	    {
	        // Exception thrown - already inside a transaction, so return true
	        return true;
	    }
	    */
	}
	
	// Helpful Model functions
	protected function getSqlInputTerm($id)
	{
		if($id)
		{
			return "UPDATE";
		}
		else
		{
			return "INSERT INTO";
		}
	}
	
	protected function getSqlDateTerm($id)
	{
		if($id)
		{
			return "updated_at";
		}
		else
		{
			return "created_at";
		}
	}
}