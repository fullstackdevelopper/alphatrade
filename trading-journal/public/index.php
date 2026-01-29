<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Connexion</h2>

<form id="loginForm">
  <input type="email" placeholder="Email" required>
  <input type="password" placeholder="Mot de passe" required>
  <button>Se connecter</button>
</form>

<p>
  Pas encore de compte ?
  <a href="register.php">Créer un compte</a>
</p>

<script>
document.getElementById("loginForm").addEventListener("submit", async e => {
  e.preventDefault();
  const inputs = e.target.querySelectorAll("input");

  const res = await fetch("../api/auth.php", {
    method: "POST",
    headers: {"Content-Type": "application/json"},
    body: JSON.stringify({
      action: "login",
      email: inputs[0].value,
      password: inputs[1].value
    })
  });

  const data = await res.json();
  if (data.status === "ok") {
    window.location = "dashboard.php";
  } else {
    alert("Email ou mot de passe incorrect");
  }
});
</script>

</body>
</html>