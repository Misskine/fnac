<?php
require_once("Models/Class.php");

class Controller {
	private $model;

	public function __construct() {
		$this->model = new Model();
	}

	public function loginClient($email, $password) { return $this->model->loginClient($email, $password); }
	public function loginEmploye($email, $password) { return $this->model->loginEmploye($email, $password); }
	public function registerClient($tab) { return $this->model->registerClient($tab); }
	public function emailExists($email, $type = 'client') { return $this->model->emailExists($email, $type); }

	public function selectAllClients() { return $this->model->selectAllClients(); }
	public function selectWhereClient($id) { return $this->model->selectWhereClient($id); }
	public function deleteClient($id) { $this->model->deleteClient($id); }
	public function updateClient($tab) { $this->model->updateClient($tab); }

	public function selectAllLivres() { return $this->model->selectAllLivres(); }
	public function selectWhereLivre($id) { return $this->model->selectWhereLivre($id); }
	public function insertLivre($tab) { $this->model->insertLivre($tab); }
	public function updateLivre($tab) { $this->model->updateLivre($tab); }
	public function deleteLivre($id) { $this->model->deleteLivre($id); }
	public function getLivresDisponibles() { return $this->model->getLivresDisponibles(); }

	public function selectAllEmployes() { return $this->model->selectAllEmployes(); }
	public function selectWhereEmploye($id) { return $this->model->selectWhereEmploye($id); }
	public function insertEmploye($tab) { $this->model->insertEmploye($tab); }
	public function updateEmploye($tab) { $this->model->updateEmploye($tab); }
	public function deleteEmploye($id) { $this->model->deleteEmploye($id); }

	public function insertAchat($tab) { $this->model->insertAchat($tab); }
	public function selectAllAchats() { return $this->model->selectAllAchats(); }
	public function selectAchatsByClient($idClient) { return $this->model->selectAchatsByClient($idClient); }
	public function deleteAchat($id) { $this->model->deleteAchat($id); }

	public function insertLocation($tab) { $this->model->insertLocation($tab); }
	public function selectAllLocations() { return $this->model->selectAllLocations(); }
	public function selectLocationsByClient($idClient) { return $this->model->selectLocationsByClient($idClient); }
	public function deleteLocation($id) { $this->model->deleteLocation($id); }
	public function retournerLocation($id) { $this->model->retournerLocation($id); }
}