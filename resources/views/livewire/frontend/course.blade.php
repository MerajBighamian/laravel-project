<div class="container py-5 " style="margin-top: 60px">

    <div class="row g-4 g-lg-5">

        <!-- Sidebar (Sticky on LG+) -->
        <div class="col-lg-4 d-none d-lg-block position-sticky top-0" style="height: 100dvh;">
            <div class="bg-white h-100 p-4 rounded-2xl shadow-normal">
                <!-- Video -->
                <div class="video-with-overlay mb-4 rounded-2xl overflow-hidden">
                    <video class="w-100" controls>

                        <source src="{{ $video_link }}" type="video/mp4">
                    </video>
                    <div class="video-overlay"
                        style="background-image: ur[]({{ asset('storage/' . $CourseData->cover_image) }});">
                        <svg viewBox="0 0 512 512" fill="white">
                            <path
                                d="M0 256C0 188.105 26.9714 122.99 74.9807 74.9807C122.99 26.9714 188.105 0 256 0C323.895 0 389.01 26.9714 437.019 74.9807C485.029 122.99 512 188.105 512 256C512 323.895 485.029 389.01 437.019 437.019C389.01 485.029 323.895 512 256 512C188.105 512 122.99 485.029 74.9807 437.019C26.9714 389.01 0 323.895 0 256ZM188.3 147.1C180.7 151.3 176 159.4 176 168V344C176 352.7 180.7 360.7 188.3 364.9C195.9 369.1 205.1 369 212.6 364.4L356.6 276.4C363.7 272 368.1 264.3 368.1 255.9C368.1 247.5 363.7 239.8 356.6 235.4L212.6 147.4C205.2 142.9 195.9 142.7 188.3 146.9V147.1Z"
                                fill="#333333"></path>
                        </svg>
                    </div>
                </div>


                <div class="bg-gray-50 rounded-lg p-3 mb-3">
                    <small class="text-gray-400">تعداد جلسات:</small>
                    <div class="d-flex align-items-center gap-2 mt-1">
                        <span class="fw-bold">{{$count_lessons}} جلسه</span>
                    </div>
                </div>


                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fs-3 fw-black">{{ number_format($CourseData->price) }} تومان</span>
                </div>
                <button wire:click="openRegistrationModal" class="btn bg-gray-500 text-white w-100 py-3 rounded-lg">ثبت نام</button>
            </div>
        </div>
        <div class="mobile-fixed-bar">
            <div class="container">
                <div class="d-flex align-items-center gap-4">
                    <div class="me-auto d-flex align-items-center gap-4 gap-sm-8">
                        <div
                            class="d-flex flex-column flex-md-row align-items-end align-items-md-center gap-1 gap-md-4">
                            <span
                                class="text-xs text-sm-sm text-md-base fw-semibold fw-bold-md text-gray-400 position-relative">
                                {{ number_format($CourseData->price) }} تومان
                                <span class="position-absolute top-50 start-0 end-0 h-px bg-black opacity-15"></span>
                            </span>
                        </div>
                        <button wire:click="openRegistrationModal"
                            class="btn bg-gray-500 text-white px-5 px-sm-6 py-2 py-sm-3 rounded-lg hover-bg-primary-500 transition-all">
                            ثبت‌نام
                            <span class="d-none d-sm-inline"> با آفر ویژه</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-8">

            <!-- Cover Image -->
            <img src="{{ asset('storage/' . $CourseData->cover_image) }}" class="w-100 rounded-2xl mb-4"
                style="height: 285px;object-fit: cover;" alt="{{ $CourseData->name }}">

            <!-- Title & Description -->
            <h1 class="fs-1 fw-black mb-4">{{ $CourseData->name }}</h1>
            <p class="lead text-gray-500 line-clamp-6">
                {{ $CourseData->description }}
            </p>



            <!-- Lessons List -->
            <div class="mt-5">
                              <div class="video-with-overlay mb-4 rounded-2xl overflow-hidden mobile-video">
                    <video class="w-100" controls>

                        <source src="{{ $video_link }}" type="video/mp4">
                    </video>
                    <div class="video-overlay"
                        style="background-image: ur[]({{ asset('storage/' . $CourseData->cover_image) }});">
                        <svg viewBox="0 0 512 512" fill="white">
                            <path
                                d="M0 256C0 188.105 26.9714 122.99 74.9807 74.9807C122.99 26.9714 188.105 0 256 0C323.895 0 389.01 26.9714 437.019 74.9807C485.029 122.99 512 188.105 512 256C512 323.895 485.029 389.01 437.019 437.019C389.01 485.029 323.895 512 256 512C188.105 512 122.99 485.029 74.9807 437.019C26.9714 389.01 0 323.895 0 256ZM188.3 147.1C180.7 151.3 176 159.4 176 168V344C176 352.7 180.7 360.7 188.3 364.9C195.9 369.1 205.1 369 212.6 364.4L356.6 276.4C363.7 272 368.1 264.3 368.1 255.9C368.1 247.5 363.7 239.8 356.6 235.4L212.6 147.4C205.2 142.9 195.9 142.7 188.3 146.9V147.1Z"
                                fill="#333333"></path>
                        </svg>
                    </div>
                </div>

                <h2 class="fw-black fs-3 mb-4">لیست دروس</h2>

                <ul class="list-unstyled">
                    @foreach ($CourseData->lessons as $lesson)
                        <li
                            class="d-flex align-items-center gap-3 py-3 px-4 mb-2 
                       border border-gray-200 rounded-2xl hover-bg-primary-50 transition-all">

                            <span class="fw-bold text-primary-500">
                                جلسه {{ $loop->iteration }}
                            </span>

                            <span class="fw-semibold">
                                {{ $lesson->name }}
                            </span>

                        </li>
                    @endforeach
                </ul>
            </div>



        </div>
    </div>
    <script>
        // Video overlay click handling
        document.querySelectorAll('.video-with-overlay').forEach(container => {
            const video = container.querySelector('video');
            const overlay = container.querySelector('.video-overlay');
            overlay.addEventListener('click', () => {
                video.play();
                video.setAttribute('controls', 'true');
                overlay.style.display = 'none';
            });
            video.addEventListener('pause', () => {
                overlay.style.display = 'flex';
                video.removeAttribute('controls');
            });
        });

        // Copy card number functionality
        document.addEventListener('livewire:init', () => {
            Livewire.on('card-copied', () => {
                // Show toast or alert
                alert('شماره کارت کپی شد!');
            });
        });
    </script>

    <!-- Registration Modal -->
    @if($showModal)
    <div class="modal fade show d-block" style="background-color: rgba(0,0,0,0.5);" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <div class="modal-title fw-bold">
                        @if($modalStep == 1)
                            ثبت نام در دوره
                        @elseif($modalStep == 2)
                            اطلاعات پرداخت
                        @else
                            تایید ثبت نام
                        @endif
                    </div>
                    <div>
                    <button type="button"  class="btn-close"  wire:click="closeModal"></button>
                    </div>
                </div>
                <div class="modal-body">
                    @if($modalStep == 1)
                        <!-- Step 1: User Information -->
                        <form wire:submit.prevent="proceedToPayment">
                            <div class="mb-3">
                                <label class="form-label">نام</label>
                                <input type="text" class="form-control" wire:model="name" required>
                                @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">نام خانوادگی</label>
                                <input type="text" class="form-control" wire:model="family" required>
                                @error('family') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">شماره تلفن</label>
                                <input type="text" class="form-control" wire:model="phone" required>
                                @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">نهایی سازی پرداخت</button>
                        </form>

                    @elseif($modalStep == 2)
                        <!-- Step 2: Payment Information -->
                        <div class="text-center mb-4">
                            <h6>مبلغ پرداختی را به شماره کارت زیر واریز کنید</h6>
                            <div class="alert alert-info">
                                <strong>مبلغ: {{ number_format($CourseData->price) }} تومان</strong>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-body text-center">
                                <h5 class="card-title">{{ $cardOwner }}</h5>
                                <h4 class="text-primary mb-3">{{ $cardNumber }}</h4>
                                <button type="button" class="btn btn-outline-primary btn-sm" wire:click="copyCardNumber" onclick="navigator.clipboard.writeText('{{ str_replace('-', '', $cardNumber) }}')">
                                    کپی شماره کارت
                                </button>
                            </div>
                        </div>

                        <form wire:submit.prevent="submitPayment">
                            <div class="mb-3">
                                <label class="form-label">آپلود رسید پرداخت</label>
                                <input type="file" class="form-control" wire:model="receiptImage" accept="image/*" required>
                                @error('receiptImage') <div class="text-danger small">{{ $message }}</div> @enderror
                                
                                @if($receiptImage)
                                    <div class="mt-2">
                                        <img src="{{ $receiptImage->temporaryUrl() }}" class="img-thumbnail" style="max-height: 200px;">
                                    </div>
                                @endif
                            </div>
                            <button type="submit" class="btn btn-success w-100" wire:loading.attr="disabled">
                                <span wire:loading.remove>ثبت پرداخت</span>
                                <span wire:loading>در حال ثبت...</span>
                            </button>
                        </form>

                    @else
                        <!-- Step 3: Success Message -->
                        <div class="text-center">
                            <div class="mb-4">
                                <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                            </div>
                            <h5 class="mb-3">درخواست شما ثبت شد!</h5>
                            <p class="text-muted mb-4">
                                بعد از تایید رسید پرداخت، برای شما پیامک ارسال خواهد شد.
                                <br>
                                با کلیک روی دکمه زیر می‌تونید به پنل کاربری دسترسی داشته باشید.
                            </p>
                            <button type="button" class="btn btn-primary" wire:click="goToDashboard">
                                ورود به پنل کاربری
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
