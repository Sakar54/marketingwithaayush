// Frontend Search and Filter Functionality
class FrontendSearch {
    constructor() {
        this.init();
    }

    init() {
        this.bindEvents();
        this.initializeFilters();
    }

    bindEvents() {
        // Search input events
        document.querySelectorAll('input[name="search"]').forEach(input => {
            input.addEventListener('input', this.debounce(this.handleSearch.bind(this), 300));
        });

        // Filter form submissions
        document.querySelectorAll('form').forEach(form => {
            if (form.querySelector('input[name="search"]') || form.querySelector('select[name="category"]')) {
                form.addEventListener('submit', this.handleFormSubmit.bind(this));
            }
        });

        // Category and filter changes
        document.querySelectorAll('select[name="category"], select[name="type"], select[name="author"], select[name="speaker"]').forEach(select => {
            select.addEventListener('change', this.handleFilterChange.bind(this));
        });

        // Reset buttons
        document.querySelectorAll('.btn-reset, a[href*="route"]').forEach(btn => {
            if (btn.getAttribute('href') && btn.getAttribute('href').includes('route')) {
                btn.addEventListener('click', this.handleReset.bind(this));
            }
        });
    }

    handleSearch(event) {
        const form = event.target.closest('form');
        if (form) {
            this.submitForm(form);
        }
    }

    handleFormSubmit(event) {
        event.preventDefault();
        this.submitForm(event.target);
    }

    handleFilterChange(event) {
        const form = event.target.closest('form');
        if (form) {
            this.submitForm(form);
        }
    }

    handleReset(event) {
        event.preventDefault();
        const currentUrl = new URL(window.location);
        const baseUrl = currentUrl.pathname;
        window.location.href = baseUrl;
    }

    submitForm(form) {
        const formData = new FormData(form);
        const params = new URLSearchParams();

        // Build query parameters
        for (let [key, value] of formData.entries()) {
            if (value.trim() !== '') {
                params.append(key, value);
            }
        }

        // Update URL and reload
        const currentUrl = new URL(window.location);
        const newUrl = currentUrl.pathname + (params.toString() ? '?' + params.toString() : '');
        
        // Show loading state
        this.showLoading(form);
        
        // Navigate to new URL
        window.location.href = newUrl;
    }

    showLoading(form) {
        const submitBtn = form.querySelector('button[type="submit"], .btn-filter');
        if (submitBtn) {
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Loading...';
            submitBtn.disabled = true;
            
            // Restore after timeout (fallback)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        }
    }

    initializeFilters() {
        // Preserve filter states from URL
        const urlParams = new URLSearchParams(window.location.search);
        
        urlParams.forEach((value, key) => {
            const input = document.querySelector(`input[name="${key}"], select[name="${key}"]`);
            if (input) {
                input.value = value;
            }
        });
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

// Auto-complete functionality
class AutoComplete {
    constructor(input, suggestions) {
        this.input = input;
        this.suggestions = suggestions;
        this.currentFocus = -1;
        this.init();
    }

    init() {
        this.input.addEventListener('input', this.handleInput.bind(this));
        this.input.addEventListener('keydown', this.handleKeydown.bind(this));
        document.addEventListener('click', this.closeAllLists.bind(this));
    }

    handleInput(event) {
        const value = event.target.value;
        this.closeAllLists();
        
        if (!value) return;
        
        this.currentFocus = -1;
        const listContainer = document.createElement('div');
        listContainer.className = 'autocomplete-items absolute z-50 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto w-full mt-1';
        listContainer.id = this.input.id + 'autocomplete-list';
        
        this.input.parentNode.appendChild(listContainer);
        
        let matchCount = 0;
        this.suggestions.forEach(suggestion => {
            if (suggestion.toLowerCase().includes(value.toLowerCase()) && matchCount < 10) {
                const item = document.createElement('div');
                item.className = 'autocomplete-item px-4 py-2 cursor-pointer hover:bg-gray-100 border-b border-gray-100 last:border-b-0';
                
                const matchIndex = suggestion.toLowerCase().indexOf(value.toLowerCase());
                const beforeMatch = suggestion.substr(0, matchIndex);
                const match = suggestion.substr(matchIndex, value.length);
                const afterMatch = suggestion.substr(matchIndex + value.length);
                
                item.innerHTML = `${beforeMatch}<strong class="text-blue-600">${match}</strong>${afterMatch}`;
                item.addEventListener('click', () => {
                    this.input.value = suggestion;
                    this.closeAllLists();
                    this.input.dispatchEvent(new Event('input'));
                });
                
                listContainer.appendChild(item);
                matchCount++;
            }
        });
    }

    handleKeydown(event) {
        const list = document.getElementById(this.input.id + 'autocomplete-list');
        if (list) {
            const items = list.getElementsByClassName('autocomplete-item');
            
            if (event.keyCode === 40) { // Down arrow
                this.currentFocus++;
                this.addActive(items);
            } else if (event.keyCode === 38) { // Up arrow
                this.currentFocus--;
                this.addActive(items);
            } else if (event.keyCode === 13) { // Enter
                event.preventDefault();
                if (this.currentFocus > -1 && items[this.currentFocus]) {
                    items[this.currentFocus].click();
                }
            }
        }
    }

    addActive(items) {
        if (!items) return;
        this.removeActive(items);
        
        if (this.currentFocus >= items.length) this.currentFocus = 0;
        if (this.currentFocus < 0) this.currentFocus = items.length - 1;
        
        if (items[this.currentFocus]) {
            items[this.currentFocus].classList.add('bg-blue-100');
        }
    }

    removeActive(items) {
        Array.from(items).forEach(item => {
            item.classList.remove('bg-blue-100');
        });
    }

    closeAllLists(except) {
        const items = document.getElementsByClassName('autocomplete-items');
        Array.from(items).forEach(item => {
            if (except !== item && except !== this.input) {
                item.parentNode.removeChild(item);
            }
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize search functionality
    new FrontendSearch();
    
    // Initialize autocomplete for search inputs
    const searchInputs = document.querySelectorAll('input[name="search"]');
    searchInputs.forEach(input => {
        // Sample suggestions - in real app, these would come from API
        const suggestions = [
            'news', 'politics', 'economy', 'education', 'health', 'culture',
            'events', 'speeches', 'articles', 'leadership', 'party', 'government'
        ];
        
        // Make input container relative for positioning
        if (input.parentNode) {
            input.parentNode.style.position = 'relative';
        }
        
        new AutoComplete(input, suggestions);
    });
    
    // Add loading states to buttons
    document.querySelectorAll('.btn-filter, button[type="submit"]').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!this.disabled) {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Searching...';
                this.disabled = true;
                
                // Re-enable after form submission
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 3000);
            }
        });
    });
});

// Export for use in other scripts
window.FrontendSearch = FrontendSearch;
window.AutoComplete = AutoComplete;