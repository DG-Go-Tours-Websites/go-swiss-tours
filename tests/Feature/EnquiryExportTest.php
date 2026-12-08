<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquiryExportTest extends TestCase
{
    use RefreshDatabase;

    private function enquiry(string $form, string $name, string $date, array $extra = []): Enquiry
    {
        $e = Enquiry::create([
            'form_name' => $form, 'first_name' => $name, 'last_name' => 'Test', 'email' => strtolower($name).'@example.com', 'phone_country' => '+1', 'phone_e164' => '+15551234567',
            'consent_given' => true, 'consent_text' => 'x', 'terms_version' => 'v', 'consented_at' => now(), 'ghl_status' => 'off',
        ] + $extra);
        $e->forceFill(['created_at' => $date.' 12:00:00'])->save();

        return $e;
    }

    private function csv($response): string
    {
        return $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8')->streamedContent();
    }

    private function rows(string $csv): array
    {
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv, 'UTF-8 BOM for Excel');
        $h = fopen('php://memory', 'r+');
        fwrite($h, substr($csv, 3));
        rewind($h);
        $rows = [];
        while (($r = fgetcsv($h, null, ',', '"', '')) !== false) {
            $rows[] = $r;
        }

        return $rows;
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\QuizSeeder::class);
        $this->actingAs(AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery', 'role' => 'admin']), 'admin');
        $this->enquiry('hero_quiz', 'Alice', '2026-11-01', ['quiz_answers' => ['time_of_year' => 'Summer', 'budget' => '2k pp'], 'status' => 'won']);
        $this->enquiry('contact', 'Bob', '2026-11-10', ['special_request' => "Zürich, Genève — \"quoted\"\nsecond line, 日本語"]);
        $this->enquiry('package_quote', 'Cara', '2026-11-15', ['package_name' => 'Glacier Express']);
        $this->enquiry('header_modal', 'Erin', '2026-11-16');
        $this->enquiry('hero_quiz', 'Dan', '2026-11-20');
    }

    public function test_the_export_card_lists_each_form_with_its_count_and_all_forms(): void
    {
        $this->get('/admin/enquiries')->assertOk()->assertSee('Export to CSV')->assertSeeInOrder(['Hero quiz', '2 enquiries', 'Header modal', '1 enquiry', 'Package quote', '1 enquiry', 'Contact page', '1 enquiry', 'All forms', '5 enquiries'])
            ->assertSee('only=hero_quiz', false)->assertSee('group=all', false)->assertDontSee('only=package_question', false);
        // counts follow the filters
        $this->get('/admin/enquiries?q=Dan')->assertSeeInOrder(['Hero quiz', '1 enquiry', 'All forms', '1 enquiry'])->assertDontSee('only=contact', false);
    }

    public function test_one_form_exports_with_its_groups_columns_and_its_own_file_name(): void
    {
        $res = $this->get('/admin/enquiries/export?only=package_quote');
        $rows = $this->rows($this->csv($res));
        $this->assertStringContainsString('package-quote-enquiries-'.now()->format('Y-m-d').'.csv', $res->headers->get('content-disposition'));
        $this->assertContains('Package', $rows[0]);
        $this->assertCount(2, $rows);   // header + Cara only (not the header_modal quote)
        $this->assertSame('Cara', $rows[1][array_search('First name', $rows[0])]);
    }

    public function test_all_forms_export_has_every_enquiry_and_the_survey_answers(): void
    {
        $res = $this->get('/admin/enquiries/export?group=all&from=2026-11-01&to=2026-11-15');
        $rows = $this->rows($this->csv($res));
        $this->assertStringContainsString('all-forms-enquiries-', $res->headers->get('content-disposition'));
        $this->assertCount(4, $rows);   // Alice, Bob, Cara (dates inclusive)
        $alice = $rows[3];
        $this->assertSame('Time of year: Summer; Budget: 2k pp', $alice[array_search('Survey answers', $rows[0])]);
        $this->assertSame('Hero quiz', $alice[array_search('Form', $rows[0])]);
    }

    public function test_each_form_exports_only_its_own_enquiries_with_its_own_columns(): void
    {
        $response = $this->get('/admin/enquiries/export?group=quiz');
        $rows = $this->rows($this->csv($response));
        $this->assertSame(['Submitted (UTC)', 'Status', 'First name', 'Last name', 'Email', 'Phone', 'Country'], array_slice($rows[0], 0, 7));
        $this->assertContains('Time of year', $rows[0]);
        $this->assertContains('Budget', $rows[0]);
        $this->assertContains('Preferred travel date', $rows[0]);
        $this->assertCount(3, $rows);                                   // header + Dan + Alice, newest first
        $this->assertSame('Dan', $rows[1][2]);
        $alice = array_combine($rows[0], $rows[2]);
        $this->assertSame('2026-11-01 12:00:00', $alice['Submitted (UTC)']);
        $this->assertSame('Won', $alice['Status']);
        $this->assertSame('Summer', $alice['Time of year']);
        $this->assertSame('2k pp', $alice['Budget']);
        $this->assertStringContainsString('quiz-form-enquiries-'.now()->format('Y-m-d').'.csv', $response->headers->get('content-disposition'));

        $quote = $this->rows($this->csv($this->get('/admin/enquiries/export?group=quote')));
        $this->assertContains('Package', $quote[0]);
        $this->assertSame(['Erin', 'Cara'], array_column(array_slice($quote, 1), array_search('First name', $quote[0])));
    }

    public function test_special_characters_commas_and_line_breaks_survive(): void
    {
        $rows = $this->rows($this->csv($this->get('/admin/enquiries/export?group=contact')));
        $bob = array_combine($rows[0], $rows[1]);
        $this->assertSame("Zürich, Genève — \"quoted\"\nsecond line, 日本語", $bob['Message']);
        $this->assertSame("'+15551234567", $bob['Phone']);              // leading + is escaped against spreadsheet formulas
    }

    public function test_the_export_follows_the_list_filters_and_search(): void
    {
        $csv = $this->csv($this->get('/admin/enquiries/export?group=quiz&from=2026-11-05&to=2026-11-30'));
        $this->assertStringContainsString('Dan', $csv);
        $this->assertStringNotContainsString('Alice', $csv);
        $csv = $this->csv($this->get('/admin/enquiries/export?group=quiz&status=won'));
        $this->assertStringContainsString('Alice', $csv);
        $this->assertStringNotContainsString('Dan', $csv);
        $csv = $this->csv($this->get('/admin/enquiries/export?group=quiz&q=alice'));
        $this->assertStringNotContainsString('Dan', $csv);
    }

    public function test_an_empty_export_and_a_backwards_date_range_are_explained(): void
    {
        $this->get('/admin/enquiries/export?group=question')->assertRedirect()->assertSessionHas('export_error');
        $this->getJson('/admin/enquiries/export?group=question')->assertNotFound()->assertJsonFragment(['message' => 'No Ask a question form enquiries match the current filters, so there is nothing to export.']);
        $this->get('/admin/enquiries/export?group=quiz&from=2026-11-20&to=2026-11-01')->assertSessionHasErrors('to');
        $this->get('/admin/enquiries/export?group=nope')->assertSessionHasErrors('group');
    }

    public function test_the_list_can_be_filtered_by_form(): void
    {
        $this->get('/admin/enquiries?form[]=contact')->assertOk()->assertSee('Bob')->assertDontSee('Alice');
    }
}
