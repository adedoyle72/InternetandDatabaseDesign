<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact Message</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">

    <h2 style="margin-bottom: 10px;">New Message About Your Project</h2>

    <p><strong>Project:</strong> {{ $project->title }}</p>

    <p><strong>From:</strong> {{ $senderName }}</p>
    <p><strong>Email:</strong> {{ $senderEmail }}</p>

    <hr>

    <p><strong>Message:</strong></p>
    <p>{{ $senderMessage }}</p>

    <hr>

    <p style="font-size: 12px; color: #666;">
        This message was sent via the Software Project Management platform.
    </p>

</body>
</html>
