<?php

namespace Database\Seeders;

use App\Models\QuizOption;
use App\Models\QuizStep;
use Illuminate\Database\Seeder;

/** Hero quiz steps (the final contact step is built into the form, not stored).
 *  'main' = the survey on every page; 'rail' = the Rail Tours page's survey, copied from goswisstours.com/rail-tours (2026-12-08; group size and age range from its form definition). */
class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $this->seed('main', [
            ['time_of_year', 'What time of year do you want to travel?', 'tiles', [['Spring', '🌸'], ['Summer', '☀️'], ['Autumn', '🍂'], ['Winter', '❄️']]],
            ['travel_style', 'What is your favourite way to see a new country?', 'tiles', [
                ['By coach with other travellers', '🚌'], ['Driving yourself', '🚗'], ['With a tour guide driving', '🧭'], ["Don't know", '❓']]],
            ['group_size', 'How many people are in your group?', 'dropdown', array_map(fn ($n) => [(string) $n, null], [1, 2, 3, 4, 5, 6, 7, 8, '9 or more'])],
            ['nights', 'How many nights?', 'dropdown', array_map(fn ($n) => [(string) $n, null], [...range(1, 20), '21+'])],
            ['flights_booked', 'Have you booked flights?', 'tiles', [['Yes', '✈️'], ['No', '🛫']]],
            ['budget', 'Have you a budget in mind for your trip?', 'tiles', [['$1K per person', '💵'], ['$2K per person', '💵'], ['$3K per person', '💰'], ['$4K+ per person', '💰']]],
            ['likelihood', 'How likely are you to come?', 'tiles', [
                ["I'm 100% sure I'm going", '✅'], ["I'm 80% sure", '👍'], ['50/50', '🤔'], ["Unsure, just researching", '🔎']]],
        ]);
        $this->seedRail();
    }

    /** The Rail Tours page survey (also called by migration 2026_12_08_000003 on existing databases). */
    public function seedRail(): void
    {
        $this->seed('rail', [
            ['time_of_year', 'Which season would you like to book your Rail Travel?', 'tiles', [['Spring', '🌸'], ['Summer', '☀️'], ['Autumn', '🍂'], ['Winter', '❄️']]],
            ['group_size', 'How many people are in your group?', 'dropdown', array_map(fn ($n) => [(string) $n, null], [...range(1, 20), '21+'])],
            ['nights', 'How many nights do you want to stay for?', 'dropdown', array_map(fn ($n) => [(string) $n, null], [...range(1, 20), '21+'])],
            ['budget', 'Do you have a budget in mind for your trip?', 'tiles', [['1k pp', '💵'], ['2k pp', '💵'], ['3k pp', '💰']]],
            ['likelihood', 'What are the chances of you booking a Rail Travel with us?', 'tiles', [
                ["I'm 80% sure I'm going", '👍'], ["I'm 50/50", '🤔'], ['Unsure just researching', '🔎']]],
            ['age_range', 'To make sure we suggest the best experiences for your group, which age range applies to most of your travellers?', 'dropdown',
                [['Age: Under 30', null], ['Age: 30–40', null], ['Age: 40–50', null], ['Age: 50–60+', null]]],
        ]);
    }

    /** Creates missing steps; existing steps (and their options, edited in Admin > Hero quiz) are left alone. */
    private function seed(string $quiz, array $steps): void
    {
        foreach ($steps as $i => [$key, $question, $type, $options]) {
            $step = QuizStep::withTrashed()->firstOrCreate(['quiz' => $quiz, 'key' => $key], ['question' => $question, 'type' => $type, 'sort' => $i, 'is_active' => true]);
            if ($step->options()->exists()) {
                continue;
            }
            foreach ($options as $j => [$label, $icon]) {
                QuizOption::create(['quiz_step_id' => $step->id, 'label' => (string) $label, 'icon' => $icon, 'sort' => $j]);
            }
        }
    }
}
