<h5>Albums by Artist</h5>
<section class="album-list">
<?php
foreach($albums as $album){
    echo "<div class='album-item'>";
    echo "<img src='data:image/jpeg;base64," . base64_encode($album->jpeg) . "' style='width: 100px; height: 100px;' />";
    echo "<h6>" . $album->name . " (" . $album->year . ")</h6>";
    echo "<p>Genre: " . $album->genreName . "</p>";
    echo "</div>";
}
?>
</section>

<style>
.album-list {
    display: flex;
    flex-wrap: wrap;
}

.album-item {
    margin: 10px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
</style>
