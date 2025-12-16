# Newsletter — envoi d'e-mails HTML et encodage UTF-8

Ce projet envoie des e-mails de bienvenue via PHPMailer. J'ai configuré le mailer pour utiliser le charset UTF-8, l'encodage base64 et pour envoyer le corps en HTML avec une alternative plain-text (AltBody).

Points importants :

- Configurez les identifiants SMTP dans `vendor/mail.php` (variables `Username` et `Password`). Préférez utiliser des variables d'environnement ou un fichier de configuration non commité plutôt que d'écrire le mot de passe en clair.
- Pour les comptes Gmail : utilisez un mot de passe d'application (App Password) et activez l'authentification à deux facteurs. L'utilisation de "Less secure apps" n'est plus recommandée.
- Vérifiez que votre environnement local a `php` dans le PATH pour pouvoir exécuter des vérifications de syntaxe et des scripts (ex : `php -l path/to/file.php`).
- Les templates de mail sont générés en UTF-8 et le mailer est configuré pour générer automatiquement une version plain-text si nécessaire.

Si vous voulez que j'externalise la configuration SMTP dans `config/` et que j'ajoute la lecture de variables d'environnement, dites-le et je le ferai.
