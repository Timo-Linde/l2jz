<?php
$cfg = array(
	#-----------------------------------------------------
	# L2JZ Configuration
	#-----------------------------------------------------
	'l2jzHomeDir'     => '/platte/www/lineage2online/l2jz',
	'cache'           => TRUE,
	'GZip'            => TRUE,
	'baseLanguage'    => 'english',                       //No need to change it!
	/**
	 * default - L2J Server
	 * l2j_ft  - L2J Fortress Server
	 */
	'workMode'        => 'default',
	'workModes'       => array(
		              	'default' => 'default',
		              	'l2j_ft'  => 'l2j_ft',
	                  ),
	
	#-----------------------------------------------------
	# MySQL Columns Access Configuration
	#-----------------------------------------------------
	/**
	 * You may set access levels for some data.
	 */
	'columnAccess' => array(
		'cLevel'   => 0,                                  //Showing chars levels
		'cAccount' => 10,                                 //Showing chars accounts
		'cAdena'   => 10,                                 //Showing adena count in top 100 adena page
		'iOwners'  => 0,                                  //Showing count of items in game world
	),
	
	#-----------------------------------------------------
	# Login server Configuration
	#-----------------------------------------------------
	'LS' => array(
		array(
			'ip'             => '127.0.0.1',              //Server IP.
			'port'           => '2106',                   //Server login port.
			'mysql_address'  => 'localhost',              //Sql server address.
			'mysql_login'    => 'l2',                   //Sql login username.
			'mysql_password' => '126dask/32D',                       //Sql login password.
			'mysql_database' => 'login',                //Sql database name.
			'LnameTemplate'  => '[A-Za-z0-9]{2,}',        // This is login name template.
			'CnameTemplate'  => '[A-Za-z0-9]{2,}',        // This is char nametemplate.
		),
	),
	#-----------------------------------------------------
	# Game server(s) Configuration
	#-----------------------------------------------------
	'GS' => array(
		#server begin
		array(
			//private info
			'ip'             => '127.0.0.1',              //Server IP.
			'port'           => '7777',                   //Server game port.
			'telnetport'     => '12345',                  //Server telnet port. Don't forget to turn on telnet!
			'telnetpass'     => 'somePass',               //Server telnet pass. Do not forget to uncomment the string with it in telnet.propereties.
			'mysql_address'  => 'localhost',              //Sql server address.
			'mysql_login'    => 'l2',                   //Sql login username.
			'mysql_password' => '126dask/32D',                       //Sql login password.
			'mysql_database' => 'lineagehigh',                //Sql database name.
			//public info
			'info' => array(
				'name'          => 'L2J Server',          //Server name. It will be shown in client(in many places). You may write here whatever you want.
				'rateXp'        => 1,                     //Exp rate.
				'rateSp'        => 1,                     //Sp rate.
				'rateDropAdena' => 1,                     //Adena rate.
				'rateDropItems' => 1,                     //Drop rate.
				'rateDropSpoil' => 1,                     //Spoil rate.
			),
		),
		#server end
		
		#server begin
		array(
			//private info
			'ip'             => '127.0.0.1',              //Server IP.
			'port'           => '7777',                   //Server game port.
			'telnetport'     => '12345',                  //Server telnet port. Don't forget to turn on telnet!
			'telnetpass'     => 'somePass',               //Server telnet pass. Do not forget to uncomment the string with it in telnet.propereties.
			'mysql_address'  => 'localhost',              //Sql server address.
			'mysql_login'    => 'l2',                   //Sql login username.
			'mysql_password' => '',                       //Sql login password.
			'mysql_database' => 'l2jdbSF',                //Sql database name.
			//public info
			'info' => array(
				'name'          => 'L2J Server2',         //Server name. It will be shown in client(in many places). You may write here whatever you want.
				'rateXp'        => 10,                     //Exp rate.
				'rateSp'        => 10,                     //Sp rate.
				'rateDropAdena' => 10,                     //Adena rate.
				'rateDropItems' => 10,                     //Drop rate.
				'rateDropSpoil' => 10,                     //Spoil rate.
			),
		),
		#server end
	),
);
?>