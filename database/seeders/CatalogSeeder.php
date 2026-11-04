<?php

namespace Database\Seeders;

use App\Models\Factor;
use App\Models\Question;
use App\Models\Recommendation;
use Illuminate\Database\Seeder;

/** Data referensi: faktor, pertanyaan, rekomendasi. Aman dijalankan berulang. */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('nadi.factors') as $id => $f) {
            Factor::updateOrCreate(['id' => $id], ['name' => $f['name'], 'description' => $f['desc']]);
        }

        $roles = ['o' => 'owner', 'e' => 'employee', 'b' => 'both'];
        foreach (require database_path('data/questions.php') as $i => [$code, $factor, $role, $text]) {
            $n = (int) substr($code, 2);
            Question::updateOrCreate(['code' => $code], [
                'factor_id' => $factor,
                'text' => $text,
                'target_role' => $roles[$role],
                'scale' => $n <= 6 ? 3 : 5,
                'option_set' => $n <= 5 ? 'yesno' : ($n === 6 ? 'capital' : 'likert'),
                'position' => $i + 1,
            ]);
        }

        foreach (require database_path('data/recommendations.php') as $factor => $bands) {
            foreach ($bands as $band => [$headline, $insight, $actions]) {
                Recommendation::updateOrCreate(
                    ['factor_id' => $factor, 'band' => $band],
                    compact('headline', 'insight', 'actions')
                );
            }
        }
    }
}
