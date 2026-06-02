/**
 * Video Player Module
 * Implements enhanced video player controls and progress tracking
 */

(function() {
    'use strict';

    const VideoPlayer = {
        video: null,
        progressInterval: null,
        lastSavedPosition: 0,

        /**
         * Initialize video player
         */
        init: function(videoElement) {
            if (!videoElement) {
                videoElement = document.querySelector('video');
            }
            
            if (!videoElement) {
                console.warn('No video element found');
                return;
            }

            this.video = videoElement;
            this.setupPlaybackSpeedControls();
            this.setupVolumeControls();
            this.setupKeyboardShortcuts();
            this.setupProgressTracking();
            this.setupErrorHandling();
        },

        /**
         * Setup playback speed controls (0.5x to 2x)
         */
        setupPlaybackSpeedControls: function() {
            const speedOptions = [0.5, 0.75, 1, 1.25, 1.5, 2];
            const speedContainer = document.querySelector('.speed-controls');
            
            if (!speedContainer) {
                return;
            }

            speedOptions.forEach(speed => {
                const button = document.createElement('button');
                button.className = 'btn btn-sm btn-outline-secondary speed-btn';
                button.textContent = speed + 'x';
                button.dataset.speed = speed;
                
                if (speed === 1) {
                    button.classList.add('active');
                }
                
                button.addEventListener('click', () => {
                    this.setPlaybackSpeed(speed);
                    
                    // Update active state
                    speedContainer.querySelectorAll('.speed-btn').forEach(btn => {
                        btn.classList.remove('active');
                    });
                    button.classList.add('active');
                });
                
                speedContainer.appendChild(button);
            });
        },

        /**
         * Set playback speed
         */
        setPlaybackSpeed: function(speed) {
            if (this.video) {
                this.video.playbackRate = speed;
            }
        },

        /**
         * Setup volume controls
         */
        setupVolumeControls: function() {
            const volumeSlider = document.querySelector('.volume-slider');
            const volumeIcon = document.querySelector('.volume-icon');
            
            if (!volumeSlider) {
                return;
            }

            // Set initial volume
            volumeSlider.value = this.video.volume * 100;
            
            // Volume slider change
            volumeSlider.addEventListener('input', (e) => {
                const volume = e.target.value / 100;
                this.setVolume(volume);
                this.updateVolumeIcon(volume, volumeIcon);
            });
            
            // Volume icon click to mute/unmute
            if (volumeIcon) {
                volumeIcon.addEventListener('click', () => {
                    this.toggleMute();
                    this.updateVolumeIcon(this.video.volume, volumeIcon);
                });
            }
        },

        /**
         * Set volume
         */
        setVolume: function(volume) {
            if (this.video) {
                this.video.volume = Math.max(0, Math.min(1, volume));
            }
        },

        /**
         * Toggle mute
         */
        toggleMute: function() {
            if (this.video) {
                this.video.muted = !this.video.muted;
            }
        },

        /**
         * Update volume icon based on volume level
         */
        updateVolumeIcon: function(volume, iconElement) {
            if (!iconElement) return;
            
            iconElement.classList.remove('bi-volume-up', 'bi-volume-down', 'bi-volume-mute');
            
            if (this.video.muted || volume === 0) {
                iconElement.classList.add('bi-volume-mute');
            } else if (volume < 0.5) {
                iconElement.classList.add('bi-volume-down');
            } else {
                iconElement.classList.add('bi-volume-up');
            }
        },

        /**
         * Setup keyboard shortcuts
         */
        setupKeyboardShortcuts: function() {
            document.addEventListener('keydown', (e) => {
                // Ignore if typing in input field
                if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
                    return;
                }

                switch(e.key) {
                    case ' ':
                    case 'Spacebar':
                        e.preventDefault();
                        this.togglePlayPause();
                        break;
                    
                    case 'ArrowLeft':
                        e.preventDefault();
                        this.seek(-5); // Seek backward 5 seconds
                        break;
                    
                    case 'ArrowRight':
                        e.preventDefault();
                        this.seek(5); // Seek forward 5 seconds
                        break;
                    
                    case 'ArrowUp':
                        e.preventDefault();
                        this.adjustVolume(0.1); // Increase volume by 10%
                        break;
                    
                    case 'ArrowDown':
                        e.preventDefault();
                        this.adjustVolume(-0.1); // Decrease volume by 10%
                        break;
                    
                    case 'm':
                    case 'M':
                        e.preventDefault();
                        this.toggleMute();
                        break;
                    
                    case 'f':
                    case 'F':
                        e.preventDefault();
                        this.toggleFullscreen();
                        break;
                }
            });
        },

        /**
         * Toggle play/pause
         */
        togglePlayPause: function() {
            if (!this.video) return;
            
            if (this.video.paused) {
                this.video.play();
            } else {
                this.video.pause();
            }
        },

        /**
         * Seek video by seconds
         */
        seek: function(seconds) {
            if (!this.video) return;
            
            this.video.currentTime = Math.max(0, Math.min(this.video.duration, this.video.currentTime + seconds));
        },

        /**
         * Adjust volume
         */
        adjustVolume: function(delta) {
            if (!this.video) return;
            
            const newVolume = Math.max(0, Math.min(1, this.video.volume + delta));
            this.setVolume(newVolume);
            
            // Update volume slider if exists
            const volumeSlider = document.querySelector('.volume-slider');
            if (volumeSlider) {
                volumeSlider.value = newVolume * 100;
            }
            
            // Update volume icon
            const volumeIcon = document.querySelector('.volume-icon');
            this.updateVolumeIcon(newVolume, volumeIcon);
        },

        /**
         * Toggle fullscreen
         */
        toggleFullscreen: function() {
            if (!this.video) return;
            
            if (!document.fullscreenElement) {
                if (this.video.requestFullscreen) {
                    this.video.requestFullscreen();
                } else if (this.video.webkitRequestFullscreen) {
                    this.video.webkitRequestFullscreen();
                } else if (this.video.msRequestFullscreen) {
                    this.video.msRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        },

        /**
         * Setup progress tracking (every 5 seconds)
         */
        setupProgressTracking: function() {
            if (!this.video) return;
            
            // Clear any existing interval
            if (this.progressInterval) {
                clearInterval(this.progressInterval);
            }
            
            // Track progress every 5 seconds
            this.progressInterval = setInterval(() => {
                if (!this.video.paused && !this.video.ended) {
                    this.saveProgress();
                }
            }, 5000);
            
            // Also save on pause and ended
            this.video.addEventListener('pause', () => {
                this.saveProgress();
            });
            
            this.video.addEventListener('ended', () => {
                this.saveProgress();
                this.markComplete();
            });
            
            // Save before page unload
            window.addEventListener('beforeunload', () => {
                this.saveProgress();
            });
        },

        /**
         * Save current progress
         * Requirements: 3.5
         */
        saveProgress: function() {
            if (!this.video || !this.video.duration) return;
            
            const position = Math.floor(this.video.currentTime);
            const percentage = Math.floor((position / this.video.duration) * 100);
            
            // Only save if position changed significantly (at least 1 second)
            if (Math.abs(position - this.lastSavedPosition) < 1) {
                return;
            }
            
            this.lastSavedPosition = position;
            
            // Call Livewire method if available (Livewire 3 syntax)
            if (typeof Livewire !== 'undefined') {
                const lessonId = this.video.dataset.lessonId;
                if (lessonId) {
                    // Use Livewire 3 dispatch method
                    Livewire.dispatch('updateProgress', [parseInt(lessonId), position, percentage]);
                }
            }
            
            // Also save to localStorage as backup
            this.saveToLocalStorage(position, percentage);
        },

        /**
         * Mark lesson as complete
         * Requirements: 3.5
         */
        markComplete: function() {
            if (typeof Livewire !== 'undefined') {
                const lessonId = this.video.dataset.lessonId;
                if (lessonId) {
                    // Use Livewire 3 dispatch method
                    Livewire.dispatch('markComplete', [parseInt(lessonId)]);
                }
            }
        },

        /**
         * Save progress to localStorage as backup
         */
        saveToLocalStorage: function(position, percentage) {
            if (!this.video) return;
            
            const lessonId = this.video.dataset.lessonId;
            if (!lessonId) return;
            
            const progressData = {
                lessonId: lessonId,
                position: position,
                percentage: percentage,
                timestamp: Date.now()
            };
            
            localStorage.setItem('lesson_progress_' + lessonId, JSON.stringify(progressData));
        },

        /**
         * Load progress from localStorage
         */
        loadFromLocalStorage: function(lessonId) {
            const data = localStorage.getItem('lesson_progress_' + lessonId);
            if (data) {
                try {
                    return JSON.parse(data);
                } catch (e) {
                    console.error('Error parsing localStorage data:', e);
                }
            }
            return null;
        },

        /**
         * Resume from last position
         */
        resumeFromPosition: function(position) {
            if (this.video && position > 0) {
                this.video.currentTime = position;
            }
        },

        /**
         * Setup error handling
         */
        setupErrorHandling: function() {
            if (!this.video) return;
            
            this.video.addEventListener('error', (e) => {
                const error = e.target.error;
                let errorMessage = 'خطا در بارگذاری ویدیو';
                
                if (error) {
                    switch(error.code) {
                        case error.MEDIA_ERR_ABORTED:
                            errorMessage = 'بارگذاری ویدیو لغو شد';
                            break;
                        case error.MEDIA_ERR_NETWORK:
                            errorMessage = 'خطا در اتصال به شبکه';
                            break;
                        case error.MEDIA_ERR_DECODE:
                            errorMessage = 'خطا در رمزگشایی ویدیو';
                            break;
                        case error.MEDIA_ERR_SRC_NOT_SUPPORTED:
                            errorMessage = 'فرمت ویدیو پشتیبانی نمی‌شود';
                            break;
                    }
                }
                
                this.showError(errorMessage);
            });
            
            // Show loading state
            this.video.addEventListener('loadstart', () => {
                this.showLoading();
            });
            
            // Hide loading state
            this.video.addEventListener('canplay', () => {
                this.hideLoading();
            });
        },

        /**
         * Show error message
         */
        showError: function(message) {
            const errorContainer = document.getElementById('videoError');
            const errorMessage = document.getElementById('errorMessage');
            const loadingElement = document.getElementById('videoLoading');
            
            if (loadingElement) {
                loadingElement.style.display = 'none';
            }
            
            if (errorContainer) {
                errorContainer.style.display = 'block';
                if (errorMessage) {
                    errorMessage.textContent = message;
                }
            } else {
                alert(message);
            }
        },

        /**
         * Show loading state
         */
        showLoading: function() {
            const loadingElement = document.getElementById('videoLoading');
            const errorContainer = document.getElementById('videoError');
            
            if (errorContainer) {
                errorContainer.style.display = 'none';
            }
            
            if (loadingElement) {
                loadingElement.style.display = 'flex';
            }
        },

        /**
         * Hide loading state
         */
        hideLoading: function() {
            const loadingElement = document.getElementById('videoLoading');
            if (loadingElement) {
                loadingElement.style.display = 'none';
            }
        },

        /**
         * Cleanup
         */
        destroy: function() {
            if (this.progressInterval) {
                clearInterval(this.progressInterval);
            }
        }
    };

    // Auto-initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            VideoPlayer.init();
        });
    } else {
        VideoPlayer.init();
    }

    // Expose to window
    window.VideoPlayer = VideoPlayer;
})();
