<?php
// catalogue.php

$message = "";

if (isset($_POST["acheter"])) {
	$livre = $controller->selectWhereLivre($_POST["idLivre"]);
	$data = array(
		"idClient" => $_SESSION["user"]["id"],
		"idLivre" => $_POST["idLivre"],
		"quantite" => $_POST["quantite"],
		"prixTotal" => $livre["prix"] * $_POST["quantite"]
	);
	$controller->insertAchat($data);
	$message = "Achat effectue ! Total: " . number_format($data["prixTotal"], 2) . " EUR";
}

if (isset($_POST["louer"])) {
	$livre = $controller->selectWhereLivre($_POST["idLivre"]);
	$data = array(
		"idClient" => $_SESSION["user"]["id"],
		"idLivre" => $_POST["idLivre"],
		"dateRetourPrevue" => $_POST["dateRetour"],
		"prixLocation" => $livre["prixLocation"]
	);
	$controller->insertLocation($data);
	$message = "Location effectuee ! Prix: " . number_format($livre["prixLocation"], 2) . " EUR";
}

// Récupération des livres : on conserve le nom $livres
$livres = $controller->getLivresDisponibles();

// Sécurité : si la méthode retourne null ou autre chose, on s'assure d'avoir un tableau
if (!is_array($livres) && !($livres instanceof Traversable)) {
    $livres = [];
}
?>

<h2>Catalogue des Livres</h2>

<?php if ($message): ?>
	<div class="message success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<?php if (empty($livres)): ?>
	<p>Aucun livre disponible pour le moment.</p>
<?php else: ?>
<div class="book-grid">
<?php foreach ($livres as $book): ?>
  <div class="book-card">
    <img class="book-cover" src="<?= htmlspecialchars($book['cover'] ?? 'asset/default-cover.png') ?>" alt="<?= htmlspecialchars($book['titre'] ?? 'Couverture') ?>">

    <div class="book-info">
      <div class="book-title"><?= htmlspecialchars($book['titre'] ?? 'Titre inconnu') ?></div>
      <div class="book-author"><?= htmlspecialchars($book['auteur'] ?? 'Auteur inconnu') ?></div>
      <div class="book-excerpt"><?= htmlspecialchars(mb_strimwidth($book['description'] ?? '', 0, 140, '…')) ?></div>
      <div class="book-actions">
        <div class="book-price"><?= isset($book['prix']) ? number_format((float)$book['prix'], 2, ',', ' ') . ' €' : '' ?></div>

        <!-- Exemple d'action achat rapide -->
        <form method="post" style="display:inline-block;margin:0 6px;">
          <input type="hidden" name="idLivre" value="<?= (int)($book['id'] ?? 0) ?>">
          <input type="hidden" name="quantite" value="1">
          <button class="btn-small btn-add" type="submit" name="acheter"><i class="fas fa-shopping-cart"></i> Acheter</button>
        </form>

        <!-- Exemple d'action location -->
        <form method="post" style="display:inline-block;margin:0 6px;">
          <input type="hidden" name="idLivre" value="<?= (int)($book['id'] ?? 0) ?>">
          <input type="date" name="dateRetour" required>
          <button class="btn-small" type="submit" name="louer">Louer</button>
        </form>

        <a class="btn-small" href="index.php?page=livre&id=<?= (int)($book['id'] ?? 0) ?>">Voir</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
</div>
<?php endif; ?>
