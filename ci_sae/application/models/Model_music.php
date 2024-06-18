<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');                                             

class Model_music extends CI_Model {
	public function __construct(){
		$this->load->database();
	}
	
	public function getAlbums($query = ""){
		
		$this->db->select('album.name, album.id, year, artist.name as artistName, genre.name as genreName,jpeg ');
		$this->db->from('album');
		$this->db->join('artist', 'album.artistid = artist.id');
		$this->db->join('genre', 'genre.id = album.genreid');
		$this->db->join('cover', 'cover.id = album.coverid');
		
		if(!empty($query)){
			$this->db->group_start();
			$this->db->like("album.name", $query);
			$this->db->or_where("year", $query);
			$this->db->or_where("genre.name", $query);
			$this->db->group_end();
			
		}
		$query = $this->db->get();
		return $query->result();
	}
	
	
	public function getArtistes($query = ""){
		
		$this->db->select('artist.name, artist.id');
		$this->db->from('artist');
		
		
		if(!empty($query)){
			
			$this->db->like("artist.name", $query);
			
		}
		
		$query = $this->db->get();
		return $query->result();
	}
	
	public function addAlbumSongToPlaylist($albumId, $playlistId){
		
		$this->db->select('track.id as songId, album.id as albumId');
		$this->db->from('track');
		$this->db->join('album', 'album.id = track.albumId');
		$this->db->where('albumId', $albumId);
		$albumSongs = $this->db->get()->result();
		
		foreach ($albumSongs as $track) {
			$playlistSongData = array(
				'playlist_id' => $playlistId,
				'trackId' => $track->songId
			);
			$this->db->insert('playlist_songs', $playlistSongData);
		}
		
		return $this->db->insert_id();
	}
	
	
	
	public function editPlaylist($id, $nom, $desc) {
		$user_id = $this->session->userdata('user_id');
		if (!empty($desc)) {
			$sql = "UPDATE playlists SET name = ?, description = ? WHERE playlist_id = ? AND user_id = ?";
			$this->db->query($sql, array($nom, $desc, $id, $user_id));
		} else {
			$sql = "UPDATE playlists SET name = ? WHERE playlist_id = ? AND user_id = ?";
			$this->db->query($sql, array($nom, $id, $user_id));
		}
	}
	
	
	public function addArtistSongToPlaylist($artistId, $playlistId){
		$this->db->select('track.id as songId');
		$this->db->from('track');
		$this->db->join('album','album.id = track.albumId');
		$this->db->join('artist', 'album.artistId = artist.id');
		$this->db->where('artist.id', $artistId);
		$albumSongs = $this->db->get()->result();
		foreach ($albumSongs as $track) {
			$playlistSongData = array(
				'playlist_id' => $playlistId,
				'trackId' => $track->songId
			);
			$this->db->insert('playlist_songs', $playlistSongData);
		}
		return $this->db->insert_id();
	}
	
	
	
	
	
	public function getChanson($query = ""){
		$this->db->select('song.name, song.id,track.id as trackId, track.duration, album.name as albumName, album.year, artist.name as artistName');
		$this->db->from('song');
		$this->db->join('track', 'track.songId = song.id');
		$this->db->join('album', 'track.albumId = album.id');
		$this->db->join('artist', 'album.artistid = artist.id');
		
		if(!empty($query)){
			$this->db->like("song.name", $query);
		}
		
		$query = $this->db->get();
		return $query->result();
	}
	
	
	public function getAlbumById($id) {
		$this->db->where('id', $id);
		$query = $this->db->get('album');
		$album = $query->row();
		
		$this->db->where('id', $album->coverId); 
		$coverQuery = $this->db->get('cover');
		$cover = $coverQuery->row();
		$album->coverImage = $cover->jpeg;
		
		$this->db->select('songId, id as trackId'); 
		$this->db->where('albumId', $id);
		$songsQuery = $this->db->get('track');
		$songIds = $songsQuery->result();
		
		$album->songs = [];
		foreach ($songIds as $song) {
			$this->db->select('name');
			$this->db->where('id', $song->songId);
			$songQuery = $this->db->get('song');
			$songData = $songQuery->row();
			$album->songs[] = [
				'name' => $songData->name,
				'trackId' => $song->trackId 
			];
		}
		
		$album->tracks = [];
		foreach ($songIds as $song) {
			$this->db->select('song.name as songName, track.duration, track.id as trackId');
			$this->db->from('track');
			$this->db->join('song', 'track.songId = song.id');
			$this->db->where('track.songId', $song->songId);
			$trackQuery = $this->db->get();
			$trackData = $trackQuery->row();
			$trackData->trackId = $song->trackId; 
			$album->tracks[] = $trackData;
		}
		
		$this->db->where('id', $album->artistId);
		$artistQuery = $this->db->get('artist');
		$artist = $artistQuery->row();
		$album->artist = $artist;
		
		$this->db->where('id', $album->artistId);
		$artistQuery = $this->db->get('artist');
		$artist = $artistQuery->row();
		$album->artist = $artist;
		
		
		
		return $album;
	}
	
