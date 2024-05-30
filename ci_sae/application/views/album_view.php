
<section class="album-details">
    <div class="album-content">
        <div class="album-image">
            <?php
            echo '<img src="data:image/jpeg;base64,' . base64_encode($album->coverImage) . '" style="width: 300px; height: 300px;" />';
            ?>
            <br>
            <br>
            <h4><?php echo  $album->name; ?></h4>
            
            <h8> <?php echo " - Artiste :   " . $album->artist->name; ?></h8>
            <p><?php echo " - Année :   " . $album->year; ?></p>

        </div>
        <div class="album-songs">
            <?php
            // Afficher les noms des chansons sous forme de tableau
                    echo "<table>";
                    echo "<tr>";
                    echo "<th><h6>Titre</h6></th>"; 
                    echo "<th></th>"; 
                    echo "<th></th>"; 
                    echo "<th></th>"; 
                    echo "<th></th>";
                    echo "<th></th>"; 
                    echo "<th></th>"; 
                    echo "<th></th>";  
                    echo "<th></th>"; 
                    echo "<th></th>"; 

                    echo "<th><h6>Durée</h6></th>"; 

                    echo "</tr>";
                foreach ($album->songs as $index => $songName) {
                    $artistName = $album->artist->name; 
                    $duration = isset($album->tracks[$index]->duration) ? convertirSecondesEnMinutes($album->tracks[$index]->duration) : '';                   
                     echo "<td>{$songName}</td>";

                     echo "<th></th>"; 
                     echo "<th></th>"; 
                     echo "<th></th>"; 
                     echo "<th></th>";
                     echo "<th></th>"; 
                     echo "<th></th>"; 
                     echo "<th></th>"; 
                     echo "<th></th>"; 
                     echo "<th></th>";  

                    echo "<td>{$duration}</td>";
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
.album-details {
    display: flex;
    align-items: flex-start;
}

.album-content {
    display: flex;
    flex-direction: row;
}

.album-image {
    margin-right: 150px;
}

.album-songs {
    flex-grow: 2;
}
</style>
