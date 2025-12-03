<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Form Submission</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #007bff; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f8f9fa; }
        .info-row { margin: 10px 0; padding: 10px; background: white; border-left: 4px solid #007bff; }
        .label { font-weight: bold; color: #495057; }
        .footer { text-align: center; padding: 20px; color: #6c757d; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Contact Form Submission</h1>
        </div>
        
        <div class="content">
            <p>You have received a new contact form submission:</p>
            
            <div class="info-row">
                <span class="label">Name:</span> {{ $contact->name }}
            </div>
            
            <div class="info-row">
                <span class="label">Email:</span> {{ $contact->email }}
            </div>
            
            @if($contact->phone)
            <div class="info-row">
                <span class="label">Phone:</span> {{ $contact->phone }}
            </div>
            @endif
            
            @if($contact->subject)
            <div class="info-row">
                <span class="label">Subject:</span> {{ $contact->subject }}
            </div>
            @endif
            
            <div class="info-row">
                <span class="label">Message:</span><br>
                {{ $contact->message }}
            </div>
            
            <div class="info-row">
                <span class="label">Submitted:</span> {{ $contact->created_at->format('M d, Y H:i A') }}
            </div>
            
            <p style="margin-top: 20px;">
                <a href="{{ url('/admin/contacts/' . $contact->id) }}" 
                   style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
                    View in Admin Panel
                </a>
            </p>
        </div>
        
        <div class="footer">
            <p>This email was sent from {{ config('app.name') }} contact form.</p>
        </div>
    </div>
</body>
</html>