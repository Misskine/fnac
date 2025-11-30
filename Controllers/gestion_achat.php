<?php
$message = "";

if (isset($_GET["action"]) && $_GET["action"] == "sup" && isset($_GET["id"])) {
	$controller->deleteAchat($_GET["id"]);
	$message = "Achat supprime";
}

$achats = $controller->selectAllAchats();
?>

<div class="card">
	<h3>Gestion des Achats</h3>
	
	<?php if ($message): ?><div class="message success"><?= $message ?></div><?php endif; ?>
	
	<?php if (empty($achats)): ?>
		<p>Aucun achat enregistre.</p>
	<?php else: ?>
		<table>
			<tr><th>ID</th><th>Date</th><th>Client</th><th>Livre</th><th>Quantite</th><th>Prix Total</th><th>Actions</th></tr>
			<?php foreach ($achats as $a): ?>
				<tr>
					<td><?= $a["id"] ?></td>
					<td><?= date("d/m/Y", strtotime($a["dateAchat"])) ?></td>
					<td><?= $a["clientNom"] ?> <?= $a["clientPrenom"] ?></td>
					<td><?= $a["livreTitre"] ?></td>
					<td><?= $a["quantite"] ?></td>
					<td><strong><?= number_format($a["prixTotal"], 2) ?> EUR</strong></td>
					<td><a href="index.php?page=achats&action=sup&id=<?= $a["id"] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a></td>
				</tr>
			<?php endforeach; ?>
		</table>
		<?php $total = array_sum(array_column($achats, 'prixTotal')); ?>
		<p style="text-align:right; margin-top:15px; font-size:1.2em;"><strong>Total: <?= number_format($total, 2) ?> EUR</strong></p>
	<?php endif; ?>
</div>