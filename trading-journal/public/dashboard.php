<?php
require_once "../includes/auth_check.php";
require_once "../includes/db.php";

$stmt = $pdo->prepare(
    "SELECT * FROM trading_accounts WHERE user_id = ?"
);
$stmt->execute([$_SESSION['user_id']]);
$accounts = $stmt->fetchAll();
?>
<?php
if (count($accounts) === 0) {
    header("Location: add_account.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>Journal de Trading</h1>

    <p>
        Bienvenue <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
    </p>

    <section>
        <h3>Résumé</h3>
        <ul>
            <li>Total trades : 0</li>
            <li>Profit total : 0</li>
            <li>Win rate : 0%</li>
        </ul>
    </section>
    <section>
        <div class="card">
  <h3>Compte(s) de trading</h3>

  <ul>
    <?php foreach ($accounts as $account): ?>
      <li>
        Capital : <?= $account['capital_depart'] ?> |
        Objectif : <?= $account['objectif_hebdo'] ?> |
        Perte max : <?= $account['perte_max'] ?>
      </li>
    <?php endforeach; ?>
  </ul>

  <a href="add_account.php">➕ Ajouter un nouveau compte</a>
</div>
    </section>

    <a href="logout.php">Déconnexion</a>

</body>

</html>