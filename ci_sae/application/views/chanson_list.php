<h5>Chanson list</h5>
<section class="list">
<?php
foreach($chanson as $chanson){
	echo "<div><article>";
	echo "<header class='short-text'>";
	echo anchor("albums/view/{$chanson->id}","{$chanson->name}");
	echo "<footer class='short-text'>{$chanson->duration}</footer>  </div>";
	
	
}
?>
</section>