<?php
$message = "";
$leClient = null;

if (isset($_GET["action"]) && isset($_GET["id"])) {
	if ($_GET["action"] == "sup") {
		$controller->deleteClient($_GET["id"]);
		$message = "Client supprime";
	} elseif ($_GET["action"] == "edit") {
		$leClient = $controller->selectWhereClient($_GET["id"]);
	}
}

if (isset($_POST["modifier"])) {
	$controller->updateClient($_POST);
	$message = "Client modifie";
}

$clients = $controller->selectAllClients();
?>

<div class="card">
	<h3>Gestion des Clients</h3>
	
	<?php if ($message): ?><div class="message success"><?= $message ?></div><?php endif; ?>
	
	<?php if ($leClient): ?>
		<form method="post" style="margin-bottom:20px; padding:15px; background:#f9f9f9; border-radius:5px;">
			<h4>Modifier le client</h4>
			<input type="hidden" name="id" value="<?= $leClient["id"] ?>">
			<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px;">
				<input type="text" name="nom" value="<?= $leClient["nom"] ?>" placeholder="Nom" required>
				<input type="text" name="prenom" value="<?= $leClient["prenom"] ?>" placeholder="Prenom" required>
				<input type="email" name="email" value="<?= $leClient["email"] ?>" placeholder="Email" required>
				<input type="text" name="adresse" value="<?= $leClient["adresse"] ?>" placeholder="Adresse">
				<input type="tel" name="tel" value="<?= $leClient["tel"] ?>" placeholder="Telephone">
			</div>
			<button type="submit" name="modifier" class="btn" style="margin-top:10px; width:auto;">Modifier</button>
			<a href="index.php?page=clients" class="btn btn-secondary" style="display:inline-block; text-decoration:none; margin-top:10px;">Annuler</a>
		</form>
	<?php endif; ?>
	
	<table>
		<tr><th>ID</th><th>Nom</th><th>Prenom</th><th>Email</th><th>Telephone</th><th>Actions</th></tr>
		<?php foreach ($clients as $c): ?>
			<tr>
				<td><?= $c["id"] ?></td>
				<td><?= $c["nom"] ?></td>
				<td><?= $c["prenom"] ?></td>
				<td><?= $c["email"] ?></td>
				<td><?= $c["tel"] ?></td>
				<td>
					<a href="index.php?page=clients&action=edit&id=<?= $c["id"] ?>">Modifier</a> |
					<a href="index.php?page=clients&action=sup&id=<?= $c["id"] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
</div>