<?php
class Model {
	private $pdo;

	public function __construct() {
		$url = "mysql:host=localhost;dbname=FnacGestion";
		$user = "root";
		$password = "";
		
		try {
			$this->pdo = new PDO($url, $user, $password);
			$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		} catch (\Exception $e) {
			die("Erreur de connexion: " . $e->getMessage());
		}
	}

	public function loginClient($email, $password) {
		$req = "SELECT * FROM Client WHERE email = :email;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":email" => $email));
		$client = $exec->fetch(PDO::FETCH_ASSOC);
		if ($client && $password == $client['password']) {
			return $client;
		}
		return false;
	}

	public function loginEmploye($email, $password) {
		$req = "SELECT * FROM Employe WHERE email = :email;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":email" => $email));
		$employe = $exec->fetch(PDO::FETCH_ASSOC);
		if ($employe && $password == $employe['password']) {
			return $employe;
		}
		return false;
	}

	public function registerClient($tab) {
		$req = "INSERT INTO Client VALUES (null, :nom, :prenom, :email, :password, :adresse, :tel, :dateInscription);";
		$donnes = array(
			":nom" => $tab["nom"],
			":prenom" => $tab["prenom"],
			":email" => $tab["email"],
			":password" => $tab["password"],
			":adresse" => $tab["adresse"],
			":tel" => $tab["tel"],
			":dateInscription" => date('Y-m-d')
		);
		$exec = $this->pdo->prepare($req);
		return $exec->execute($donnes);
	}

	public function emailExists($email, $type = 'client') {
		$table = ($type == 'client') ? 'Client' : 'Employe';
		$req = "SELECT id FROM $table WHERE email = :email;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":email" => $email));
		return $exec->fetch() !== false;
	}

