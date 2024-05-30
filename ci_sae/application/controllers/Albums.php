<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Albums extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('model_music');
		$this->load->helper('html');
		$this->load->helper('url');
	}
	public function index(){
		$albums = $this->model_music->getAlbums();
		$this->load->view('layout/header');
		$this->load->view('albums_list',['albums'=>$albums]);
		$this->load->view('layout/footer');
	}

	public function view($id) {
        $album = $this->model_music->getAlbumById($id);
        if ($album) {
            $this->load->view('layout/header');
            $this->load->view('album_view', ['album' => $album]);
            $this->load->view('layout/footer');
        }
	}


	public function albums_by_artist($artistId) {
		$albums = $this->model_music->getAlbumsByArtistId($artistId);
		$this->load->view('layout/header');
		$this->load->view('albums_list', ['albums' => $albums]);
		$this->load->view('layout/footer');
	}


}