<?php
/**
 * Grok Controller
 *
 * This controller provides system understanding and information.
 *
 * PHP 5
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 *
 * @package       app.Controller
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */
App::uses('AppController', 'Controller');

/**
 * Grok controller
 *
 * Provides system understanding and information display
 *
 * @package       app.Controller
 */
class GrokController extends AppController {

/**
 * This controller does not use a model
 *
 * @var array
 */
	public $uses = array();

/**
 * Displays system information and understanding
 *
 * @return void
 */
	public function index() {
		$systemInfo = array(
			'php_version' => PHP_VERSION,
			'cakephp_version' => Configure::version(),
			'server_software' => isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : 'Unknown',
			'current_time' => date('Y-m-d H:i:s'),
			'app_name' => 'CakePHP Example Application',
			'understanding' => 'I grok this CakePHP application!'
		);
		
		$this->set('systemInfo', $systemInfo);
		$this->set('title_for_layout', 'Grok - System Understanding');
	}
}
