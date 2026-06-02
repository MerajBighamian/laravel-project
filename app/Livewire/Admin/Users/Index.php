<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = '';

    protected $queryString = ['search', 'roleFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleFilter()
    {
        $this->resetPage();
    }

    public function delete($userId)
    {
        $user = User::findOrFail($userId);
        
        // جلوگیری از حذف خود کاربر
        if (auth()->check() && auth()->id() === $user->id) {
            session()->flash('error', 'شما نمی‌توانید حساب کاربری خود را حذف کنید.');
            return;
        }

        $user->delete();
        session()->flash('message', 'کاربر با موفقیت حذف شد.');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('family', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter, function ($query) {
                $query->where('role', $this->roleFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.users.index', [
            'users' => $users
        ])->layout('components.layouts.admin', ['title' => 'مدیریت کاربران']);
    }
}
