# SmartWork – version PHP
Prérequis : PHP 8.1+ avec l'extension pdo_sqlite (incluse dans XAMPP).
Lancer : `php -S localhost:8000` dans ce dossier, ou copier le dossier dans -htdocs- (XAMPP).
Ouvrir http://localhost:8000 — comptes : rh / rh123 (accès complet), employe / emp123 (congés).
La base smartwork.db est créée automatiquement. Pour MySQL, changer la ligne PDO dans config.php
(types SQL compatibles, remplacer INTEGER PRIMARY KEY par INT AUTO_INCREMENT PRIMARY KEY).
