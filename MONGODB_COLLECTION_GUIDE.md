# Guide MongoDB Collection - Méthodes Essentielles

Guide pédagogique des méthodes de la classe `MongoDB\Collection` pour créer des classes métier.

---

## 📚 Vue d'ensemble

La classe `MongoDB\Collection` représente une collection MongoDB et fournit des méthodes pour manipuler les documents.

```php
use MongoDB\Collection;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;
use MongoDB\BSON\Regex;

$collection = $db->selectCollection('etudiants');

```

---

## 🔍 Méthodes de Lecture (Read)

### 1. `find()` - Récupérer plusieurs documents

Retourne un curseur (itérable) de documents correspondant aux critères.

```php
// Tous les documents
$cursor = $collection->find([]);

// Avec filtre
$cursor = $collection->find(['age' => ['$gte' => 18]]);

// Avec options (tri, limite, projection)
$cursor = $collection->find(
    ['status' => 'active'],
    [
        'sort' => ['name' => 1],      // 1 = ASC, -1 = DESC
        'limit' => 10,
        'skip' => 0,
        'projection' => [             // Champs à retourner
            'name' => 1,
            'email' => 1,
            '_id' => 0                // Exclure _id
        ]
    ]
);

// Itérer les résultats
foreach ($cursor as $document) {
    echo $document['name'];
}

// Convertir en tableau
$results = iterator_to_array($cursor);
```

**Exemple classe métier:**
```php
public function getAll(int $limit = 100, int $skip = 0): array
{
    $cursor = $this->collection->find(
        [],
        [
            'limit' => $limit,
            'skip' => $skip,
            'sort' => ['created_at' => -1]
        ]
    );
    return iterator_to_array($cursor);
}

public function getActifs(): array
{
    $cursor = $this->collection->find(['status' => 'active']);
    return iterator_to_array($cursor);
}
```

---

### 2. `findOne()` - Récupérer un seul document

Retourne le premier document correspondant ou `null`.

```php
// Par ID
$etudiant = $collection->findOne(['_id' => new ObjectId($id)]);

// Par critère
$etudiant = $collection->findOne(['email' => 'etudiant@example.com']);

// Avec projection
$etudiant = $collection->findOne(
    ['_id' => new ObjectId($id)],
    ['projection' => ['password' => 0]]  // Exclure mot de passe
);
```

**Exemple classe métier:**
```php
public function getById(string $id): ?array
{
    try {
        $document = $this->collection->findOne([
            '_id' => new ObjectId($id)
        ]);
        return $document ? (array)$document : null;
    } catch (Exception $e) {
        return null;
    }
}

public function getByEmail(string $email): ?array
{
    $document = $this->collection->findOne(['email' => $email]);
    return $document ? (array)$document : null;
}
```

---

### 3. `countDocuments()` - Compter les documents

```php
// Total
$total = $collection->countDocuments([]);

// Avec filtre
$actifs = $collection->countDocuments(['status' => 'active']);

// Avec limite
$count = $collection->countDocuments([], ['limit' => 100]);
```

**Exemple classe métier:**
```php
public function count(): int
{
    return $this->collection->countDocuments([]);
}

public function countByStatus(string $status): int
{
    return $this->collection->countDocuments(['status' => $status]);
}
```

---

## ✏️ Méthodes d'Écriture (Write)

### 4. `insertOne()` - Insérer un document

```php
$result = $collection->insertOne([
    'name' => 'Jean Dupont',
    'email' => 'jean@example.com',
    'age' => 25,
    'created_at' => new UTCDateTime()
]);

// Récupérer l'ID généré
$insertedId = $result->getInsertedId();
echo "Document créé avec ID: " . $insertedId;
```

