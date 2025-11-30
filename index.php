<?php
session_start();
require_once("Controllers/Class.php");

$controller = new Controller();
$message = "";

if (isset($_GET["logout"])) {
	session_destroy();
	header("Location: index.php");
	exit();
}

if (isset($_POST["login"])) {
	$email = $_POST["email"];
	$password = $_POST["password"];
	$type = $_POST["type"];

	if ($type == "client") {
		$user = $controller->loginClient($email, $password);
		if ($user) {
			$_SESSION["user"] = $user;
			$_SESSION["role"] = "client";
			header("Location: index.php");
			exit();
		} else {
			$message = "Email ou mot de passe incorrect";
		}
	} else {
		$user = $controller->loginEmploye($email, $password);
		if ($user) {
			$_SESSION["user"] = $user;
			$_SESSION["role"] = "employe";
			header("Location: index.php");
			exit();
		} else {
			$message = "Email ou mot de passe incorrect";
		}
	}
}

if (isset($_POST["register"])) {
	if ($controller->emailExists($_POST["email"], "client")) {
		$message = "Cet email est deja utilise";
	} else {
		$controller->registerClient($_POST);
		$message = "Inscription reussie ! Vous pouvez maintenant vous connecter.";
	}
}

$isLoggedIn = isset($_SESSION["user"]) && isset($_SESSION["role"]);
$role = $isLoggedIn ? $_SESSION["role"] : null;
$user = $isLoggedIn ? $_SESSION["user"] : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Fnac - Gestion Livres</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
	<style>
		:root{
			/* Fnac-inspired palette */
			--fnac-orange: #e4a900; /* accent */
			--fnac-orange-dark: #e4a900;
			--bg: #fbf9f6;
			--card: #ffffff;
			--muted: #6b6b6b;
			--text: #222222;
			--border: #ece7e1;
			--success: #28a745;
			--error: #dc3545;
			--radius: 12px;
			--radius-sm: 8px;
			--shadow-sm: 0 6px 18px rgba(34,34,34,0.06);
			--shadow-lg: 0 12px 34px rgba(34,34,34,0.10);
			--transition: 220ms cubic-bezier(.2,.8,.2,1);
		}

		*{box-sizing:border-box;margin:0;padding:0}
		html,body{height:100%}
		body{
			font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;
			background: linear-gradient(180deg,var(--bg),#fff);
			color:var(--text);
			-webkit-font-smoothing:antialiased;
			-moz-osx-font-smoothing:grayscale;
			line-height:1.5;
			letter-spacing:0.1px;
		}

		/* HEADER */
		.main-header{
			position:sticky;top:0;z-index:999;
			background:var(--card);
			box-shadow:var(--shadow-sm);
			border-bottom:3px solid rgba(255,106,0,0.12);
		}
		.header-content{
			max-width:1200px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;padding:14px 20px;gap:16px;
		}
		.logo{
			display:flex;align-items:center;gap:14px;
		}
		.logo img{height:44px;display:block;}
		.logo .brand{
			display:flex;flex-direction:column;line-height:1;
		}
		.logo .brand .title{font-weight:700;font-size:1.15rem;color:var(--text);letter-spacing:-0.4px;}
		.logo .brand .subtitle{font-size:0.85rem;color:var(--muted);font-weight:500}

		.user-info{
			display:flex;align-items:center;gap:12px;background:#fbfbfc;padding:8px 12px;border-radius:14px;border:1px solid var(--border);
			box-shadow:inset 0 1px 0 rgba(255,255,255,0.6);
		}
		.user-avatar{width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,var(--fnac-orange),var(--fnac-orange-dark));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1rem}
		.user-details{display:flex;flex-direction:column}
		.user-name{font-weight:600;color:var(--text)}
		.user-role{font-size:0.82rem;color:var(--muted)}

		.logout-btn{
			background:transparent;border:1px solid rgba(34,34,34,0.06);padding:8px 12px;border-radius:10px;cursor:pointer;font-weight:600;color:var(--fnac-orange);
			display:inline-flex;align-items:center;gap:8px;transition:all var(--transition);
		}
		.logout-btn:hover{background:rgba(255,106,0,0.06);transform:translateY(-2px)}

		/* NAV */
		.main-nav{
			background:transparent;padding:10px 0;border-bottom:1px solid var(--border);
		}
		.nav-links{max-width:1200px;margin:0 auto;display:flex;gap:10px;padding:0 20px;flex-wrap:wrap}
		.nav-link{
			display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:10px;text-decoration:none;color:var(--muted);font-weight:600;border:1px solid transparent;transition:all var(--transition);
		}
		.nav-link:hover{color:var(--fnac-orange);background:rgba(255,106,0,0.04);transform:translateY(-2px)}
		.nav-link.active{background:var(--fnac-orange);color:#fff;box-shadow:var(--shadow-sm)}

		/* MAIN */
		.main-content{max-width:1200px;margin:28px auto;padding:0 20px}
		.welcome-section{
			background:linear-gradient(90deg,var(--fnac-orange),var(--fnac-orange-dark));
			color:#fff;padding:28px;border-radius:14px;box-shadow:var(--shadow-lg);
		}
		.welcome-title{font-size:2rem;font-weight:800;margin-bottom:6px}
		.welcome-subtitle{opacity:0.95;font-size:1rem;font-weight:500}

		/* AUTH CARD */
		.auth-container{display:flex;justify-content:center;align-items:center;min-height:72vh;padding:20px}
		.auth-card{width:100%;max-width:520px;background:var(--card);border-radius:14px;overflow:hidden;box-shadow:var(--shadow-sm);border:1px solid var(--border)}
		.auth-header{
			display:flex;align-items:center;gap:12px;padding:22px;background:linear-gradient(90deg,rgba(255,106,0,0.95),var(--fnac-orange-dark));color:#fff;
		}
		.auth-header img{height:40px}
		.auth-title{font-size:1.35rem;font-weight:700}
		.auth-subtitle{font-size:0.95rem;opacity:0.95;font-weight:500}

		.auth-body{padding:22px}
		.tabs{display:flex;gap:8px;background:#fafafa;padding:6px;border-radius:12px;margin-bottom:18px;border:1px solid var(--border)}
		.tab-btn{flex:1;padding:10px;border-radius:10px;border:0;background:transparent;font-weight:600;color:var(--muted);cursor:pointer;transition:all var(--transition)}
		.tab-btn.active{background:var(--card);color:var(--fnac-orange);box-shadow:var(--shadow-sm)}

		.form-group{margin-bottom:14px}
		.form-label{display:block;margin-bottom:6px;font-weight:600;color:var(--text)}
		.form-input, .form-select{
			width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--border);background:var(--card);font-size:0.98rem;transition:all var(--transition)
		}
		.form-input:focus, .form-select:focus{outline:none;border-color:var(--fnac-orange);box-shadow:0 6px 20px rgba(255,106,0,0.08)}

		.btn{padding:12px 16px;border-radius:10px;border:0;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:10px}
		.btn-primary{background:linear-gradient(90deg,var(--fnac-orange),var(--fnac-orange-dark));color:#fff;width:100%;box-shadow:var(--shadow-sm)}
		.btn-primary:disabled{opacity:0.7;cursor:not-allowed}
		.btn-secondary{background:#fff;border:1px solid var(--border);color:var(--text)}

		.alert{display:flex;align-items:center;gap:10px;padding:12px;border-radius:10px;margin-bottom:12px}
		.alert-error{background:#fff0f0;color:var(--error);border-left:4px solid var(--error)}
		.alert-success{background:#f6ffef;color:var(--success);border-left:4px solid var(--success)}

		.test-accounts{background:#fafafa;padding:12px;border-radius:10px;border:1px solid var(--border);margin-top:12px}
		.test-accounts h4{font-size:0.95rem;margin-bottom:8px;color:var(--text)}
		.test-account{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px dashed var(--border);font-size:0.92rem}
		.test-account:last-child{border-bottom:0}

		/* DASHBOARD CARDS */
		.dashboard-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;margin-top:18px}
		.dashboard-card{background:var(--card);padding:18px;border-radius:12px;box-shadow:var(--shadow-sm);border:1px solid var(--border);transition:all var(--transition)}
		.card-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
		.card-title{font-weight:700;color:var(--text)}
		.card-icon{width:44px;height:44px;border-radius:10px;background:linear-gradient(90deg,var(--fnac-orange),var(--fnac-orange-dark));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700}

		/* small screens */
		@media (max-width:768px){
			.header-content{flex-direction:column;align-items:flex-start;padding:12px}
			.user-info{width:100%;justify-content:space-between}
			.logo .brand .title{font-size:1rem}
			.auth-card{max-width:100%}
			.welcome-title{font-size:1.5rem}
		}

		/* little loading circle */
		.loading{display:inline-block;width:18px;height:18px;border:3px solid rgba(255,255,255,0.35);border-top-color:#fff;border-radius:50%;animation:spin 1s linear infinite}
		@keyframes spin{to{transform:rotate(360deg)}}
		/* Book card layout */
.book-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
  gap: 16px;
  margin-top: 18px;
}

.book-card {
  background: var(--card, #fff);
  border-radius: 12px;
  padding: 12px;
  box-shadow: var(--shadow-sm, 0 6px 18px rgba(0,0,0,0.06));
  border: 1px solid var(--border, #ece7e1);
  display: flex;
  gap: 12px;
  align-items: flex-start;
  transition: transform 220ms cubic-bezier(.2,.8,.2,1), box-shadow 220ms;
  overflow: hidden;
}

.book-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-lg, 0 12px 34px rgba(0,0,0,0.10));
}

/* Cover */
.book-cover {
  width: 84px;
  min-width: 84px;
  height: 120px;
  border-radius: 8px;
  object-fit: cover;
  box-shadow: 0 6px 16px rgba(0,0,0,0.08);
  flex-shrink: 0;
}

/* Info column */
.book-info {
  display: flex;
  flex-direction: column;
  gap: 6px;
  flex: 1;
  min-width: 0;
}

.book-title {
  font-weight: 700;
  font-size: 1rem;
  color: var(--text, #222);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.book-author {
  font-size: 0.9rem;
  color: var(--muted, #6b6b6b);
}

.book-excerpt {
  font-size: 0.88rem;
  color: #555;
  line-height: 1.3;
  max-height: 3.9em; /* about 3 lines */
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Actions (price, buttons) */
.book-actions {
  display:flex;
  align-items:center;
  gap:8px;
  margin-top:auto;
}

.book-price {
  font-weight:800;
  color:var(--fnac-orange, #ff6a00);
  font-size:1rem;
}

.btn-small {
  padding:8px 10px;
  border-radius:8px;
  background:transparent;
  border:1px solid var(--border, #ece7e1);
  cursor:pointer;
  font-weight:700;
}
.btn-add {
  background:linear-gradient(90deg,var(--fnac-orange, #ff6a00),var(--fnac-orange-dark, #e85a00));
  color:#fff;
  border:0;
}

	</style>
</head>
<body>
	<?php
	// Inline minimal Fnac SVG as data URI for portability
	$fnac_logo_data = 'data:image/svg+xml;utf8,' . rawurlencode('
		<svg xmlns="http://www.w3.org/2000/svg" width="200" height="60" viewBox="0 0 200 60" role="img" aria-label="Fnac">
			<rect width="100%" height="100%" fill="none"/>
			<g>
				<rect x="0" y="6" width="60" height="48" rx="6" fill="#ff6a00"/>
				<text x="30" y="38" font-family="Arial, Helvetica, sans-serif" font-size="22" fill="#ffffff" font-weight="700" text-anchor="middle">fnac</text>
			</g>
			<text x="80" y="32" font-family="Inter, Arial, sans-serif" font-size="16" fill="#222" font-weight="700">Librairie</text>
		</svg>
	');
	?>

	<?php if (!$isLoggedIn): ?>
	<!-- Login/Register Page -->
	<div class="auth-container">
		<div class="auth-card">
			<div class="auth-header">
				<img src="asset/Fnac_Logo.svg.png" alt="Fnac Logo" style="height:44px;">
				<div>
					<div class="auth-title">Fnac Librairie</div>
					<div class="auth-subtitle">Votre porte vers un monde de connaissances</div>
				</div>
			</div>
			<div class="auth-body">
				<?php if ($message): ?>
					<div class="alert <?= strpos($message, 'reussie') !== false ? 'alert-success' : 'alert-error' ?>">
						<i class="fas <?= strpos($message, 'reussie') !== false ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
						<?= $message ?>
					</div>
				<?php endif; ?>

				<div class="tabs">
					<button class="tab-btn active" onclick="showTab('login')">Connexion</button>
					<button class="tab-btn" onclick="showTab('register')">Inscription</button>
				</div>

				<div id="login" class="tab-content active">
					<form method="post">
						<div class="form-group">
							<label class="form-label">Je suis :</label>
							<select name="type" class="form-select">
								<option value="client">Client</option>
								<option value="employe">Employé</option>
							</select>
						</div>
						<div class="form-group">
							<label class="form-label">Email :</label>
							<input type="email" name="email" class="form-input" required placeholder="votre@email.com">
						</div>
						<div class="form-group">
							<label class="form-label">Mot de passe :</label>
							<input type="password" name="password" class="form-input" required placeholder="Votre mot de passe">
						</div>
						<button type="submit" name="login" class="btn btn-primary">
							<i class="fas fa-sign-in-alt"></i> Se connecter
						</button>
					</form>

					<div class="test-accounts">
						<h4><i class="fas fa-key"></i> Comptes de démonstration</h4>
						<div class="test-account">
							<span class="account-type">Client:</span>
							<span class="account-details">jean@email.com / password</span>
						</div>
						<div class="test-account">
							<span class="account-type">Employé:</span>
							<span class="account-details">marie@fnac.fr / password</span>
						</div>
					</div>
				</div>

				<div id="register" class="tab-content" style="display:none;">
					<form method="post">
						<div class="form-group">
							<label class="form-label">Nom :</label>
							<input type="text" name="nom" class="form-input" required placeholder="Votre nom">
						</div>
						<div class="form-group">
							<label class="form-label">Prénom :</label>
							<input type="text" name="prenom" class="form-input" required placeholder="Votre prénom">
						</div>
						<div class="form-group">
							<label class="form-label">Email :</label>
							<input type="email" name="email" class="form-input" required placeholder="votre@email.com">
						</div>
						<div class="form-group">
							<label class="form-label">Mot de passe :</label>
							<input type="password" name="password" class="form-input" required placeholder="Créez un mot de passe">
						</div>
						<div class="form-group">
							<label class="form-label">Adresse :</label>
							<input type="text" name="adresse" class="form-input" placeholder="Votre adresse">
						</div>
						<div class="form-group">
							<label class="form-label">Téléphone :</label>
							<input type="tel" name="tel" class="form-input" placeholder="Votre numéro">
						</div>
						<button type="submit" name="register" class="btn btn-primary">
							<i class="fas fa-user-plus"></i> Créer mon compte
						</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<?php else: ?>
	<!-- Dashboard Page -->
	<header class="main-header">
		<div class="header-content">
			<div class="logo">
				<img src="asset/Fnac_Logo.svg.png" alt="Fnac Logo" >
				<div class="brand">
					<div class="title">Fnac Librairie</div>
					<div class="subtitle">Gestion des livres et médias</div>
				</div>
			</div>
			<div class="user-info">
				<div class="user-avatar">
					<?= strtoupper(substr($user["prenom"], 0, 1) . substr($user["nom"], 0, 1)) ?>
				</div>
				<div class="user-details">
					<span class="user-name"><?= htmlspecialchars($user["prenom"] . " " . $user["nom"]) ?></span>
					<span class="user-role">
						<?php if ($role == "client"): ?>
							Client
						<?php else: ?>
							Employé - <?= htmlspecialchars($user["poste"]) ?>
						<?php endif; ?>
					</span>
				</div>
				<a href="index.php?logout=1" class="logout-btn">
					<i class="fas fa-sign-out-alt"></i> Déconnexion
				</a>
			</div>
		</div>
	</header>

	<nav class="main-nav">
		<div class="nav-links">
			<?php if ($role == "client"): ?>
				<a href="index.php?page=catalogue" class="nav-link <?= ($_GET['page'] ?? '') == 'catalogue' ? 'active' : '' ?>">
					<i class="fas fa-book-open"></i> Catalogue
				</a>
				<a href="index.php?page=achats" class="nav-link <?= ($_GET['page'] ?? '') == 'achats' ? 'active' : '' ?>">
					<i class="fas fa-shopping-bag"></i> Mes Achats
				</a>
				<a href="index.php?page=locations" class="nav-link <?= ($_GET['page'] ?? '') == 'locations' ? 'active' : '' ?>">
					<i class="fas fa-calendar-alt"></i> Locations
				</a>
				<a href="index.php?page=compte" class="nav-link <?= ($_GET['page'] ?? '') == 'compte' ? 'active' : '' ?>">
					<i class="fas fa-user-cog"></i> Mon Compte
				</a>
			<?php else: ?>
				<a href="index.php?page=home" class="nav-link <?= ($_GET['page'] ?? '') == 'home' ? 'active' : '' ?>">
					<i class="fas fa-home"></i> Accueil
				</a>
				<a href="index.php?page=clients" class="nav-link <?= ($_GET['page'] ?? '') == 'clients' ? 'active' : '' ?>">
					<i class="fas fa-users"></i> Clients
				</a>
				<a href="index.php?page=livres" class="nav-link <?= ($_GET['page'] ?? '') == 'livres' ? 'active' : '' ?>">
					<i class="fas fa-book"></i> Livres
				</a>
				<a href="index.php?page=employes" class="nav-link <?= ($_GET['page'] ?? '') == 'employes' ? 'active' : '' ?>">
					<i class="fas fa-id-card"></i> Employés
				</a>
				<a href="index.php?page=achats" class="nav-link <?= ($_GET['page'] ?? '') == 'achats' ? 'active' : '' ?>">
					<i class="fas fa-shopping-cart"></i> Achats
				</a>
				<a href="index.php?page=locations" class="nav-link <?= ($_GET['page'] ?? '') == 'locations' ? 'active' : '' ?>">
					<i class="fas fa-clock"></i> Locations
				</a>
			<?php endif; ?>
		</div>
	</nav>

	<main class="main-content">
		<?php
		$page = isset($_GET["page"]) ? $_GET["page"] : ($role == "client" ? "catalogue" : "home");
		
		// Display welcome section for home pages
		if ($page === 'home' || $page === 'catalogue') {
			echo '
			<section class="welcome-section">
				<h1 class="welcome-title">Bienvenue, ' . htmlspecialchars($user["prenom"]) . ' !</h1>
				<p class="welcome-subtitle">' . 
				($role == "client" 
					? "Découvrez notre vaste collection de livres et profitez de nos services de location" 
					: "Gérez efficacement le catalogue, les clients et les opérations de la librairie") . 
				'</p>
			</section>';
		}

		if ($role == "client") {
			switch ($page) {
				case "catalogue": require("Vues/client/catalogue.php"); break;
				case "achats": require("Vues/client/achats.php"); break;
				case "locations": require("Vues/client/locations.php"); break;
				case "compte": require("Vues/client/compte.php"); break;
				default: require("Vues/client/catalogue.php");
			}
		} else {
			switch ($page) {
				case "home": require("Controllers/home.php"); break;
				case "clients": require("Controllers/gestion_client.php"); break;
				case "livres": require("Controllers/gestion_livre.php"); break;
				case "employes": require("Controllers/gestion_employe.php"); break;
				case "achats": require("Controllers/gestion_achat.php"); break;
				case "locations": require("Controllers/gestion_location.php"); break;
				default: require("Controllers/home.php");
			}
		}
		?>
	</main>
	<?php endif; ?>

	<script>
		function showTab(tabId) {
			// Hide all tab contents
			document.querySelectorAll('.tab-content').forEach(tab => {
				tab.classList.remove('active');
				tab.style.display = 'none';
			});
			
			// Remove active class from all tab buttons
			document.querySelectorAll('.tab-btn').forEach(btn => {
				btn.classList.remove('active');
			});
			
			// Show selected tab content
			const t = document.getElementById(tabId);
			if (t) { t.classList.add('active'); t.style.display = 'block'; }
			
			// Activate clicked tab button
			if (event && event.target) event.target.classList.add('active');
		}

		// Add loading state to forms
		document.querySelectorAll('form').forEach(form => {
			form.addEventListener('submit', function() {
				const submitBtn = this.querySelector('button[type="submit"]');
				if (submitBtn) {
					submitBtn.innerHTML = '<div class="loading"></div> Traitement...';
					submitBtn.disabled = true;
				}
			});
		});

		// Smooth scrolling for anchors
		document.querySelectorAll('a[href^="#"]').forEach(anchor => {
			anchor.addEventListener('click', function (e) {
				e.preventDefault();
				const target = document.querySelector(this.getAttribute('href'));
				if (target) target.scrollIntoView({behavior:'smooth'});
			});
		});

		if (isset($_POST["login"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];
    $type = $_POST["type"];

    if ($type == "client") {
        $user = $controller->loginClient($email, $password);
        if ($user) {
            $_SESSION["user"] = $user;
            $_SESSION["role"] = "client";
            header("Location: index.php");
            exit();
        } else {
            echo "<pre>DEBUG : loginClient() a retourné false</pre>";
            var_dump($email, $password);
            exit;
        }
	}
}

	</script>
</body>
</html>
