<?php
$message = "";
$leLivre = null;

if (isset($_GET["action"]) && isset($_GET["id"])) {
	if ($_GET["action"] == "sup") {
		$controller->deleteLivre($_GET["id"]);
		$message = "Livre supprime";
	} elseif ($_GET["action"] == "edit") {
		$leLivre = $controller->selectWhereLivre($_GET["id"]);
	}
}

if (isset($_POST["ajouter"]) || isset($_POST["modifier"])) {
    $coverPath = $leLivre['cover'] ?? null; // couverture existante si modification
    
    // --- Gestion sécurisée de l'upload de l'image ---
    if (isset($_FILES['cover']) && $_FILES['cover']['error'] == 0) {
        $uploadDir = 'uploads/covers/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $filename = uniqid() . '.' . $ext;
            $targetFile = $uploadDir . $filename;
            if (move_uploaded_file($_FILES['cover']['tmp_name'], $targetFile)) {
				$coverPath = $targetFile;
				error_log("Upload réussi : $coverPath");
			} else {
				error_log("Échec de l'upload : " . $_FILES['cover']['error']);
			}

    }}

    // --- Préparer les données à enregistrer ---
    $data = $_POST;
    $data['cover'] = $coverPath;

    // Gestion du checkbox disponibleLocation
    $data['disponibleLocation'] = isset($_POST['disponibleLocation']) ? 1 : 0;

    // --- Appel à la base ---
    if (isset($_POST["ajouter"])) {
        $controller->insertLivre($data);
        $message = "Livre ajouté avec couverture";
    } elseif (isset($_POST["modifier"])) {
        $controller->updateLivre($data);
        $message = "Livre modifié avec couverture";
    }
}



$livres = $controller->selectAllLivres();
?>

<div class="card">
	<h3>Gestion des Livres</h3>
	
	<?php if ($message): ?><div class="message success"><?= $message ?></div><?php endif; ?>
	
	<form method="post" enctype="multipart/form-data" style="margin-bottom:20px; padding:15px; background:#f9f9f9; border-radius:5px;">
		<h4><?= $leLivre ? "Modifier le livre" : "Ajouter un livre" ?></h4>
		<?php if ($leLivre): ?><input type="hidden" name="id" value="<?= $leLivre["id"] ?>"><?php endif; ?>
		<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:10px;">
			<input type="text" name="titre" value="<?= $leLivre["titre"] ?? "" ?>" placeholder="Titre" required>
			<input type="text" name="auteur" value="<?= $leLivre["auteur"] ?? "" ?>" placeholder="Auteur" required>
			<input type="text" name="isbn" value="<?= $leLivre["isbn"] ?? "" ?>" placeholder="ISBN">
			<select name="genre">
				<option value="Roman" <?= (isset($leLivre["genre"]) && $leLivre["genre"]=="Roman")?"selected":"" ?>>Roman</option>
				<option value="Science-Fiction" <?= (isset($leLivre["genre"]) && $leLivre["genre"]=="Science-Fiction")?"selected":"" ?>>Science-Fiction</option>
				<option value="Fantastique" <?= (isset($leLivre["genre"]) && $leLivre["genre"]=="Fantastique")?"selected":"" ?>>Fantastique</option>
				<option value="Policier" <?= (isset($leLivre["genre"]) && $leLivre["genre"]=="Policier")?"selected":"" ?>>Policier</option>
				<option value="Conte" <?= (isset($leLivre["genre"]) && $leLivre["genre"]=="Conte")?"selected":"" ?>>Conte</option>
			</select>
			<input type="number" step="0.01" name="prix" value="<?= $leLivre["prix"] ?? "" ?>" placeholder="Prix achat" required>
			<input type="number" step="0.01" name="prixLocation" value="<?= $leLivre["prixLocation"] ?? "" ?>" placeholder="Prix location" required>
			<input type="number" name="stock" value="<?= $leLivre["stock"] ?? "0" ?>" placeholder="Stock" required>
			<label><input type="checkbox" name="disponibleLocation" <?= ($leLivre["disponibleLocation"] ?? 1) ? "checked" : "" ?>> Location</label>
			<input type="file" name="cover" <?= $leLivre ? "" : "required" ?>>
			<?php if ($leLivre && !empty($leLivre['cover'])): ?>
				<img src="<?= htmlspecialchars($leLivre['cover']) ?>" alt="Couverture actuelle" style="max-width:100px; margin-top:5px;">
			<?php endif; ?>
		</div>
		<button type="submit" name="<?= $leLivre ? "modifier" : "ajouter" ?>" class="btn" style="margin-top:10px; width:auto;"><?= $leLivre ? "Modifier" : "Ajouter" ?></button>
		<?php if ($leLivre): ?><a href="index.php?page=livres" class="btn btn-secondary" style="display:inline-block; margin-top:10px;">Annuler</a><?php endif; ?>
	</form>

	
	<table>
		<tr><th>ID</th><th>Titre</th><th>Auteur</th><th>Genre</th><th>Prix</th><th>Stock</th><th>Actions</th></tr>
		<?php foreach ($livres as $l): ?>
			<tr>
				<td><?= $l["id"] ?></td>
				<td><?= $l["titre"] ?></td>
				<td><?= $l["auteur"] ?></td>
				<td><?= $l["genre"] ?></td>
				<td><?= number_format($l["prix"], 2) ?> EUR</td>
				<td><?= $l["stock"] ?></td>
				<td>
					<a href="index.php?page=livres&action=edit&id=<?= $l["id"] ?>">Modifier</a> |
					<a href="index.php?page=livres&action=sup&id=<?= $l["id"] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
</div>