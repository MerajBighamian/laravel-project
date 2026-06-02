<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>مدیریت سفارش‌ها</h2>
    </div>

    @if (session()->has('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="جستجو بر اساس نام، نام خانوادگی یا شماره تلفن..." wire:model.live="search">
                </div>
                <div class="col-md-3">
                    <select class="form-select" wire:model.live="statusFilter">
                        <option value="">همه وضعیت‌ها</option>
                        <option value="pending">در انتظار</option>
                        <option value="paid">پرداخت شده</option>
                        <option value="rejected">رد شده</option>
                        <option value="failed">ناموفق</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>شناسه</th>
                            <th>کاربر</th>
                            <th>دوره</th>
                            <th>مبلغ</th>
                            <th>وضعیت</th>
                            <th>رسید</th>
                            <th>تاریخ</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>
                                    <div>
                                        <strong>{{ $payment->user->name }} {{ $payment->user->family }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $payment->user->phone }}</small>
                                    </div>
                                </td>
                                <td>{{ $payment->course->name }}</td>
                                <td>{{ number_format($payment->amount) }} تومان</td>
                                <td>
                                    @switch($payment->status)
                                        @case('pending')
                                            <span class="badge bg-warning">در انتظار</span>
                                            @break
                                        @case('paid')
                                            <span class="badge bg-success">پرداخت شده</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">رد شده</span>
                                            @break
                                        @case('failed')
                                            <span class="badge bg-secondary">ناموفق</span>
                                            @break
                                    @endswitch
                                </td>
                                <td>
                                    @if($payment->receipt_image)
                                        <a href="{{ asset('storage/' . $payment->receipt_image) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            مشاهده رسید
                                        </a>
                                    @else
                                        <span class="text-muted">بدون رسید</span>
                                    @endif
                                </td>
                                <td>{{ $payment->created_at->format('Y/m/d H:i') }}</td>
                                <td>
                                    @if($payment->status === 'pending')
                                        <button class="btn btn-sm btn-success me-1" wire:click="approvePayment({{ $payment->id }})" onclick="return confirm('آیا از تایید این پرداخت اطمینان دارید؟')">
                                            تایید
                                        </button>
                                        <button class="btn btn-sm btn-danger" wire:click="rejectPayment({{ $payment->id }})" onclick="return confirm('آیا از رد این پرداخت اطمینان دارید؟')">
                                            رد
                                        </button>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">هیچ سفارشی یافت نشد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $payments->links() }}
        </div>
    </div>
</div>