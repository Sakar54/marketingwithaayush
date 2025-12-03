<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Meta Pixel Tracking Sample</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Meta Pixel Tracking Sample</h1>
        
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Contact Form (Lead Tracking)</h5>
                    </div>
                    <div class="card-body">
                        <form data-track="lead" data-value="50" data-currency="USD">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Lead</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Manual Tracking Buttons</h5>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-success mb-2" onclick="trackPurchase(99.99, 'USD', ['product_123'])">
                            Track Purchase ($99.99)
                        </button>
                        <br>
                        <button class="btn btn-info mb-2" onclick="trackLead(25, 'USD')">
                            Track Lead ($25)
                        </button>
                        <br>
                        <button class="btn btn-warning mb-2" onclick="trackContact()">
                            Track Contact
                        </button>
                        <br>
                        <button class="btn btn-secondary mb-2" onclick="trackMetaEvent('ViewContent', {content_type: 'product', content_ids: ['123']})">
                            Track Custom Event
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <h6>Setup Instructions:</h6>
                    <ol>
                        <li>Add your Meta Pixel ID to <code>.env</code> file: <code>META_PIXEL_ID=your_pixel_id</code></li>
                        <li>Add your Meta Access Token: <code>META_ACCESS_TOKEN=your_token</code></li>
                        <li>For testing, add: <code>META_TEST_EVENT_CODE=your_test_code</code></li>
                        <li>Include the Meta Pixel component in your layout: <code>@include('components.meta-pixel')</code></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Meta Pixel -->
    @include('components.meta-pixel')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>