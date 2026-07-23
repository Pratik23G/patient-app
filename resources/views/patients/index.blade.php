<!DOCTYPE html>
<html>
<head><title>Patients</title></head>
<body>
    <h1>Patients</h1>
    @hasanyrole('admin|doctor')
        <a href="{{ route('patients.create') }}">Add New Patient</a>
    @endhasanyrole

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8">
        <tr>
            <th>Name</th><th>DOB</th><th>Diagnosis</th><th>Doctor</th><th>Actions</th>
        </tr>
        @foreach($patients as $patient)
        <tr>
            <td>{{ $patient->name }}</td>
            <td>{{ $patient->dob }}</td>
            <td>{{ $patient->diagnosis }}</td>
            <td>{{ $patient->assigned_doctor }}</td>
            <td>
                <a href="{{ route('patients.show', $patient) }}">View</a>
                @hasanyrole('admin|doctor')
                    | <a href="{{ route('patients.edit', $patient) }}">Edit</a>
                @endhasanyrole
                @role('admin')
                    | <form action="{{ route('patients.destroy', $patient) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                @endrole
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>