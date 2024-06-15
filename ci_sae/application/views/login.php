
<?=validation_errors(); ?>
<?=form_open('user/auth')?>

  
  <label for="email">Adresse mail</label>
  <input type="email" id="email" name="email" placeholder="Email" value="<?=set_value('email')?>" required>
<div class="grid">
	<label for="password">Password
	<input type="password" id="password" name="password" placeholder="Password" value="<?=set_value('password')?>" required>
</label>


</div>
<?php
echo anchor("user/create", 'Ta pas compte ? Crée le maintenant ! ');
?>
<br><?php

echo anchor("https://www.google.com/url?sa=t&source=web&rct=j&opi=89978449&url=https://www.youtube.com/watch%3Fv%3DdQw4w9WgXcQ&ved=2ahUKEwjA_qH618eGAxWaSKQEHRrPCQEQwqsBegQIEBAG&usg=AOvVaw0aHtehaphMhOCAkCydRLZU", ' Mot de pase oublié ? ');

?>
<br><br>

  <!-- Button -->
  <button type="submit">Connexion</button>

</form>
