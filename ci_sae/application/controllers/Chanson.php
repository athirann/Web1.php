<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chanson extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('model_music');
		$this->load->helper('html');
		$this->load->helper('url');
	}
	public function index(){
		$chanson = $this->model_music->getChanson();
		$this->load->view('layout/header');
		$this->load->view('chanson_list',['chanson'=>$chanson]);
		$this->load->view('layout/footer');
	}

}

