<?php
$achats = $controller->selectAchatsByClient($_SESSION["user"]["id"]);
?>

<div class="card">
	<h3>Achats</h3>
	
	<?php if (empty($achats)): ?>
		<p>Vous n'avez pas encore effectue d'achats.</p>
		<a href="index.php?page=catalogue" class="btn" style="display:inline-block; width:auto; margin-top:10px;">Voir le catalogue</a>
	<?php else: ?>
		<table>
			<tr>
				<th>Date</th>
				<th>Livre</th>
				<th>Auteur</th>
				<th>Quantite</th>
				<th>Prix Total</th>
			</tr>
			<?php foreach ($achats as $achat): ?>
				<tr>
					<td><?= date("d/m/Y", strtotime($achat["dateAchat"])) ?></td>
					<td><?= $achat["livreTitre"] ?></td>
					<td><?= $achat["auteur"] ?></td>
					<td><?= $achat["quantite"] ?></td>
					<td><strong><?= number_format($achat["prixTotal"], 2) ?> EUR</strong></td>
				</tr>
			<?php endforeach; ?>
		</table>
		<?php $total = array_sum(array_column($achats, 'prixTotal')); ?>
		<p style="text-align:right; margin-top:15px; font-size:1.2em;"><strong>Total: <?= number_format($total, 2) ?> EUR</strong></p>
	<?php endif; ?>
</div>