**Exemple classe métier:**
```php
public function create(array $data): string
{
    // Validation
    if (empty($data['name']) || empty($data['email'])) {
        throw new InvalidArgumentException('Name et email requis');
    }
    
    // Vérifier unicité email
    if ($this->getByEmail($data['email'])) {
        throw new Exception('Email déjà utilisé');
    }
    
    // Préparer document
    $document = [
        'name' => $data['name'],
        'email' => $data['email'],
        'age' => $data['age'] ?? null,
        'status' => 'active',
        'created_at' => new UTCDateTime(),
        'updated_at' => new UTCDateTime()
    ];
    
    $result = $this->collection->insertOne($document);
    return (string)$result->getInsertedId();
}
```

---

### 5. `insertMany()` - Insérer plusieurs documents

```php
$result = $collection->insertMany([
    ['name' => 'User1', 'email' => 'user1@example.com'],
    ['name' => 'User2', 'email' => 'user2@example.com'],
    ['name' => 'User3', 'email' => 'user3@example.com']
]);

// IDs insérés
$ids = $result->getInsertedIds();
echo "Insérés: " . $result->getInsertedCount();
```

**Exemple classe métier:**
```php
public function createBatch(array $users): array
{
    $documents = [];
    $now = new UTCDateTime();
    
    foreach ($users as $user) {
        $documents[] = [
            'name' => $user['name'],
            'email' => $user['email'],
            'created_at' => $now,
            'status' => 'active'
        ];
    }
    
    $result = $this->collection->insertMany($documents);
    return $result->getInsertedIds();
}
```

---

### 6. `updateOne()` - Modifier un document

```php
// Remplacer des champs avec $set
$result = $collection->updateOne(
    ['_id' => new ObjectId($id)],           // Filtre
    ['$set' => ['name' => 'Nouveau Nom']]   // Mise à jour
);

echo "Modifiés: " . $result->getModifiedCount();

// Incrémenter avec $inc
$collection->updateOne(
    ['_id' => new ObjectId($id)],
    ['$inc' => ['views' => 1]]
);

// Ajouter à un tableau avec $push
$collection->updateOne(
    ['_id' => new ObjectId($id)],
    ['$push' => ['tags' => 'nouveau-tag']]
);
```

**Opérateurs courants:**
- `$set` - Définir/modifier champs
- `$unset` - Supprimer champs
- `$inc` - Incrémenter/décrémenter
- `$push` - Ajouter à tableau
- `$pull` - Retirer d'un tableau
- `$addToSet` - Ajouter si absent (unique)

**Exemple classe métier:**
```php
public function update(string $id, array $data): bool
{
    // Validation
    if (isset($data['email'])) {
        $existing = $this->getByEmail($data['email']);
        if ($existing && (string)$existing['_id'] !== $id) {
            throw new Exception('Email déjà utilisé');
        }
    }
    
    // Préparer mise à jour
    $updateData = [];
    $allowedFields = ['name', 'email', 'age', 'status'];
    
    foreach ($allowedFields as $field) {
        if (isset($data[$field])) {
            $updateData[$field] = $data[$field];
        }
    }
    
    $updateData['updated_at'] = new UTCDateTime();
    
    $result = $this->collection->updateOne(
        ['_id' => new ObjectId($id)],
        ['$set' => $updateData]
    );
    
    return $result->getModifiedCount() > 0;
}

public function incrementViews(string $id): void
{
    $this->collection->updateOne(
        ['_id' => new ObjectId($id)],
        ['$inc' => ['views' => 1]]
    );
}
```

---

### 7. `updateMany()` - Modifier plusieurs documents

```php
// Désactiver tous les utilisateurs inactifs depuis 1 an
$oneYearAgo = new UTCDateTime((time() - 31536000) * 1000);

$result = $collection->updateMany(
    ['last_login' => ['$lt' => $oneYearAgo]],
    ['$set' => ['status' => 'inactive']]
);

echo "Documents modifiés: " . $result->getModifiedCount();
```

**Exemple classe métier:**
```php
public function activateAll(): int
{
    $result = $this->collection->updateMany(
        ['status' => 'pending'],
        ['$set' => ['status' => 'active', 'activated_at' => new UTCDateTime()]]
    );
    return $result->getModifiedCount();
}
```

