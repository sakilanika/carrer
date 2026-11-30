<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\User;
use App\Notifications\NewInquiry;
use App\Notifications\TestEmail;
use App\Support\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteContent::flush();
    }

    private function admin(): User
    {
        return User::factory()->create(['password' => 'secret-password']);
    }

    public function test_home_page_renders_injected_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('window.__SITE__', false)
            ->assertSee(SiteContent::defaults()['general']['brand']['name']);
    }

    public function test_guests_cannot_use_the_admin_api(): void
    {
        $this->getJson('/admin/api/dashboard')->assertUnauthorized();
        $this->putJson('/admin/api/sections/hero', ['data' => []])->assertUnauthorized();
    }

    public function test_admin_spa_shell_loads_for_any_admin_path(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('id="admin"', false);
        $this->get('/admin/content/hero')->assertOk();
    }

    public function test_login_with_valid_and_invalid_credentials(): void
    {
        $user = $this->admin();

        $this->postJson('/admin/api/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');

        $this->postJson('/admin/api/login', ['email' => $user->email, 'password' => 'secret-password'])
            ->assertOk()
            ->assertJsonPath('user.email', $user->email);

        $this->assertAuthenticatedAs($user);
    }

    public function test_saving_a_section_updates_the_public_site(): void
    {
        $data = SiteContent::get('hero');
        $data['titleHighlight'] = 'beautiful products';

        $this->actingAs($this->admin())
            ->putJson('/admin/api/sections/hero', ['data' => $data])
            ->assertOk()
            ->assertJsonPath('data.titleHighlight', 'beautiful products');

        $this->get('/')->assertSee('beautiful products');
    }

    public function test_dangerous_link_schemes_are_neutralised(): void
    {
        $data = SiteContent::get('general');
        $data['socials'][0]['href'] = ' JavaScript:alert(1)';

        $this->actingAs($this->admin())
            ->putJson('/admin/api/sections/general', ['data' => $data])
            ->assertOk()
            ->assertJsonPath('data.socials.0.href', '#');
    }

    public function test_unknown_sections_are_rejected(): void
    {
        $this->actingAs($this->admin())
            ->putJson('/admin/api/sections/nope', ['data' => ['a' => 1]])
            ->assertNotFound();
    }

    public function test_restore_defaults(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->putJson('/admin/api/sections/footer', ['data' => ['ctaTitle' => 'Changed']]);

        $this->actingAs($admin)
            ->deleteJson('/admin/api/sections/footer')
            ->assertOk()
            ->assertJsonPath('data.ctaTitle', SiteContent::defaults()['footer']['ctaTitle']);
    }

    public function test_contact_form_stores_an_inquiry(): void
    {
        $this->postJson('/contact', [
            'name' => 'Jane Client',
            'email' => 'jane@example.com',
            'project_type' => 'Admin panel',
            'budget' => '$1k – $3k',
            'message' => 'I need an admin panel for my shop.',
        ])->assertCreated();

        $this->assertDatabaseHas('inquiries', ['email' => 'jane@example.com', 'read_at' => null]);
    }

    public function test_contact_form_validates_and_ignores_bots(): void
    {
        $this->postJson('/contact', ['name' => 'J', 'email' => 'bad', 'message' => 'short'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'message']);

        $this->postJson('/contact', [
            'name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'Buy cheap things now!!', 'website' => 'http://spam',
        ])->assertOk();

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_inbox_read_state_and_delete(): void
    {
        $admin = $this->admin();
        $inquiry = Inquiry::create(['name' => 'A', 'email' => 'a@example.com', 'message' => 'Hello there, project!']);

        $this->actingAs($admin)->getJson('/admin/api/inquiries?filter=unread')
            ->assertOk()->assertJsonPath('unread', 1)->assertJsonCount(1, 'items');

        $this->actingAs($admin)->patchJson("/admin/api/inquiries/{$inquiry->id}", ['read' => true])->assertOk();
        $this->assertNotNull($inquiry->fresh()->read_at);

        $this->actingAs($admin)->deleteJson("/admin/api/inquiries/{$inquiry->id}")->assertOk();
        $this->assertModelMissing($inquiry);
    }

    public function test_image_upload_is_stored_in_the_database_and_served(): void
    {
        $url = $this->actingAs($this->admin())
            ->postJson('/admin/api/media', ['file' => UploadedFile::fake()->image('Home Page.png', 1200, 2400)])
            ->assertCreated()
            ->json('url');

        $this->assertMatchesRegularExpression('#^/media/\d+/home-page\.png$#', $url);

        $this->get($url)
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->actingAs($this->admin())
            ->postJson('/admin/api/media', ['file' => UploadedFile::fake()->create('x.svg', 1, 'image/svg+xml')])
            ->assertStatus(422);

        $this->actingAs($this->admin())
            ->postJson('/admin/api/media', ['file' => UploadedFile::fake()->image('huge.jpg')->size(5000)])
            ->assertStatus(422);
    }

    public function test_media_import_moves_storage_images_into_the_database(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('uploads/shot.png', UploadedFile::fake()->image('shot.png')->get());

        $hero = SiteContent::get('hero');
        $hero['photo'] = '/storage/uploads/shot.png';
        SiteContent::put('hero', $hero);

        $this->artisan('media:import')->assertSuccessful();

        $photo = SiteContent::get('hero')['photo'];
        $this->assertMatchesRegularExpression('#^/media/\d+/shot\.png$#', $photo);
        $this->get($photo)->assertOk();
    }

    public function test_push_copies_everything_to_another_database(): void
    {
        $target = tempnam(sys_get_temp_dir(), 'push').'.sqlite';
        touch($target);

        $admin = $this->admin();
        SiteContent::put('footer', ['ctaTitle' => 'Pushed!']);
        Inquiry::create(['name' => 'A', 'email' => 'a@example.com', 'message' => 'Hello there, project!']);

        $this->artisan('portfolio:push', ['url' => "sqlite:{$target}", '--force' => true])->assertSuccessful();

        $pdo = new \PDO("sqlite:{$target}");
        $this->assertSame($admin->email, $pdo->query('select email from users')->fetchColumn());
        $this->assertStringContainsString('Pushed!', $pdo->query("select data from sections where key = 'footer'")->fetchColumn());
        $this->assertSame(1, (int) $pdo->query('select count(*) from inquiries')->fetchColumn());

        @unlink($target);
    }

    public function test_password_change_requires_current_password(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->putJson('/admin/api/account/password', [
            'current_password' => 'nope', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1',
        ])->assertStatus(422)->assertJsonValidationErrors('current_password');

        $this->actingAs($admin)->putJson('/admin/api/account/password', [
            'current_password' => 'secret-password', 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1',
        ])->assertOk();

        $this->assertTrue(Hash::check('new-password-1', $admin->fresh()->password));
    }

    public function test_new_inquiry_emails_admins_who_opted_in(): void
    {
        Notification::fake();
        $this->withoutDefer();

        $subscribed = User::factory()->create(['notify_inquiries' => true]);
        $optedOut = User::factory()->create(['notify_inquiries' => false]);

        $this->postJson('/contact', [
            'name' => 'Jane Client',
            'email' => 'jane@example.com',
            'project_type' => 'Admin panel',
            'message' => 'I need an admin panel for my shop.',
        ])->assertCreated();

        Notification::assertSentTo($subscribed, NewInquiry::class, function (NewInquiry $n) use ($subscribed) {
            $mail = $n->toMail($subscribed);

            return $n->inquiry->email === 'jane@example.com'
                && $mail->replyTo[0][0] === 'jane@example.com'
                && str_contains($mail->subject, 'Jane Client');
        });
        Notification::assertNotSentTo($optedOut, NewInquiry::class);
    }

    public function test_notification_email_escapes_visitor_input(): void
    {
        $inquiry = Inquiry::create([
            'name' => 'Eve',
            'email' => 'eve@example.com',
            'project_type' => 'a|b',
            'message' => "<script>alert(1)</script>\nSecond line",
        ]);

        $html = (string) (new NewInquiry($inquiry))->toMail($this->admin())->render();

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringContainsString('/admin/inquiries?id='.$inquiry->id, $html);
    }

    public function test_admin_can_toggle_notifications_and_send_a_test_email(): void
    {
        Notification::fake();
        $admin = $this->admin();

        $this->actingAs($admin)->putJson('/admin/api/account/notifications', ['notify_inquiries' => false])
            ->assertOk()->assertJsonPath('user.notify_inquiries', false);
        $this->assertFalse($admin->fresh()->notify_inquiries);

        $this->actingAs($admin)->postJson('/admin/api/account/test-email')->assertOk();
        Notification::assertSentTo($admin, TestEmail::class);
    }

    public function test_home_page_has_seo_open_graph_and_structured_data(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $seo = SiteContent::defaults()['seo'];

        $this->assertStringContainsString('<title>'.e($seo['title']).'</title>', $html);
        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('<meta property="og:image" content="'.url('/images/og-image.jpg').'">', $html);
        $this->assertStringContainsString('<meta name="twitter:card" content="summary_large_image">', $html);
        $this->assertStringContainsString('<link rel="canonical" href="'.url('/').'/">', $html);
        $this->assertStringContainsString('"@type":"Person"', $html);
        $this->assertStringContainsString('index, follow', $html);
    }

    public function test_seo_settings_from_admin_are_applied(): void
    {
        $seo = SiteContent::get('seo');
        $seo['title'] = 'Hire Kamrul <Laravel>';
        $seo['siteUrl'] = 'https://kamrul.dev';
        $seo['indexable'] = false;
        $this->actingAs($this->admin())->putJson('/admin/api/sections/seo', ['data' => $seo])->assertOk();

        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('<title>Hire Kamrul &lt;Laravel&gt;</title>', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://kamrul.dev/">', $html);
        $this->assertStringContainsString('content="noindex, nofollow"', $html);

        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /')->assertSee('Sitemap: https://kamrul.dev/sitemap.xml');
    }

    public function test_robots_and_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /admin');

        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<loc>'.url('/').'/</loc>', false);
    }
}
