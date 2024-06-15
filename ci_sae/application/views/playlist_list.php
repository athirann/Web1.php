<section class="playlist-details">
    <div class="playlist-content">
        <h2>Playlist</h2>
        <div class="playlist-songs">
            <?php
            echo "<table>";
            echo "<tr>";
            echo "<th>Titre</th>";
            echo "<th>Artiste</th>";
            echo "<th>Durée</th>";
            echo "<th>Année</th>";
            echo "</tr>";
            foreach ($songs as $song) {
                $duration = convertirSecondesEnMinutes($song->duration);
                echo "<tr>";
                echo "<td>{$song->songName}</td>";
                echo "<td>{$song->artistName}</td>";
                echo "<td>{$duration}</td>";
                echo "<td>{$song->year}</td>";
                //echo "<td><a href='" . site_url('playlist/remove_song/' . $playlist_id . '/' . $song->trackId) . "' onclick='return confirm(\"Confirmer la suppression de cette chanson ?\")'><i class='fas fa-trash'></i></a></td>";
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

.playlist-details {
    padding: 20px;
    background-color: #13171f;
}

.playlist-content {
    padding: 20px;
    background-color: #1a1a1a;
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
</style>