	public function selectAllClients() {
		$req = "SELECT * FROM Client;";
		$exec = $this->pdo->prepare($req);
		$exec->execute();
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectWhereClient($id) {
		$req = "SELECT * FROM Client WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":id" => $id));
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	public function deleteClient($id) {
		$req = "DELETE FROM Client WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":id" => $id));
	}

	public function updateClient($tab) {
		$req = "UPDATE Client SET nom = :nom, prenom = :prenom, email = :email, adresse = :adresse, tel = :tel WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":nom" => $tab["nom"], ":prenom" => $tab["prenom"], ":email" => $tab["email"], ":adresse" => $tab["adresse"], ":tel" => $tab["tel"], ":id" => $tab["id"]));
	}

	public function selectAllLivres() {
		$req = "SELECT * FROM Livre;";
		$exec = $this->pdo->prepare($req);
		$exec->execute();
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectWhereLivre($id) {
		$req = "SELECT * FROM Livre WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":id" => $id));
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	public function insertLivre($tab) {
		$req = "INSERT INTO Livre VALUES (null, :titre, :auteur, :isbn, :genre, :prix, :prixLocation, :stock, :disponibleLocation);";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":titre" => $tab["titre"], ":auteur" => $tab["auteur"], ":isbn" => $tab["isbn"], ":genre" => $tab["genre"], ":prix" => $tab["prix"], ":prixLocation" => $tab["prixLocation"], ":stock" => $tab["stock"], ":disponibleLocation" => isset($tab["disponibleLocation"]) ? 1 : 0));
	}

	public function updateLivre($tab) {
		$req = "UPDATE Livre SET titre = :titre, auteur = :auteur, isbn = :isbn, genre = :genre, prix = :prix, prixLocation = :prixLocation, stock = :stock, disponibleLocation = :disponibleLocation WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":titre" => $tab["titre"], ":auteur" => $tab["auteur"], ":isbn" => $tab["isbn"], ":genre" => $tab["genre"], ":prix" => $tab["prix"], ":prixLocation" => $tab["prixLocation"], ":stock" => $tab["stock"], ":disponibleLocation" => isset($tab["disponibleLocation"]) ? 1 : 0, ":id" => $tab["id"]));
	}

	public function deleteLivre($id) {
		$req = "DELETE FROM Livre WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":id" => $id));
	}

	public function getLivresDisponibles() {
		$req = "SELECT * FROM Livre WHERE stock > 0;";
		$exec = $this->pdo->prepare($req);
		$exec->execute();
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectAllEmployes() {
		$req = "SELECT * FROM Employe;";
		$exec = $this->pdo->prepare($req);
		$exec->execute();
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectWhereEmploye($id) {
		$req = "SELECT * FROM Employe WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":id" => $id));
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	public function insertEmploye($tab) {
		$req = "INSERT INTO Employe VALUES (null, :nom, :prenom, :email, :password, :poste, :dateEmbauche);";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":nom" => $tab["nom"], ":prenom" => $tab["prenom"], ":email" => $tab["email"], ":password" => $tab["password"], ":poste" => $tab["poste"], ":dateEmbauche" => $tab["dateEmbauche"]));
	}

	public function updateEmploye($tab) {
		if (!empty($tab["password"])) {
			$req = "UPDATE Employe SET nom = :nom, prenom = :prenom, email = :email, password = :password, poste = :poste, dateEmbauche = :dateEmbauche WHERE id = :id;";
			$exec = $this->pdo->prepare($req);
			$exec->execute(array(":nom" => $tab["nom"], ":prenom" => $tab["prenom"], ":email" => $tab["email"], ":password" => $tab["password"], ":poste" => $tab["poste"], ":dateEmbauche" => $tab["dateEmbauche"], ":id" => $tab["id"]));
		} else {
			$req = "UPDATE Employe SET nom = :nom, prenom = :prenom, email = :email, poste = :poste, dateEmbauche = :dateEmbauche WHERE id = :id;";
			$exec = $this->pdo->prepare($req);
			$exec->execute(array(":nom" => $tab["nom"], ":prenom" => $tab["prenom"], ":email" => $tab["email"], ":poste" => $tab["poste"], ":dateEmbauche" => $tab["dateEmbauche"], ":id" => $tab["id"]));
		}
	}

	public function deleteEmploye($id) {
		$req = "DELETE FROM Employe WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":id" => $id));
	}

	public function insertAchat($tab) {
		$req = "INSERT INTO Achat VALUES (null, :dateAchat, :quantite, :prixTotal, :idClient, :idLivre, :idEmploye);";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":dateAchat" => date('Y-m-d'), ":quantite" => $tab["quantite"], ":prixTotal" => $tab["prixTotal"], ":idClient" => $tab["idClient"], ":idLivre" => $tab["idLivre"], ":idEmploye" => null));
		$this->decrementStock($tab["idLivre"], $tab["quantite"]);
	}

	public function selectAllAchats() {
		$req = "SELECT a.*, c.nom as clientNom, c.prenom as clientPrenom, l.titre as livreTitre FROM Achat a JOIN Client c ON a.idClient = c.id JOIN Livre l ON a.idLivre = l.id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute();
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectAchatsByClient($idClient) {
		$req = "SELECT a.*, l.titre as livreTitre, l.auteur FROM Achat a JOIN Livre l ON a.idLivre = l.id WHERE a.idClient = :idClient ORDER BY a.dateAchat DESC;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":idClient" => $idClient));
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function deleteAchat($id) {
		$req = "DELETE FROM Achat WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":id" => $id));
	}

	public function insertLocation($tab) {
		$req = "INSERT INTO Location VALUES (null, :dateLocation, :dateRetourPrevue, null, :prixLocation, 'En cours', :idClient, :idLivre, :idEmploye);";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":dateLocation" => date('Y-m-d'), ":dateRetourPrevue" => $tab["dateRetourPrevue"], ":prixLocation" => $tab["prixLocation"], ":idClient" => $tab["idClient"], ":idLivre" => $tab["idLivre"], ":idEmploye" => null));
	}

	public function selectAllLocations() {
		$req = "SELECT loc.*, c.nom as clientNom, c.prenom as clientPrenom, l.titre as livreTitre FROM Location loc JOIN Client c ON loc.idClient = c.id JOIN Livre l ON loc.idLivre = l.id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute();
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectLocationsByClient($idClient) {
		$req = "SELECT loc.*, l.titre as livreTitre, l.auteur FROM Location loc JOIN Livre l ON loc.idLivre = l.id WHERE loc.idClient = :idClient ORDER BY loc.dateLocation DESC;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":idClient" => $idClient));
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function deleteLocation($id) {
		$req = "DELETE FROM Location WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":id" => $id));
	}

	public function retournerLocation($id) {
		$req = "UPDATE Location SET dateRetourEffective = :dateRetour, statut = 'Termine' WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":dateRetour" => date('Y-m-d'), ":id" => $id));
	}

	private function decrementStock($idLivre, $quantite) {
		$req = "UPDATE Livre SET stock = stock - :quantite WHERE id = :id;";
		$exec = $this->pdo->prepare($req);
		$exec->execute(array(":quantite" => $quantite, ":id" => $idLivre));
	}
}