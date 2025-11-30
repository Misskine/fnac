<?php
$message = "";

if (isset($_POST["modifier"])) {
	$data = array(
		"id" => $_SESSION["user"]["id"],
		"nom" => $_POST["nom"],
		"prenom" => $_POST["prenom"],
		"email" => $_POST["email"],
		"adresse" => $_POST["adresse"],
		"tel" => $_POST["tel"]
	);
	$controller->updateClient($data);
	$_SESSION["user"] = $controller->selectWhereClient($_SESSION["user"]["id"]);
	$message = "Informations mises a jour !";
}

$client = $_SESSION["user"];
?>

<div class="card" style="max-width:600px;">
	<h3>Compte</h3>
	
	<?php if ($message): ?>
		<div class="message success"><?= $message ?></div>
	<?php endif; ?>
	
	<form method="post">
		<div class="form-group"><label>Nom :</label><input type="text" name="nom" value="<?= $client["nom"] ?>" required></div>
		<div class="form-group"><label>Prenom :</label><input type="text" name="prenom" value="<?= $client["prenom"] ?>" required></div>
		<div class="form-group"><label>Email :</label><input type="email" name="email" value="<?= $client["email"] ?>" required></div>
		<div class="form-group"><label>Adresse :</label><input type="text" name="adresse" value="<?= $client["adresse"] ?>"></div>
		<div class="form-group"><label>Telephone :</label><input type="tel" name="tel" value="<?= $client["tel"] ?>"></div>
		<div class="form-group"><label>Membre depuis :</label><input type="text" value="<?= date("d/m/Y", strtotime($client["dateInscription"])) ?>" disabled></div>
		<button type="submit" name="modifier" class="btn">Mettre a jour</button>
	</form>
</div>