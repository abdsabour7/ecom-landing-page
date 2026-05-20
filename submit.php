<?php
// 1. Configuration dyal l-Database (Les paramètres de connexion)
$host = "localhost";
$dbname = "ecom_db";
$username = "root";
$password = ""; // F XAMPP ka-y-koun khawi default

try {
    // Connexion l l-Database b l-technique dyal PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// 2. Chof wach l-data jaya mn l-Formulaire b l-méthode POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Khod l-ma3loumat mn l-Formulaire w secure-ihom mn l-khwa
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

    // Validation sghira hta f l-Backend (Sécurité !)
    if (empty($fullname) || strlen($phone) !== 10) {
        die("Erreur : Données invalides.");
    }

    try {
        // 3. Preparation dyal l-requête SQL (Requête préparée bach n-7miw mn SQL Injection)
        $sql = "INSERT INTO orders (fullname, phone) VALUES (:fullname, :phone)";
        $stmt = $pdo->prepare($sql);
        
        // Liaison dyal l-valeurs m3a l-paramètres
        $stmt->execute([
            ':fullname' => $fullname,
            ':phone' => $phone
        ]);

        // Ila dkhl l-talab mzyan, n-biyeno sfeha dyal "Chokran"
        echo "<h1>Merci ! Votre commande a été enregistrée avec succès.</h1>";
        echo "<p>Nous vous contacterons bientôt au numéro : " . htmlspecialchars($phone) . "</p>";
        echo "<a href='index.html'>Retour à l'accueil</a>";

    } catch (PDOException $e) {
        die("Erreur lors de l'enregistrement : " . $e->getMessage());
    }
} else {
    // Ila l-wahed dkhl l had l-fichier direct bla form
    header("Location: index.html");
    exit();
}
?>