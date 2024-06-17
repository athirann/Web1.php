<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
	
	public function __construct(){
		parent::__construct();
		$this->load->model('model_music');
		$this->load->helper('html');
		$this->load->helper('url');
		$this->load->library('session');
	}
	
	public function create()
	{
		$this->load->model('model_music');
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->form_validation->set_rules('nom', 'Nom', 'required');
		$this->form_validation->set_rules('prenom', 'Prénom', 'required');
		$this->form_validation->set_rules('email', 'Adresse mail', 'valid_email');
		$this->form_validation->set_rules('password', 'current password', 'min_length[5]|required');
		$this->form_validation->set_rules('cpassword', 'confirm password', 'required|matches[password]');
		
		
		if ($this->form_validation->run() === FALSE){
			$this->load->view('layout/header');
			$this->load->view('create_user_form');
			$this->load->view('layout/footer');
		}else {
			$nom = $this->input->post('nom');
			$prenom = $this->input->post('prenom');
			$email = $this->input->post('email');
			$mdp = $this->input->post('password');
			$hash = password_hash($mdp, PASSWORD_DEFAULT);
			
			$user = array(
				"nom" => $nom,
				"prenom" => $prenom,
				"email" => $email,
				"password_hash" => $hash);
				
				$this->model_music->addAccount($user);
				$inserted_user = $this->model_music->getAttribute($email);
				$donneeUser = array(
					'user_id' => $inserted_user->user_id,
					'nom' => $inserted_user->nom,
					'prenom' => $inserted_user->prenom,
					'email' => $inserted_user->email,
					'logged_in' => TRUE);
					
					$this->session->set_userdata($donneeUser);
					redirect('albums');
					
				}
			}
			
			public function auth()
			{
				$this->load->model('model_music');
				$this->load->library('form_validation');
				$this->form_validation->set_rules('password', 'current password', 'required');
				$this->form_validation->set_rules('email', 'valid_email', 'required');
				
				
				if ($this->form_validation->run() === FALSE){
					$this->load->view('layout/header');
					$this->load->view('login');
					$this->load->view('layout/footer');
					
				}else{
					
					$email = $this->input->post('email');
					$password = $this->input->post('password');
					
					$user = $this->model_music->getAttribute($email);
					
					if($user && password_verify($password, $user->password_hash)){
						
						$donneeUser = array(
							'user_id' => $user->user_id,
							'nom' => $user->nom,
							'prenom' => $user->prenom,
							'email' => $user->email,
							'logged_in' => TRUE
						);
						
						$this->session->set_userdata($donneeUser);
						redirect('albums');
					}else{
						redirect('user/auth');
					}
				}
			}
			
			public function logout(){
				$this->session->sess_destroy();
				redirect('albums');
			}
		}
		
