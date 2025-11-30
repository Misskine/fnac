<?php
$message = "";

if (isset($_GET["action"]) && isset($_GET["id"])) {
	if ($_GET["action"] == "sup") {
		$controller->deleteLocation($_GET["id"]);
		$message = "Location supprimee";
	} elseif ($_GET["action"] == "retour") {
		$controller->retournerLocation($_GET["id"]);
		$message = "Retour enregistre";
	}
}

$locations = $controller->selectAllLocations();
?>

<div class="card">
	<h3>Gestion des Locations</h3>
	
	<?php if ($message): ?><div class="message success"><?= $message ?></div><?php endif; ?>
	
	<?php if (empty($locations)): ?>
		<p>Aucune location enregistree.</p>
	<?php else: ?>
		<table>
			<tr><th>ID</th><th>Date</th><th>Client</th><th>Livre</th><th>Retour Prevu</th><th>Retour Effectif</th><th>Prix</th><th>Statut</th><th>Actions</th></tr>
			<?php foreach ($locations as $loc): ?>
				<tr>
					<td><?= $loc["id"] ?></td>
					<td><?= date("d/m/Y", strtotime($loc["dateLocation"])) ?></td>
					<td><?= $loc["clientNom"] ?> <?= $loc["clientPrenom"] ?></td>
					<td><?= $loc["livreTitre"] ?></td>
					<td><?= date("d/m/Y", strtotime($loc["dateRetourPrevue"])) ?></td>
					<td><?= $loc["dateRetourEffective"] ? date("d/m/Y", strtotime($loc["dateRetourEffective"])) : "-" ?></td>
					<td><?= number_format($loc["prixLocation"], 2) ?> EUR</td>
					<td><span class="status <?= $loc["statut"] == "En cours" ? "en-cours" : "termine" ?>"><?= $loc["statut"] ?></span></td>
					<td>
						<?php if ($loc["statut"] == "En cours"): ?>
							<a href="index.php?page=locations&action=retour&id=<?= $loc["id"] ?>" onclick="return confirm('Confirmer le retour ?')">Retour</a> |
						<?php endif; ?>
						<a href="index.php?page=locations&action=sup&id=<?= $loc["id"] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
					</td>
				</tr>
			<?php endforeach; ?>
		</table>
	<?php endif; ?>
</div>