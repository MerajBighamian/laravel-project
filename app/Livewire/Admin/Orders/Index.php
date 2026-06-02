<?php

namespace App\Livewire\Admin\Orders;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payment;
use App\Models\CourseUser;
use App\Services\SmsService as sms;
use Illuminate\Support\Facades\Log;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function approvePayment($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);
        
        // Mark payment as paid
        $payment->markAsPaid();
        
        // Grant course access
        CourseUser::updateOrCreate([
            'user_id' => $payment->user_id,
            'course_id' => $payment->course_id,
        ], [
            'status' => 'active'
        ]);

        session()->flash('message', 'پرداخت تایید شد و دسترسی کاربر فعال گردید.');
        
        // Send SMS notification (implement later)
        $this->sendSMSNotification($payment);
    }

    public function rejectPayment($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);
        $payment->update(['status' => 'rejected']);
        
        session()->flash('message', 'پرداخت رد شد.');
    }

    private function sendSMSNotification($payment)
    {
        try {
            $sms=new sms();
            $course_name = $payment->course->name;
            $phone       = $payment->user->phone; // شماره تلفن کاربر
            $pattern_id  = config('services.melipayamak.pattern_id_approval');
            $Name = $payment->user->name;
            $sms->sendPaymentApprovalSMS($Name, $phone, $course_name, $pattern_id);

        } catch (\Exception $e) {
            Log::error('SMS notification failed', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    public function render()
    {
        $payments = Payment::with(['user', 'course'])
            ->when($this->search, function($query) {
                $query->whereHas('user', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('family', 'like', '%' . $this->search . '%')
                      ->orWhere('phone', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.orders.index', compact('payments'))->layout('components.layouts.admin');
    }
}