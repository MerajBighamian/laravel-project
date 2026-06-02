<div>
    <div class="mb-4">
        <h2 class="fw-bold dashboard-heading">
            <i class="bi bi-book me-2"></i>
            دوره‌های من
        </h2>
        <p class="dashboard-subheading">به دوره‌های آموزشی خود دسترسی داشته باشید</p>
        <div class="mt-2">
            <a href="{{ route('user.profile') }}" class="btn btn-outline-secondary btn-sm">مشاهده و ویرایش پروفایل</a>
        </div>
    </div>

    @if($courses->count() > 0)
        <div class="row g-4">
            @foreach($courses as $course)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="course-card">
                        <div class="course-thumbnail" style="background-image: url('{{ $course->cover_image ? asset('storage/' . $course->cover_image) : 'https://via.placeholder.com/400x250/DB7F46/ffffff?text=' . urlencode($course->name) }}');">
                            @if(!$course->cover_image)
                                <i class="bi bi-play-circle-fill"></i>
                            @endif
                            <span class="course-status status-active">
                                فعال
                            </span>
                            @if($course->completion_percentage > 0)
                                <span class="course-completion-badge">
                                    {{ $course->completion_percentage }}%
                                </span>
                            @endif
                        </div>
                        <div class="course-body">
                            <h3 class="course-title">{{ $course->name }}</h3>
                            <p class="course-description">
                                {{ Str::limit($course->description, 100) }}
                            </p>
                            
                            @if($course->completion_percentage > 0)
                                <div class="course-progress-bar">
                                    <div class="progress-bar-fill" style="width: {{ $course->completion_percentage }}%"></div>
                                </div>
                                <p class="progress-text">
                                    {{ $course->completion_percentage }}% تکمیل شده
                                </p>
                            @endif
                            
                            <div class="course-meta">
                                <div class="meta-item">
                                    <i class="bi bi-collection-play"></i>
                                    <span>{{ $course->lessons_count }} درس</span>
                                </div>
                                <div class="meta-item">
                                    <i class="bi bi-clock"></i>
                                    <span>نامحدود</span>
                                </div>
                            </div>
                            <div class="course-action">
                                @if($course->has_progress)
                                    <a href="{{ route('user.course.show', $course->id) }}" class="btn-continue-course">
                                        <i class="bi bi-play-circle-fill me-2"></i>
                                        ادامه یادگیری
                                    </a>
                                @else
                                    <a href="{{ route('user.course.show', $course->id) }}" class="btn-start-course">
                                        <i class="bi bi-play-circle me-2"></i>
                                        شروع دوره
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-inbox"></i>
            </div>
            <h3 class="empty-title">هنوز دوره‌ای ندارید</h3>
            <p class="empty-text">
                برای دسترسی به دوره‌ها با پشتیبانی تماس بگیرید
            </p>
        </div>
    @endif
</div>
