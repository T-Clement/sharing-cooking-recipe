<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach ($this->recipes() as $data) {
                $ingredients = $data['ingredients'];
                $steps = $data['steps'];

                unset($data['ingredients'], $data['steps']);

                $recipe = Recipe::updateOrCreate(
                    ['title' => $data['title']],
                    $data
                );

                $recipe->ingredients()->delete();
                $recipe->steps()->delete();

                $recipe->ingredients()->createMany($ingredients);
                $recipe->steps()->createMany($steps);
            }
        });
    }

    private function recipes(): array
    {
        return [
            [
                'title' => 'Shakshuka',
                'description' => 'Œufs pochés dans une sauce tomate aux poivrons et aux épices.',
                'servings' => 4,
                'prep_time_minutes' => 15,
                'cook_time_minutes' => 30,
                'source_url' => null,

                'ingredients' => [
                    [
                        'position' => 1,
                        'quantity' => 2,
                        'unit' => 'c. à soupe',
                        'name' => 'huile d’olive',
                        'original_text' => '2 c. à soupe d’huile d’olive',
                    ],
                    [
                        'position' => 2,
                        'quantity' => 1,
                        'unit' => null,
                        'name' => 'oignon',
                        'original_text' => '1 oignon',
                    ],
                    [
                        'position' => 3,
                        'quantity' => 1,
                        'unit' => null,
                        'name' => 'poivron rouge',
                        'original_text' => '1 poivron rouge',
                    ],
                    [
                        'position' => 4,
                        'quantity' => 2,
                        'unit' => 'gousses',
                        'name' => 'ail',
                        'original_text' => '2 gousses d’ail',
                    ],
                    [
                        'position' => 5,
                        'quantity' => 800,
                        'unit' => 'g',
                        'name' => 'tomates concassées',
                        'original_text' => '800 g de tomates concassées',
                    ],
                    [
                        'position' => 6,
                        'quantity' => 1,
                        'unit' => 'c. à café',
                        'name' => 'cumin moulu',
                        'original_text' => '1 c. à café de cumin moulu',
                    ],
                    [
                        'position' => 7,
                        'quantity' => 1,
                        'unit' => 'c. à café',
                        'name' => 'paprika',
                        'original_text' => '1 c. à café de paprika',
                    ],
                    [
                        'position' => 8,
                        'quantity' => 6,
                        'unit' => null,
                        'name' => 'œufs',
                        'original_text' => '6 œufs',
                    ],
                    [
                        'position' => 9,
                        'quantity' => null,
                        'unit' => null,
                        'name' => 'sel',
                        'original_text' => 'sel',
                    ],
                    [
                        'position' => 10,
                        'quantity' => null,
                        'unit' => null,
                        'name' => 'poivre',
                        'original_text' => 'poivre',
                    ],
                ],

                'steps' => [
                    [
                        'position' => 1,
                        'text' => 'Émincer l’oignon, couper le poivron en dés et hacher l’ail.',
                    ],
                    [
                        'position' => 2,
                        'text' => 'Faire chauffer l’huile d’olive et faire revenir l’oignon et le poivron pendant environ 8 minutes.',
                    ],
                    [
                        'position' => 3,
                        'text' => 'Ajouter l’ail, le cumin et le paprika puis cuire une minute.',
                    ],
                    [
                        'position' => 4,
                        'text' => 'Ajouter les tomates concassées, saler, poivrer et laisser mijoter environ 15 minutes.',
                    ],
                    [
                        'position' => 5,
                        'text' => 'Former six petits creux dans la sauce et casser un œuf dans chacun.',
                    ],
                    [
                        'position' => 6,
                        'text' => 'Couvrir et cuire jusqu’à ce que les blancs soient pris mais que les jaunes restent légèrement coulants.',
                    ],
                ],
            ],

            [
                'title' => 'Dahl de lentilles corail',
                'description' => 'Un dahl crémeux aux lentilles corail, lait de coco et épices.',
                'servings' => 4,
                'prep_time_minutes' => 10,
                'cook_time_minutes' => 30,
                'source_url' => null,

                'ingredients' => [
                    [
                        'position' => 1,
                        'quantity' => 250,
                        'unit' => 'g',
                        'name' => 'lentilles corail',
                        'original_text' => '250 g de lentilles corail',
                    ],
                    [
                        'position' => 2,
                        'quantity' => 1,
                        'unit' => null,
                        'name' => 'oignon',
                        'original_text' => '1 oignon',
                    ],
                    [
                        'position' => 3,
                        'quantity' => 2,
                        'unit' => 'gousses',
                        'name' => 'ail',
                        'original_text' => '2 gousses d’ail',
                    ],
                    [
                        'position' => 4,
                        'quantity' => 20,
                        'unit' => 'g',
                        'name' => 'gingembre frais',
                        'original_text' => '20 g de gingembre frais',
                    ],
                    [
                        'position' => 5,
                        'quantity' => 2,
                        'unit' => 'c. à café',
                        'name' => 'curry',
                        'original_text' => '2 c. à café de curry',
                    ],
                    [
                        'position' => 6,
                        'quantity' => 1,
                        'unit' => 'c. à café',
                        'name' => 'curcuma',
                        'original_text' => '1 c. à café de curcuma',
                    ],
                    [
                        'position' => 7,
                        'quantity' => 400,
                        'unit' => 'g',
                        'name' => 'tomates concassées',
                        'original_text' => '400 g de tomates concassées',
                    ],
                    [
                        'position' => 8,
                        'quantity' => 400,
                        'unit' => 'ml',
                        'name' => 'lait de coco',
                        'original_text' => '400 ml de lait de coco',
                    ],
                    [
                        'position' => 9,
                        'quantity' => 300,
                        'unit' => 'ml',
                        'name' => 'eau',
                        'original_text' => '300 ml d’eau',
                    ],
                    [
                        'position' => 10,
                        'quantity' => 1,
                        'unit' => 'c. à soupe',
                        'name' => 'huile',
                        'original_text' => '1 c. à soupe d’huile',
                    ],
                    [
                        'position' => 11,
                        'quantity' => null,
                        'unit' => null,
                        'name' => 'sel',
                        'original_text' => 'sel',
                    ],
                ],

                'steps' => [
                    [
                        'position' => 1,
                        'text' => 'Rincer les lentilles corail à l’eau froide.',
                    ],
                    [
                        'position' => 2,
                        'text' => 'Émincer l’oignon et hacher l’ail et le gingembre.',
                    ],
                    [
                        'position' => 3,
                        'text' => 'Faire revenir l’oignon dans l’huile pendant quelques minutes.',
                    ],
                    [
                        'position' => 4,
                        'text' => 'Ajouter l’ail, le gingembre, le curry et le curcuma et cuire une minute.',
                    ],
                    [
                        'position' => 5,
                        'text' => 'Ajouter les lentilles, les tomates, le lait de coco et l’eau.',
                    ],
                    [
                        'position' => 6,
                        'text' => 'Laisser mijoter environ 25 minutes en mélangeant régulièrement jusqu’à ce que les lentilles soient tendres.',
                    ],
                    [
                        'position' => 7,
                        'text' => 'Saler et servir avec du riz ou du pain naan.',
                    ],
                ],
            ],

            [
                'title' => 'Poulet teriyaki',
                'description' => 'Poulet sauté nappé d’une sauce teriyaki sucrée-salée.',
                'servings' => 4,
                'prep_time_minutes' => 15,
                'cook_time_minutes' => 20,
                'source_url' => null,

                'ingredients' => [
                    [
                        'position' => 1,
                        'quantity' => 600,
                        'unit' => 'g',
                        'name' => 'poulet',
                        'original_text' => '600 g de poulet',
                    ],
                    [
                        'position' => 2,
                        'quantity' => 60,
                        'unit' => 'ml',
                        'name' => 'sauce soja',
                        'original_text' => '60 ml de sauce soja',
                    ],
                    [
                        'position' => 3,
                        'quantity' => 40,
                        'unit' => 'ml',
                        'name' => 'mirin',
                        'original_text' => '40 ml de mirin',
                    ],
                    [
                        'position' => 4,
                        'quantity' => 20,
                        'unit' => 'g',
                        'name' => 'sucre',
                        'original_text' => '20 g de sucre',
                    ],
                    [
                        'position' => 5,
                        'quantity' => 1,
                        'unit' => 'c. à soupe',
                        'name' => 'huile',
                        'original_text' => '1 c. à soupe d’huile',
                    ],
                    [
                        'position' => 6,
                        'quantity' => 10,
                        'unit' => 'g',
                        'name' => 'gingembre frais',
                        'original_text' => '10 g de gingembre frais',
                    ],
                    [
                        'position' => 7,
                        'quantity' => 1,
                        'unit' => 'gousse',
                        'name' => 'ail',
                        'original_text' => '1 gousse d’ail',
                    ],
                ],

                'steps' => [
                    [
                        'position' => 1,
                        'text' => 'Couper le poulet en morceaux réguliers.',
                    ],
                    [
                        'position' => 2,
                        'text' => 'Mélanger la sauce soja, le mirin et le sucre.',
                    ],
                    [
                        'position' => 3,
                        'text' => 'Faire chauffer l’huile dans une poêle et faire dorer le poulet.',
                    ],
                    [
                        'position' => 4,
                        'text' => 'Ajouter l’ail et le gingembre hachés puis cuire une minute.',
                    ],
                    [
                        'position' => 5,
                        'text' => 'Verser la sauce et laisser réduire quelques minutes en enrobant le poulet.',
                    ],
                    [
                        'position' => 6,
                        'text' => 'Servir chaud avec du riz.',
                    ],
                ],
            ],

            [
                'title' => 'Spaghetti cacio e pepe',
                'description' => 'Pâtes romaines au pecorino et au poivre noir.',
                'servings' => 4,
                'prep_time_minutes' => 5,
                'cook_time_minutes' => 15,
                'source_url' => null,

                'ingredients' => [
                    [
                        'position' => 1,
                        'quantity' => 400,
                        'unit' => 'g',
                        'name' => 'spaghetti',
                        'original_text' => '400 g de spaghetti',
                    ],
                    [
                        'position' => 2,
                        'quantity' => 160,
                        'unit' => 'g',
                        'name' => 'pecorino romano',
                        'original_text' => '160 g de pecorino romano',
                    ],
                    [
                        'position' => 3,
                        'quantity' => 2,
                        'unit' => 'c. à café',
                        'name' => 'poivre noir',
                        'original_text' => '2 c. à café de poivre noir fraîchement moulu',
                    ],
                    [
                        'position' => 4,
                        'quantity' => null,
                        'unit' => null,
                        'name' => 'sel',
                        'original_text' => 'sel pour l’eau des pâtes',
                    ],
                ],

                'steps' => [
                    [
                        'position' => 1,
                        'text' => 'Faire cuire les spaghetti dans une grande casserole d’eau légèrement salée.',
                    ],
                    [
                        'position' => 2,
                        'text' => 'Faire torréfier le poivre dans une grande poêle pendant environ une minute.',
                    ],
                    [
                        'position' => 3,
                        'text' => 'Ajouter une petite louche d’eau de cuisson des pâtes dans la poêle.',
                    ],
                    [
                        'position' => 4,
                        'text' => 'Râper finement le pecorino et le mélanger avec un peu d’eau de cuisson pour obtenir une crème.',
                    ],
                    [
                        'position' => 5,
                        'text' => 'Égoutter les pâtes al dente et les transférer dans la poêle.',
                    ],
                    [
                        'position' => 6,
                        'text' => 'Hors du feu, incorporer progressivement la crème de pecorino en mélangeant vivement.',
                    ],
                    [
                        'position' => 7,
                        'text' => 'Servir immédiatement avec du poivre noir supplémentaire.',
                    ],
                ],
            ],

            [
                'title' => 'Chili sin carne',
                'description' => 'Chili végétarien aux haricots rouges, tomates, maïs et épices.',
                'servings' => 4,
                'prep_time_minutes' => 15,
                'cook_time_minutes' => 35,
                'source_url' => null,

                'ingredients' => [
                    [
                        'position' => 1,
                        'quantity' => 400,
                        'unit' => 'g',
                        'name' => 'haricots rouges cuits',
                        'original_text' => '400 g de haricots rouges cuits',
                    ],
                    [
                        'position' => 2,
                        'quantity' => 400,
                        'unit' => 'g',
                        'name' => 'tomates concassées',
                        'original_text' => '400 g de tomates concassées',
                    ],
                    [
                        'position' => 3,
                        'quantity' => 200,
                        'unit' => 'g',
                        'name' => 'maïs',
                        'original_text' => '200 g de maïs',
                    ],
                    [
                        'position' => 4,
                        'quantity' => 1,
                        'unit' => null,
                        'name' => 'oignon',
                        'original_text' => '1 oignon',
                    ],
                    [
                        'position' => 5,
                        'quantity' => 1,
                        'unit' => null,
                        'name' => 'poivron rouge',
                        'original_text' => '1 poivron rouge',
                    ],
                    [
                        'position' => 6,
                        'quantity' => 2,
                        'unit' => 'gousses',
                        'name' => 'ail',
                        'original_text' => '2 gousses d’ail',
                    ],
                    [
                        'position' => 7,
                        'quantity' => 1,
                        'unit' => 'c. à café',
                        'name' => 'cumin',
                        'original_text' => '1 c. à café de cumin',
                    ],
                    [
                        'position' => 8,
                        'quantity' => 1,
                        'unit' => 'c. à café',
                        'name' => 'paprika fumé',
                        'original_text' => '1 c. à café de paprika fumé',
                    ],
                    [
                        'position' => 9,
                        'quantity' => 1,
                        'unit' => 'c. à soupe',
                        'name' => 'huile d’olive',
                        'original_text' => '1 c. à soupe d’huile d’olive',
                    ],
                ],

                'steps' => [
                    [
                        'position' => 1,
                        'text' => 'Émincer l’oignon, couper le poivron en dés et hacher l’ail.',
                    ],
                    [
                        'position' => 2,
                        'text' => 'Faire revenir l’oignon et le poivron dans l’huile pendant environ 8 minutes.',
                    ],
                    [
                        'position' => 3,
                        'text' => 'Ajouter l’ail, le cumin et le paprika fumé puis mélanger.',
                    ],
                    [
                        'position' => 4,
                        'text' => 'Ajouter les tomates concassées et laisser mijoter environ 15 minutes.',
                    ],
                    [
                        'position' => 5,
                        'text' => 'Ajouter les haricots rouges et le maïs puis poursuivre la cuisson 10 minutes.',
                    ],
                    [
                        'position' => 6,
                        'text' => 'Rectifier l’assaisonnement et servir chaud.',
                    ],
                ],
            ],
        ];
    }
}