	public function getAlbumsByArtistId($artistId) {
		$this->db->select('album.name, album.id, year, artist.name as artistName, genre.name as genreName, jpeg');
		$this->db->from('album');
		$this->db->join('artist', 'album.artistid = artist.id');
		$this->db->join('genre', 'genre.id = album.genreid');
		$this->db->join('cover', 'cover.id = album.coverid');
		$this->db->where('artist.id', $artistId);
		$this->db->order_by('year');
		$query = $this->db->get();
		return $query->result();
	}
	
	
	public function addAccount($account)
	{
		$this->db->insert('users', $account);
		return $this->db->insert_id();
	}
	
	public function getAttribute($email){
		$this->db->select('email, password_hash, nom, prenom, user_id');
		$this->db->from('users');
		$this->db->where('email', $email);
		$query = $this->db->get();
		
		if($query->num_rows() > 0){
			return $query->row();
		}
		return false;
	}
	
	public function getPlaylist($user_id, $query = ""){
		$this->db->select('playlist_id,name,description,user_id');
		$this->db->from('playlists');
		$this->db->where('user_id', $user_id);
		if (!empty($query)) {
			$this->db->where("name", $query);
		}
		
		$query = $this->db->get();
		
		return $query->result();
	}
	
	
	
	public function createPlaylist($user_id, $name, $description) {
		$data = array(
			'user_id' => $user_id,
			'name' => $name,
			'description' => $description
		);
		$this->db->insert('playlists', $data);
		return $this->db->insert_id();
	}
	
	public function deletePlaylist($playlist_id) {
		$this->db->delete('playlist_songs', array('playlist_id' => $playlist_id));
		return $this->db->delete('playlists', array('playlist_id' => $playlist_id));
	}



	public function CreateRandomPlaylist($num_songs, $artist = '', $genre = ''){

		$this->db->select('track.id as trackId');
        $this->db->from('track');
        $this->db->join('album', 'track.albumId = album.id');
        $this->db->join('artist', 'album.artistId = artist.id');
        $this->db->join('genre', 'album.genreId = genre.id');
		if(!empty($artist)){
			$this->db->where('artist.name', $artist);
		}
		if(!empty($genre)){
			$this->db->where('genre.name', $genre);
		}
		$this->db->order_by('RAND()');
        $this->db->limit($num_songs);

		$query = $this->db->get();
		return $query->result();



	}




	
	public function removeSongFromPlaylist($playlist_id, $song_id) {
		return $this->db->delete('playlist_song', array('playlist_id' => $playlist_id, 'trackId' => $song_id));
	}
	
	
	public function getTrackByTrackId($trackId) {
		$this->db->select('id, albumId');
		$this->db->from('track');
		$this->db->where('id', $trackId);
		$query = $this->db->get();
		return $query->row();
	}
	
	public function getAttributPlayliste($playlist_id){
		
		$this->db->select('name as nom_playlist, description, user_id');
		$this->db->from('playlists');
		$this->db->where('playlist_id', $playlist_id);
		
		$query = $this->db->get();
		return $query->result();
	}
	
	
	public function getSongsFromPlaylist($playlist_id) {
		$this->db->distinct();
		$this->db->select('track.id as trackId, song.name as songName, artist.name as artistName, track.duration, album.year');
		$this->db->from('playlist_songs');
		$this->db->join('track', 'playlist_songs.trackId = track.id');
		$this->db->join('song', 'track.songId = song.id');
		$this->db->join('album', 'track.albumId = album.id');
		$this->db->join('artist', 'album.artistId = artist.id');
		$this->db->where('playlist_songs.playlist_id', $playlist_id);
		$query = $this->db->get();
		return $query->result();
	}

	
   
	public function getGenres() {
        $this->db->select('name');
        $this->db->from('genre');
        $query = $this->db->get();
        return $query->result();
    }

    public function getArtists() {
        $this->db->select('name');
        $this->db->from('artist');
        $query = $this->db->get();
        return $query->result();
    }

    public function addSongToPlaylist($playlist_id, $track_id) {
        $data = array(
            'playlist_id' => $playlist_id,
            'trackId' => $track_id
        );
        return $this->db->insert('playlist_songs', $data);
    }
}
