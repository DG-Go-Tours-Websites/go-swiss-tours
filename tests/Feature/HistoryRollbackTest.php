<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Package;
use App\Models\QuizStep;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoryRollbackTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'correct-horse-battery';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedContent();
    }

    private function signIn(string $role = 'admin'): AdminUser
    {
        $user = AdminUser::firstOrCreate(['email' => "$role@example.com"], ['name' => ucfirst($role), 'password' => self::PASSWORD, 'role' => $role]);
        $this->actingAs($user, 'admin');

        return $user;
    }

    private function form(Package $p, array $change = []): array
    {
        return $change + [
            'title' => $p->title, 'slug' => $p->slug, 'tour_type_id' => $p->tour_type_id, 'destination_id' => $p->destination_id,
            'nights' => $p->nights, 'currency' => $p->currency, 'description' => $p->description,
            'faqs' => [['question' => 'Is breakfast included?', 'answer' => 'Yes.']],
        ];
    }

    private function lastLog(string $action): ActivityLog
    {
        return ActivityLog::where('action', $action)->latest('id')->firstOrFail();
    }

    public function test_saving_a_package_stores_one_full_snapshot_and_nothing_when_unchanged(): void
    {
        $this->signIn();
        $package = Package::first();
        $this->put("/admin/packages/{$package->id}", $this->form($package))->assertSessionHasNoErrors();
        $this->put("/admin/packages/{$package->id}", $this->form($package->fresh(), ['title' => 'New title']))->assertSessionHasNoErrors();
        $count = ActivityLog::count();
        $this->put("/admin/packages/{$package->id}", $this->form($package->fresh()))->assertSessionHasNoErrors();

        $this->assertSame($count, ActivityLog::count(), 'an unchanged save adds nothing');
        $log = $this->lastLog('updated');
        $this->assertSame($package->title, $log->before['title']);
        $this->assertSame('New title', $log->after['title']);
        $this->assertSame('Is breakfast included?', $log->after['faqs'][0]['question']);
        $this->assertArrayHasKey('images', $log->before);
        $this->assertArrayHasKey('itinerary', $log->before);
    }

    public function test_restoring_selected_fields_only_and_undoing_the_restore(): void
    {
        $this->signIn();
        $package = Package::first();
        $title = $package->title;
        $this->put("/admin/packages/{$package->id}", $this->form($package, ['title' => 'Second title', 'nights' => 9]));
        $log = $this->lastLog('updated');

        $this->get("/admin/history/{$log->id}")->assertOk()->assertSee('Second title')->assertSee('Restore this version');
        $this->post("/admin/history/{$log->id}/restore", ['side' => 'before', 'fields' => ['title']])->assertSessionHasErrors('confirm');
        $this->post("/admin/history/{$log->id}/restore", ['side' => 'before', 'fields' => ['title'], 'confirm' => 1])->assertSessionHasNoErrors();

        $this->assertSame($title, $package->fresh()->title);
        $this->assertSame(9, (int) $package->fresh()->nights, 'unticked fields stay');

        $restore = $this->lastLog('restored');
        $this->assertSame($log->id, (int) $restore->restored_from_id);
        $this->post("/admin/history/{$restore->id}/restore", ['side' => 'before', 'fields' => ['title'], 'confirm' => 1])->assertSessionHasNoErrors();
        $this->assertSame('Second title', $package->fresh()->title);
    }

    public function test_restore_uses_the_normal_validation_and_sanitiser(): void
    {
        $this->signIn();
        $package = Package::first();
        $log = fn (array $before) => ActivityLog::create(['action' => 'updated', 'subject_type' => 'Package', 'subject_class' => Package::class,
            'subject_id' => $package->id, 'summary' => 'x', 'before' => $before]);

        $bad = $log(['nights' => 500]);
        $this->post("/admin/history/{$bad->id}/restore", ['side' => 'before', 'fields' => ['nights'], 'confirm' => 1])->assertSessionHasErrors('restore');
        $this->assertNotSame(500, (int) $package->fresh()->nights);

        $html = $log(['description' => '<p>Safe</p><script>alert(1)</script>']);
        $this->post("/admin/history/{$html->id}/restore", ['side' => 'before', 'fields' => ['description'], 'confirm' => 1])->assertSessionHasNoErrors();
        $this->assertStringContainsString('Safe', $package->fresh()->description);
        $this->assertStringNotContainsString('<script', $package->fresh()->description);
    }

    public function test_missing_photos_and_deleted_links_warn_instead_of_crashing(): void
    {
        $this->signIn();
        $package = Package::first();
        $destination = Destination::create(['name' => 'Gone place', 'slug' => 'gone-place']);
        $log = ActivityLog::create(['action' => 'updated', 'subject_type' => 'Package', 'subject_class' => Package::class, 'subject_id' => $package->id, 'summary' => 'x',
            'before' => ['destination_id' => $destination->id, 'map_image' => 'media/no-such-map', 'images' => [['path' => 'media/no-such-photo', 'alt' => 'a', 'sort' => 0]], 'title' => 'Old title']]);
        $destination->delete();

        $this->get("/admin/history/{$log->id}")->assertOk()->assertSee('no longer exists')->assertSee('no-such-photo');
        $this->post("/admin/history/{$log->id}/restore", ['side' => 'before', 'fields' => ['title', 'destination_id'], 'confirm' => 1])
            ->assertSessionHasNoErrors()->assertSessionHas('warnings');
        $this->assertSame('Old title', $package->fresh()->title);
        $this->assertNull($package->fresh()->destination_id);
    }

    public function test_a_taken_slug_asks_for_a_new_one(): void
    {
        $this->signIn();
        [$a, $b] = Package::take(2)->get()->all();
        $log = ActivityLog::create(['action' => 'updated', 'subject_type' => 'Package', 'subject_class' => Package::class, 'subject_id' => $a->id, 'summary' => 'x',
            'before' => ['slug' => $b->slug]]);

        $this->get("/admin/history/{$log->id}")->assertSee('New slug');
        $this->post("/admin/history/{$log->id}/restore", ['side' => 'before', 'fields' => ['slug'], 'confirm' => 1])->assertSessionHasErrors('new_slug');
        $this->post("/admin/history/{$log->id}/restore", ['side' => 'before', 'fields' => ['slug'], 'new_slug' => 'a-fresh-slug', 'confirm' => 1])->assertSessionHasNoErrors();
        $this->assertSame('a-fresh-slug', $a->fresh()->slug);
    }

    public function test_secrets_are_not_stored_and_show_as_hidden(): void
    {
        $this->signIn();
        $token = 'pit-secret-token-value-1234567890';
        $this->put('/admin/gohighlevel', ['ghl_location_id' => 'abcdefghij1234567890', 'ghl_api_token' => $token])->assertSessionHasNoErrors();
        $this->put('/admin/recaptcha', ['recaptcha_site_key' => str_repeat('k', 40), 'recaptcha_secret_key' => str_repeat('s', 40)])->assertSessionHasNoErrors();

        $stored = json_encode(\DB::table('activity_logs')->get());
        foreach ([$token, str_repeat('s', 40), str_repeat('k', 40), (string) Setting::get('ghl_api_token_enc')] as $secret) {
            $this->assertStringNotContainsString($secret, $stored);
        }
        $this->get('/admin/history')->assertSee('changed (value hidden)');
    }

    public function test_settings_can_be_restored(): void
    {
        $this->signIn();
        $this->put('/admin/maintenance', ['message' => 'First message']);
        $this->put('/admin/maintenance', ['message' => 'Second message']);
        $log = $this->lastLog('updated');

        $this->post("/admin/history/{$log->id}/restore", ['side' => 'before', 'fields' => ['maintenance_message'], 'confirm' => 1])->assertSessionHasNoErrors();
        $this->assertSame('First message', Setting::get('maintenance_message'));
    }

    public function test_quiz_options_are_part_of_the_snapshot_and_come_back(): void
    {
        $this->signIn();
        $step = QuizStep::with('options')->first();
        $labels = $step->options->pluck('label')->all();
        $this->put("/admin/quiz/{$step->id}", ['question' => $step->question, 'type' => $step->type, 'sort' => $step->sort, 'is_active' => 1,
            'options' => [['id' => $step->options[0]->id, 'label' => $labels[0], 'is_active' => 1]]])->assertSessionHasNoErrors();
        $this->assertSame(1, $step->options()->count());
        $log = $this->lastLog('updated');

        $this->post("/admin/history/{$log->id}/restore", ['side' => 'before', 'fields' => ['options'], 'confirm' => 1])->assertSessionHasNoErrors();
        $this->assertSame($labels, $step->options()->pluck('label')->all());
    }

    public function test_editors_can_read_history_but_not_restore(): void
    {
        $this->signIn();
        $package = Package::first();
        $this->put("/admin/packages/{$package->id}", $this->form($package, ['title' => 'Changed']));
        $this->put('/admin/maintenance', ['message' => 'Admin only message']);
        $log = ActivityLog::where('subject_type', 'Package')->latest('id')->first();
        $package->delete();

        $this->signIn('editor');
        $this->get('/admin/history')->assertOk()->assertSee('Changed')->assertDontSee('Maintenance mode (');
        $this->get("/admin/history/{$log->id}")->assertOk()->assertDontSee('Restore this version');
        $this->post("/admin/history/{$log->id}/restore", ['side' => 'before', 'fields' => ['title'], 'confirm' => 1])->assertForbidden();
        $this->get('/admin/trash')->assertForbidden();
        $this->post("/admin/trash/package/{$package->id}/restore")->assertForbidden();
        $this->delete("/admin/trash/package/{$package->id}", ['password' => self::PASSWORD])->assertForbidden();
        $this->post('/admin/packages/bulk/restore', ['ids' => [$package->id]])->assertForbidden();
        $this->assertSoftDeleted($package);
    }

    public function test_history_entries_cannot_be_changed(): void
    {
        $this->signIn();
        Package::first()->update(['title' => 'x']);
        $log = $this->lastLog('updated');

        $this->assertFalse($log->update(['summary' => 'rewritten']));
        $this->assertFalse($log->delete());
        $this->delete("/admin/history/{$log->id}")->assertStatus(405);
    }

    public function test_trash_restore_and_permanent_delete(): void
    {
        $this->signIn();
        $review = Testimonial::first();
        $this->delete("/admin/testimonials/{$review->id}");
        $this->assertSoftDeleted($review);
        $this->get('/admin/trash')->assertOk()->assertSee($review->name);

        $this->post("/admin/trash/testimonial/{$review->id}/restore")->assertSessionHasNoErrors();
        $this->assertNotSoftDeleted($review);

        $review->delete();
        $this->delete("/admin/trash/testimonial/{$review->id}")->assertSessionHasErrors('password');
        $this->delete("/admin/trash/testimonial/{$review->id}", ['password' => 'wrong'])->assertSessionHasErrors('password');
        $this->assertSoftDeleted($review);
        $this->delete("/admin/trash/testimonial/{$review->id}", ['password' => self::PASSWORD])->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('testimonials', ['id' => $review->id]);
        $this->assertSame($review->name, $this->lastLog('deleted')->before['name']);
    }

    public function test_long_imported_text_does_not_hide_a_record_restored_from_the_trash(): void
    {
        $this->signIn();
        $package = Package::published()->first();
        $package->update(['seo_title' => str_repeat('x', 90)]);
        $package->delete();

        $this->post("/admin/trash/package/{$package->id}/restore")->assertSessionHasNoErrors()->assertSessionHas('warnings');
        $this->assertTrue($package->fresh()->is_published);
        $this->assertNotSoftDeleted($package);
    }

    public function test_purge_removes_only_what_is_older_than_sixty_days(): void
    {
        [$old, $recent] = Testimonial::take(2)->get()->all();
        $old->delete();
        $recent->delete();
        \DB::table('testimonials')->where('id', $old->id)->update(['deleted_at' => now()->subDays(61)]);
        $faqs = Faq::count();

        $this->artisan('trash:purge')->assertSuccessful();

        $this->assertDatabaseMissing('testimonials', ['id' => $old->id]);
        $this->assertSoftDeleted($recent);
        $this->assertSame($faqs, Faq::count());
        $this->assertSame('Automatic clean-up', $this->lastLog('deleted')->user_name);
    }
}
