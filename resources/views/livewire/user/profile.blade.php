<div class="container mx-auto p-4">
    <div class="max-w-xl mx-auto bg-white shadow rounded " style="padding: 20px">
        <h2 class="text-xl font-semibold mb-4">پروفایل کاربری</h2>

        @if (session()->has('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form wire:submit.prevent="updateProfile">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">نام</label>
                <input type="text" wire:model.defer="name" class="w-full border rounded px-3 py-2" />
                @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">نام خانوادگی</label>
                <input type="text" wire:model.defer="family" class="w-full border rounded px-3 py-2" />
                @error('family') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">ایمیل</label>
                <input type="email" wire:model.defer="email" class="w-full border rounded px-3 py-2" />
                @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">تلفن</label>
                <input type="text" wire:model.defer="phone" class="w-full border rounded px-3 py-2" />
                @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">آواتار</label>

                @if(Auth::user()->avatar)
                    <div class="mb-2">
                        <img src="{{ Auth::user()->avatar_url }}" alt="avatar" class="rounded-full w-20 h-20 object-cover" />
                    </div>
                @endif

                @if ($avatar)
                    <div class="mb-2">
                        <img src="{{ $avatar->temporaryUrl() }}" alt="preview" class="rounded-full w-20 h-20 object-cover" />
                    </div>
                @endif

                <input type="file" wire:model="avatar" accept="image/*" class="block" />
                @error('avatar') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="flex items-center justify-between">
                <button type="submit" class="text-white px-4 py-2 rounded" style="background-color: #d27740;
">ذخیره تغییرات</button>
                <a href="{{ route('user.dashboard') }}" class="text-sm text-gray-600">بازگشت به داشبورد</a>
            </div>
        </form>
    </div>
</div>
