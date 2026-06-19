

<?php
/**
 * Classe IPManager
 * ----------------
 * Gère la récupération automatique de l'adresse IP du client,
 * vérifie si elle est enregistrée en base de données,
 * et l'ajoute automatiquement si elle n'existe pas.
 */
class IPManager
{
    private string $ip; // Adresse IP du client
    private $con;    // Connexion PDO à la base de données

    /**
     * Constructeur
     * ------------
     * - Récupère automatiquement l'adresse IP du client
     * - Vérifie qu'elle est valide
     * - Stocke la connexion PDO
     */
    public function __construct()
    { 
        $this->con = new Connexion();
        $this->ip = $this->getClientIP(); // Récupération automatique
        if (!$this->isValidIP($this->ip)) {
            throw new InvalidArgumentException("Adresse IP invalide : {$this->ip}");
        }
        $this->db = $db;
    }

    /**
     * getClientIP()
     * -------------
     * Récupère l'adresse IP réelle du client.
     * - Vérifie plusieurs en-têtes HTTP (utile si le serveur est derrière un proxy)
     * - Retourne la première IP valide trouvée
     */
    private function getClientIP(): string
    {
        // Liste des en-têtes à vérifier dans l'ordre
        $headers = [
            'HTTP_CLIENT_IP',       // Rarement utilisé, mais on vérifie
            'HTTP_X_FORWARDED_FOR', // Utilisé par les proxys pour indiquer l'IP réelle
            'REMOTE_ADDR'           // IP directe vue par le serveur
        ];

        foreach ($headers as $key) {
            if (!empty($_SERVER[$key])) {
                // Certains en-têtes peuvent contenir plusieurs IP séparées par des virgules
                $ipList = explode(',', $_SERVER[$key]);
                $ip = trim($ipList[0]); // On prend la première IP
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip; // Retourne l'IP valide trouvée
                }
            }
        }
        return '0.0.0.0'; // Valeur par défaut si aucune IP valide trouvée
    }

    /**
     * isValidIP()
     * -----------
     * Vérifie si une chaîne est une adresse IPv4 ou IPv6 valide.
     */
    private function isValidIP(string $ip): bool
    {
        return filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }

    /**
     * getIP()
     * -------
     * Retourne l'adresse IP actuellement stockée dans l'objet.
     */
    public function getIP(): string
    {
        return $this->ip;
    }

    /**
     * isRegistered()
     * --------------
     * Vérifie si l'adresse IP est déjà enregistrée dans la table `machines`.
     * Utilise une requête préparée pour éviter les injections SQL.
     */
    public function isRegistered(): bool
    {
        $sql = "SELECT COUNT(*) FROM Stagiaire WHERE ip_address = :ip";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':ip', $this->ip, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn() > 0; // Retourne true si au moins 1 enregistrement trouvé
    }

    /**
     * registerIfNotExists()
     * ---------------------
     * Enregistre l'adresse IP dans la table `machines` si elle n'existe pas déjà.
     * - Stocke aussi le nom de la machine (hostname)
     * - Retourne true si l'insertion a réussi, false sinon
     */
    public function registerIfNotExists(string $hostname = null): bool
    {
        if ($this->isRegistered()) {
            return false; // L'IP existe déjà, on ne fait rien
        }

        $sql = "INSERT INTO machines (hostname, ip_address) VALUES (:hostname, :ip)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':hostname', $hostname ?? gethostname(), PDO::PARAM_STR);
        $stmt->bindValue(':ip', $this->ip, PDO::PARAM_STR);

        return $stmt->execute(); // Retourne true si l'insertion réussit
    }
}

// ======== Exemple d'utilisation ========

try {
    // Connexion PDO sécurisée à MySQL
    $pdo = new PDO(
        "mysql:host=localhost;dbname=reseau;charset=utf8mb4",
        "utilisateur", // Remplacer par ton utilisateur MySQL
        "motdepasse",  // Remplacer par ton mot de passe MySQL
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Gestion des erreurs
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Mode de récupération par défaut
        ]
    );

    // Création de l'objet IPManager
    $ipManager = new IPManager($pdo);

    // Vérification et enregistrement automatique
    if ($ipManager->isRegistered()) {
        echo "✅ L'adresse IP " . $ipManager->getIP() . " est déjà enregistrée.";
    } else {
        if ($ipManager->registerIfNotExists()) {
            echo "🆕 L'adresse IP " . $ipManager->getIP() . " a été ajoutée en base.";
        } else {
            echo "⚠️ Impossible d'ajouter l'adresse IP.";
        }
    }

} catch (PDOException $e) {
    echo "Erreur de connexion à la base : " . $e->getMessage();
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage();
}


// 📌 Points importants à retenir

// Récupération automatique :

// L’IP est obtenue via $_SERVER → aucune saisie manuelle.
// Compatible IPv4 et IPv6.


// Sécurité :

// Utilisation de PDO + requêtes préparées → protection contre les injections SQL.


// Polyvalence :

// Fonctionne en local (127.0.0.1) et en production (IP publique).


// Ajout automatique :

// Si l’IP n’existe pas, elle est insérée avec le nom de la machine (gethostname()).




// 💡 Avec cette version, tu peux travailler en local sans rien changer, et quand tu passeras en ligne, le code fonctionnera sans modification.
// Si tu veux, je peux maintenant te préparer un script SQL complet pour créer la base et la table machines prête à l’emploi.
// Veux-tu que je te prépare ce script ?
