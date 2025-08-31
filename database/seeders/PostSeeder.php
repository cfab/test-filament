<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Bienvenue sur notre nouveau blog !',
                'content' => '<p>Nous sommes ravis de vous présenter notre nouveau blog développé avec <strong>Laravel</strong> et <strong>Filament 4</strong>.</p><p>Ce système de gestion de contenu moderne vous permet de créer, éditer et publier des articles facilement grâce à une interface d\'administration intuitive.</p><h3>Fonctionnalités principales :</h3><ul><li>🎨 Interface d\'administration moderne avec Filament</li><li>📝 Éditeur riche pour le contenu</li><li>🖼️ Gestion des images</li><li>📅 Programmation de publication</li><li>🔍 Recherche et filtres</li></ul><p>N\'hésitez pas à explorer l\'interface d\'administration pour découvrir toutes les possibilités !</p>',
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'title' => 'Guide : Comment utiliser Filament pour gérer votre contenu',
                'content' => '<p>Filament est un framework d\'administration pour Laravel qui révolutionne la création d\'interfaces de gestion.</p><h3>Pourquoi choisir Filament ?</h3><p>Filament offre une approche moderne et élégante pour créer des interfaces d\'administration. Voici quelques avantages :</p><ul><li><strong>Rapidité de développement</strong> : Créez des interfaces complexes en quelques lignes de code</li><li><strong>Composants riches</strong> : Formulaires, tableaux, widgets pré-construits</li><li><strong>Personnalisation</strong> : Entièrement customisable selon vos besoins</li><li><strong>Performance</strong> : Optimisé pour les grandes quantités de données</li></ul><h3>Premiers pas</h3><p>Pour commencer avec Filament, il suffit de :</p><ol><li>Installer le package via Composer</li><li>Créer vos ressources avec les commandes Artisan</li><li>Personnaliser selon vos besoins</li></ol><p>C\'est aussi simple que ça !</p>',
                'is_published' => true,
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Les nouveautés de Laravel dans cette version',
                'content' => '<p>Laravel continue d\'évoluer et d\'apporter de nouvelles fonctionnalités passionnantes pour les développeurs.</p><h3>Améliorations récentes</h3><p>Voici un aperçu des dernières améliorations apportées à Laravel :</p><ul><li><strong>Performance améliorée</strong> : Optimisations du noyau pour des applications plus rapides</li><li><strong>Nouveaux composants</strong> : Ajout de composants UI modernes</li><li><strong>Sécurité renforcée</strong> : Nouvelles mesures de protection</li><li><strong>Developer Experience</strong> : Outils de développement améliorés</li></ul><h3>Migration et compatibilité</h3><p>La migration vers cette version est facilitée grâce aux guides complets et aux outils automatisés fournis par l\'équipe Laravel.</p><p>N\'hésitez pas à consulter la documentation officielle pour plus de détails sur ces nouveautés !</p>',
                'is_published' => true,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Article en brouillon',
                'content' => '<p>Ceci est un article en cours de rédaction. Il ne sera pas visible sur le site tant qu\'il ne sera pas publié.</p><p>Utilisez cette fonctionnalité pour préparer vos articles à l\'avance !</p>',
                'is_published' => false,
                'published_at' => null,
            ],
        ];

        foreach ($posts as $postData) {
            Post::create($postData);
        }
    }
}Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
    }
}
