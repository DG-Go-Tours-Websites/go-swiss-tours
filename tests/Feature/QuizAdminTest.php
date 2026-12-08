<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\QuizOption;
use App\Models\QuizStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_saving_a_step_keeps_option_ids_and_active_flags_and_supports_add_remove_reorder(): void
    {
        $this->seedContent();
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery']);
        $step = QuizStep::where('key', 'time_of_year')->first();
        $opts = $step->options;
        $idsBefore = $opts->pluck('id')->all();

        // Post back exactly what the form sends: first option off, others on, one renamed, one removed, one added.
        $rows = [];
        foreach ($opts->take(3) as $i => $o) {
            $row = ['id' => $o->id, 'label' => $o->label, 'icon' => $o->icon, 'sort' => $i];
            if ($i !== 0) {
                $row['is_active'] = '1';
            }
            $rows[] = $row;
        }
        $rows[1]['label'] = 'Summer holidays';
        $rows[] = ['id' => '', 'label' => 'Indian summer', 'icon' => '??', 'sort' => 9, 'is_active' => '1'];

        $this->actingAs($admin, 'admin')->put("/admin/quiz/{$step->id}", [
            'question' => 'When?', 'type' => 'tiles', 'sort' => 1, 'is_active' => '1', 'options' => $rows,
        ])->assertSessionHas('status');

        $fresh = $step->fresh()->options;
        $this->assertSame(array_slice($idsBefore, 0, 3), $fresh->take(3)->pluck('id')->all(), 'existing options keep their ids');
        $this->assertFalse((bool) $fresh[0]->is_active);
        $this->assertTrue((bool) $fresh[1]->is_active);
        $this->assertSame('Summer holidays', $fresh[1]->label);
        $this->assertCount(4, $fresh);                                // 3 kept + 1 added, 4th original removed
        $this->assertNotContains($opts[3]->id, $fresh->pluck('id')->all());
        $this->assertSame('Indian summer', $fresh->last()->label);

        // The public quiz only offers active options
        $labels = collect(QuizStep::forQuiz())->firstWhere('key', 'time_of_year')['options'];
        $this->assertNotContains($opts[0]->label, array_column($labels, 'label'));
    }

    public function test_rail_tours_page_shows_its_own_survey_and_other_pages_the_main_one(): void
    {
        $this->seedContent();
        $this->assertSame('Which season would you like to book your Rail Travel?', QuizStep::forQuiz('rail')[0]['question']);
        $this->assertSame(['time_of_year', 'group_size', 'nights', 'budget', 'likelihood', 'age_range'], array_column(QuizStep::forQuiz('rail'), 'key'));
        $this->assertNotContains('By train', array_column(collect(QuizStep::forQuiz())->firstWhere('key', 'travel_style')['options'], 'label'));
        $this->assertSame('What time of year do you want to travel?', QuizStep::forQuiz()[0]['question']);

        $this->get('/')->assertOk()->assertSee('What time of year do you want to travel?')->assertDontSee('book your Rail Travel');
        $this->followingRedirects()->get('/rail-tours')->assertOk()->assertSee('Which season would you like to book your Rail Travel?');

        // a rail set with no active steps falls back to the main survey
        QuizStep::where('quiz', 'rail')->update(['is_active' => false]);
        $this->assertSame('What time of year do you want to travel?', QuizStep::forQuiz('rail')[0]['question']);
    }

    public function test_admin_adds_a_step_to_the_rail_survey_with_a_key_the_main_survey_already_uses(): void
    {
        $this->seedContent();
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery']);
        $this->actingAs($admin, 'admin')->post('/admin/quiz', ['quiz' => 'rail', 'key' => 'flights_booked', 'question' => 'How many?', 'type' => 'dropdown'])->assertSessionHas('status');
        $this->assertTrue(QuizStep::where(['quiz' => 'rail', 'key' => 'flights_booked'])->exists());
        $this->actingAs($admin, 'admin')->post('/admin/quiz', ['quiz' => 'rail', 'key' => 'flights_booked', 'question' => 'Again?', 'type' => 'dropdown'])->assertSessionHasErrors('key');
        $this->actingAs($admin, 'admin')->get('/admin/quiz')->assertOk()->assertSee('Rail Tours page');
    }
}
