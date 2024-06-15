<section class="album-details">
    <div class="album-content">
        <div class="album-image">
            <?php
            echo '<img src="data:image/jpeg;base64,' . base64_encode($album->coverImage) . '" style="width: 300px; height: 300px;" />';
            ?>
            <br>
            <br>
            <h4><?php echo $album->name; ?></h4>
            <h8><?php echo " - Artiste : " . $album->artist->name; ?></h8>
            <p><?php echo " - Année : " . $album->year; ?></p>
        </div>
        <div class="album-songs">
            <?php
            echo "<table>";
            echo "<tr>";
            echo "<th>Titre</th>";
            echo "<th>Durée</th>";
            echo "<th>Action</th>";
            echo "</tr>";
            foreach ($album->songs as $index => $song) {
                $songName = $song['name']; 
                $trackId = $song['trackId'];
                $duration = isset($album->tracks[$index]->duration) ? convertirSecondesEnMinutes($album->tracks[$index]->duration) : '';
                echo "<tr>";
                echo "<td>{$songName}</td>";
                echo "<td>{$duration}</td>";
                echo "<td>";
                echo "<a href='" . site_url('albums/select_playlist?track_id=' . $trackId) . "' class='btn-plus'>+</a>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";

            function convertirSecondesEnMinutes($secondes) {
                $minutes = floor($secondes / 60);
                $secondesRestantes = $secondes % 60;
                return sprintf('%02d:%02d', $minutes, $secondesRestantes);
            }
            ?>
        </div>
    </div>
</section>

<style>
body {
    background-color: #13171f;
    color: #ffffff;
    font-family: Arial, sans-serif;
}

.album-details {
    display: flex;
    align-items: flex-start;
    padding: 20px;
    background-color: #13171f;
}

.album-content {
    display: flex;
    flex-direction: row;
    width: 100%;
}

.album-image {
    margin-right: 50px;
    text-align: center;
    background-color: #13171f;
    padding: 20px;
    border-radius: 8px;
}

.album-cover {
    width: 300px;
    height: 300px;
}

.album-name {
    font-size: 1.5em;
    margin-top: 1em;
}

.album-artist,
.album-year {
    font-size: 1em;
    margin-top: 0.5em;
}

.album-songs {
    flex-grow: 2;
    padding: 20px;
    background-color: #13171fa;
    border-radius: 8px;
}

table {
    width: 100%;
    border-collapse: collapse;
    color: #ffffff;
}

th,
td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #333;
}

th {
    background-color: #333;
}

tr:nth-child(even) {
    background-color: #2a2a2a;
}

tr:hover {
    background-color: #444;
}

.btn-plus {
    background-color: #444;
    color: #fff;
    border: none;
    padding: 2px 5px;
    cursor: pointer;
    font-size: 14px;
    border-radius: 4px;
    text-decoration: none; /* Ajoute cette ligne pour enlever le soulignement du lien */
}
</style>