---

### 8. `replaceOne()` - Remplacer un document entier

⚠️ Remplace TOUT le document (sauf `_id`).

```php
$result = $collection->replaceOne(
    ['_id' => new ObjectId($id)],
    [
        'name' => 'Nouveau',
        'email' => 'nouveau@example.com',
        'created_at' => new UTCDateTime()
    ]
);
```

**Usage rare** - Préférez `updateOne` avec `$set` pour modifier des champs spécifiques.

---

### 9. `deleteOne()` - Supprimer un document

```php
$result = $collection->deleteOne([
    '_id' => new ObjectId($id)
]);

echo "Supprimés: " . $result->getDeletedCount();
```

**Exemple classe métier:**
```php
public function delete(string $id): bool
{
    $result = $this->collection->deleteOne([
        '_id' => new ObjectId($id)
    ]);
    return $result->getDeletedCount() > 0;
}

// Soft delete (recommandé)
public function softDelete(string $id): bool
{
    $result = $this->collection->updateOne(
        ['_id' => new ObjectId($id)],
        ['$set' => [
            'deleted_at' => new UTCDateTime(),
            'status' => 'deleted'
        ]]
    );
    return $result->getModifiedCount() > 0;
}
```

---

### 10. `deleteMany()` - Supprimer plusieurs documents

```php
// Supprimer tous inactifs
$result = $collection->deleteMany(['status' => 'inactive']);

// Supprimer par date
$result = $collection->deleteMany([
    'created_at' => ['$lt' => new UTCDateTime((time() - 86400) * 1000)]
]);
```

---

## 🔎 Recherche Avancée

### 11. Recherche textuelle avec Regex

```php
// Recherche insensible à la casse
$cursor = $collection->find([
    'name' => new Regex('jean', 'i')  // 'i' = case insensitive
]);

// Commence par
$cursor = $collection->find([
    'email' => new Regex('^admin', 'i')
]);

// Contient
$cursor = $collection->find([
    'description' => new Regex('mongodb', 'i')
]);
```

**Exemple classe métier:**
```php
public function searchByName(string $query): array
{
    $cursor = $this->collection->find([
        'name' => new Regex($query, 'i')
    ], [
        'limit' => 50,
        'sort' => ['name' => 1]
    ]);
    return iterator_to_array($cursor);
}
```

---

### 12. Opérateurs de comparaison

```php
// $gt (greater than), $gte, $lt, $lte
$cursor = $collection->find([
    'age' => ['$gte' => 18, '$lt' => 65]
]);

// $in, $nin (not in)
$cursor = $collection->find([
    'status' => ['$in' => ['active', 'pending']]
]);

// $ne (not equal)
$cursor = $collection->find([
    'status' => ['$ne' => 'deleted']
]);

// $exists
$cursor = $collection->find([
    'email' => ['$exists' => true]
]);
```

**Exemple classe métier:**
```php
public function getByAgeRange(int $min, int $max): array
{
    $cursor = $this->collection->find([
        'age' => ['$gte' => $min, '$lte' => $max]
    ]);
    return iterator_to_array($cursor);
}

public function getByStatuses(array $statuses): array
{
    $cursor = $this->collection->find([
        'status' => ['$in' => $statuses]
    ]);
    return iterator_to_array($cursor);
}
```

---

### 13. Opérateurs logiques

```php
// $and
$cursor = $collection->find([
    '$and' => [
        ['age' => ['$gte' => 18]],
        ['status' => 'active']
    ]
]);

// $or
$cursor = $collection->find([
    '$or' => [
        ['email' => 'admin@example.com'],
        ['role' => 'admin']
    ]
]);

// $nor (ni l'un ni l'autre)
$cursor = $collection->find([
    '$nor' => [
        ['status' => 'deleted'],
        ['status' => 'banned']
    ]
]);
```

---

## 📊 Agrégation Simple

