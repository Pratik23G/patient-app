<!DOCTYPE html>
<html>
<head><title>Patient Details</title></head>
<body>
    <h1>{{ $patient->name }}</h1>
    <p><strong>DOB:</strong> {{ $patient->dob }}</p>
    <p><strong>Diagnosis:</strong> {{ $patient->diagnosis }}</p>
    <p><strong>Doctor:</strong> {{ $patient->assigned_doctor }}</p>

    <a href="{{ route('patients.edit', $patient) }}">Edit</a> |
    <a href="{{ route('patients.index') }}">Back</a>
</body>
</html>