<!DOCTYPE html>
<html>
<head><title>Add Patient</title></head>
<body>
    <h1>Add Patient</h1>
    <form action="{{ route('patients.store') }}" method="POST">
        @csrf <!-- Laravel security token, required on every form -->

        <label>Name: <input type="text" name="name" required></label><br><br>
        <label>Date of Birth: <input type="date" name="dob" required></label><br><br>
        <label>Diagnosis: <textarea name="diagnosis" required></textarea></label><br><br>
        <label>Assigned Doctor: <input type="text" name="assigned_doctor" required></label><br><br>

        <button type="submit">Save Patient</button>
    </form>
    <a href="{{ route('patients.index') }}">Back</a>
</body>
</html>