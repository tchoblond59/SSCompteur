# SSCompteur

Le widget d’énergie de LaraHome affiche la consommation du mois en kWh. La roue dentée ouvre le détail mensuel de l’année en cours avec le coût enregistré pour chaque période. Ce widget est en lecture seule.

## Configurer les relevés

Installer le paquet avec un hôte LaraHome sous Laravel 13 et [larahome/contracts ^0.2](https://github.com/tchoblond59/LaraHome-Contracts/tree/v0.2.0). Appliquer les migrations puis lancer `php artisan larahome:plugins:discover`. Activer **SSCompteur** dans **Plugins**. Associer le nœud et l’enfant MySensors du compteur, puis ajouter sa carte au tableau. Les capteurs existants conservent leurs identifiants.

Le plugin additionne les quantités reçues. **Chaque trame doit représenter une consommation supplémentaire en kWh.** Si l’appareil publie un index cumulatif, convertir cet index en incréments en amont pour éviter un double comptage. Le plugin ne déduplique pas les répétitions MQTT.

| Variable du fichier .env | Défaut | Usage |
| --- | --- | --- |
| `SSCOMPTEUR_TYPE` | `18` | Type MySensors attendu pour les messages SET. Vérifier ce nombre dans la page Messages avant la mise à jour. |
| `SSCOMPTEUR_PRICE` | `0.14490` | Prix unitaire par kWh pour les futurs relevés. Les coûts historiques restent inchangés. |

Ces paramètres sont communs aux compteurs de l’instance. Après modification, actualiser le cache de configuration si nécessaire et redémarrer le récepteur MQTT. L’ancien listener ne vérifiait que le nœud. Vérifier aussi l’adresse enfant et la commande SET pour les installations existantes.

## Développement

[SSCompteurPlugin](src/SSCompteurPlugin.php) déclare le type `tchoblond59/sscompteur:meter`, le composant `energy`. [EnergyMeter](src/EnergyMeter.php) retourne `kwh` et `cost`. Le dashboard additionne les lignes de `sscompteur_history` dans une seule requête groupée. La dernière valeur de `sensor_states` ne représente pas ce total. L’URL historique `/widget/SSCompteur/{id}` reçoit l’identifiant du widget.

Depuis le dépôt du plugin, exécuter `bash tools/test` après installation des dépendances de LaraHome et construction de son image Docker PHP 8.5. Le script utilise SQLite en mémoire. La variable `LARAHOME_PATH` permet de préciser un autre dossier hôte.


## Version 1.1

Installer depuis le verrou Composer de [LaraHome](https://github.com/tchoblond59/LaraHome) avec Laravel 13 et `larahome/contracts ^0.2`. Sauvegarder la base avant la migration. Pour tester ce dépôt, définir `LARAHOME_PATH` vers la racine de l’hôte installé et lancer `php "$LARAHOME_PATH/vendor/bin/phpunit" -c phpunit.xml` avec PHP 8.5. Le bootstrap donne priorité aux classes de ce dépôt.
