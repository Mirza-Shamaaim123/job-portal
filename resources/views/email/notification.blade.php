<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h2>New Job Application Received!</h2>

<h3>Job Details:</h3>
<ul>
    <li><strong>Title:</strong> {{ $job->title }}</li>
    <li><strong>Location:</strong> {{ $job->location }}</li>
    <li><strong>Type:</strong> {{ $job->jobType->name }}</li>
    <li><strong>Salary:</strong> {{ $job->salary }}</li>
    <li><strong>Vacancy:</strong> {{ $job->vacancy }}</li>
    <li><strong>Posted On:</strong> {{ $job->created_at->format('d M, Y') }}</li>
</ul>

<h3>Applicant Details:</h3>
<ul>
    <li><strong>Name:</strong> {{ $application->name }}</li>
    <li><strong>Email:</strong> {{ $application->email }}</li>
    <li><strong>Applied On:</strong> {{ $application->applied_date }}</li>
    <li><strong>CV:</strong> {{ $application->cv }}</li>
</ul>

</body>
</html>