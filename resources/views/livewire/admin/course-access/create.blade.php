<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>افزودن دسترسی به دوره</h5>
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

                    <form wire:submit.prevent="grantAccess">
                        <div class="row">
                            <!-- User Search -->
                            <div class="col-md-6 mb-3">
                                <label for="userSearch" class="form-label">جستجوی کاربر</label>
                                <div class="position-relative">
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="userSearch"
                                        wire:model.live.debounce.300ms="userSearch"
                                        placeholder="نام یا نام خانوادگی کاربر را وارد کنید (حداقل 2 کاراکتر)"
                                        autocomplete="off"
                                    >
                                    
                                    @if($showUserDropdown && count($userResults) > 0)
                                        <div class="dropdown-menu show w-100" style="max-height: 300px; overflow-y: auto;">
                                            @foreach($userResults as $user)
                                                <a 
                                                    href="#" 
                                                    class="dropdown-item"
                                                    wire:click.prevent="selectUser({{ $user['id'] }}, '{{ $user['full_name'] }}')"
                                                >
                                                    <div>
                                                        <strong>{{ $user['full_name'] }}</strong>
                                                    </div>
                                                    <div class="small text-muted">
                                                        <span>{{ $user['email'] }}</span>
                                                        @if($user['phone'])
                                                            <span class="ms-2">{{ $user['phone'] }}</span>
                                                        @endif
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                @if($selectedUserId)
                                    <small class="text-success">
                                        <i class="fa fa-check-circle"></i> کاربر انتخاب شده: {{ $selectedUserName }}
                                    </small>
                                @endif
                            </div>

                            <!-- Course Search -->
                            <div class="col-md-6 mb-3">
                                <label for="courseSearch" class="form-label">جستجوی دوره</label>
                                <div class="position-relative">
                                    <input 
                                        type="text" 
                                        class="form-control" 
                                        id="courseSearch"
                                        wire:model.live.debounce.300ms="courseSearch"
                                        placeholder="نام دوره را وارد کنید (حداقل 2 کاراکتر)"
                                        autocomplete="off"
                                    >
                                    
                                    @if($showCourseDropdown && count($courseResults) > 0)
                                        <div class="dropdown-menu show w-100" style="max-height: 300px; overflow-y: auto;">
                                            @foreach($courseResults as $course)
                                                <a 
                                                    href="#" 
                                                    class="dropdown-item"
                                                    wire:click.prevent="selectCourse({{ $course['id'] }}, '{{ $course['name'] }}')"
                                                >
                                                    <div>
                                                        <strong>{{ $course['name'] }}</strong>
                                                    </div>
                                                    <div class="small text-muted">
                                                        قیمت: {{ $course['formatted_price'] }}
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                @if($selectedCourseId)
                                    <small class="text-success">
                                        <i class="fa fa-check-circle"></i> دوره انتخاب شده: {{ $selectedCourseName }}
                                    </small>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button 
                                    type="submit" 
                                    class="btn btn-primary"
                                    @if(!$selectedUserId || !$selectedCourseId) disabled @endif
                                >
                                    <i class="fa fa-plus"></i> افزودن دسترسی
                                </button>
                                <button 
                                    type="button" 
                                    class="btn btn-secondary"
                                    wire:click="resetForm"
                                >
                                    <i class="fa fa-times"></i> پاک کردن فرم
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
