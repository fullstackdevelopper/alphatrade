<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Créer un compte</h2>

<form id="registerForm">
  <input type="text" placeholder="Nom d'utilisateur" required>
  <input type="email" placeholder="Email" required>
  <input type="password" placeholder="Mot de passe" required>
  <button>S'inscrire</button>
</form>

<p>
  <a href="index.php">Déjà un compte ?</a>
</p>

<script>
document.getElementById("registerForm").addEventListener("submit", async e => {
  e.preventDefault();
  const inputs = e.target.querySelectorAll("input");

  const res = await fetch("../api/auth.php", {
    method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify({
      action: "register",
      username: inputs[0].value,
      email: inputs[1].value,
      password: inputs[2].value
    })
  });

  const data = await res.json();
  if (data.status === "ok") {
    alert("Compte créé !");
    window.location = "index.php";
  } else {
    alert(data.message || "Erreur");
  }
});
</script>

</body>
</html>