<?php
class DB {
	
	private static $instance;
	protected $masterConnection = false;
	protected $slaveConnection = false;
	
	private function __construct()
	{
	}
	
	/**
	 * Returns an instance of this class
	 *
	 * @return DB
	 */
	public static function instance()
	{
		if(!self::$instance) {
			self::$instance = new self;
		}
		
		return self::$instance;
	}
	
	private function dbConnect($connectionName) 
	{
		if($connectionName == 'master')
		{
			$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
			$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		} else {
			
			// Slave connections to go here
			$db = null;
		}
		
		return $db;
	}
	
	public function getMaster()
	{
		if(!$this->masterConnection)
		{
			$this->masterConnection = $this->dbConnect('master');
		}
		
		return $this->masterConnection;
	}
	
	public function getSlave()
	{
		/*
		if(Config::instance()->getItem('db_master_slave'))
		{
			if(!$this->slaveConnection)
			{
				$this->slaveConnection = $this->dbConnect('slave');
			}
			return $this->slaveConnection;
		}
		*/
		return $this->getMaster();
	}
	
}