<div>
    <a href="{{ route('user.dashboard') }}" class="back-button">
        <i class="bi bi-arrow-right"></i>
        بازگشت به دوره‌ها
    </a>

    <div class="course-container">
        <div class="video-section">
            @if($selectedLesson)
                <div class="video-container" style="position: relative;" wire:key="video-{{ $selectedLesson->id }}" wire:ignore.self>
                    <!-- Loading State -->
                    <div class="video-loading" id="videoLoading" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 10; display: none; flex-direction: column; align-items: center; gap: 12px;">
                        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                            <span class="visually-hidden">در حال بارگذاری...</span>
                        </div>
                        <p style="color: var(--text-color); font-size: 14px; margin: 0;">در حال بارگذاری ویدیو...</p>
                    </div>
                    
                    <!-- Error State -->
                    <div class="video-error" id="videoError" style="display: none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 10; text-align: center; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); max-width: 400px; width: 90%;">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 48px; color: #dc3545; margin-bottom: 16px;"></i>
                        <h4 style="color: var(--secondary-color); margin-bottom: 12px;">خطا در بارگذاری ویدیو</h4>
                        <p id="errorMessage" style="color: var(--text-color); margin-bottom: 20px;">متأسفانه ویدیو بارگذاری نشد. لطفاً دوباره تلاش کنید.</p>
                        <button onclick="location.reload()" class="btn-primary">
                            <i class="bi bi-arrow-clockwise"></i>
                            تلاش مجدد
                        </button>
                    </div>
                    
                    <!-- Video Player -->
                    <div class="video-player">
                        <video 
                            id="courseVideo"
                            controlsList="nodownload noremoteplayback"
                            disablePictureInPicture
                            oncontextmenu="return false;"
                            data-lesson-id="{{ $selectedLesson->id }}"
                            data-user-info="{{ auth()->user()->name }} - {{ auth()->user()->phone }}"
                            preload="auto"
                            playsinline
                        >
                            @if($selectedLesson->video_path)
                                <source src="{{ asset('storage/' . $selectedLesson->video_path) }}" type="video/mp4">
                            @elseif($selectedLesson->video_link)
                                <source src="{{ $selectedLesson->video_link }}" type="video/mp4">
                            @endif
                            مرورگر شما از پخش ویدیو پشتیبانی نمی‌کند.
                        </video>
                    </div>
                </div>

                <div class="lesson-info">
                    <h1 class="lesson-title">
                        <i class="bi bi-play-circle me-2"></i>
                        {{ $selectedLesson->title ?? $selectedLesson->name }}
                    </h1>
                    <div class="lesson-description">
                        {!! nl2br(e($selectedLesson->description)) !!}
                    </div>
                </div>
            @else
                <div class="lesson-info">
                    <h1 class="lesson-title">{{ $course->name }}</h1>
                    <div class="lesson-description">
                        {{ $course->description }}
                    </div>
                </div>
            @endif
        </div>

        <div class="lessons-sidebar" wire:loading.class="loading">
            <h3 class="lessons-list-title">
                <i class="bi bi-list-ul me-2"></i>
                لیست دروس ({{ $course->lessons->count() }})
            </h3>

            <!-- Loading Skeleton -->
            <div class="lessons-skeleton" wire:loading wire:target="selectLesson">
                @for($i = 0; $i < 3; $i++)
                    <div class="skeleton-lesson-item">
                        <div class="skeleton-number"></div>
                        <div class="skeleton-content">
                            <div class="skeleton-title"></div>
                            <div class="skeleton-duration"></div>
                        </div>
                    </div>
                @endfor
            </div>

            <div wire:loading.remove wire:target="selectLesson">
            @forelse($course->lessons as $lesson)
                @php
                    $progress = $lesson->userProgress;
                    $isCompleted = $progress && $progress->completed;
                    $progressPercentage = $progress ? $progress->progress_percentage : 0;
                    $hasProgress = $progress && $progressPercentage > 0 && !$isCompleted;
                @endphp
                <div 
                    class="lesson-item {{ $selectedLessonId == $lesson->id ? 'active' : '' }}"
                    wire:click="selectLesson({{ $lesson->id }})"
                >
                    <div class="d-flex align-items-start">
                        <span class="lesson-item-number">{{ $loop->iteration }}</span>
                        <div class="flex-grow-1">
                            <div class="lesson-item-title">
                                {{ $lesson->title ?? $lesson->name }}
                                @if($isCompleted)
                                    <i class="bi bi-check-circle-fill text-success ms-1" title="تکمیل شده"></i>
                                @elseif($hasProgress)
                                    <span class="badge bg-info text-dark ms-1" title="در حال تماشا">ادامه</span>
                                @endif
                            </div>
                            <div class="lesson-item-duration">
                                <i class="bi bi-clock me-1"></i>
                                {{ $lesson->duration ?? 'نامحدود' }}
                            </div>
                            
                            @if($progressPercentage > 0)
                                <div class="progress mt-2" style="height: 4px;">
                                    <div 
                                        class="progress-bar {{ $isCompleted ? 'bg-success' : 'bg-primary' }}" 
                                        role="progressbar" 
                                        style="width: {{ $progressPercentage }}%"
                                        aria-valuenow="{{ $progressPercentage }}" 
                                        aria-valuemin="0" 
                                        aria-valuemax="100"
                                    ></div>
                                </div>
                            @endif
                        </div>
                        @if($selectedLessonId == $lesson->id)
                            <i class="bi bi-play-fill text-primary fs-5"></i>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-4">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-2">هنوز درسی اضافه نشده است</p>
                </div>
            @endforelse
            </div>
        </div>
    </div>

    <!-- User metadata for watermark -->
    <meta name="user-name" content="{{ auth()->user()->name }}">
    <meta name="user-phone" content="{{ auth()->user()->phone }}">
    
    <!-- Plyr CSS is loaded via Vite (resources/js/plyr-player.js) -->
    
    @push('scripts')
        <!-- Plyr JS is loaded via Vite (resources/js/plyr-player.js) -->
        
        <script>
        let player = null;
        let progressInterval = null;
        
        // Wait for Plyr to be loaded
        function waitForPlyr(callback) {
            if (typeof Plyr !== 'undefined') {
                callback();
            } else {
                setTimeout(() => waitForPlyr(callback), 100);
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            waitForPlyr(() => {
                initializeVideoPlayer();
            });
        });
        
        // Listen for lesson selected event using Livewire hook
        document.addEventListener('livewire:initialized', () => {
            window.Livewire.on('lessonSelected', (event) => {
                console.log('Lesson selected - changing video:', event);
                
                // Save current position before changing
                if (player && player.playing) {
                    saveProgress();
                }
                
                waitForPlyr(() => {
                    setTimeout(() => {
                        // Destroy and reinitialize player for new video
                        if (player) {
                            player.destroy();
                            player = null;
                        }
                        
                        initializeVideoPlayer();
                        
                        // Resume from last position if available
                        const data = Array.isArray(event) ? event[0] : event;
                        if (data && data.lastPosition && data.lastPosition > 0) {
                            setTimeout(() => {
                                if (player) {
                                    player.currentTime = data.lastPosition;
                                }
                            }, 500);
                        }
                    }, 300);
                });
            });
        });
        
        function initializeVideoPlayer() {
            const video = document.getElementById('courseVideo');
            const loadingElement = document.getElementById('videoLoading');
            
            if (!video) {
                console.log('Video element not found');
                return;
            }
            
            console.log('Initializing Plyr video player');
            
            // Show loading initially
            if (loadingElement) {
                loadingElement.style.display = 'flex';
            }
            
            // Destroy existing player if exists
            if (player) {
                player.destroy();
            }
            
            // Initialize Plyr
            player = new Plyr(video, {
                controls: [
                    'play-large',
                    'play',
                    'progress',
                    'current-time',
                    'duration',
                    'mute',
                    'volume',
                    'settings',
                    'fullscreen'
                ],
                settings: ['speed'],
                speed: { selected: 1, options: [0.5, 0.75, 1, 1.25, 1.5, 2] },
                disableContextMenu: true,
                clickToPlay: true,
                resetOnEnd: false,
                autoplay: false,
                i18n: {
                    restart: 'شروع مجدد',
                    rewind: 'عقب',
                    play: 'پخش',
                    pause: 'توقف',
                    fastForward: 'جلو',
                    seek: 'جستجو',
                    seekLabel: '{currentTime} از {duration}',
                    played: 'پخش شده',
                    buffered: 'بافر شده',
                    currentTime: 'زمان فعلی',
                    duration: 'مدت زمان',
                    volume: 'صدا',
                    mute: 'بی‌صدا',
                    unmute: 'صدادار',
                    enableCaptions: 'فعال کردن زیرنویس',
                    disableCaptions: 'غیرفعال کردن زیرنویس',
                    enterFullscreen: 'تمام صفحه',
                    exitFullscreen: 'خروج از تمام صفحه',
                    settings: 'تنظیمات',
                    speed: 'سرعت',
                    normal: 'عادی',
                    quality: 'کیفیت'
                }
            });
            
            // Hide loading when video is ready
            player.on('ready', () => {
                console.log('Plyr ready');
                if (loadingElement) {
                    loadingElement.style.display = 'none';
                }
                
                // Add watermark
                addWatermark();
                
                // Add video security
                addVideoSecurity();
            });
            
            player.on('loadeddata', () => {
                console.log('Video loaded');
                if (loadingElement) {
                    loadingElement.style.display = 'none';
                }
            });
            
            // Track progress every 5 seconds
            player.on('timeupdate', () => {
                if (!progressInterval && player.playing) {
                    progressInterval = setInterval(() => {
                        saveProgress();
                    }, 5000);
                }
            });
            
            // Save progress on pause
            player.on('pause', () => {
                saveProgress();
                if (progressInterval) {
                    clearInterval(progressInterval);
                    progressInterval = null;
                }
            });
            
            // Save progress and mark complete on ended
            player.on('ended', () => {
                saveProgress();
                markComplete();
                if (progressInterval) {
                    clearInterval(progressInterval);
                    progressInterval = null;
                }
            });
            
            // Handle errors
            player.on('error', (error) => {
                console.error('Plyr error:', error);
                if (loadingElement) {
                    loadingElement.style.display = 'none';
                }
                const errorElement = document.getElementById('videoError');
                if (errorElement) {
                    errorElement.style.display = 'block';
                }
            });
        }
        
        function saveProgress() {
            if (!player || !player.duration || player.currentTime === 0) return;
            
            const videoElement = document.getElementById('courseVideo');
            if (!videoElement) return;
            
            const lessonId = videoElement.dataset.lessonId;
            const position = Math.floor(player.currentTime);
            const percentage = Math.floor((position / player.duration) * 100);
            
            // Only save if position is valid
            if (position > 0 && percentage > 0) {
                console.log('Saving progress:', { lessonId, position, percentage });
                
                // Call Livewire method without triggering re-render
                if (window.Livewire) {
                    window.Livewire.dispatch('updateProgress', [parseInt(lessonId), position, percentage]);
                }
            }
        }
        
        function markComplete() {
            const lessonId = document.getElementById('courseVideo').dataset.lessonId;
            console.log('Marking lesson complete:', lessonId);
            
            if (window.Livewire) {
                window.Livewire.dispatch('markComplete', [parseInt(lessonId)]);
            }
        }
        
        // Add watermark to video
        function addWatermark() {
            const videoWrapper = document.querySelector('.plyr__video-wrapper');
            if (!videoWrapper) return;
            
            // Remove existing watermark if any
            const existingWatermark = document.getElementById('videoWatermark');
            if (existingWatermark) {
                existingWatermark.remove();
            }
            
            // Create watermark
            const watermark = document.createElement('div');
            watermark.id = 'videoWatermark';
            watermark.style.cssText = `
                position: absolute;
                top: 20px;
                left: 20px;
                background: rgba(0, 0, 0, 0.7);
                color: white;
                padding: 8px 15px;
                border-radius: 8px;
                font-size: 14px;
                font-weight: 500;
                pointer-events: none;
                z-index: 10;
                font-family: 'IRANYekanXVF', sans-serif;
            `;
            
            const userName = document.querySelector('meta[name="user-name"]')?.content || '';
            const userPhone = document.querySelector('meta[name="user-phone"]')?.content || '';
            watermark.textContent = `${userName} - ${userPhone}`;
            
            videoWrapper.appendChild(watermark);
        }
        
        // Add video security features
        function addVideoSecurity() {
            const video = document.getElementById('courseVideo');
            if (!video) return;
            
            // Disable right-click on video
            video.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                return false;
            });
            
            // Disable keyboard shortcuts for saving
            document.addEventListener('keydown', (e) => {
                // Prevent Ctrl+S, Ctrl+Shift+S
                if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S')) {
                    e.preventDefault();
                    return false;
                }
            });
            
            console.log('Video security enabled');
        }
        
        // Save progress before page unload
        window.addEventListener('beforeunload', () => {
            if (player) {
                saveProgress();
            }
        });
        </script>
    @endpush
</div>
