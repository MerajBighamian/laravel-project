<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Setting;
use App\Models\Course;
use App\Models\User;
use App\Models\CourseUser;
use App\Services\WordPressUserImporter;
use Illuminate\Support\Facades\DB;

class Settings extends Component
{
    use WithFileUploads;

    public $siteName;
    public $siteEmail;
    public $sitePhone;
    public $siteAddress;

    // WordPress Import Properties
    public $importFile;
    public $importResults = null; // Will store array instead of object
    public $previewMode = false;

    // Bulk Course Access Properties
    public $selectedCourseId = null;
    public $bulkAccessResults = null;

    public function mount()
    {
        $this->siteName = Setting::get('site_name', 'سیستم آموزشی');
        $this->siteEmail = Setting::get('site_email', 'info@example.com');
        $this->sitePhone = Setting::get('site_phone', '021-12345678');
        $this->siteAddress = Setting::get('site_address', 'تهران، خیابان ولیعصر');
    }

    public function save()
    {
        $this->validate([
            'siteName' => 'required|min:3',
            'siteEmail' => 'required|email',
            'sitePhone' => 'nullable',
            'siteAddress' => 'nullable',
        ]);

        // ذخیره تنظیمات در دیتابیس
        Setting::set('site_name', $this->siteName);
        Setting::set('site_email', $this->siteEmail);
        Setting::set('site_phone', $this->sitePhone);
        Setting::set('site_address', $this->siteAddress);

        session()->flash('message', 'تنظیمات با موفقیت ذخیره شد.');
    }

    /**
     * Import WordPress users
     * Requirements: 4.1, 4.2, 4.3
     */
    public function importUsers()
    {
        // Validate file upload
        $this->validate([
            'importFile' => 'required|file|mimes:json|max:5120', // 5MB max
        ], [
            'importFile.required' => 'لطفاً فایل JSON را انتخاب کنید',
            'importFile.mimes' => 'فایل باید از نوع JSON باشد',
            'importFile.max' => 'حجم فایل نباید بیشتر از 5 مگابایت باشد',
        ]);

        try {
            // Read JSON file
            $jsonContent = file_get_contents($this->importFile->getRealPath());

            // Create importer service
            $importer = new WordPressUserImporter();

            // Validate JSON structure
            if (!$importer->validateJsonStructure($jsonContent)) {
                session()->flash('error', 'فایل آپلود شده فرمت JSON معتبری ندارد');
                return;
            }

            // Parse JSON
            $users = json_decode($jsonContent, true);

            // Import users
            $result = $importer->import($users, $this->previewMode);
            
            // Convert to array for Livewire compatibility
            $this->importResults = $result->toArray();

            // Flash appropriate message
            if ($this->previewMode) {
                session()->flash('message', 'پیش‌نمایش ورود کاربران انجام شد. ' . $result->getSummary());
            } else {
                if ($result->isSuccess()) {
                    session()->flash('message', $result->getSummary());
                } elseif ($result->hasErrors()) {
                    session()->flash('error', $result->getSummary());
                } else {
                    session()->flash('warning', $result->getSummary());
                }
            }

        } catch (\Exception $e) {
            session()->flash('error', 'خطا در ورود کاربران: ' . $e->getMessage());
        }
    }

    /**
     * Preview import without saving
     * Requirements: 6.3, 6.4
     */
    public function previewImport()
    {
        $this->previewMode = true;
        $this->importUsers();
        $this->previewMode = false;
    }

    /**
     * Download import report as CSV
     * Requirements: 4.5
     */
    public function downloadReport()
    {
        if (!$this->importResults) {
            return;
        }

        $filename = 'import-report-' . date('Y-m-d-H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $csv = "\xEF\xBB\xBF"; // UTF-8 BOM
        $csv .= "ردیف,ایمیل,نام,وضعیت,دلیل\n";

        // Add successful imports
        foreach ($this->importResults['details'] as $detail) {
            $csv .= sprintf(
                "%d,%s,%s,%s,%s\n",
                $detail['index'],
                $detail['email'],
                $detail['name'] ?? '',
                $detail['status'] ?? 'موفق',
                $detail['reason'] ?? ''
            );
        }

        // Add errors
        foreach ($this->importResults['errors'] as $error) {
            $csv .= sprintf(
                "%d,%s,%s,%s,%s\n",
                $error['index'],
                $error['email'],
                '',
                'ناموفق',
                $error['reason']
            );
        }

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, $headers);
    }

