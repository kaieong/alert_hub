<?php

namespace Tests\Feature;

use App\Jobs\ProcessWebhookEvent;
use App\Models\Project;
use App\Models\WebhookSource;
use App\Models\AlertRule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

use App\Models\Subscriber;
use App\Models\Notification;
use App\Jobs\SendNotification;

class WebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Ensure a clean slate for each test
        \App\Models\Notification::query()->delete();
        \App\Models\AlertRule::query()->delete();
        \App\Models\WebhookSource::query()->delete();
        \App\Models\Subscriber::query()->delete();
        \App\Models\Project::query()->delete();
        \App\Models\Organization::query()->delete();
    }

    /** @test */
    public function it_processes_webhook_through_pipeline_and_dispatches_notification()
    {
        Queue::fake();

        $project = Project::factory()->create();
        $source = WebhookSource::factory()->create([
            'project_id' => $project->id,
            'source_key' => 'github',
            'source_type' => 'github',
            'is_active' => true,
            'signing_secret' => null
        ]);

        $subscriber = Subscriber::factory()->create([
            'project_id' => $project->id,
            'email' => 'jane@example.com'
        ]);

        $rule = AlertRule::factory()->create([
            'project_id' => $project->id,
            'source_type' => 'github',
            'event_type' => 'push',
            'is_active' => true,
            'action' => 'notify',
            'conditions' => []
        ]);

        $payload = [
            'event_type' => 'push',
            'source' => 'github',
            'payload' => [
                'repository' => ['full_name' => 'test-repo'],
                'sender' => ['email' => 'jane@example.com'],
            ]
        ];

        (new ProcessWebhookEvent($source, $payload))->handle();

        $this->assertEquals(1, Notification::count(), "One notification should be created");
        
        $this->assertDatabaseHas('notifications', [
            'project_id' => $project->id,
            'subscriber_id' => $subscriber->id,
            'alert_rule_id' => $rule->id,
        ]);

        Queue::assertPushed(SendNotification::class);
    }

    /** @test */
    public function it_deduplicates_events()
    {
        Cache::flush();
        Queue::fake();

        $project = Project::factory()->create();
        $source = WebhookSource::factory()->create([
            'project_id' => $project->id,
            'source_key' => 'github',
            'source_type' => 'github',
            'is_active' => true
        ]);

        $subscriber = Subscriber::factory()->create(['project_id' => $project->id, 'email' => 'jane@example.com']);
        $rule = AlertRule::factory()->create([
            'project_id' => $project->id,
            'source_type' => 'github',
            'event_type' => 'push',
            'is_active' => true,
            'conditions' => []
        ]);

        $payload = [
            'event_type' => 'push',
            'source' => 'github',
            'payload' => [
                'repository' => ['full_name' => 'test-repo'],
                'sender' => ['email' => 'jane@example.com'],
            ]
        ];

        // First run
        (new ProcessWebhookEvent($source, $payload))->handle();
        $this->assertEquals(1, Notification::count(), "First run should create exactly 1 notification");
        
        // Second run with same payload
        (new ProcessWebhookEvent($source, $payload))->handle();

        $this->assertEquals(1, Notification::count(), "Second run should be deduplicated");
    }

    /** @test */
    public function it_accepts_a_valid_public_webhook_and_dispatches_job()
    {
        Queue::fake();

        $project = Project::factory()->create();
        $source = WebhookSource::factory()->create([
            'project_id' => $project->id,
            'source_key' => 'test-source',
            'is_active' => true,
            'signing_secret' => null
        ]);

        $payload = ['foo' => 'bar'];

        $response = $this->postJson("/api/webhooks/{$project->uuid}/test-source", $payload);

        $response->assertStatus(202);
        Queue::assertPushed(ProcessWebhookEvent::class);
    }

    /** @test */
    public function it_rejects_webhook_with_invalid_signature()
    {
        $project = Project::factory()->create();
        $source = WebhookSource::factory()->create([
            'project_id' => $project->id,
            'source_key' => 'secure-source',
            'signing_secret' => 'secret123'
        ]);

        $response = $this->postJson("/api/webhooks/{$project->uuid}/secure-source", 
            ['foo' => 'bar'],
            ['X-Webhook-Signature' => 'wrong-signature']
        );

        $response->assertStatus(401);
    }

    /** @test */
    public function it_accepts_webhook_with_valid_signature()
    {
        Queue::fake();

        $project = Project::factory()->create();
        $secret = 'secret123';
        $source = WebhookSource::factory()->create([
            'project_id' => $project->id,
            'source_key' => 'secure-source',
            'signing_secret' => $secret
        ]);

        $payload = ['foo' => 'bar'];
        $content = json_encode($payload);
        $signature = hash_hmac('sha256', $content, $secret);

        $response = $this->postJson("/api/webhooks/{$project->uuid}/secure-source", 
            $payload,
            ['X-Webhook-Signature' => 'sha256=' . $signature]
        );

        $response->assertStatus(202);
        Queue::assertPushed(ProcessWebhookEvent::class);
    }

    /** @test */
    public function it_returns_404_for_inactive_source()
    {
        $project = Project::factory()->create();
        $source = WebhookSource::factory()->create([
            'project_id' => $project->id,
            'source_key' => 'inactive-source',
            'is_active' => false
        ]);

        $response = $this->postJson("/api/webhooks/{$project->uuid}/inactive-source", ['foo' => 'bar']);

        $response->assertStatus(404);
    }

    /** @test */
    public function it_triggers_event_listeners_and_escalates_if_needed()
    {
        $project = Project::factory()->create();
        $subscriber = Subscriber::factory()->create([
            'project_id' => $project->id,
            'notification_count' => 5, // At the threshold
        ]);

        $notification = Notification::create([
            'project_id' => $project->id,
            'subscriber_id' => $subscriber->id,
            'channel' => 'email',
            'subject' => 'Test',
            'body' => 'Test',
            'status' => 'pending',
        ]);

        $subscriber->refresh();
        $this->assertEquals(6, $subscriber->notification_count, "Count should be incremented to 6");
        $this->assertNotNull($subscriber->last_notified_at);

        $notification->refresh();
        $this->assertEquals('escalated', $notification->status, "Notification should be escalated");
    }
}
