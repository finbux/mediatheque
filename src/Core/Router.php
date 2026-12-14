<?php
declare(strict_types=1);
namespace Mediatheque\Core;

class Router{

private array $routes = [];

    public function ajouter(string $methode, string $motif, callable $action){

        $regex = preg_replace('#\{(\w+)\}#', '(?P<$1>[0-9]+)', $motif);

        $this->routes[] = [
                'methode' => strtoupper($methode),
                // ^ et $ = le motif doit correspondre à TOUTE l'adresse, pas seulement une partie
                'regex'   => '#^' . $regex . '$#',
                'action'  => $action,
            ];

    }

    public function repartir(string $methode, string $uri): string
    {
        // On garde seulement le chemin : "/catalogue/3?page=2" devient "/catalogue/3"
        $chemin = parse_url($uri, PHP_URL_PATH) ?? '/';

        // On retire le "/" final ("/catalogue/" devient "/catalogue"), sauf pour la racine
        if ($chemin !== '/') {
            $chemin = rtrim($chemin, '/');
        }

        foreach ($this->routes as $route) {
            // La méthode HTTP doit correspondre (GET, POST...)
            if ($route['methode'] !== strtoupper($methode)) {
                continue;
            }

            // preg_match renvoie 1 si l'adresse correspond au motif
            // et remplit $correspondances avec les groupes capturés
            if (preg_match($route['regex'], $chemin, $correspondances) === 1) {
                // $correspondances contient aussi des clés numériques (0, 1...) :
                // on garde uniquement les groupes nommés (clés de type texte), donc ['id' => '3']
                $parametres = array_filter(
                    $correspondances,
                    fn($cle) => is_string($cle),
                    ARRAY_FILTER_USE_KEY
                );

                // Les valeurs capturées sont des chaînes ('3').
                // Avec declare(strict_types=1), une action typée "int $id" les refuserait :
                // on convertit donc les chiffres en entiers.
                $parametres = array_map(fn($v) => (int) $v, $parametres);

                // Appelle l'action en lui passant les paramètres
                return ($route['action'])(...array_values($parametres));
            }
        }

        // Aucune route ne correspond : page 404
        http_response_code(404);
        return '<h1>404 - Page introuvable</h1>';
    }
}