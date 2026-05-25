<?php

namespace App;
class Employe extends Database {

    protected static $table = "employes";
    private static $code_employeur, $nom, $prenom, $salaire, $montant_cotisation, $telephone, $sexe, $date_embauche, $statut, $matricule;
    private static $config;

    public function __construct($code_employeur = null, $nom = null, $prenom = null, $salaire = null, $montant_cotisation = null, $date_embauche = null, $telephone = null, $sexe = null, $matricule = null, $statut = null) {

        self::$code_employeur = $code_employeur;
        self::$nom = $nom;
        self::$prenom = $prenom;
        self::$salaire = $salaire;
        self::$montant_cotisation = $montant_cotisation;
        self::$date_embauche = $date_embauche;
        self::$telephone = $telephone;
        self::$sexe = $sexe;
        self::$statut = $statut;
        self::$matricule = $matricule;

        self::$config = (ConfigDB::getInstance())->getConfig();

        parent::__construct(self::$config);

    }

    public static function add() {

        $data = [
            'code_employeur' => self::$code_employeur,
            'nom' => self::$nom,
            'prenom' => self::$prenom,
            'telephone' => self::$telephone,
            'sexe' => self::$sexe,
            'salaire' => self::$salaire,
            'montant_cotisation' => self::$montant_cotisation,
            'date_embauche'=> self::$date_embauche,
            'statut' => self::$statut,
            'code' => bin2hex(random_bytes(16)),
            'matricule' => self::$matricule,
        ];

        try {
            self::insert(self::$table, $data);
            $id = self::$db->lastInsertId();
            return self::findByParams(self::$table, 'id = :id', ['id' => $id]);
        } catch (\Exception $th) {
            die('Erreur lors de l\'insertion utilisateur'. $th->getMessage());
        }
    }

    public static function updateInfo($code_employe, $nom, $prenom, $salaire, $telephone, $statut) {

         $data = [
            $nom,
            $prenom,
            $salaire,
            $telephone,
            $statut,
            $code_employe
        ];  
        try {
            return self::updateByParam(self::$table, 'nom = ?, prenom = ?, salaire = ?, telephone = ?, statut = ?', 'code = ?', $data);
        } catch (\Exception $th) {
            die($th->getMessage());
        }
    }

    public static function getAll() {
        return self::all(self::$table);
    }

    public static function exist (){

        $params = 'matricule = :matricule';
        $data = [
            'matricule' => self::$matricule
        ];
        return self::findByParams(self::$table, $params, $data);
    }

    public static function getByCode($code){
        return self::find(self::$table, $code);
    }

    public static function getPaginate($limit, $offset) {
        return self::paginate(self::$table, $limit, $offset);
    }

    public static function getByEmployeur($code_employeur, $limit, $offset) {
        try {

            $stmt = self::$db->prepare(query: "
                SELECT e.code, e.nom, e.prenom, e.salaire, e.telephone, e.sexe, e.date_embauche, e.statut, e.matricule, c.montant, c.date_paiement, c.statut AS statut_cotisation
                FROM ".self::$table." e
                INNER JOIN cotisations c ON e.code = c.code_employe
                WHERE e.code_employeur = :code_employeur
                ORDER BY e.nom
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue("code_employeur", $code_employeur, \PDO::PARAM_STR);
            $stmt->bindValue("limit", $limit, \PDO::PARAM_INT);
            $stmt->bindValue("offset", $offset, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Exception $th) {
            die("Error lors de le recup par employeur" . $th->getMessage());
        }
    }

    public static function getAllByEmployeur($code_employeur) {
        try {

            $stmt = self::$db->prepare(query: "
                SELECT e.statut, e.sexe
                FROM ".self::$table." e
                WHERE e.code_employeur = :code_employeur
                ORDER BY e.nom
            ");
            $stmt->bindValue("code_employeur", $code_employeur, \PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Exception $th) {
            die("Error lors de le recup par pharma" . $th->getMessage());
        }
    }

    public static function deleteOne($code) {
        try {
            return self::delete(self::$table, $code);
        } catch (\Throwable $th) {
            die('Erreur lors de la suppression'. $th->getMessage());
        }
    }
}
