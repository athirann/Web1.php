<?php
echo form_open('playlist/create');

echo form_label('Nom de la Playlist:', 'name');
echo form_input(array(
    'name' => 'name',
    'id' => 'name',
    'required' => 'required'
));

echo form_label('Description de la playlist:', 'description');
echo form_input(array(
    'name' => 'description',
    'id' => 'description'
));
echo form_submit('submit', 'Terminé');

echo form_close();
