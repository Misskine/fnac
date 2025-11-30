<?php
$locations = $controller->selectLocationsByClient($_SESSION["user"]["id"]);
?>

<div class="card">
	<h3>Locations</h3>
	
	<?php if (empty($locations)): ?>
		<p>Vous n'avez pas encore de locations.</p>
		<a href="index.php?page=catalogue" class="btn" style="display:inline-block; width:auto; margin-top:10px;">Voir le catalogue</a>
	<?php else: ?>
		<table>
			<tr>
				<th>Date Location</th>
				<th>Livre</th>
				<th>Auteur</th>
				<th>Retour Prevu</th>
				<th>Retour Effectif</th>
				<th>Prix</th>
				<th>Statut</th>
			</tr>
			<?php foreach ($locations as $loc): ?>
				<tr>
					<td><?= date("d/m/Y", strtotime($loc["dateLocation"])) ?></td>
					<td><?= $loc["livreTitre"] ?></td>
					<td><?= $loc["auteur"] ?></td>
					<td><?= date("d/m/Y", strtotime($loc["dateRetourPrevue"])) ?></td>
					<td><?= $loc["dateRetourEffective"] ? date("d/m/Y", strtotime($loc["dateRetourEffective"])) : "-" ?></td>
					<td><?= number_format($loc["prixLocation"], 2) ?> EUR</td>
					<td><span class="status <?= $loc["statut"] == "En cours" ? "en-cours" : "termine" ?>"><?= $loc["statut"] ?></span></td>
				</tr>
			<?php endforeach; ?>
		</table>
	<?php endif; ?>
</div>