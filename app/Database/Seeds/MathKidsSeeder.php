<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MathKidsSeeder extends Seeder
{
    public function run()
    {
        // ===================== USERS =====================
        $users = [
            [
                'id'         => 1,
                'email'      => 'admin@mathkids.com',
                'password'   => password_hash('password123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'first_name' => 'Admin',
                'last_name'  => 'MathKids',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id'         => 2,
                'email'      => 'parent1@test.com',
                'password'   => password_hash('password123', PASSWORD_DEFAULT),
                'role'       => 'parent',
                'first_name' => 'Marie',
                'last_name'  => 'Dupont',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id'         => 3,
                'email'      => 'parent2@test.com',
                'password'   => password_hash('password123', PASSWORD_DEFAULT),
                'role'       => 'parent',
                'first_name' => 'Pierre',
                'last_name'  => 'Martin',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        // ===================== CHILDREN =====================
        $children = [
            ['id' => 1, 'parent_id' => 2, 'name' => 'Lucas',  'age' => 5, 'total_stars' => 12, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['id' => 2, 'parent_id' => 2, 'name' => 'Emma',   'age' => 7, 'total_stars' => 25, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['id' => 3, 'parent_id' => 3, 'name' => 'Noah',   'age' => 4, 'total_stars' => 5,  'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['id' => 4, 'parent_id' => 3, 'name' => 'Chloe',  'age' => 6, 'total_stars' => 18, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('children')->insertBatch($children);

        // ===================== LEVELS =====================
        $levels = [
            ['id' => 1, 'name' => 'Reconnaissance des chiffres',  'description' => 'Apprends a reconnaitre les chiffres de 0 a 9.',                'difficulty' => 1, 'level_order' => 1, 'is_enabled' => 1, 'min_age' => 4, 'passing_score' => 3, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['id' => 2, 'name' => 'Comptage d\'objets',           'description' => 'Compte les objets affiches et trouve le bon nombre.',           'difficulty' => 2, 'level_order' => 2, 'is_enabled' => 1, 'min_age' => 4, 'passing_score' => 4, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['id' => 3, 'name' => 'Comparaison de quantites',     'description' => 'Compare deux nombres : lequel est plus grand ou plus petit ?',  'difficulty' => 3, 'level_order' => 3, 'is_enabled' => 1, 'min_age' => 5, 'passing_score' => 4, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['id' => 4, 'name' => 'Additions simples',            'description' => 'Fais des additions simples avec support visuel.',               'difficulty' => 4, 'level_order' => 4, 'is_enabled' => 1, 'min_age' => 5, 'passing_score' => 5, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['id' => 5, 'name' => 'Tri de formes geometriques',   'description' => 'Glisse les formes au bon endroit pour les trier.',              'difficulty' => 5, 'level_order' => 5, 'is_enabled' => 1, 'min_age' => 5, 'passing_score' => 3, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('levels')->insertBatch($levels);

        // ===================== EXERCISES =====================
        $exercises = [];

        // --- Niveau 1 : Reconnaissance des chiffres (multiple_choice) ---
        $n1 = [
            ['Quel est ce chiffre : 3 ?',  '3', '1', '3', '5', '7'],
            ['Quel est ce chiffre : 7 ?',  '7', '4', '7', '2', '9'],
            ['Quel est ce chiffre : 1 ?',  '1', '1', '6', '8', '4'],
            ['Quel est ce chiffre : 5 ?',  '5', '3', '9', '5', '2'],
            ['Quel est ce chiffre : 9 ?',  '9', '6', '4', '1', '9'],
            ['Quel est ce chiffre : 0 ?',  '0', '0', '8', '6', '3'],
            ['Quel est ce chiffre : 2 ?',  '2', '7', '2', '4', '9'],
            ['Quel est ce chiffre : 8 ?',  '8', '3', '6', '8', '1'],
            ['Quel est ce chiffre : 4 ?',  '4', '4', '7', '2', '5'],
            ['Quel est ce chiffre : 6 ?',  '6', '9', '1', '6', '8'],
        ];
        foreach ($n1 as $q) {
            $exercises[] = [
                'level_id' => 1, 'question_text' => $q[0], 'question_type' => 'multiple_choice',
                'correct_answer' => $q[1], 'option_a' => $q[2], 'option_b' => $q[3],
                'option_c' => $q[4], 'option_d' => $q[5], 'image' => null, 'drag_data' => null,
                'points' => 1, 'time_limit' => null, 'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        // --- Niveau 2 : Comptage d'objets (multiple_choice + input) ---
        $n2 = [
            ['Combien de pommes ? 🍎🍎🍎',             '3', '2', '3', '4', '5', 'multiple_choice'],
            ['Combien d\'etoiles ? ⭐⭐⭐⭐⭐',        '5', '4', '5', '6', '3', 'multiple_choice'],
            ['Combien de coeurs ? ❤️❤️',                '2', '1', '2', '3', '4', 'multiple_choice'],
            ['Combien de ballons ? 🎈🎈🎈🎈',          '4', '3', '5', '4', '6', 'multiple_choice'],
            ['Combien de fleurs ? 🌸🌸🌸🌸🌸🌸',      '6', '5', '7', '6', '4', 'multiple_choice'],
            ['Combien de poissons ? 🐟🐟🐟🐟🐟🐟🐟', '7', null, null, null, null, 'input'],
            ['Combien de papillons ? 🦋🦋🦋🦋🦋🦋🦋🦋', '8', null, null, null, null, 'input'],
            ['Combien de soleil ? ☀️',                   '1', '1', '2', '3', '0', 'multiple_choice'],
            ['Combien de lunes ? 🌙🌙🌙🌙🌙🌙🌙🌙🌙', '9', null, null, null, null, 'input'],
            ['Combien de nuages ? ☁️☁️☁️☁️☁️☁️☁️☁️☁️☁️', '10', null, null, null, null, 'input'],
        ];
        foreach ($n2 as $q) {
            $exercises[] = [
                'level_id' => 2, 'question_text' => $q[0], 'question_type' => $q[6],
                'correct_answer' => $q[1], 'option_a' => $q[2], 'option_b' => $q[3],
                'option_c' => $q[4], 'option_d' => $q[5], 'image' => null, 'drag_data' => null,
                'points' => 1, 'time_limit' => null, 'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        // --- Niveau 3 : Comparaison de quantites (multiple_choice) ---
        $n3 = [
            ['Quel nombre est le plus grand : 3 ou 7 ?',   '7', '3', '7', null, null],
            ['Quel nombre est le plus petit : 5 ou 2 ?',   '2', '5', '2', null, null],
            ['Quel nombre est le plus grand : 9 ou 4 ?',   '9', '9', '4', null, null],
            ['Quel nombre est le plus petit : 8 ou 1 ?',   '1', '8', '1', null, null],
            ['Quel nombre est le plus grand : 6 ou 6 ?',   '6', '6', 'Aucun', null, null],
            ['Quel nombre est le plus grand : 10 ou 3 ?',  '10', '10', '3', null, null],
            ['Quel nombre est le plus petit : 7 ou 9 ?',   '7', '7', '9', null, null],
            ['Quel nombre est le plus grand : 2 ou 8 ?',   '8', '2', '8', null, null],
            ['Quel nombre est le plus petit : 4 ou 1 ?',   '1', '4', '1', null, null],
            ['Quel nombre est le plus grand : 5 ou 10 ?',  '10', '5', '10', null, null],
        ];
        foreach ($n3 as $q) {
            $exercises[] = [
                'level_id' => 3, 'question_text' => $q[0], 'question_type' => 'multiple_choice',
                'correct_answer' => $q[1], 'option_a' => $q[2], 'option_b' => $q[3],
                'option_c' => $q[4], 'option_d' => $q[5], 'image' => null, 'drag_data' => null,
                'points' => 1, 'time_limit' => null, 'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        // --- Niveau 4 : Additions simples (input + multiple_choice) ---
        $n4 = [
            ['1 + 1 = ?', '2', null, null, null, null, 'input'],
            ['2 + 3 = ?', '5', '4', '5', '6', '3', 'multiple_choice'],
            ['3 + 2 = ?', '5', null, null, null, null, 'input'],
            ['4 + 1 = ?', '5', '4', '5', '6', '7', 'multiple_choice'],
            ['5 + 3 = ?', '8', null, null, null, null, 'input'],
            ['2 + 2 = ?', '4', '3', '4', '5', '2', 'multiple_choice'],
            ['6 + 1 = ?', '7', null, null, null, null, 'input'],
            ['3 + 4 = ?', '7', '6', '7', '8', '5', 'multiple_choice'],
            ['1 + 7 = ?', '8', null, null, null, null, 'input'],
            ['4 + 4 = ?', '8', '7', '8', '9', '6', 'multiple_choice'],
            ['5 + 5 = ?', '10', null, null, null, null, 'input'],
            ['2 + 6 = ?', '8', '7', '8', '9', '6', 'multiple_choice'],
        ];
        foreach ($n4 as $q) {
            $exercises[] = [
                'level_id' => 4, 'question_text' => $q[0], 'question_type' => $q[6],
                'correct_answer' => $q[1], 'option_a' => $q[2], 'option_b' => $q[3],
                'option_c' => $q[4], 'option_d' => $q[5], 'image' => null, 'drag_data' => null,
                'points' => 1, 'time_limit' => null, 'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        // --- Niveau 5 : Tri de formes geometriques (drag_drop) ---
        $dragExercises = [
            [
                'question_text' => 'Place chaque forme dans la bonne zone.',
                'drag_data' => json_encode([
                    'items' => [
                        ['id' => 'circle',   'label' => 'Cercle'],
                        ['id' => 'square',   'label' => 'Carre'],
                        ['id' => 'triangle', 'label' => 'Triangle'],
                    ],
                    'targets' => [
                        ['id' => 'circle',   'label' => 'Forme ronde'],
                        ['id' => 'square',   'label' => 'Forme avec 4 cotes egaux'],
                        ['id' => 'triangle', 'label' => 'Forme avec 3 cotes'],
                    ],
                ]),
            ],
            [
                'question_text' => 'Associe les formes a leur description.',
                'drag_data' => json_encode([
                    'items' => [
                        ['id' => 'rectangle', 'label' => 'Rectangle'],
                        ['id' => 'star',      'label' => 'Etoile'],
                        ['id' => 'oval',      'label' => 'Ovale'],
                    ],
                    'targets' => [
                        ['id' => 'rectangle', 'label' => '4 cotes, 2 longs et 2 courts'],
                        ['id' => 'star',      'label' => 'Forme avec des pointes'],
                        ['id' => 'oval',      'label' => 'Cercle allonge'],
                    ],
                ]),
            ],
            [
                'question_text' => 'Trie les formes par nombre de cotes.',
                'drag_data' => json_encode([
                    'items' => [
                        ['id' => 'triangle',  'label' => 'Triangle'],
                        ['id' => 'pentagon',  'label' => 'Pentagone'],
                        ['id' => 'hexagon',   'label' => 'Hexagone'],
                    ],
                    'targets' => [
                        ['id' => 'triangle',  'label' => '3 cotes'],
                        ['id' => 'pentagon',  'label' => '5 cotes'],
                        ['id' => 'hexagon',   'label' => '6 cotes'],
                    ],
                ]),
            ],
        ];
        foreach ($dragExercises as $q) {
            $exercises[] = [
                'level_id' => 5, 'question_text' => $q['question_text'], 'question_type' => 'drag_drop',
                'correct_answer' => 'all_matched', 'option_a' => null, 'option_b' => null,
                'option_c' => null, 'option_d' => null, 'image' => null, 'drag_data' => $q['drag_data'],
                'points' => 2, 'time_limit' => null, 'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        $this->db->table('exercises')->insertBatch($exercises);

        // ===================== BADGES =====================
        $badges = [
            ['name' => 'Champion Niveau 1', 'description' => 'Tu as termine le niveau Reconnaissance des chiffres !', 'image' => 'badge_level1.png', 'criteria_type' => 'level_complete', 'criteria_value' => 1, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Champion Niveau 2', 'description' => 'Tu as termine le niveau Comptage d\'objets !',          'image' => 'badge_level2.png', 'criteria_type' => 'level_complete', 'criteria_value' => 2, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Champion Niveau 3', 'description' => 'Tu as termine le niveau Comparaison de quantites !',    'image' => 'badge_level3.png', 'criteria_type' => 'level_complete', 'criteria_value' => 3, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Champion Niveau 4', 'description' => 'Tu as termine le niveau Additions simples !',           'image' => 'badge_level4.png', 'criteria_type' => 'level_complete', 'criteria_value' => 4, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Champion Niveau 5', 'description' => 'Tu as termine le niveau Tri de formes !',               'image' => 'badge_level5.png', 'criteria_type' => 'level_complete', 'criteria_value' => 5, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Collectionneur',    'description' => 'Tu as collecte 50 etoiles !',                           'image' => 'badge_50stars.png', 'criteria_type' => 'stars_count',    'criteria_value' => 50, 'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Super Star',        'description' => 'Tu as collecte 200 etoiles !',                          'image' => 'badge_200stars.png','criteria_type' => 'stars_count',    'criteria_value' => 200,'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'Score Parfait',     'description' => 'Tu as reussi un niveau sans aucune erreur !',           'image' => 'badge_perfect.png', 'criteria_type' => 'perfect_score',  'criteria_value' => 1,  'created_at' => date('Y-m-d H:i:s')],
            ['name' => 'En Serie',          'description' => 'Tu as repondu correctement 10 fois de suite !',         'image' => 'badge_streak.png',  'criteria_type' => 'streak',         'criteria_value' => 10, 'created_at' => date('Y-m-d H:i:s')],
        ];
        $this->db->table('badges')->insertBatch($badges);

        // ===================== CHILD LEVEL PROGRESS =====================
        // Niveau 1 deverrouille pour tous les enfants
        $progress = [];
        for ($childId = 1; $childId <= 4; $childId++) {
            $progress[] = [
                'child_id'         => $childId,
                'level_id'         => 1,
                'best_score'       => 0,
                'attempts_count'   => 0,
                'is_unlocked'      => 1,
                'is_completed'     => 0,
                'first_completed_at' => null,
                'updated_at'       => date('Y-m-d H:i:s'),
            ];
        }
        // Emma (id=2) a aussi le niveau 2 deverrouille
        $progress[] = ['child_id' => 2, 'level_id' => 2, 'best_score' => 8, 'attempts_count' => 3, 'is_unlocked' => 1, 'is_completed' => 1, 'first_completed_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')];
        $progress[] = ['child_id' => 2, 'level_id' => 3, 'best_score' => 0, 'attempts_count' => 0, 'is_unlocked' => 1, 'is_completed' => 0, 'first_completed_at' => null, 'updated_at' => date('Y-m-d H:i:s')];

        $this->db->table('child_level_progress')->insertBatch($progress);
    }
}
