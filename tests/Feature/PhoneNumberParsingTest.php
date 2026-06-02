<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\WordPressUserImporter;

class PhoneNumberParsingTest extends TestCase
{
    protected WordPressUserImporter $importer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->importer = new WordPressUserImporter();
    }

    /** @test */
    public function it_converts_plus_98_format_to_09_format()
    {
        $wpUser = [
            'email' => 'test@example.com',
            'phone' => '+989121234567'
        ];

        $parsed = $this->importer->parseUserData($wpUser);

        $this->assertEquals('09121234567', $parsed['phone']);
    }

    /** @test */
    public function it_converts_98_format_to_09_format()
    {
        $wpUser = [
            'email' => 'test@example.com',
            'phone' => '989121234567'
        ];

        $parsed = $this->importer->parseUserData($wpUser);

        $this->assertEquals('09121234567', $parsed['phone']);
    }

    /** @test */
    public function it_handles_non_iranian_phone_numbers_gracefully()
    {
        $wpUser = [
            'email' => 'test@example.com',
            'phone' => '+14168772001' // Canadian number
        ];

        $parsed = $this->importer->parseUserData($wpUser);

        $this->assertNull($parsed['phone']);
    }

    /** @test */
    public function it_handles_phone_with_spaces_and_dashes()
    {
        $wpUser = [
            'email' => 'test@example.com',
            'phone' => '+98 912 123 4567'
        ];

        $parsed = $this->importer->parseUserData($wpUser);

        $this->assertEquals('09121234567', $parsed['phone']);
    }

    /** @test */
    public function it_sets_phone_to_null_for_invalid_iranian_format()
    {
        $wpUser = [
            'email' => 'test@example.com',
            'phone' => '123456' // Too short
        ];

        $parsed = $this->importer->parseUserData($wpUser);

        $this->assertNull($parsed['phone']);
    }
}
