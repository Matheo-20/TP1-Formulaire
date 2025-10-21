<?php
/*
Tout le code doit se faire dans ce fichier PHP

Réalisez un formulaire HTML contenant :
- firstname
- lastname
- email
- pwd
- pwdConfirm



Créer une table "user" dans la base de données, regardez le .env à la racine et faites un build de docker
si vous n'arrivez pas à les récupérer pour qu'il les prenne en compte

Lors de la validation du formulaire vous devez :
- Nettoyer les valeurs, exemple trim sur l'email et lowercase (5 points)
- Attention au mot de passe (3 points)
- Attention à l'unicité de l'email (4 points)
- Vérifier les champs sachant que le prénom et le nom sont facultatifs
- Insérer en BDD avec PDO et des requêtes préparées si tout est OK (4 points)
- Sinon afficher les erreurs et remettre les valeurs pertinantes dans les inputs (4 points)

Le design je m'en fiche mais pas la sécurité

Bonus de 3 points si vous arrivez à envoyer un mail via un compte SMTP de votre choix
pour valider l'adresse email en bdd

Pour le : 22 Octobre 2025 - 8h
M'envoyer un lien par mail de votre repo sur y.skrzypczyk@gmail.com
Objet du mail : TP1 - 2IW3 - Nom Prénom
Si vous ne savez pas mettre votre code sur un repo envoyez moi une archive
*/


// Pour ce connecter à la base


$pdo = new PDO('pgsql:host=db;port=5432;dbname=devdb', 'devuser', 'devpass');

$errors = [];
$values = ['firstname' => '', 'lastname' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage des données
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pwd = $_POST['pwd'] ?? '';
    $pwdConfirm = $_POST['pwdConfirm'] ?? '';

    // Stocke les valeurs si jms l'utilisateur fait une erreur
    $values['firstname'] = $firstname;
    $values['lastname'] = $lastname;
    $values['email'] = $email;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Adresse email invalide.";
    }


    // Confirmation du mot de passe
    if (strlen($pwd) < 8) {
        $errors['pwd'] = "Mot de passe trop court.";
    }

    if ($pwd !== $pwdConfirm) {
        $errors['pwdConfirm'] = "Les mots de passe ne sont pas identiques.";
    }

    // Vérifie si l'email est déja utilisé
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT 1 FROM "user" WHERE email = :email');
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $errors['email'] = "Cette email est déjà utilisé.";
        }
    }

    // Insertion des valeurs si il y a aucune erreur
    if (!$errors) {
        $hash = password_hash($pwd, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
                'INSERT INTO "user" (firstname, lastname, email, pwd) VALUES (:firstname, :lastname, :email, :pwd)'
        );
        $stmt->execute([
                ':firstname' => $firstname,
                ':lastname' => $lastname,
                ':email' => $email,
                ':pwd' => $hash
        ]);

        echo "<p style='color: black;'>Inscription valider</p>";

        // Réinitialise les valeurs
        $values = ['firstname' => '', 'lastname' => '', 'email' => ''];
    }
}

?>


<form method="POST">
    <label>firstname</label>
    <input type="text" name="firstname" value="<?= $values['firstname'] ?>">
    <br>

    <label>lastname</label>
    <input type="text" name="lastname" value="<?= $values['lastname'] ?>">
    <br>

    <label>email</label>
    <input type="email" name="email" value="<?= $values['email'] ?>">
    <br>

    <label>pwd</label>
    <input type="password" name="pwd">
    <br>

    <label>pwdConfirm</label>
    <input type="password" name="pwdConfirm">
    <br>
    <br>
    <button type="submit">S'inscrire</button>
</form>



<?php
if ($errors):
    ?>
    <ul style="color:black">
        <?php
        foreach ($errors as $error):
            ?>
            <li><?= $error ?></li>
        <?php
        endforeach;
        ?>
    </ul>
<?php endif; ?>


