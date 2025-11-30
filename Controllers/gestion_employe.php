<?php
$message = "";
$lEmploye = null;

if (isset($_GET["action"]) && isset($_GET["id"])) {
	if ($_GET["action"] == "sup") {
		$controller->deleteEmploye($_GET["id"]);
		$message = "Employe supprime";
	} elseif ($_GET["action"] == "edit") {
		$lEmploye = $controller->selectWhereEmploye($_GET["id"]);
	}
}

if (isset($_POST["ajouter"])) {
	$controller->insertEmploye($_POST);
	$message = "Employe ajoute";
}

if (isset($_POST["modifier"])) {
	$controller->updateEmploye($_POST);
	$message = "Employe modifie";
}

$employes = $controller->selectAllEmployes();
?>

<div class="card">
	<h3>Gestion des Employes</h3>
	
	<?php if ($message): ?><div class="message success"><?= $message ?></div><?php endif; ?>
	
	<form method="post" style="margin-bottom:20px; padding:15px; background:#f9f9f9; border-radius:5px;">
		<h4><?= $lEmploye ? "Modifier l'employe" : "Ajouter un employe" ?></h4>
		<?php if ($lEmploye): ?><input type="hidden" name="id" value="<?= $lEmploye["id"] ?>"><?php endif; ?>
		<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px;">
			<input type="text" name="nom" value="<?= $lEmploye["nom"] ?? "" ?>" placeholder="Nom" required>
			<input type="text" name="prenom" value="<?= $lEmploye["prenom"] ?? "" ?>" placeholder="Prenom" required>
			<input type="email" name="email" value="<?= $lEmploye["email"] ?? "" ?>" placeholder="Email" required>
			<input type="password" name="password" placeholder="<?= $lEmploye ? "Nouveau mot de passe" : "Mot de passe" ?>" <?= $lEmploye ? "" : "required" ?>>
			<select name="poste">
				<option value="Vendeur">Vendeur</option>
				<option value="Responsable">Responsable</option>
				<option value="Caissier">Caissier</option>
				<option value="Manager">Manager</option>
			</select>
			<input type="date" name="dateEmbauche" value="<?= $lEmploye["dateEmbauche"] ?? date("Y-m-d") ?>" required>
		</div>
		<button type="submit" name="<?= $lEmploye ? "modifier" : "ajouter" ?>" class="btn" style="margin-top:10px; width:auto;"><?= $lEmploye ? "Modifier" : "Ajouter" ?></button>
		<?php if ($lEmploye): ?><a href="index.php?page=employes" class="btn btn-secondary" style="display:inline-block; margin-top:10px;">Annuler</a><?php endif; ?>
	</form>
	
	<table>
		<tr><th>ID</th><th>Nom</th><th>Prenom</th><th>Email</th><th>Poste</th><th>Actions</th></tr>
		<?php foreach ($employes as $e): ?>
			<tr>
				<td><?= $e["id"] ?></td>
				<td><?= $e["nom"] ?></td>
				<td><?= $e["prenom"] ?></td>
				<td><?= $e["email"] ?></td>
				<td><?= $e["poste"] ?></td>
				<td>
					<a href="index.php?page=employes&action=edit&id=<?= $e["id"] ?>">Modifier</a> |
					<a href="index.php?page=employes&action=sup&id=<?= $e["id"] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
</div>