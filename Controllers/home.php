<div class="card">
	<h3>Tableau de bord</h3>
	<p>Bienvenue dans l'espace de gestion Fnac.</p>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:20px;border-radius: 8px;">
	<div class="card" style="text-align:center; background:#e4a900;border-radius: 8px;">
		<h3 style="border:none;">Clients</h3>
		<p style="font-size:2em; font-weight:bold;"><?= count($controller->selectAllClients()) ?></p>
		<a href="index.php?page=clients">Gerer</a>
	</div>
	<div class="card" style="text-align:center;border-radius: 8px;background:#D5e6AB">
		<h3 style="border:none;">Livres</h3>
		<p style="font-size:2em; font-weight:bold;"><?= count($controller->selectAllLivres()) ?></p>
		<a href="index.php?page=livres">Gerer</a>
	</div>
	<div class="card" style="text-align:center; background:#333; color:white;border-radius: 8px;">
		<h3 style="border:none; color:#e4a900;">Achats</h3>
		<p style="font-size:2em; font-weight:bold;"><?= count($controller->selectAllAchats()) ?></p>
		<a href="index.php?page=achats" style="color:#e4a900;">Voir</a>
	</div>
	<div class="card" style="text-align:center;border-radius: 8px;background:#D5e6FF">
		<h3 style="border:none;">Locations</h3>
		<p style="font-size:2em; font-weight:bold;"><?= count($controller->selectAllLocations()) ?></p>
		<a href="index.php?page=locations">Gerer</a>
	</div>
</div>