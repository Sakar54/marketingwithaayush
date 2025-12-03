@if(config('services.meta.pixel_id'))
<script>
// Enhanced conversion tracking
function trackConversion(eventName, userData = {}, customData = {}) {
    const data = {
        event_name: eventName,
        ...userData,
        ...customData
    };
    
    fetch('/api/meta-pixel/track', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            console.log('Conversion tracked:', eventName, result.event_id);
        } else {
            console.warn('Conversion tracking failed:', eventName);
        }
    })
    .catch(error => {
        console.error('Conversion tracking error:', error);
    });
}

// Auto-track page views
document.addEventListener('DOMContentLoaded', function() {
    // Add small delay to ensure page is fully loaded
    setTimeout(() => {
        trackConversion('PageView');
    }, 100);
});

// Track custom events
window.trackPurchase = function(value, currency = 'USD', contentIds = []) {
    trackConversion('Purchase', {}, { value, currency, content_ids: contentIds });
};

window.trackLead = function(userData = {}, value = 0) {
    trackConversion('Lead', userData, { value, currency: 'USD' });
};

window.trackContact = function(userData = {}) {
    trackConversion('Contact', userData);
};
</script>
@endif