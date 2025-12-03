// Load More Functionality
class LoadMore {
    constructor() {
        this.currentPage = 1;
        this.isLoading = false;
        this.hasMorePages = true;
        this.locale = document.documentElement.lang || 'en';
        this.init();
    }

    init() {
        this.bindEvents();
        this.checkInitialState();
    }

    bindEvents() {
        // Load More button clicks
        document.addEventListener('click', (e) => {
            if (e.target.matches('.load-more-btn') || e.target.closest('.load-more-btn')) {
                e.preventDefault();
                this.loadMore(e.target.closest('.load-more-btn'));
            }
        });

        // Infinite scroll (optional)
        if (this.shouldEnableInfiniteScroll()) {
            window.addEventListener('scroll', this.throttle(this.handleScroll.bind(this), 200));
        }
    }

    async loadMore(button) {
        if (this.isLoading || !this.hasMorePages) return;

        this.isLoading = true;
        this.updateButtonState(button, 'loading');

        try {
            const nextPage = this.currentPage + 1;
            const currentUrl = new URL(window.location);
            const params = new URLSearchParams(currentUrl.search);
            params.set('page', nextPage);

            const response = await fetch(`${currentUrl.pathname}?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) throw new Error('Network response was not ok');

            const data = await response.json();
            
            if (data.html) {
                this.appendContent(data.html, button);
                this.currentPage = nextPage;
                this.hasMorePages = data.hasMore || false;
                
                if (!this.hasMorePages) {
                    this.hideLoadMoreButton(button);
                }
            } else {
                this.hasMorePages = false;
                this.hideLoadMoreButton(button);
            }

        } catch (error) {
            console.error('Load more error:', error);
            this.showError(button);
        } finally {
            this.isLoading = false;
            this.updateButtonState(button, 'normal');
        }
    }

    appendContent(html, button) {
        const container = this.findContentContainer(button);
        if (container) {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            
            // Add animation class to new items
            const newItems = tempDiv.children;
            Array.from(newItems).forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                container.appendChild(item);
                
                // Animate in with delay
                setTimeout(() => {
                    item.style.transition = 'all 0.3s ease';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 100);
            });
        }
    }

    findContentContainer(button) {
        // Look for common container patterns
        const selectors = [
            '.articles-container',
            '.news-container', 
            '.events-container',
            '.speeches-container',
            '.grid',
            '[data-load-more-container]'
        ];

        for (const selector of selectors) {
            const container = document.querySelector(selector);
            if (container) return container;
        }

        // Fallback: find the closest grid or flex container
        return button.closest('.container')?.querySelector('.grid, .flex, [class*="grid-"]');
    }

    updateButtonState(button, state) {
        const originalText = button.dataset.originalText || button.innerHTML;
        
        if (!button.dataset.originalText) {
            button.dataset.originalText = originalText;
        }

        const texts = {
            loading: this.locale === 'np' ? 'लोड हुँदैछ...' : 'Loading...',
            error: this.locale === 'np' ? 'फेरि प्रयास गर्नुहोस्' : 'Try Again'
        };

        switch (state) {
            case 'loading':
                button.innerHTML = `<i class="fas fa-spinner fa-spin mr-2"></i>${texts.loading}`;
                button.disabled = true;
                button.classList.add('opacity-75');
                break;
            case 'normal':
                button.innerHTML = originalText;
                button.disabled = false;
                button.classList.remove('opacity-75');
                break;
            case 'error':
                button.innerHTML = `<i class="fas fa-exclamation-triangle mr-2"></i>${texts.error}`;
                button.disabled = false;
                button.classList.remove('opacity-75');
                break;
        }
    }

    hideLoadMoreButton(button) {
        button.style.transition = 'all 0.3s ease';
        button.style.opacity = '0';
        button.style.transform = 'translateY(10px)';
        
        setTimeout(() => {
            button.style.display = 'none';
            
            // Show "End of results" message
            const endMessage = document.createElement('div');
            endMessage.className = 'text-center py-8 text-gray-500';
            const endText = this.locale === 'np' ? 'तपाईंले सबै परिणामहरू हेर्नुभयो' : 'You\'ve reached the end of the results';
            endMessage.innerHTML = `<i class="fas fa-check-circle mr-2"></i>${endText}`;
            button.parentNode.replaceChild(endMessage, button);
        }, 300);
    }

    showError(button) {
        this.updateButtonState(button, 'error');
        
        // Show error toast
        if (window.Toast) {
            const errorText = this.locale === 'np' ? 'थप सामग्री लोड गर्न असफल। कृपया फेरि प्रयास गर्नुहोस्।' : 'Failed to load more content. Please try again.';
            window.Toast.fire({
                icon: 'error',
                title: errorText
            });
        }
    }

    handleScroll() {
        if (this.isLoading || !this.hasMorePages) return;

        const loadMoreBtn = document.querySelector('.load-more-btn');
        if (!loadMoreBtn || loadMoreBtn.style.display === 'none') return;

        const rect = loadMoreBtn.getBoundingClientRect();
        const isVisible = rect.top < window.innerHeight + 200; // 200px threshold

        if (isVisible) {
            this.loadMore(loadMoreBtn);
        }
    }

    shouldEnableInfiniteScroll() {
        // Enable infinite scroll on mobile devices or if explicitly enabled
        return window.innerWidth <= 768 || document.body.dataset.infiniteScroll === 'true';
    }

    checkInitialState() {
        const urlParams = new URLSearchParams(window.location.search);
        const page = parseInt(urlParams.get('page')) || 1;
        this.currentPage = page;

        // Hide load more button if we're already on a page > 1 and using traditional pagination
        if (page > 1) {
            const loadMoreBtn = document.querySelector('.load-more-btn');
            if (loadMoreBtn) {
                loadMoreBtn.style.display = 'none';
            }
        }
    }

    throttle(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        }
    }
}

// Auto-initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.loadMoreInstance = new LoadMore();
});

// Export for manual initialization
window.LoadMore = LoadMore;