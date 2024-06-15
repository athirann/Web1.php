<?=validation_errors(); ?>
<?=form_open('user/create')?>
  <!-- Grid -->
  <div class="grid">

	<!-- Markup example 1: input is inside label -->
	<label for="prenom">
	Prénom
	<input type="text" id="prenom" name="prenom" placeholder="Prénom" value="<?=set_value('prenom')?>"required>
	</label>

	<label for="nom">
	 Nom 
	 <input type="text" id="nom" name="nom" placeholder="nom" value="<?=set_value('nom')?>" required>
	</label>
  </div>
  <!-- Markup example 2: input is after label -->
  <label for="email">Adresse mail</label>
  <input type="email" id="email" name="email" placeholder="Email" value="<?=set_value('email')?>" required>
<div class="grid">
	<label for="password">Mot de passe
	<input type="password" id="password" name="password" placeholder="Mot de passe" value="<?=set_value('password')?>" required>
</label>
<label for="password">Confirmer le mot de passe
<input type="password" id="cpassword" name="cpassword" placeholder="Confirmez votre mot de passe" value="<?=set_value('cpassword')?>" required>
</label>

</div>
  <!-- Button -->
  <button type="submit">Valider</button>
</form>