@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-0">
                <div class="card-header text-white text-center py-3" style="background-color: #008080;">
                    <h4 class="mb-0">ElderEaseTT Caregiver Registration</h4>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">First Name</label>
                                <input type="text" name="Firstname" class="form-control @error('Firstname') is-invalid @enderror" value="{{ old('Firstname') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Last Name</label>
                                <input type="text" name="Lastname" class="form-control @error('Lastname') is-invalid @enderror" value="{{ old('Lastname') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email Address</label>
                            <input type="email" name="Email_Address" class="form-control @error('Email_Address') is-invalid @enderror" value="{{ old('Email_Address') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Contact Number</label>
                            <input type="text" name="Contact_Number" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Home Address</label>
                            <textarea name="Home_Address" class="form-control" rows="2" required></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Relationship to Patient</label>
                                <select name="Relationship_To_Patient" class="form-select" required>
                                    <option value="Daughter">Daughter</option>
                                    <option value="Son">Son</option>
                                    <option value="Spouse">Spouse</option>
                                    <option value="Professional Nurse">Professional Nurse</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Patient Setting</label>
                                <select id="Patient_Setting" name="Patient_Setting" class="form-select" required>
                                    <option value="Residential">Residential</option>
                                    <option value="Elderly Home">Elderly Home</option>
                                </select>
                            </div>
                        </div>

                        <div id="ElderlyHomeDetails" style="display: none;" class="p-3 mb-3 border rounded bg-light">
                            <div class="mb-2">
                                <label class="form-label small fw-bold">Name of Elderly Home</label>
                                <input type="text" name="Home_Name" id="Home_Name" class="form-control">
                            </div>
                            <div>
                                <label class="form-label small fw-bold">Home Location</label>
                                <input type="text" name="Home_Location" id="Home_Location" class="form-control">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn text-white py-2 fw-bold" style="background-color: #008080;">
                                Register Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('Patient_Setting').addEventListener('change', function () {
    const details = document.getElementById('ElderlyHomeDetails');
    const nameInput = document.getElementById('Home_Name');
    const locInput = document.getElementById('Home_Location');

    if (this.value === 'Elderly Home') {
        details.style.display = 'block';
        nameInput.required = true;
        locInput.required = true;
    } else {
        details.style.display = 'none';
        nameInput.required = false;
        locInput.required = false;
    }
});
</script>
@endsection
