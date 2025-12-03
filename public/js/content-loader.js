/**
 * Content Loader - Handles AJAX loading for news and articles
 */
class ContentLoader {
    constructor(options = {}) {
        this.baseUrl = options.baseUrl || '/api/v1';
        this.currentPage = 1;
        this.loading = false;
        this.hasMore = true;
        this.container = null;
        this.loadMoreBtn = null;
        this.filters = {};
        
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.setupInfiniteScroll();
    }

    setupEventListeners() {
        // Load more button
        document.addEventListener('click', (e) => {
            if (e.target.matches('.load-more-btn')) {
                e.preventDefault();
                this.loadMore(e.target.dataset.type);
            }
        });

        // Filter forms
        document.addEventListener('submit', (e) => {
            if (e.target.matches('.content-filter-form')) {
                e.preventDefault();
                this.handleFilterSubmit(e.target);
            }
        });

        // Search input with debounce
        document.addEventListener('input', (e) => {
            if (e.target.matches('.search-input')) {
                this.debounce(() => {
                    this.handleSearch(e.target);
                }, 500)();
            }
        });
    }

    setupInfiniteScroll() {
        let ticking = false;
        
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    this.handleScroll();
                    ticking = false;
                });
                ticking = true;
            }
        });
    }

    handleScroll() {
        if (this.loading || !this.hasMore) return;

        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight;

        // Load more when user is 200px from bottom
        if (scrollTop + windowHeight >= documentHeight - 200) {
            const contentType = document.querySelector('.content-container')?.dataset.type;
            if (contentType) {
                this.loadMore(contentType);
            }
        }
    }

    async loadMore(type) {
        if (this.loading || !this.hasMore) return;

        this.loading = true;
        this.showLoading();

        try {
            const endpoint = type === 'news' ? 'latest/news' : 'latest/articles';
            const params = new URLSearchParams({
                page: this.currentPage + 1,
                per_page: type === 'news' ? 10 : 9,
                ...this.filters
            });

            const response = await fetch(`${this.baseUrl}/${endpoint}?${params}`);
            const data = await response.json();

            if (data.success && data.data.length > 0) {
                this.appendContent(data.data, type);
                this.currentPage = data.pagination.current_page;
                this.hasMore = data.pagination.has_more;
                
                if (!this.hasMore) {
                    this.hideLoadMoreButton();
                }
            } else {
                this.hasMore = false;
                this.hideLoadMoreButton();
            }
        } catch (error) {
            console.error('Error loading content:', error);
            this.showError('Failed to load content. Please try again.');
        } finally {
            this.loading = false;
            this.hideLoading();
        }
    }

    appendContent(items, type) {
        const container = document.querySelector(`.${type}-container`);
        if (!container) return;

        items.forEach(item => {
            const element = this.createContentElement(item, type);
            container.appendChild(element);
        });

        // Animate new items
        const newItems = container.querySelectorAll('.content-item:not(.animated)');
        newItems.forEach((item, index) => {
            item.classList.add('animated');
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, index * 100);
        });
    }

    createContentElement(item, type) {
        const element = document.createElement('div');
        element.className = `content-item ${type}-card`;
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'all 0.3s ease';

        if (type === 'news') {
            element.innerHTML = this.createNewsCard(item);
        } else {
            element.innerHTML = this.createArticleCard(item);
        }

        return element;
    }

    createNewsCard(news) {
        const publishedDate = news.published_date || news.created_at;
        const formattedDate = new Date(publishedDate).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });

        return `
            <div class="md:flex">
                ${news.featured_image ? `
                <div class="md:w-1/3">
                    <div class="news-image md:h-full">
                        <img src="${news.featured_image_url}" alt="${news.title_en || news.title}" loading="lazy">
                    </div>
                </div>
                ` : ''}
                <div class="news-content ${news.featured_image ? 'md:w-2/3' : 'w-full'}">
                    ${news.is_breaking ? `
                    <div class="mb-2">
                        <span class="bg-red-600 text-white px-2 py-1 rounded text-xs font-bold animate-pulse">
                            <i class="fas fa-bolt mr-1"></i>BREAKING
                        </span>
                    </div>
                    ` : ''}
                    
                    <h3 class="news-title">
                        <a href="/news/${news.id}">${news.title_en || news.title}</a>
                    </h3>
                    <p class="news-excerpt">
                        ${this.truncate(news.excerpt_en || news.excerpt || this.stripTags(news.content_en || news.content), 150)}
                    </p>
                    <div class="news-meta">
                        <span><i class="fas fa-calendar mr-1"></i>${formattedDate}</span>
                        <span><i class="fas fa-eye mr-1"></i>${news.views || 0}</span>
                        ${news.category_en ? `<span class="bg-gray-100 px-2 py-1 rounded text-xs">${news.category_en}</span>` : ''}
                        ${news.type ? `<span class="bg-blue-100 text-blue-600 px-2 py-1 rounded text-xs">${news.type.charAt(0).toUpperCase() + news.type.slice(1)}</span>` : ''}
                    </div>
                    <a href="/news/${news.id}" class="btn-read">
                        Read More <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        `;
    }

    createArticleCard(article) {
        const formattedDate = new Date(article.created_at).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });

        const authorName = article.author ? 
            `${article.author.first_name} ${article.author.last_name}` : 'Admin';

        const readingTime = Math.ceil(this.countWords(article.content_en || article.content) / 200);

        return `
            ${article.thumbnail_image ? `
                <img src="${article.thumbnail_image_url}" 
                     alt="${article.title_en}" 
                     class="article-image w-full" loading="lazy">
            ` : `
                <div class="article-image w-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                    <i class="fas fa-newspaper text-4xl text-gray-400"></i>
                </div>
            `}
            
            <div class="article-content">
                <div class="flex justify-between items-start mb-3">
                    <span class="category-badge category-general">
                        ${article.category?.category_name_en || 'General'}
                    </span>
                </div>
                
                <h3 class="article-title">${article.title_en}</h3>
                
                <p class="article-description">
                    ${this.truncate(this.stripTags(article.content_en || article.content), 120)}
                </p>
                
                <div class="article-meta">
                    <div class="meta-item">
                        <i class="fas fa-user meta-icon"></i>
                        <span>${authorName}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-calendar meta-icon"></i>
                        <span>${formattedDate}</span>
                        <time class="text-xs text-gray-400" datetime="${article.created_at}">
                            ${this.timeAgo(article.created_at)}
                        </time>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-clock meta-icon"></i>
                        <span>${readingTime} min read</span>
                    </div>
                </div>
                
                <div class="article-footer">
                    <a href="/articles/${article.id}" class="btn-view">
                        Read More
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        `;
    }

    handleFilterSubmit(form) {
        const formData = new FormData(form);
        this.filters = {};
        
        for (let [key, value] of formData.entries()) {
            if (value.trim()) {
                this.filters[key] = value;
            }
        }

        this.resetPagination();
        this.loadFilteredContent(form.dataset.type);
    }

    handleSearch(input) {
        const searchTerm = input.value.trim();
        const contentType = input.dataset.type;

        if (searchTerm.length >= 3 || searchTerm.length === 0) {
            this.filters.search = searchTerm;
            this.resetPagination();
            this.loadFilteredContent(contentType);
        }
    }

    async loadFilteredContent(type) {
        this.loading = true;
        this.showLoading();

        try {
            const endpoint = type === 'news' ? 'latest/news' : 'latest/articles';
            const params = new URLSearchParams({
                page: 1,
                per_page: type === 'news' ? 10 : 9,
                ...this.filters
            });

            const response = await fetch(`${this.baseUrl}/${endpoint}?${params}`);
            const data = await response.json();

            if (data.success) {
                this.replaceContent(data.data, type);
                this.currentPage = data.pagination.current_page;
                this.hasMore = data.pagination.has_more;
                
                this.updateResultsInfo(data.pagination.total, type);
            }
        } catch (error) {
            console.error('Error loading filtered content:', error);
            this.showError('Failed to load content. Please try again.');
        } finally {
            this.loading = false;
            this.hideLoading();
        }
    }

    replaceContent(items, type) {
        const container = document.querySelector(`.${type}-container`);
        if (!container) return;

        // Clear existing content
        container.innerHTML = '';

        if (items.length === 0) {
            this.showEmptyState(container, type);
            return;
        }

        // Add new content
        items.forEach(item => {
            const element = this.createContentElement(item, type);
            container.appendChild(element);
        });

        // Animate items
        setTimeout(() => {
            container.querySelectorAll('.content-item').forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 50);
            });
        }, 100);
    }

    showEmptyState(container, type) {
        const emptyMessage = type === 'news' ? 
            'No news found matching your criteria.' : 
            'No articles found matching your criteria.';

        container.innerHTML = `
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-${type === 'news' ? 'newspaper' : 'file-alt'} text-3xl" style="color: var(--primary);"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4" style="color: var(--primary);">No ${type.charAt(0).toUpperCase() + type.slice(1)} Found</h3>
                <p class="text-gray-600 mb-6">${emptyMessage}</p>
                <button onclick="this.clearFilters('${type}')" class="btn-view">
                    <i class="fas fa-arrow-left mr-2"></i>Clear Filters
                </button>
            </div>
        `;
    }

    clearFilters(type) {
        this.filters = {};
        this.resetPagination();
        
        // Clear form inputs
        document.querySelectorAll('.content-filter-form input, .content-filter-form select').forEach(input => {
            input.value = '';
        });

        this.loadFilteredContent(type);
    }

    resetPagination() {
        this.currentPage = 1;
        this.hasMore = true;
    }

    updateResultsInfo(total, type) {
        const infoElement = document.querySelector('.results-info');
        if (infoElement) {
            infoElement.textContent = `${total} ${type} found`;
        }
    }

    showLoading() {
        const loader = document.querySelector('.content-loader');
        if (loader) {
            loader.style.display = 'block';
        }
    }

    hideLoading() {
        const loader = document.querySelector('.content-loader');
        if (loader) {
            loader.style.display = 'none';
        }
    }

    hideLoadMoreButton() {
        const btn = document.querySelector('.load-more-btn');
        if (btn) {
            btn.style.display = 'none';
        }
    }

    showError(message) {
        // You can implement a toast notification or alert here
        console.error(message);
    }

    // Utility functions
    truncate(text, length) {
        if (!text) return '';
        return text.length > length ? text.substring(0, length) + '...' : text;
    }

    stripTags(html) {
        if (!html) return '';
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        return tmp.textContent || tmp.innerText || '';
    }

    countWords(text) {
        if (!text) return 0;
        return this.stripTags(text).split(/\s+/).filter(word => word.length > 0).length;
    }

    timeAgo(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diffInSeconds = Math.floor((now - date) / 1000);

        if (diffInSeconds < 60) return 'just now';
        if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)}m ago`;
        if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)}h ago`;
        if (diffInSeconds < 2592000) return `${Math.floor(diffInSeconds / 86400)}d ago`;
        if (diffInSeconds < 31536000) return `${Math.floor(diffInSeconds / 2592000)}mo ago`;
        return `${Math.floor(diffInSeconds / 31536000)}y ago`;
    }

    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
}

// Initialize content loader when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.contentLoader = new ContentLoader();
});