### 14. `aggregate()` - Pipeline d'agrégation

```php
// Grouper et compter
$cursor = $collection->aggregate([
    ['$group' => [
        '_id' => '$status',
        'count' => ['$sum' => 1]
    ]]
]);

// Avec filtre et tri
$cursor = $collection->aggregate([
    ['$match' => ['age' => ['$gte' => 18]]],
    ['$group' => [
        '_id' => '$city',
        'total' => ['$sum' => 1],
        'avgAge' => ['$avg' => '$age']
    ]],
    ['$sort' => ['total' => -1]],
    ['$limit' => 10]
]);
```

**Exemple classe métier:**
```php
public function getStatsByStatus(): array
{
    $cursor = $this->collection->aggregate([
        ['$group' => [
            '_id' => '$status',
            'count' => ['$sum' => 1]
        ]],
        ['$sort' => ['count' => -1]]
    ]);
    return iterator_to_array($cursor);
}
```

---

## 🎯 Exemple Complet de Classe Métier

```php
<?php

namespace App\Models;

use MongoDB\Collection;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;
use MongoDB\BSON\Regex;
use Exception;
use InvalidArgumentException;

class Etudiant
{
    private Collection $collection;
    
    public function __construct(Collection $collection)
    {
        $this->collection = $collection;
    }
    
    /**
     * Créer un étudiant
     */
    public function create(array $data): string
    {
        // Validation
        $this->validate($data);
        
        // Vérifier unicité email
        if ($this->getByEmail($data['email'])) {
            throw new Exception('Email déjà utilisé');
        }
        
        // Préparer document
        $document = [
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'age' => $data['age'] ?? null,
            'status' => 'active',
            'created_at' => new UTCDateTime(),
            'updated_at' => new UTCDateTime()
        ];
        
        $result = $this->collection->insertOne($document);
        return (string)$result->getInsertedId();
    }
    
    /**
     * Récupérer tous les étudiants avec pagination
     */
    public function getAll(int $page = 1, int $perPage = 20): array
    {
        $skip = ($page - 1) * $perPage;
        
        $cursor = $this->collection->find(
            ['status' => ['$ne' => 'deleted']],
            [
                'limit' => $perPage,
                'skip' => $skip,
                'sort' => ['created_at' => -1]
            ]
        );
        
        return iterator_to_array($cursor);
    }
    
    /**
     * Récupérer par ID
     */
    public function getById(string $id): ?array
    {
        try {
            $document = $this->collection->findOne([
                '_id' => new ObjectId($id),
                'status' => ['$ne' => 'deleted']
            ]);
            return $document ? (array)$document : null;
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Récupérer par email
     */
    public function getByEmail(string $email): ?array
    {
        $document = $this->collection->findOne([
            'email' => strtolower(trim($email))
        ]);
        return $document ? (array)$document : null;
    }
    
    /**
     * Rechercher par nom
     */
    public function searchByName(string $query): array
    {
        $cursor = $this->collection->find(
            [
                'name' => new Regex($query, 'i'),
                'status' => ['$ne' => 'deleted']
            ],
            [
                'limit' => 50,
                'sort' => ['name' => 1]
            ]
        );
        return iterator_to_array($cursor);
    }
    
    /**
     * Mettre à jour
     */
    public function update(string $id, array $data): bool
    {
        // Validation
        if (isset($data['name'])) {
            $this->validateName($data['name']);
        }
        
        if (isset($data['email'])) {
            $this->validateEmail($data['email']);
            
            // Vérifier unicité
            $existing = $this->getByEmail($data['email']);
            if ($existing && (string)$existing['_id'] !== $id) {
                throw new Exception('Email déjà utilisé');
            }
        }
        
        // Préparer mise à jour
        $updateData = [];
        $allowedFields = ['name', 'email', 'age', 'status'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $field === 'email' 
                    ? strtolower(trim($data[$field]))
                    : $data[$field];
            }
        }
        
        $updateData['updated_at'] = new UTCDateTime();
        
        $result = $this->collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => $updateData]
        );
        
        return $result->getModifiedCount() > 0;
    }
    
    /**
     * Supprimer (soft delete)
     */
    public function delete(string $id): bool
    {
        $result = $this->collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => [
                'status' => 'deleted',
                'deleted_at' => new UTCDateTime()
            ]]
        );
        
        return $result->getModifiedCount() > 0;
    }
    
    /**
     * Compter
     */
    public function count(): int
    {
        return $this->collection->countDocuments([
            'status' => ['$ne' => 'deleted']
        ]);
    }
    
    /**
     * Statistiques par statut
     */
    public function getStatsByStatus(): array
    {
        $cursor = $this->collection->aggregate([
            ['$match' => ['status' => ['$ne' => 'deleted']]],
            ['$group' => [
                '_id' => '$status',
                'count' => ['$sum' => 1]
            ]],
            ['$sort' => ['count' => -1]]
        ]);
        
        return iterator_to_array($cursor);
    }
    
    /**
     * Validation complète
     */
    private function validate(array $data): void
    {
        if (empty($data['name'])) {
            throw new InvalidArgumentException('Le nom est requis');
        }
        
        if (empty($data['email'])) {
            throw new InvalidArgumentException('L\'email est requis');
        }
        
        $this->validateName($data['name']);
        $this->validateEmail($data['email']);
    }
    
    private function validateName(string $name): void
    {
        if (strlen($name) < 2) {
            throw new InvalidArgumentException('Le nom doit contenir au moins 2 caractères');
        }
        
        if (strlen($name) > 100) {
            throw new InvalidArgumentException('Le nom ne peut dépasser 100 caractères');
        }
    }
    
    private function validateEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Email invalide');
        }
    }
}
```

