<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>Thank you for applying!</h2>

<p>Hi {{ $application->name }},</p>

<p>You have successfully applied for the job:</p>
<ul>
    <li><strong>Title:</strong> {{ $job->title }}</li>
    <li><strong>Location:</strong> {{ $job->location }}</li>
    <li><strong>Salary:</strong> {{ $job->salary }}</li>
</ul>

<p>We have sent your application to the employer. They will review it and contact you if shortlisted.</p>

<p><strong>Applied On:</strong> {{ $application->applied_date }}</p>
<p><strong>Your CV:</strong> {{ $application->cv }}</p>

<br>
<p>Best of luck! 🎉</p>

    





</body>
</html>