<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reply to Your Contact Form</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #28a745; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; background: #f8f9fa; }
        .original-message { background: #e9ecef; padding: 15px; margin: 20px 0; border-left: 4px solid #6c757d; }
        .reply-message { background: white; padding: 20px; margin: 20px 0; border-left: 4px solid #28a745; }
        .footer { text-align: center; padding: 20px; color: #6c757d; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Thank you for contacting us!</h1>
        </div>
        
        <div class="content">
            <p>Dear {{ $contact->name }},</p>
            
            <div class="reply-message">
                {!! nl2br(e($replyMessage)) !!}
            </div>
            
            <div class="original-message">
                <h4>Your Original Message:</h4>
                <p><strong>Subject:</strong> {{ $contact->subject ?? 'No subject' }}</p>
                <p><strong>Message:</strong></p>
                <p>{{ $contact->message }}</p>
                <p><strong>Sent:</strong> {{ $contact->created_at->format('M d, Y H:i A') }}</p>
            </div>
            
            <p>If you have any further questions, please don't hesitate to contact us.</p>
            
            <p>Best regards,<br>
            {{ config('app.name') }} Team</p>
        </div>
        
        <div class="footer">
            <p>This email was sent from {{ config('app.name') }}.</p>
        </div>
    </div>
</body>
</html>