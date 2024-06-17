<section class="select-playlist">
<h2>Ajouter la chanson à une playlist</h2>
<form method="post" action="<?php echo site_url('albums/add_to_playlist'); ?>">
<input type="hidden" name="track_id" value="<?php echo $track_id; ?>">
<select name="playlist_id" class="playlist-select">
<?php foreach ($playlists as $playlist): ?>
    <option value="<?php echo $playlist->playlist_id; ?>"><?php echo $playlist->name; ?></option>
    <?php endforeach; ?>
    </select>
    <button type="submit">Ajouter à la playlist</button>
    </form>
    </section>
    
    
    <style>
    .select-playlist {
        background-color: #13171f;
        color: #ffffff;
        padding: 20px;
        border-radius: 8px;
        text-align: center;
    }
    
    .playlist-select {
        margin: 10px;
        padding: 5px;
        border-radius: 4px;
    }
    
    button {
        background-color: #444;
        color: #fff;
        border: none;
        padding: 10px 20px;
        cursor: pointer;
        border-radius: 4px;
    }
    </style>
