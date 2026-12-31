<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class SiteServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Développement web', 'developpement-web', '</>',
                'Création de sites web professionnels, vitrines et plateformes personnalisées pour renforcer votre présence numérique.'],
            ['Applications métiers', 'applications-metiers', '▣',
                'Développement d\'applications de gestion adaptées aux processus et aux activités de votre organisation.'],
            ['UI/UX Design', 'ui-ux-design', '✧',
                'Conception d\'interfaces modernes, intuitives et cohérentes pour offrir une meilleure expérience utilisateur.'],
            ['Solutions e-commerce', 'e-commerce', '◇',
                'Création de boutiques en ligne pour présenter vos produits, gérer les commandes et développer vos ventes.'],
            ['Digitalisation', 'digitalisation', '⌘',
                'Accompagnement dans la transformation de vos processus manuels en solutions numériques structurées.'],
            ['Maintenance & support', 'maintenance', '⚙',
                'Maintenance corrective, assistance technique et évolution de vos applications et sites web.'],
        ];

        foreach ($services as $index => [$title, $slug, $icon, $excerpt]) {
            // firstOrCreate : ne modifie jamais un service déjà saisi.
            Service::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'icon' => $icon,
                'excerpt' => $excerpt,
                'description' => $excerpt,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}