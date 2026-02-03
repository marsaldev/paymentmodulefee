<?php

	// Init
	$sql = array();
	
	// Create Category Table in Database
	$sql[] = 'CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'paymentmodulefee` (
			  `id_paymentmodulefee` int(10) UNSIGNED NOT NULL auto_increment,
			  `module` varchar(255) NOT NULL,
			  `percent` float unsigned NOT NULL,
			  `fixed` float unsigned NOT NULL,
			  `extra_fixed_fee` FLOAT UNSIGNED NULL DEFAULT \'0\',
			  `cart_minimum` FLOAT UNSIGNED NULL DEFAULT \'0\',
			  `active` tinyint(1) unsigned NOT NULL default \'0\',
			  PRIMARY KEY  (`id_paymentmodulefee`),
			  INDEX (`module`)
		) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8;';
	
	$sql[] = 'CREATE TABLE IF NOT EXISTS `'._DB_PREFIX_.'paymentmodulefee_order` (
			  `id_order` int(10) UNSIGNED NOT NULL,
			  `total_fee_tax_excl` decimal(17,2) NOT NULL default \'0.00\',
			  `total_fee_tax_incl` decimal(17,2) NOT NULL default \'0.00\',
			  `date_add` datetime NOT NULL,
  			  `date_upd` datetime NOT NULL,
			  PRIMARY KEY  (`id_order`)
		) ENGINE='._MYSQL_ENGINE_.' DEFAULT CHARSET=utf8;';