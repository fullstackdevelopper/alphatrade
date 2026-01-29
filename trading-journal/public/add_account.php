<?php
require_once "../includes/auth_check.php";
require_once "../includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $capital = $_POST['capital'];
    $objectif = $_POST['objectif'];
    $perte = $_POST['perte'];

    if ($capital > 0 && $objectif > 0 && $perte > 0) {
        $stmt = $pdo->prepare(
          "INSERT INTO trading_accounts (user_id, capital_depart, objectif_hebdo, perte_max)
           VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
          $_SESSION['user_id'],
          $capital,
          $objectif,
          $perte
        ]);

        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un compte</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">
  <h2>Ajouter un compte de trading</h2>

  <form method="POST">
    <input type="number" step="0.01" name="capital" placeholder="Capital de départ" required>
    <input type="number" step="0.01" name="objectif" placeholder="Objectif hebdomadaire" required>
    <input type="number" step="0.01" name="perte" placeholder="Perte maximale autorisée" required>
    <button>Enregistrer le compte</button>
  </form>
</div>

</body>
</html>