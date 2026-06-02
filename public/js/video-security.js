/**
 * Video Security Module
 * Implements security measures to prevent unauthorized video downloads
 */

(function() {
    'use strict';

    const VideoSecurity = {
        /**
         * Initialize video security features
         */
        init: function() {
            this.preventRightClick();
            this.blockKeyboardShortcuts();
            this.detectDevTools();
            this.disablePictureInPicture();
            this.addWatermark();
        },

        /**
         * Prevent right-click context menu on video elements
         */
        preventRightClick: function() {
            document.addEventListener('DOMContentLoaded', function() {
                const videos = document.querySelectorAll('video');
                videos.forEach(function(video) {
                    video.addEventListener('contextmenu', function(e) {
                        e.preventDefault();
                        return false;
                    });
                });
            });
        },

        /**
         * Block keyboard shortcuts for saving/downloading
         */
        blockKeyboardShortcuts: function() {
            document.addEventListener('keydown', function(e) {
                // Block Ctrl+S (Save)
                if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                    e.preventDefault();
                    return false;
                }
                
                // Block Ctrl+Shift+S (Save As)
                if ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key === 'S') {
                    e.preventDefault();
                    return false;
                }
            });
        },

        /**
         * Detect if DevTools is open and show warning
         */
        detectDevTools: function() {
            const threshold = 160;
            let devtoolsOpen = false;

            const checkDevTools = function() {
                const widthThreshold = window.outerWidth - window.innerWidth > threshold;
                const heightThreshold = window.outerHeight - window.innerHeight > threshold;
                
                if (widthThreshold || heightThreshold) {
                    if (!devtoolsOpen) {
                        devtoolsOpen = true;
                        console.warn('لطفاً ابزارهای توسعه‌دهنده را ببندید');
                    }
                } else {
                    devtoolsOpen = false;
                }
            };

            // Check on load and resize
            window.addEventListener('load', checkDevTools);
            window.addEventListener('resize', checkDevTools);
            
            // Periodic check
            setInterval(checkDevTools, 1000);
        },

        /**
         * Disable picture-in-picture mode for all video elements
         */
        disablePictureInPicture: function() {
            document.addEventListener('DOMContentLoaded', function() {
                const videos = document.querySelectorAll('video');
                videos.forEach(function(video) {
                    video.disablePictureInPicture = true;
                    
                    // Prevent PiP from being triggered
                    video.addEventListener('enterpictureinpicture', function(e) {
                        e.preventDefault();
                        document.exitPictureInPicture();
                    });
                });
            });
        },

        /**
         * Add watermark overlay with user information
         */
        addWatermark: function() {
            document.addEventListener('DOMContentLoaded', function() {
                const videoContainers = document.querySelectorAll('.video-container, .video-wrapper');
                
                videoContainers.forEach(function(container) {
                    // Check if watermark already exists
                    if (container.querySelector('.video-watermark')) {
                        return;
                    }

                    // Create watermark element
                    const watermark = document.createElement('div');
                    watermark.className = 'video-watermark';
                    
                    // Get user info from meta tags or data attributes
                    const userName = document.querySelector('meta[name="user-name"]')?.content || 
                                   container.dataset.userName || 
                                   'کاربر';
                    const userPhone = document.querySelector('meta[name="user-phone"]')?.content || 
                                    container.dataset.userPhone || 
                                    '';
                    
                    // Set watermark content
                    watermark.textContent = userName + (userPhone ? ' - ' + userPhone : '');
                    
                    // Add watermark to container
                    container.style.position = 'relative';
                    container.appendChild(watermark);
                });
            });
        }
    };

    // Initialize on load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            VideoSecurity.init();
        });
    } else {
        VideoSecurity.init();
    }

    // Expose to window for manual initialization if needed
    window.VideoSecurity = VideoSecurity;
})();
