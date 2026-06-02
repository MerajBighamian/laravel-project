<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>مدیریت دسترسی‌ها</h5>
                    @if(Route::has('admin.course-access.create'))
                        <a href="{{ route('admin.course-access.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> افزودن دسترسی جدید
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if (session()->has('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Search Bar -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <input 
                                type="text" 
                                class="form-control" 
                                wire:model.live.debounce.300ms="search"
                                placeholder="جستجو در نام کاربر یا نام دوره..."
                            >
                        </div>
                    </div>

                    <!-- Access List Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>نام کاربر</th>
                                    <th>نام دوره</th>
                                    <th>وضعیت</th>
                                    <th>تاریخ ایجاد</th>
                                    <th>عملیات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($accesses as $access)
                                    <tr>
                                        <td>{{ $loop->iteration + ($accesses->currentPage() - 1) * $accesses->perPage() }}</td>
                                        <td>
                                            @if($access->user)
                                                {{ $access->user->full_name }}
                                                <br>
                                                <small class="text-muted">{{ $access->user->email }}</small>
                                            @else
                                                <span class="text-danger">کاربر حذف شده</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($access->course)
                                                {{ $access->course->name }}
                                            @else
                                                <span class="text-danger">دوره حذف شده</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($access->status === 'active')
                                                <span class="badge bg-success">فعال</span>
                                            @else
                                                <span class="badge bg-secondary">غیرفعال</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ \Morilog\Jalali\Jalalian::fromDateTime($access->created_at)->format('Y/m/d H:i') }}
                                        </td>
                                        <td>
                                            <button 
                                                wire:click="toggleStatus({{ $access->user_id }}, {{ $access->course_id }})"
                                                class="btn btn-sm btn-warning"
                                                title="تغییر وضعیت"
                                            >
                                                <i class="fa fa-exchange-alt"></i>
                                            </button>
                                            <button 
                                                wire:click="deleteAccess({{ $access->user_id }}, {{ $access->course_id }})"
                                                wire:confirm="آیا از حذف این دسترسی اطمینان دارید؟"
                                                class="btn btn-sm btn-danger"
                                                title="حذف"
                                            >
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <div class="py-4">
                                                <i class="fa fa-inbox fa-3x text-muted mb-3"></i>
                                                <p class="text-muted">هیچ دسترسی یافت نشد</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($accesses->hasPages())
                        <div class="mt-3">
                            {{ $accesses->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
