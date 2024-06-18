<?php echo form_open('playlist/playlist_aleatoire'); ?>

<h2>Génerer une playlist aléatoirement</h2>

<div>
    <?php echo form_label('Nom de la Playlist:', 'playlist_name'); ?>
    <?php echo form_input(array(
        'name' => 'playlist_name',
        'id' => 'playlist_name',
        'required' => 'required',
        'value' => set_value('playlist_name')
    )); ?>
</div>

<div>
    <?php echo form_label('Description:', 'description'); ?>
    <?php echo form_input(array(
        'name' => 'description',
        'id' => 'description',
        'value' => set_value('description')
    )); ?>
</div>

<div>
    <?php echo form_label('Genre:', 'genre'); ?>
    <?php 
    $options = array();
    foreach ($genres as $genre) {
        $options[$genre->name] = $genre->name;
    }
    echo form_dropdown('genre', $options, set_value('genre'));
    ?>
</div>

<div>
    <?php echo form_label('Artistes:', 'artist'); ?>
    <?php 
    $options = array();
    foreach ($artists as $artist) {
        $options[$artist->name] = $artist->name;
    }
    echo form_dropdown('artist', $options, set_value('artist'));
    ?>
</div>

<div>
    <?php echo form_label('Nombre de chanson:', 'num_songs'); ?>
    <?php echo form_input(array(
        'name' => 'num_songs',
        'id' => 'num_songs',
        'type' => 'number',
        'min' => '1',
        'max' => '100',
        'value' => set_value('num_songs', 20)
    )); ?>
</div>

<div>
    <?php echo form_submit('submit', 'Géneré'); ?>
</div>

<?php echo form_close(); ?>
