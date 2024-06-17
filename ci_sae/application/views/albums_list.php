<h5>Albums list</h5>
<section class="list">
<?php
foreach ($albums as $album) {
    echo "<div><article>";
    echo "<header class='short-text'>";
    echo '<a href="albums/view/' . htmlspecialchars($album->id) . '">' . htmlspecialchars($album->name) . '</a>';
    echo '<a href="playlist/addAlbum/' . htmlspecialchars($album->id) . '"><i class="fa fa-plus"></i></a>';
    echo "</header>";
    echo '<img src="data:image/jpeg;base64,' . base64_encode($album->jpeg) . '" alt="' . htmlspecialchars($album->name) . ' image" />';
    echo "<footer class='short-text'>" . htmlspecialchars($album->year) . " - " . htmlspecialchars($album->artistName) . " - " . htmlspecialchars($album->genreName) . "</footer>";
    echo "</article></div>";
}
?>
</section>
