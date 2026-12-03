<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\Project;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortfolioFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_page_loads_successfully_with_projects(): void
    {
        $project = Project::factory()->create([
            'title' => 'Telemetry Hub',
            'category' => 'full-stack',
        ]);

        $response = $this->get(route('portfolio.index'));

        $response->assertOk();
        $response->assertSee('lang="en"', false);
        $response->assertSee('Hello,');
        $response->assertSee('Selected work');
        $response->assertSee('Telemetry Hub');
        $response->assertSee('id="atomic-mist-canvas"', false);
        $response->assertViewHas('projects');
        $response->assertViewHas('categories');
    }

    public function test_portfolio_page_shows_empty_state_when_no_projects_exist(): void
    {
        $response = $this->get(route('portfolio.index'));

        $response->assertOk();
        $response->assertSee('No projects to show yet.');
        $response->assertDontSee('LogPulse');
    }

    public function test_project_seeder_adds_projects_with_live_previews_idempotently(): void
    {
        $this->seed(ProjectSeeder::class);
        $this->seed(ProjectSeeder::class);

        $response = $this->get(route('portfolio.index'));

        $response->assertOk();
        $response->assertSee('Paksadita Paksi');
        $response->assertSee('href="https://mrizqys.web.id"', false);
        $response->assertSee('Personal Website');
        $response->assertSee('A personal website with stories, projects, and a Spotify playlist.');
        $response->assertSee('Travelguard');
        $response->assertSee('href="https://mrizqys.web.id/Travel/travel/login.php"', false);
        $response->assertSee('An accommodation and transport management app.');
        $response->assertSee('E-Lib');
        $response->assertSee('href="https://mrizqys.web.id/perpus/utama/login.php"', false);
        $response->assertSee('An app for managing a library system.');
        $this->assertDatabaseCount('projects', 3);
    }

    public function test_single_project_json_endpoint_returns_project_details(): void
    {
        $project = Project::factory()->create([
            'title' => 'Query Sentinel',
            'slug' => 'query-sentinel',
            'category' => 'backend-api',
        ]);

        $response = $this->getJson(route('portfolio.project.show', $project));

        $response->assertOk();
        $response->assertJsonPath('project.title', 'Query Sentinel');
        $response->assertJsonPath('project.slug', 'query-sentinel');
    }

    public function test_contact_form_stores_message_and_redirects(): void
    {
        $payload = [
            'name' => 'Jane Cooper',
            'email' => 'jane@example.com',
            'subject' => 'Full-Stack Architecture Inquiry',
            'message' => 'I would like to discuss a project involving high-throughput Laravel systems.',
        ];

        $response = $this->from(route('portfolio.index'))
            ->post(route('portfolio.contact.store'), $payload);

        $response->assertRedirect(route('portfolio.index').'#contact');
        $response->assertSessionHas('success', 'Thanks for getting in touch, Jane Cooper! I have received your message and will reply to jane@example.com as soon as I can.');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Jane Cooper',
            'email' => 'jane@example.com',
            'subject' => 'Full-Stack Architecture Inquiry',
        ]);
    }

    public function test_contact_form_handles_json_submission(): void
    {
        $payload = [
            'name' => 'Devon Lane',
            'email' => 'devon@example.com',
            'subject' => 'API Optimization Consultation',
            'message' => 'We are scaling our database queries and need architectural review.',
        ];

        $response = $this->postJson(route('portfolio.contact.store'), $payload);

        $response->assertCreated();
        $response->assertJson([
            'success' => true,
        ]);
        $response->assertJsonPath('message', 'Thanks for getting in touch, Devon Lane! I have received your message and will reply to devon@example.com as soon as I can.');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'devon@example.com',
        ]);
    }

    public function test_contact_form_sends_email_notification(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Kiki Visitor',
            'email' => 'visitor@example.com',
            'subject' => 'Project Inquiry',
            'message' => 'Hello, I love your portfolio!',
        ];

        $response = $this->postJson(route('portfolio.contact.store'), $payload);

        $response->assertCreated();

        Mail::assertSent(ContactMessageReceived::class, function ($mail) {
            $mail->assertSeeInHtml('Hello Kiki, you have a new message from your portfolio');
            $mail->assertSeeInText('Hello Kiki, you have a new message from your portfolio');

            return $mail->hasTo('gamergoblin889@gmail.com')
                && $mail->envelope()->subject === 'New message from the portfolio: Project Inquiry'
                && $mail->contactMessage->email === 'visitor@example.com'
                && $mail->contactMessage->subject === 'Project Inquiry';
        });
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->postJson(route('portfolio.contact.store'), []);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['name', 'email', 'subject', 'message']);
        $response->assertJsonPath('errors.name.0', 'Please enter your name so I know who is getting in touch.');
    }

    public function test_contact_form_rejects_honeypot_field(): void
    {
        $payload = [
            'name' => 'Bot Crawler',
            'email' => 'bot@example.com',
            'subject' => 'Spam subject',
            'message' => 'Spam message content longer than 10 chars',
            'company_hp' => 'Automated Spammer Inc',
        ];

        $response = $this->postJson(route('portfolio.contact.store'), $payload);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['company_hp']);
        $this->assertDatabaseCount('contact_messages', 0);
    }
}
