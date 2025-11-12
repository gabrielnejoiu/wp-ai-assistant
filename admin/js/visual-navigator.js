(function($) {
    'use strict';

    /**
     * Visual Navigator - Highlights and guides users through WordPress admin
     */
    window.WPAINavigator = {
        /**
         * Highlight an element on the page
         */
        highlight: function(selector, duration) {
            duration = duration || 3000;

            const $element = $(selector);
            if ($element.length === 0) {
                console.warn('WPAI Navigator: Element not found:', selector);
                return false;
            }

            // Add highlight class
            $element.addClass('wpai-highlighted');

            // Scroll to element
            $('html, body').animate({
                scrollTop: $element.offset().top - 100
            }, 500);

            // Remove highlight after duration
            setTimeout(function() {
                $element.removeClass('wpai-highlighted');
            }, duration);

            return true;
        },

        /**
         * Click an element (e.g., open a menu)
         */
        click: function(selector) {
            const $element = $(selector);
            if ($element.length === 0) {
                console.warn('WPAI Navigator: Element not found:', selector);
                return false;
            }

            // Highlight first
            this.highlight(selector, 1000);

            // Click after a short delay
            setTimeout(function() {
                $element.trigger('click');
            }, 500);

            return true;
        },

        /**
         * Navigate to a URL
         */
        navigateTo: function(url) {
            window.location.href = url;
        },

        /**
         * Show a tooltip next to an element
         */
        showTooltip: function(selector, message, position) {
            position = position || 'top';

            const $element = $(selector);
            if ($element.length === 0) {
                console.warn('WPAI Navigator: Element not found:', selector);
                return false;
            }

            // Remove existing tooltips
            $('.wpai-tooltip').remove();

            // Create tooltip
            const $tooltip = $('<div class="wpai-tooltip"></div>')
                .html(message)
                .appendTo('body');

            // Position tooltip
            const offset = $element.offset();
            const elementWidth = $element.outerWidth();
            const elementHeight = $element.outerHeight();
            const tooltipWidth = $tooltip.outerWidth();
            const tooltipHeight = $tooltip.outerHeight();

            let top, left;

            switch (position) {
                case 'top':
                    top = offset.top - tooltipHeight - 10;
                    left = offset.left + (elementWidth / 2) - (tooltipWidth / 2);
                    break;
                case 'bottom':
                    top = offset.top + elementHeight + 10;
                    left = offset.left + (elementWidth / 2) - (tooltipWidth / 2);
                    break;
                case 'left':
                    top = offset.top + (elementHeight / 2) - (tooltipHeight / 2);
                    left = offset.left - tooltipWidth - 10;
                    break;
                case 'right':
                    top = offset.top + (elementHeight / 2) - (tooltipHeight / 2);
                    left = offset.left + elementWidth + 10;
                    break;
            }

            $tooltip.css({
                top: top + 'px',
                left: left + 'px'
            });

            // Highlight element
            this.highlight(selector, 5000);

            // Auto-remove after 5 seconds
            setTimeout(function() {
                $tooltip.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 5000);

            return true;
        },

        /**
         * Clear all tooltips
         */
        clearTooltips: function() {
            $('.wpai-tooltip').remove();
        },

        /**
         * Create a walkthrough with multiple steps
         */
        walkthrough: function(steps, currentStep) {
            currentStep = currentStep || 0;

            if (currentStep >= steps.length) {
                // Walkthrough complete
                this.clearTooltips();
                return;
            }

            const step = steps[currentStep];
            const self = this;

            // Clear existing tooltips
            this.clearTooltips();

            // Highlight element
            if (step.selector) {
                this.highlight(step.selector, 10000);

                // Show tooltip with instructions
                const message = `
                    <div class="wpai-walkthrough-step">
                        <div class="wpai-walkthrough-header">
                            Step ${currentStep + 1} of ${steps.length}
                        </div>
                        <div class="wpai-walkthrough-content">
                            ${step.message}
                        </div>
                        <div class="wpai-walkthrough-actions">
                            ${currentStep > 0 ? '<button class="wpai-walkthrough-back">Back</button>' : ''}
                            <button class="wpai-walkthrough-next">
                                ${currentStep < steps.length - 1 ? 'Next' : 'Finish'}
                            </button>
                        </div>
                    </div>
                `;

                this.showTooltip(step.selector, message, step.position || 'bottom');

                // Bind next/back buttons
                $('.wpai-walkthrough-next').on('click', function() {
                    if (step.action) {
                        step.action();
                    }
                    setTimeout(function() {
                        self.walkthrough(steps, currentStep + 1);
                    }, 100);
                });

                $('.wpai-walkthrough-back').on('click', function() {
                    self.walkthrough(steps, currentStep - 1);
                });
            }
        }
    };

    // Add tooltip styles dynamically
    $('head').append(`
        <style>
            .wpai-tooltip {
                position: absolute;
                background: #2c3e50;
                color: white;
                padding: 12px 16px;
                border-radius: 8px;
                font-size: 14px;
                max-width: 300px;
                z-index: 999998;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
                animation: fadeIn 0.3s ease;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .wpai-walkthrough-header {
                font-weight: 600;
                margin-bottom: 8px;
                font-size: 12px;
                opacity: 0.8;
            }

            .wpai-walkthrough-content {
                margin-bottom: 12px;
                line-height: 1.5;
            }

            .wpai-walkthrough-actions {
                display: flex;
                gap: 8px;
                justify-content: flex-end;
            }

            .wpai-walkthrough-actions button {
                padding: 6px 12px;
                border: none;
                border-radius: 4px;
                cursor: pointer;
                font-size: 13px;
                font-weight: 600;
            }

            .wpai-walkthrough-next {
                background: #667eea;
                color: white;
            }

            .wpai-walkthrough-next:hover {
                background: #5568d3;
            }

            .wpai-walkthrough-back {
                background: #95a5a6;
                color: white;
            }

            .wpai-walkthrough-back:hover {
                background: #7f8c8d;
            }
        </style>
    `);

})(jQuery);
