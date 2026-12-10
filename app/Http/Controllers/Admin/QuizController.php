<?php

namespace App\Http\Controllers\Admin;

use App\Support\History\Versions;
use App\Models\QuizOption;
use App\Models\QuizStep;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class QuizController extends AdminController
{
    public function index()
    {
        return view('admin.quiz.index', ['sets' => QuizStep::with('options')->orderBy('sort')->get()->groupBy('quiz')]);
    }

    public function store(Request $request)
    {
        $quiz = in_array($request->input('quiz'), array_keys(QuizStep::QUIZZES), true) ? $request->input('quiz') : 'main';
        $data = $request->validate([
            'quiz' => ['nullable', Rule::in(array_keys(QuizStep::QUIZZES))],
            'key' => ['required', 'string', 'max:40', 'regex:/^[a-z][a-z0-9_]*$/', Rule::unique('quiz_steps', 'key')->where('quiz', $quiz)],
            'question' => ['required', 'string', 'max:200'],
            'type' => ['required', 'in:tiles,dropdown'],
        ], ['key.regex' => 'The answer key may only use lowercase letters, numbers and underscores.', 'key.unique' => 'That answer key is already used (the step may be in the Trash).']);

        QuizStep::create(['quiz' => $quiz] + $data + ['sort' => (int) QuizStep::where('quiz', $quiz)->max('sort') + 1, 'is_active' => false]);

        return back()->with('status', 'Step added (inactive). Add its answer options, then switch it on.');
    }

    public function update(Request $request, QuizStep $step)
    {
        $data = $request->validate(self::stepRules());

        Versions::save($step, fn () => $this->persist($request, $step, $data));

        return back()->with('status', 'Step "'.Str::limit($step->question, 40).'" saved.');
    }

    /** Validation rules of the form (also used when restoring an earlier version). */
    public static function stepRules(): array
    {
        return [
            'question' => ['required', 'string', 'max:200'],
            'type' => ['required', 'in:tiles,dropdown'],
            'sort' => ['nullable', 'integer', 'min:0'],
            'options' => ['nullable', 'array', 'max:40'],
            'options.*.id' => ['nullable', 'integer'],
            'options.*.is_active' => ['nullable'],
            'options.*.label' => ['nullable', 'string', 'max:80'],
            'options.*.icon' => ['nullable', 'string', 'max:10'],
            'options.*.sort' => ['nullable', 'integer', 'min:0'],
        ];
    }

    private function persist(Request $request, QuizStep $step, array $data): void
    {

        $step->update(['question' => $data['question'], 'type' => $data['type'], 'sort' => $data['sort'] ?? 0, 'is_active' => $request->boolean('is_active')]);

        $keep = [];
        foreach ($data['options'] ?? [] as $row) {
            if (! filled($row['label'] ?? null)) {
                continue;
            }
            $attrs = ['label' => $row['label'], 'icon' => $row['icon'] ?? null, 'sort' => (int) ($row['sort'] ?? 0), 'is_active' => ! empty($row['is_active'])];
            if (! empty($row['id']) && ($opt = QuizOption::where('quiz_step_id', $step->id)->find($row['id']))) {
                $opt->update($attrs);
            } else {
                $opt = QuizOption::create($attrs + ['quiz_step_id' => $step->id]);
            }
            $keep[] = $opt->id;
        }
        $step->options()->whereNotIn('id', $keep)->delete();
    }

    public function destroy(QuizStep $step)
    {
        $step->delete();

        return back()->with('status', 'Step moved to the Trash.');
    }
}
