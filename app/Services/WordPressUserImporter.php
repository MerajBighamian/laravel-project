<?php

namespace App\Services;

use App\Models\User;
use App\DTOs\ImportResult;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class WordPressUserImporter
{
    /**
     * Import users from WordPress data
     * 
     * @param array $users Array of WordPress user data
     * @param bool $preview If true, validate without saving
     * @return ImportResult
     */
    public function import(array $users, bool $preview = false): ImportResult
    {
        $result = new ImportResult();
        $result->total = count($users);

        if ($preview) {
            // Preview mode: validate without saving
            return $this->previewImport($users, $result);
        }

        // Actual import with transaction
        try {
            DB::beginTransaction();

            foreach ($users as $index => $wpUser) {
                try {
                    $this->processUser($wpUser, $index, $result);
                } catch (\Exception $e) {
                    $result->failed++;
                    $result->errors[] = [
                        'index' => $index + 1,
                        'email' => $wpUser['email'] ?? 'نامشخص',
                        'reason' => $e->getMessage()
                    ];
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \Exception('خطا در اتصال به پایگاه داده: ' . $e->getMessage());
        }

        return $result;
    }

    /**
     * Preview import without saving to database
     */
    protected function previewImport(array $users, ImportResult $result): ImportResult
    {
        foreach ($users as $index => $wpUser) {
            try {
                $userData = $this->parseUserData($wpUser);
                
                // Validate data
                $validator = Validator::make($userData, [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email',
                    'phone' => 'nullable|string|unique:users,phone',
                ]);

                if ($validator->fails()) {
                    $result->failed++;
                    $result->errors[] = [
                        'index' => $index + 1,
                        'email' => $wpUser['email'] ?? 'نامشخص',
                        'reason' => implode(', ', $validator->errors()->all())
                    ];
                } else {
                    // Check for duplicates
                    $duplicateReason = $this->checkDuplicate($userData['email'], $userData['phone'] ?? null);
                    if ($duplicateReason) {
                        $result->skipped++;
                        $result->details[] = [
                            'index' => $index + 1,
                            'email' => $userData['email'],
                            'reason' => $duplicateReason
                        ];
                    } else {
                        $result->successful++;
                        $result->details[] = [
                            'index' => $index + 1,
                            'email' => $userData['email'],
                            'name' => $userData['name'] . ' ' . ($userData['family'] ?? ''),
                            'status' => 'موفق'
                        ];
                    }
                }
            } catch (\Exception $e) {
                $result->failed++;
                $result->errors[] = [
                    'index' => $index + 1,
                    'email' => $wpUser['email'] ?? 'نامشخص',
                    'reason' => $e->getMessage()
                ];
            }
        }

        return $result;
    }

    /**
     * Process a single user
     */
    protected function processUser(array $wpUser, int $index, ImportResult &$result): void
    {
        // Parse user data
        $userData = $this->parseUserData($wpUser);

        // Check for duplicates
        $duplicateReason = $this->checkDuplicate($userData['email'], $userData['phone'] ?? null);
        if ($duplicateReason) {
            $result->skipped++;
            $result->details[] = [
                'index' => $index + 1,
                'email' => $userData['email'],
                'reason' => $duplicateReason
            ];
            return;
        }

        // Generate secure password
        $userData['password'] = $this->generateSecurePassword();
        $userData['role'] = 'user'; // Always assign user role

        // Create user
        User::create($userData);

        $result->successful++;
        $result->details[] = [
            'index' => $index + 1,
            'email' => $userData['email'],
            'name' => $userData['name'] . ' ' . ($userData['family'] ?? ''),
            'status' => 'موفق'
        ];
    }

    /**
     * Validate JSON structure
     * Requirements: 1.2
     */
    public function validateJsonStructure(string $json): bool
    {
        if (empty($json)) {
            return false;
        }

        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return false;
        }

        if (!is_array($data)) {
            return false;
        }

        return true;
    }

    /**
     * Parse WordPress user data to Laravel user format
     * Requirements: 2.1, 2.2, 2.3, 2.5
     */
    public function parseUserData(array $wpUser): array
    {
        $userData = [];

        // Parse email (required)
        if (empty($wpUser['email'])) {
            throw new \Exception('فیلد email الزامی است');
        }

        $userData['email'] = trim(strtolower($wpUser['email']));

        // Validate email format
        if (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('ایمیل ' . $userData['email'] . ' فرمت معتبری ندارد');
        }

        // Parse full_name
        if (!empty($wpUser['full_name'])) {
            $nameParts = explode(' ', trim($wpUser['full_name']), 2);
            $userData['name'] = $nameParts[0];
            $userData['family'] = $nameParts[1] ?? '';
        } else {
            // Extract name from email
            $emailParts = explode('@', $userData['email']);
            $userData['name'] = $emailParts[0];
            $userData['family'] = '';
        }

        // Parse phone (optional)
        if (!empty($wpUser['phone'])) {
            $phone = trim($wpUser['phone']);
            
            // Remove all non-numeric characters except +
            $phone = preg_replace('/[^0-9+]/', '', $phone);
            
            // Handle different phone formats
            if (str_starts_with($phone, '+98')) {
                // Convert +98xxxxxxxxxx to 09xxxxxxxxx
                $phone = '0' . substr($phone, 3);
            } elseif (str_starts_with($phone, '98')) {
                // Convert 98xxxxxxxxxx to 09xxxxxxxxx
                $phone = '0' . substr($phone, 2);
            } elseif (str_starts_with($phone, '+')) {
                // Other international numbers - skip this user
                $userData['phone'] = null;
                return $userData;
            }
            
            // Remove any remaining + signs
            $phone = str_replace('+', '', $phone);
            
            // Validate Iranian phone format (09xxxxxxxxx)
            if (preg_match('/^09[0-9]{9}$/', $phone)) {
                $userData['phone'] = $phone;
            } else {
                // If phone doesn't match Iranian format, set to null instead of throwing error
                $userData['phone'] = null;
            }
        } else {
            $userData['phone'] = null;
        }

        return $userData;
    }

    /**
     * Generate secure random password
     * Requirements: 3.2, 3.3
     */
    public function generateSecurePassword(): string
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '!@#$%^&*()_+-=[]{}|;:,.<>?';

        // Ensure at least one of each type
        $password = '';
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $special[random_int(0, strlen($special) - 1)];

        // Fill the rest randomly (total 12 characters)
        $allChars = $uppercase . $lowercase . $numbers . $special;
        for ($i = 4; $i < 12; $i++) {
            $password .= $allChars[random_int(0, strlen($allChars) - 1)];
        }

        // Shuffle the password
        return str_shuffle($password);
    }

    /**
     * Check if user already exists (duplicate)
     * Requirements: 5.1, 5.2, 5.3
     */
    public function checkDuplicate(string $email, ?string $phone): ?string
    {
        // Check email duplicate
        if (User::where('email', $email)->exists()) {
            return 'کاربر با ایمیل ' . $email . ' قبلاً وجود دارد';
        }

        // Check phone duplicate (if phone is provided)
        if ($phone && User::where('phone', $phone)->exists()) {
            return 'کاربر با شماره تلفن ' . $phone . ' قبلاً وجود دارد';
        }

        return null;
    }
}