    /**
     * Reset import state
     * Requirements: UI/UX
     */
    public function resetImport()
    {
        $this->importFile = null;
        $this->importResults = null;
        $this->previewMode = false;
        session()->forget(['message', 'error', 'warning']);
    }

    /**
     * Grant course access to all WordPress imported users
     */
    public function grantBulkCourseAccess()
    {
        // Debug: Log the selected course ID
        \Log::info('Bulk Course Access Started', [
            'selectedCourseId' => $this->selectedCourseId
        ]);

        // Validate course selection
        $this->validate([
            'selectedCourseId' => 'required|exists:courses,id',
        ], [
            'selectedCourseId.required' => 'لطفاً یک دوره را انتخاب کنید',
            'selectedCourseId.exists' => 'دوره انتخاب شده معتبر نیست',
        ]);

        try {
            DB::beginTransaction();

            // Get the selected course
            $course = Course::findOrFail($this->selectedCourseId);
            \Log::info('Course Found', ['course' => $course->name]);

            // Get all users with role 'user' (WordPress imported users)
            $wordpressUsers = User::where('role', 'user')->get();
            \Log::info('WordPress Users Found', ['count' => $wordpressUsers->count()]);

            if ($wordpressUsers->isEmpty()) {
                session()->flash('warning', 'هیچ کاربر وردپرسی برای فعال‌سازی دسترسی یافت نشد.');
                DB::rollBack();
                return;
            }

            $granted = 0;
            $skipped = 0;
            $errors = [];

            foreach ($wordpressUsers as $user) {
                try {
                    // Check if user already has access
                    $existingAccess = CourseUser::where('user_id', $user->id)
                        ->where('course_id', $course->id)
                        ->first();

                    if ($existingAccess) {
                        // Update status to active if it was inactive
                        if ($existingAccess->status !== 'active') {
                            $existingAccess->update(['status' => 'active']);
                            $granted++;
                        } else {
                            $skipped++;
                        }
                    } else {
                        // Create new access
                        CourseUser::create([
                            'user_id' => $user->id,
                            'course_id' => $course->id,
                            'status' => 'active',
                        ]);
                        $granted++;
                    }
                } catch (\Exception $e) {
                    $errors[] = [
                        'user' => $user->email,
                        'reason' => $e->getMessage()
                    ];
                }
            }

            DB::commit();

            // Store results
            $this->bulkAccessResults = [
                'course_name' => $course->name,
                'total' => $wordpressUsers->count(),
                'granted' => $granted,
                'skipped' => $skipped,
                'errors' => $errors,
            ];

            // Flash success message
            if (count($errors) === 0) {
                session()->flash('message', "دسترسی دوره «{$course->name}» برای {$granted} کاربر فعال شد. {$skipped} کاربر قبلاً دسترسی داشتند.");
            } else {
                session()->flash('warning', "دسترسی دوره «{$course->name}» برای {$granted} کاربر فعال شد. " . count($errors) . " خطا رخ داد.");
            }

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'خطا در فعال‌سازی دسترسی: ' . $e->getMessage());
        }
    }

    /**
     * Reset bulk access state
     */
    public function resetBulkAccess()
    {
        $this->selectedCourseId = null;
        $this->bulkAccessResults = null;
        session()->forget(['message', 'error', 'warning']);
    }

    /**
     * Test method to check if Livewire is working
     */
    public function testBulkAccess()
    {
        \Log::info('Test Bulk Access Called');
        session()->flash('message', 'تست موفقیت‌آمیز بود! selectedCourseId = ' . $this->selectedCourseId);
    }

    public function render()
    {
        $courses = Course::orderBy('name')->get();
        
        return view('livewire.admin.settings', [
            'courses' => $courses,
        ])->layout('components.layouts.admin', ['title' => 'تنظیمات']);
    }
}
