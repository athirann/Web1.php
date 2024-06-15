<h5>Artistes list</h5>
<section class="list">
<?php
foreach($artistes as $artiste){
    echo "<div><article>";
    echo "<header class='short-text'>";
    echo anchor("albums/albums_by_artist/{$artiste->id}", "{$artiste->name}");
    echo anchor("playlist/addArtistSongToPlaylist/{$artiste->id}","<i class='fa fa-plus'></i>");
    echo "</header></article></div>";
}


?>
</section>
