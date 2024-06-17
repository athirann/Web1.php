<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Playlist extends CI_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->model('model_music');
        $this->load->helper('html');
        $this->load->helper('url');
        $this->load->library('session');
    }
    public function index(){
        $query  = $this->input->get('query');
        
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('user/auth'); 
        }
        
        $playlist = $this->model_music->getPlaylist($user_id);
        $this->load->view('layout/header');
        $this->load->view('playlist_view',['playlist'=>$playlist]);
        $this->load->view('layout/footer');
    }
    
    
    
    
    public function duplicatePlaylist($id){
        $playlistAttribut = $this->model_music->getAttributPlayliste($id);
        $playlistAttribut = $playlistAttribut[0]; 
        
        
        
        $name = $playlistAttribut->nom_playlist."-copie";
        $description = $playlistAttribut->description;
        $user_id = $playlistAttribut->user_id;
        
        
        
        $idNewPlaylist = $this->model_music->createPlaylist($user_id, $name, $description);
        $playlist_songs = $this->model_music->getSongsFromPlaylist($id);
        
        foreach($playlist_songs as $playlist_song){
            
            $playlist_id = $idNewPlaylist;
            $trackId = $playlist_song->trackId;
            
            
            $this->model_music->addSongToPlaylist($playlist_id, $trackId);
        }
        redirect('playlist');
    }
    
    
    public function edit($id)
    {
        
        
        $playlist = array(
            'playlist_id' => $id
        );
        
        $this->form_validation->set_rules('name', 'Nom', 'required');
        
        if ($this->form_validation->run() == FALSE){
            $this->load->view('layout/header');
            $this->load->view('editPlaylist',['playlist' => $playlist]);
            $this->load->view('layout/footer');
        }else{
            $nom = $this->input->post('name');
            $desc = $this->input->post('desc');
            
            $this->model_music->editPlaylist($id, $nom, $desc);
            redirect('playlist');
        }
    }
    
    
    public function create(){
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            redirect('user/auth'); 
        }
        
        if ($this->input->server('REQUEST_METHOD') == 'POST') {
            $name = $this->input->post('name');
            $description = $this->input->post('description');
            $playlist_id = $this->model_music->createPlaylist($user_id, $name, $description);
            
            redirect('playlist'); 
        } else {
            
            $this->load->view('layout/header');
            $this->load->view('create_playlist_view');
            $this->load->view('layout/footer');
        }
    }
    
    public function delete($playlist_id) {
        $this->load->view('layout/header');
        $this->load->view('create_playlist_view');
        $this->load->view('layout/footer');
        
        $user_id = $this->session->userdata('user_id');
        
        if ($this->model_music->deletePlaylist($playlist_id)) {
            $this->session->set_flashdata('message', 'Playlist deleted successfully.');
        } else {
            $this->session->set_flashdata('message', 'Failed to delete playlist.');
        }
        
        redirect('playlist');
    }
    
    
    
    public function addArtistSongToPlaylist($id){
        if($this->session->userdata('logged_in')){

        $user_id = $this->session->userdata('user_id');
        $playlists = $this->model_music->getPlaylist($user_id);
        
        $this->form_validation->set_rules('playlist_id', 'Playlist', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header');
            $this->load->view('select_playlist_album_artist', ['playlists' => $playlists]); 
            $this->load->view('layout/footer');
        } else {
            $playlist_id = $this->input->post('playlist_id');
            $this->model_music->addArtistSongToPlaylist($id, $playlist_id);
            
            redirect('playlist/view_playlist/'.$playlist_id);
        }
    }
    else{
        redirect('user/auth'); 

    }
    }   
    
    
    
    public function addAlbum($albumId) {

        if($this->session->userdata('logged_in')){

        $user_id = $this->session->userdata('user_id');
        $playlists = $this->model_music->getPlaylist($user_id);
        
        $this->form_validation->set_rules('playlist_id', 'Playlist', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header');
            $this->load->view('select_playlist_album_artist', ['playlists' => $playlists]); 
            $this->load->view('layout/footer');
        } else {
            $playlist_id = $this->input->post('playlist_id');
            
            $this->model_music->addAlbumSongToPlaylist($albumId, $playlist_id);
            
            redirect('playlist/view_playlist/'.$playlist_id);
        }
    }
    else{
        redirect('user/auth'); 

    }
    }
    
    
    
    public function view_playlist($playlist_id) {
        if($this->session->userdata('logged_in')){
        $songs = $this->model_music->getSongsFromPlaylist($playlist_id);
        $this->load->view('layout/header');
        $this->load->view('playlist_list', ['songs' => $songs, 'playlist_id' => $playlist_id]);
        $this->load->view('layout/footer');
        }
        else {
            redirect('user/auth'); 
        }
    }
    
    
    public function remove_song($playlist_id, $track_id) {
        $this->db->delete('playlist_songs', array('playlist_id' => $playlist_id, 'trackId' => $track_id));
        redirect('playlist/view_playlist/'.$playlist_id);
    }
    
    
    
    
}