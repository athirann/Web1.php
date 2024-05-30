<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');                                             

class Model_music extends CI_Model {
	public function __construct(){
		$this->load->database();
	}

	public function getAlbums(){
		$query = $this->db->query(
			"SELECT album.name,album.id,year,artist.name as artistName, genre.name as genreName,jpeg 
			FROM album 
			JOIN artist ON album.artistid = artist.id
			JOIN genre ON genre.id = album.genreid
			JOIN cover ON cover.id = album.coverid
			ORDER BY year
			"
		);

	/*	$this->db->select('album.name, album.id, year, artist.name as artistName, genre.name as genreName,jpeg ');
		$this->db->from('album');
		$this->db->join('artist', 'album.artistid = artist.id');
		$this->db->join('genre', 'genre.id = album.genreid');
		$this->db->join('cover', 'cover.id = album.coverid'); */ 
	return $query->result();
	}


	public function getArtistes(){
			$query = $this->db->query(
				"SELECT artist.name,artist.id
				FROM artist"
			);


	return $query->result();
	}

	public function getChanson(){
		$query = $this->db->query(
			"SELECT song.name,song.id,track.duration
			FROM song
			JOIN track ON track.songId = song.Id"

	
		);
		
		
		
return $query->result();
}


// Pour recupere les info des l'album a parir de l'id
public function getAlbumById($id) {
	$this->db->where('id', $id);
	$query = $this->db->get('album');
	$album = $query->row();

	// Recupere la couverture
	$this->db->where('id', $album->coverId); 
	$coverQuery = $this->db->get('cover');
	$cover = $coverQuery->row();
	$album->coverImage = $cover->jpeg;
// Recupere le l'id de la musique a partie de l'album
	$this->db->select('songId'); 
	$this->db->where('albumId', $id);
	$songsQuery = $this->db->get('track');
	$songIds = $songsQuery->result();

	// Récupérer les noms des chansons à partir des songIds
	$album->songs = [];
	foreach ($songIds as $song) {
		$this->db->select('name');
		$this->db->where('id', $song->songId);
		$songQuery = $this->db->get('song');
		$songData = $songQuery->row();
		$album->songs[] = $songData->name;
	}

	$album->tracks = [];
	foreach ($songIds as $song) {
		$this->db->select('song.name as songName, track.duration');
		$this->db->from('track');
		$this->db->join('song', 'track.songId = song.id');
		$this->db->where('track.songId', $song->songId);
		$trackQuery = $this->db->get();
		$trackData = $trackQuery->row();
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
		$this->db->select('email, password_hash, nom, prenom, user_id, pseudo');
		$this->db->from('users');
		$this->db->where('email', $email);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row();
		}
		return false;
	}


}
