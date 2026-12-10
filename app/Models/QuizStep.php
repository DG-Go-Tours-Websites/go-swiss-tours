<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizStep extends Model
{
    use \App\Concerns\LogsActivity;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean'];

    public function options(): HasMany
    {
        return $this->hasMany(QuizOption::class)->orderBy('sort');
    }

    public function activeOptions(): HasMany
    {
        return $this->hasMany(QuizOption::class)->where('is_active', true)->orderBy('sort');
    }

    /** Survey sets: 'main' shows on every page; the others replace it on one page (Admin > Hero quiz). */
    public const QUIZZES = ['main' => 'Main survey (every page)', 'rail' => 'Rail Tours page'];

    /** Active steps with active options of one survey set, shaped for the Alpine quiz (the main set when that one has none). */
    public static function forQuiz(string $quiz = 'main'): array
    {
        $steps = static::where('quiz', $quiz)->where('is_active', true)->orderBy('sort')->with('activeOptions')->get()
            ->filter(fn ($s) => $s->activeOptions->isNotEmpty());
        if ($steps->isEmpty() && $quiz !== 'main') {
            return static::forQuiz();
        }

        return $steps
            ->map(fn ($s) => [
                'key' => $s->key, 'question' => $s->question, 'type' => $s->type,
                'options' => $s->activeOptions->map(fn ($o) => ['label' => $o->label, 'icon' => $o->icon, 'svg' => \App\Support\QuizIcons::svg($o->icon), 'img' => str_starts_with((string) $o->icon, '/') ? $o->icon : null])->values()->all(),
            ])->values()->all();
    }
}
