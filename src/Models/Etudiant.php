<?php

namespace App\Models;

use App\Database\MongoDBConnection;
use MongoDB\Collection;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

/**
 * Modèle Etudiant - Gestion des étudiants avec MongoDB
 */
class Etudiant
{
    private Collection $collection;

    public function __construct()
    {
        $database = MongoDBConnection::getInstance()->getDatabase();
        $this->collection = $database->selectCollection('etudiants');
    }

    /**
     * Récupère tous les étudiants
     */
    public function getAll(): array
    {
        $cursor = $this->collection->find([], ['sort' => ['nom' => 1]]);
        return $cursor->toArray();
    }

    /**
     * Récupère un étudiant par son ID
     */
    public function getById(string $id): ?object
    {
        try {
            return $this->collection->findOne(['_id' => new ObjectId($id)]);
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Récupère un étudiant par son email
     */
    public function getByEmail(string $email): ?object
    {
        return $this->collection->findOne(['email' => $email]);
    }

    /**
     * Crée un nouvel étudiant
     */
    public function create(array $data): ?string
    {
        $result = $this->collection->insertOne($data);
        return (string) $result->getInsertedId();
    }

    /**
     * Met à jour un étudiant
     */
    public function update(string $id, array $data): bool
    {
        try {
            $result = $this->collection->updateOne(
                ['_id' => new ObjectId($id)],
                ['$set' => $data]
            );
            return $result->getModifiedCount() > 0 || $result->getMatchedCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Supprime un étudiant
     */
    public function delete(string $id): bool
    {
        try {
            $result = $this->collection->deleteOne(['_id' => new ObjectId($id)]);
            return $result->getDeletedCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Recherche des étudiants par nom
     */
    public function searchByName(string $name): array
    {
        $regex = new \MongoDB\BSON\Regex($name, 'i');
        $cursor = $this->collection->find([
            'nom' => $regex
        ]);
        return $cursor->toArray();
    }

    /**
     * Compte le nombre total d'étudiants
     */
    public function count(): int
    {
        return $this->collection->countDocuments();
    }
}
