<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\WordPressUserImporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WordPressUserImportTest extends TestCase
{
    use RefreshDatabase;

    protected WordPressUserImporter $importer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->importer = new WordPressUserImporter();
    }

    /** @test */
    public function it_validates_json_structure()
    {
        $validJson = '[{"email": "test@example.com"}]';
        $this->assertTrue($this->importer->validateJsonStructure($validJson));

        $invalidJson = 'not json';
        $this->assertFalse($this->importer->validateJsonStructure($invalidJson));

        $emptyJson = '';
        $this->assertFalse($this->importer->validateJsonStructure($emptyJson));
    }

    /** @test */
    public function it_parses_user_data_with_full_name()
    {
        $wpUser = [
            'email' => 'test@example.com',
            'full_name' => 'John Doe',
            'phone' => '09121234567'
        ];

        $parsed = $this->importer->parseUserData($wpUser);

        $this->assertEquals('test@example.com', $parsed['email']);
        $this->assertEquals('John', $parsed['name']);
        $this->assertEquals('Doe', $parsed['family']);
        $this->assertEquals('09121234567', $parsed['phone']);
    }

    /** @test */
    public function it_extracts_name_from_email_when_full_name_missing()
    {
        $wpUser = [
            'email' => 'johndoe@example.com',
        ];

        $parsed = $this->importer->parseUserData($wpUser);

        $this->assertEquals('johndoe', $parsed['name']);
        $this->assertEquals('', $parsed['family']);
    }

    /** @test */
    public function it_generates_secure_password()
    {
        $password = $this->importer->generateSecurePassword();

        // Check length
        $this->assertGreaterThanOrEqual(12, strlen($password));

        // Check for uppercase
        $this->assertMatchesRegularExpression('/[A-Z]/', $password);

        // Check for lowercase
        $this->assertMatchesRegularExpression('/[a-z]/', $password);

        // Check for numbers
        $this->assertMatchesRegularExpression('/[0-9]/', $password);

        // Check for special characters
        $this->assertMatchesRegularExpression('/[!@#$%^&*()_+\-=\[\]{}|;:,.<>?]/', $password);
    }

    /** @test */
    public function it_detects_duplicate_email()
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $reason = $this->importer->checkDuplicate('existing@example.com', null);

        $this->assertNotNull($reason);
        $this->assertStringContainsString('قبلاً وجود دارد', $reason);
    }

    /** @test */
    public function it_detects_duplicate_phone()
    {
        User::factory()->create(['phone' => '09121234567']);

        $reason = $this->importer->checkDuplicate('new@example.com', '09121234567');

        $this->assertNotNull($reason);
        $this->assertStringContainsString('قبلاً وجود دارد', $reason);
    }

    /** @test */
    public function it_imports_users_successfully()
    {
        $users = [
            [
                'email' => 'user1@example.com',
                'full_name' => 'User One',
                'phone' => '09121111111'
            ],
            [
                'email' => 'user2@example.com',
                'full_name' => 'User Two',
                'phone' => '09122222222'
            ]
        ];

        $result = $this->importer->import($users, false);

        $this->assertEquals(2, $result->total);
        $this->assertEquals(2, $result->successful);
        $this->assertEquals(0, $result->failed);
        $this->assertEquals(0, $result->skipped);

        $this->assertDatabaseHas('users', ['email' => 'user1@example.com']);
        $this->assertDatabaseHas('users', ['email' => 'user2@example.com']);
    }

    /** @test */
    public function it_skips_duplicate_users()
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $users = [
            [
                'email' => 'existing@example.com',
                'full_name' => 'Existing User'
            ],
            [
                'email' => 'new@example.com',
                'full_name' => 'New User'
            ]
        ];

        $result = $this->importer->import($users, false);

        $this->assertEquals(2, $result->total);
        $this->assertEquals(1, $result->successful);
        $this->assertEquals(0, $result->failed);
        $this->assertEquals(1, $result->skipped);
    }

    /** @test */
    public function it_assigns_user_role_to_imported_users()
    {
        $users = [
            [
                'email' => 'test@example.com',
                'full_name' => 'Test User'
            ]
        ];

        $this->importer->import($users, false);

        $user = User::where('email', 'test@example.com')->first();
        $this->assertEquals('user', $user->role);
    }

    /** @test */
    public function preview_mode_does_not_save_to_database()
    {
        $users = [
            [
                'email' => 'preview@example.com',
                'full_name' => 'Preview User'
            ]
        ];

        $result = $this->importer->import($users, true);

        $this->assertEquals(1, $result->total);
        $this->assertEquals(1, $result->successful);
        
        $this->assertDatabaseMissing('users', ['email' => 'preview@example.com']);
    }
}
