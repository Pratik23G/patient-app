<!DOCTYPE html>
<html>
<head><title>Edit Patient</title></head>
<body>
    <h1>Edit Patient</h1>
    <form action="{{ route('patients.update', $patient) }}" method="POST">
        @csrf
        @method('PUT') <!-- HTML forms only support GET/POST, this tells Laravel it's a PUT -->

        <label>Name: <input type="text" name="name" value="{{ $patient->name }}" required></label><br><br>
        <label>Date of Birth: <input type="date" name="dob" value="{{ $patient->dob }}" required></label><br><br>
        <label>Diagnosis: <textarea name="diagnosis" required>{{ $patient->diagnosis }}</textarea></label><br><br>
        <label>Assigned Doctor: <input type="text" name="assigned_doctor" value="{{ $patient->assigned_doctor }}" required></label><br><br>

        <button type="submit">Update Patient</button>
    </form>
    <a href="{{ route('patients.index') }}">Back</a>
</body>
</html>