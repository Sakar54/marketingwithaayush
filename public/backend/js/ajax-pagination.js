
window.AjaxPagination = {
    init: function(config) {
        const defaults = {
            paginationClass: '.ajax-pagination',
            tableBodyId: '#table-body',
            paginationContainerId: '#pagination-container',
            searchFormClass: '.search-form',
            loadingText: 'Loading...',
            errorText: 'Error loading data',
            colspanCount: 9
        };
        
        this.config = Object.assign(defaults, config);
        this.bindEvents();
        this.setupCSRF();
    },
    
    setupCSRF: function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    },
    
    bindEvents: function() {
        const self = this;
        
        $(document).on('click', this.config.paginationClass, function(e) {
            e.preventDefault();
            
            const page = $(this).data('page');
            const formData = $(self.config.searchFormClass).serialize();
            
            self.loadPage(page, formData);
        });
    },
    
    loadPage: function(page, formData) {
        const self = this;
        
        $.ajax({
            url: this.config.paginationUrl,
            type: 'GET',
            data: formData + '&page=' + page,
            beforeSend: function() {
                $(self.config.tableBodyId).html(
                    `<tr><td colspan="${self.config.colspanCount}" class="text-center">${self.config.loadingText}</td></tr>`
                );
            },
            success: function(response) {
                $(self.config.tableBodyId).html(response.html);
                $(self.config.paginationContainerId).html(response.pagination);
            },
            error: function(xhr, status, error) {
                $(self.config.tableBodyId).html(
                    `<tr><td colspan="${self.config.colspanCount}" class="text-center text-danger">${self.config.errorText}</td></tr>`
                );
            }
        });
    }
};
