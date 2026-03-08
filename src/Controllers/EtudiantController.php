<?php

namespace App\Controllers;

use App\Models\Etudiant;

/**
 * Contrôleur pour la gestion des utilisateurs
 */
class EtudiantController
{
    private Etudiant $etudiantModel;

    public function __construct()
    {
        $this->etudiantModel = new Etudiant();
    }

    /**
     * Affiche la liste de tous les utilisateurs
     */
    public function index(): void
    {
        $etudiants = $this->etudiantModel->getAll();
        require_once __DIR__ . '/../../views/etudiants/list.php';
    }

    /**
     * Affiche le formulaire de création d'un étudiant
     */
    public function creer(): void
    {
        require_once __DIR__ . '/../../views/etudiants/create.php';
    }

    /**
     * Traite la soumission du formulaire de création
     */
    public function enregistrer(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->etudiantModel->getByEmail($_POST['email'])) {
                echo "Erreur : Un étudiant avec cet email existe déjà.";
            return;}
            $data = [
                'nom' => $_POST['nom'] ?? '',
                'email' => $_POST['email'] ?? '',
                'classe' => $_POST['classe'] ?? '',
                'telephone' => $_POST['telephone'] ?? '',
                'adresse' => $_POST['adresse'] ?? '',
                'date_creation' => new \MongoDB\BSON\UTCDateTime()
            ];

            if ($this->etudiantModel->create($data)) {
                header('Location: /');
                exit;
            } else {
                echo "Erreur lors de la création.";
            }
        }
    }

    /**
     * Affiche le formulaire d'édition d'un étudiant
     */
    public function editer(): void
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $etudiant = $this->etudiantModel->getById($id);
            if ($etudiant) {
                require_once __DIR__ . '/../../views/etudiants/edit.php';
                return;
            }
        }
        header('Location: /');
        exit;
    }

    /**
     * Traite la soumission du formulaire de modification
     */
    public function modifier(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            if ($id) {
                $data = [
                    'nom' => $_POST['nom'] ?? '',
                    'email' => $_POST['email'] ?? '',
                    'classe' => $_POST['classe'] ?? '',
                    'telephone' => $_POST['telephone'] ?? '',
                    'adresse' => $_POST['adresse'] ?? ''
                ];

                if ($this->etudiantModel->update($id, $data)) {
                    header('Location: /');
                    exit;
                } else {
                    echo "Erreur lors de la modification.";
                }
            }
        }
        header('Location: /');
    }

    /**
     * Supprime un utilisateur
     */
    public function supprimer(): void
    {
        $id = $_GET['id'] ?? $_POST['id'] ?? null;
        if ($id) {
            $this->etudiantModel->delete($id);
        }
        header('Location: /');
        exit;
    }

    /**
     * Recherche des utilisateurs
     */
    public function rechercher(): void
    {
        $query = $_GET['q'] ?? '';
        if (!empty($query)) {
            $etudiants = $this->etudiantModel->searchByName($query);
        } else {
            $etudiants = $this->etudiantModel->getAll();
        }
        
        require_once __DIR__ . '/../../views/etudiants/list.php';
    }
    
}
