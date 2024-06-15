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
		$query  = $this->input->get('query');
		$albums = $this->model_music->getAlbums($query);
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
/*
public function addAlbulmToPlaylist($idAlbum){
		$playlistId = $this->input->post('playlist_id');
	}
*/
	


	public function albums_by_artist($artistId) {
		

		$albums = $this->model_music->getAlbumsByArtistId($artistId);
		$this->load->view('layout/header');
		$this->load->view('albums_list', ['albums' => $albums]);
		$this->load->view('layout/footer');
	}

	public function select_playlist() {
        $trackId = $this->input->get('track_id'); 
        
        $user_id = $this->session->userdata('user_id'); 
        $playlists = $this->model_music->getPlaylist($user_id);
        $this->load->view('layout/header');
        $this->load->view('select_playlist', ['track_id' => $trackId, 'playlists' => $playlists]);
        $this->load->view('layout/footer');
    }


	public function add_to_playlist() {
        $trackId = $this->input->post('track_id');
        $playlistId = $this->input->post('playlist_id');
        
        
        $track = $this->model_music->getTrackByTrackId($trackId);
        $this->model_music->addSongToPlaylist($playlistId, $trackId);
		$albumId = $track->albumId; 
        redirect('albums/view/' . $albumId);
    }



}


