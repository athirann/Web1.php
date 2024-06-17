<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chanson List</title>

</head>
<body>
<h5 style="color: #ddd;">Chanson List</h5> 
<section class="list">
<?php
foreach($chanson as $chanson){
    echo "<div><article>";
    echo "<header class='short-text'>";
    echo isset($chanson->id) ?  "{$chanson->name}" : 'Unknown Song';
    $trackId = isset($chanson->trackId) ? $chanson->trackId : 'unknown';
    echo "<a href='" . site_url('albums/select_playlist?track_id=' . $trackId) . "' class='btn-plus'>+</a>";
    echo "</header>";
    echo "<footer class='short-text'>";
    echo isset($chanson->duration) ? "<p>Durée: {$chanson->duration}</p>" : "<p>Durée: Inconnue</p>";
    echo isset($chanson->albumName) ? "<p>Album: {$chanson->albumName} ({$chanson->year})</p>" : "<p>Album: Inconnu </p>";
    echo isset($chanson->artistName) ? "<p>Artistes: {$chanson->artistName}</p>" : "<p>Artistes: Inconnu</p>";
    echo "</footer>";
    echo "</article></div>";
}

function convertirSecondesEnMinutes($secondes) {
    $minutes = floor($secondes / 60);
    $secondesRestantes = $secondes % 60;
    return sprintf('%02d:%02d', $minutes, $secondesRestantes);
}


?>
</section>
</body>
</html>


<style>

.list {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.list article header {
    font-size: 1.2em;
    margin-bottom: 10px;
    color: #1a73e8; 
}
.list article header a {
    text-decoration: none;
    color: #1a73e8;
    transition: color 0.3s;
}
.list article header a:hover {
    color: #0d47a1;
}
.list article footer p {
    margin: 5px 0;
    color: #bbb; 
}

</style>