---

## 📋 Résumé des Méthodes

| Méthode | Usage | Retour |
|---------|-------|--------|
| `find()` | Récupérer plusieurs documents | Curseur itérable |
| `findOne()` | Récupérer un document | Document ou null |
| `countDocuments()` | Compter | int |
| `insertOne()` | Insérer un | InsertOneResult |
| `insertMany()` | Insérer plusieurs | InsertManyResult |
| `updateOne()` | Modifier un | UpdateResult |
| `updateMany()` | Modifier plusieurs | UpdateResult |
| `replaceOne()` | Remplacer un | UpdateResult |
| `deleteOne()` | Supprimer un | DeleteResult |
| `deleteMany()` | Supprimer plusieurs | DeleteResult |
| `aggregate()` | Agrégation | Curseur |

---

## 💡 Bonnes Pratiques

1. **Toujours valider les données** avant insertion/mise à jour
2. **Utiliser soft delete** plutôt que suppression physique
3. **Gérer les exceptions** (ObjectId invalide, connexion perdue)
4. **Limiter les résultats** (`limit`) pour éviter surcharge mémoire
5. **Utiliser projection** pour ne récupérer que les champs nécessaires
6. **Indexer les champs** recherchés fréquemment (email, status)
7. **Préférer `$set`** à `replaceOne` pour modifications partielles
8. **Logger les erreurs** pour debugging
9. **Utiliser transactions** pour opérations multiples critiques
10. **Encoder les timestamps** avec `UTCDateTime` pour cohérence

---

## 🎓 Exercices Pratiques

### Exercice 1: Classe Product
Créez une classe `Product` avec:
- CRUD complet
- Recherche par nom/catégorie
- Gestion stock (increment/decrement)
- Produits en promotion

### Exercice 2: Classe Article (Blog)
- Création avec slug généré
- Recherche fulltext (titre + contenu)
- Publication/dépublication
- Statistiques par auteur

### Exercice 3: Classe Order (Commande)
- Statut (pending, paid, shipped, delivered)
- Calcul total automatique
- Historique des changements de statut
- Agrégation CA par mois

---

**Bon code ! 🚀**
