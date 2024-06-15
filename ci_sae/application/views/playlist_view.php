<h5>Mes Playlists</h5>
<?php echo anchor("playlist/create","Crée une playlist"); ?>
<br><br>
<section class="list">
<?php
foreach($playlist as $playlist){
	echo "<div class='albums-item'><article>";
	echo "<header class='short-text'>";
    echo anchor("playlist/view_playlist/{$playlist->playlist_id}","{$playlist->name}");
    echo "<div class='icon-links'>";
	echo anchor("playlist/edit/{$playlist->playlist_id}", '<i class="fa fa-edit"></i>');
    echo anchor("playlist/delete/{$playlist->playlist_id}", '<i class="fas fa-trash"></i>', array('class' => 'delete-icon', 'onclick' => "return confirm('Confirmer la suppression ??????')"));
    echo anchor("playlist/duplicatePlaylist/{$playlist->playlist_id}", '<i class="fa fa-clone"></i>'); 
    echo "</div></header>";
	echo "<footer class='short-text'>{$playlist->description} </footer>
	  </article></div>";
}
?>
</section>

<style>


.album-item {
    margin: 10px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.icon-links{
    padding:   3px;
    margin: 10px;
}


.short-text {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.delete-icon {
    margin-left: auto;
}
</style>
