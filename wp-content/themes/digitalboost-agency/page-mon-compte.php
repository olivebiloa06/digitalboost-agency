<?php
get_header();

if (is_user_logged_in()) {

$current_user = wp_get_current_user();
?>

<section class="page-hero">
    <div class="container">
        <span class="tag">Mon compte</span>
        <h1>Bienvenue <?php echo esc_html($current_user->display_name); ?></h1>
        <p>Accédez à vos demandes, services et documents.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="account-dashboard">

            <div class="account-card">
                <h3>Mes demandes</h3>
                <p>Suivre mes devis.</p>
            </div>

            <div class="account-card">
                <h3>Mes services</h3>
                <p>Services souscrits.</p>
            </div>

            <div class="account-card">
                <h3>Mes contrats</h3>
                <p>Documents téléchargeables.</p>
            </div>

            <div class="account-card">
                <h3>Mon profil</h3>
                <p><?php echo esc_html($current_user->user_email); ?></p>
            </div>

        </div>

        <a class="btn" href="<?php echo wp_logout_url(home_url()); ?>">
            Se déconnecter
        </a>

    </div>
</section>

<?php

} else {

?>

<section class="auth-section">

<div class="container auth-container">

<div class="auth-left">

<span class="tag">DigitalBoost Agency</span>

<h1>Développez votre présence digitale</h1>

<p>
Créez votre compte pour suivre vos demandes,
accéder à vos contrats et gérer vos projets.
</p>

<ul class="auth-benefits">
<li>✓ Suivi des devis</li>
<li>✓ Contrats privés</li>
<li>✓ Gestion des rendez-vous</li>
<li>✓ Historique des projets</li>
</ul>

</div>

<?php if (isset($_GET['access']) && $_GET['access'] === 'restricted') : ?>
  <div class="alert-error">
    Vous devez créer un compte ou vous connecter pour accéder à cette fonctionnalité.
  </div>
<?php endif; ?>


<div class="auth-right">

<div class="auth-tabs">

<button id="login-tab" class="active">
Connexion
</button>

<button id="register-tab">
Inscription
</button>

</div>

<div id="login-form">

<?php

wp_login_form([
'redirect' => site_url('/mon-compte'),
'label_username' => 'Adresse e-mail',
'label_password' => 'Mot de passe',
'label_log_in' => 'Se connecter'
]);

?>

</div>

<div id="register-form" style="display:none;">

<form method="post">

<input type="text"
name="username"
placeholder="Nom d'utilisateur"
required>

<input type="email"
name="email"
placeholder="Adresse e-mail"
required>

<input type="password"
name="password"
placeholder="Mot de passe"
required>

<button type="submit"
name="digitalboost_register"
class="btn">
Créer mon compte
</button>

</form>

</div>

</div>

</div>

</section>

<?php

if (
isset($_POST['digitalboost_register'])
) {

$username = sanitize_user($_POST['username']);
$email = sanitize_email($_POST['email']);
$password = $_POST['password'];

if (
!username_exists($username)
&&
!email_exists($email)
) {

$user_id = wp_create_user(
$username,
$password,
$email
);

if (!is_wp_error($user_id)) {

echo "
<script>
window.location.href='" .
site_url('/mon-compte') .
"';
</script>
";

}

}

}

?>

<script>

document
.getElementById('login-tab')
.addEventListener('click',function(){

document.getElementById('login-form').style.display='block';
document.getElementById('register-form').style.display='none';

this.classList.add('active');

document
.getElementById('register-tab')
.classList.remove('active');

});

document
.getElementById('register-tab')
.addEventListener('click',function(){

document.getElementById('login-form').style.display='none';
document.getElementById('register-form').style.display='block';

this.classList.add('active');

document
.getElementById('login-tab')
.classList.remove('active');

});

</script>

<?php

}

get_footer();
?>