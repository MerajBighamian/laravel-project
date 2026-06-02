<?php

namespace App\Livewire\Frontend;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Course as CourseSingle;
use App\Models\Lesson;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\TelegramService;
use Illuminate\Support\Facades\Log;

class Course extends Component
{
    use WithFileUploads;

    public $course;
    public $showModal = false;
    public $modalStep = 1; // 1: user info, 2: payment info, 3: success
    
    // User registration fields
    public $name = '';
    public $family = '';
    public $phone = '';
    
    // Payment fields
    public $receiptImage;
    
    // Card info (static for now)
    public $cardNumber = '5041721074862203';
    public $cardOwner = 'کامیار امیری';
    
    public $currentPayment;

    public function mount($course)
    {
        $this->course = $course;
    }

    public function getCourseData()
    {
        $Course=CourseSingle::query()->where('slug','=',$this->course)->with('lessons')->firstOrFail();
        $video=Lesson::query()->where('course_id','=',$Course->id)->firstOrFail();
        $count_lessons=$video::count();
        return [
            "CourseData"=>$Course,
            "video_link"=>$video->video_link,
            "count_lessons"=>$count_lessons,
        ];
    }

    public function openRegistrationModal()
    {
        $this->showModal = true;
        $this->modalStep = 1;
        $this->resetForm();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->modalStep = 1;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->family = '';
        $this->phone = '';
        $this->receiptImage = null;
    }

    public function proceedToPayment()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'family' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
        ]);

        $this->modalStep = 2;
    }

    public function copyCardNumber()
    {
        $this->dispatch('card-copied');
    }

    public function submitPayment()
    {
        $this->validate([
            'receiptImage' => 'required|image|max:2048',
        ]);

        $courseData = $this->getCourseData();
        
        // Create or find user
        $user = User::where('phone', $this->phone)->first();
        
        if (!$user) {
            $user = User::create([
                'name' => $this->name,
                'family' => $this->family,
                'phone' => $this->phone,
                'email' => $this->phone . '@temp.com', // Temporary email
                'password' => Hash::make($this->phone),
                'role' => 'user',
            ]);





        }

        // Store receipt image
        $receiptPath = $this->receiptImage->store('receipts', 'public');

        // Create payment record
        $payment = Payment::create([
            'user_id' => $user->id,
            'course_id' => $courseData['CourseData']->id,
            'amount' => $courseData['CourseData']->price,
            'method' => 'card_to_card',
            'status' => 'pending',
            'receipt_image' => $receiptPath,
        ]);

        $this->currentPayment = $payment;



        // Send notification to admin (Telegram)
        $this->sendTelegramNotification($payment, $user);


        $this->modalStep = 3;
    }

    private function sendTelegramNotification($payment, $user)
    {
        try {
            $telegramService = new TelegramService();
            $telegramService->sendPaymentNotification($payment, $user);
        } catch (\Exception $e) {
            Log::error('Telegram notification failed', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function goToDashboard()
    {
        return redirect()->route('user.dashboard');
    }

    public function render()
    {
        return view('livewire.frontend.course', $this->getCourseData())->layout('components.layouts.landing');
    }
}
