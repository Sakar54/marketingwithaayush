@if(config('services.meta.pixel_id'))
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');

fbq('init', '{{ config('services.meta.pixel_id') }}');
fbq('track', 'PageView');
</script>

<noscript>
<img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id={{ config('services.meta.pixel_id') }}&ev=PageView&noscript=1"/>
</noscript>
<!-- End Meta Pixel Code -->

<script>
// Meta Pixel Helper Functions
window.trackMetaEvent = function(eventName, eventData = {}) {
    // Track with browser pixel
    if (typeof fbq !== 'undefined') {
        fbq('track', eventName, eventData);
    }
    
    // Also send to server-side API
    fetch('/api/meta-pixel/track', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            event_name: eventName,
            ...eventData
        })
    }).catch(console.error);
};

// Track Purchase
window.trackPurchase = function(value, currency = 'USD', contentIds = []) {
    const eventData = {
        value: value,
        currency: currency,
        content_ids: contentIds
    };
    
    if (typeof fbq !== 'undefined') {
        fbq('track', 'Purchase', eventData);
    }
    
    fetch('/api/meta-pixel/purchase', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(eventData)
    }).catch(console.error);
};

// Track Lead
window.trackLead = function(value = 0, currency = 'USD') {
    const eventData = {
        value: value,
        currency: currency
    };
    
    if (typeof fbq !== 'undefined') {
        fbq('track', 'Lead', eventData);
    }
    
    fetch('/api/meta-pixel/lead', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(eventData)
    }).catch(console.error);
};

// Track Contact
window.trackContact = function() {
    if (typeof fbq !== 'undefined') {
        fbq('track', 'Contact');
    }
    
    fetch('/api/meta-pixel/contact', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    }).catch(console.error);
};

// Auto-track form submissions
document.addEventListener('DOMContentLoaded', function() {
    // Track contact forms
    const contactForms = document.querySelectorAll('form[data-track="contact"]');
    contactForms.forEach(form => {
        form.addEventListener('submit', function() {
            trackContact();
        });
    });
    
    // Track lead forms
    const leadForms = document.querySelectorAll('form[data-track="lead"]');
    leadForms.forEach(form => {
        form.addEventListener('submit', function() {
            const value = form.dataset.value || 0;
            const currency = form.dataset.currency || 'USD';
            trackLead(parseFloat(value), currency);
        });
    });
});
</script>
@endif