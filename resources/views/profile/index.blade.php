@extends('components.mylayouts.layout-default')

@section('title', 'My Profile - ElderEaseTT')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>My Profile</h1>
        <p>Manage your ElderEaseTT caregiver account</p>
    </div>
</div>

<div class="container my-5">
    <div class="row">

        <div class="col-lg-4 mb-4">
            <div class="ee-profile-card">
                
                <h4>{{ $user->Firstname }} {{ $user->Lastname }}</h4>
                <p>{{ $user->Email_Address }}</p>

                <div class="ee-profile-points">
                    <span>Current Loyalty Points</span>
                    <strong>{{ $user->Current_Loyalty_Points ?? 0 }}</strong>
                </div>

                <div class="ee-profile-status">
                    Account Status:
                    <strong>{{ $user->Account_Status ?? 'Active' }}</strong>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="ee-form-card">
                <h3>Account Information</h3>
                <p class="text-muted mb-4">Update your personal and caregiver details below.</p>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>First Name</label>
                            <input type="text" name="Firstname"
                                class="form-control @error('Firstname') is-invalid @enderror"
                                value="{{ old('Firstname', $user->Firstname) }}" required>

                            @error('Firstname')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Last Name</label>
                            <input type="text" name="Lastname"
                                class="form-control @error('Lastname') is-invalid @enderror"
                                value="{{ old('Lastname', $user->Lastname) }}" required>

                            @error('Lastname')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Email Address</label>
                        <input type="email" name="Email_Address"
                            class="form-control @error('Email_Address') is-invalid @enderror"
                            value="{{ old('Email_Address', $user->Email_Address) }}" required>

                        @error('Email_Address')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Contact Number</label>
                        <input type="text" name="Contact_Number"
                            class="form-control @error('Contact_Number') is-invalid @enderror"
                            value="{{ old('Contact_Number', $user->Contact_Number) }}" required>

                        @error('Contact_Number')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Home Address</label>
                        <textarea name="Home_Address" rows="3"
                            class="form-control @error('Home_Address') is-invalid @enderror"
                            required>{{ old('Home_Address', $user->Home_Address) }}</textarea>

                        @error('Home_Address')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Relationship to Patient</label>
                            <select name="Relationship_To_Patient" class="form-control" required>
                                @php
                                    $relationships = ['Daughter', 'Son', 'Spouse', 'Professional Nurse', 'Other'];
                                    $selectedRelationship = old('Relationship_To_Patient', $user->Relationship_To_Patient);
                                @endphp

                                @foreach ($relationships as $relationship)
                                    <option value="{{ $relationship }}" {{ $selectedRelationship == $relationship ? 'selected' : '' }}>
                                        {{ $relationship }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Patient Setting</label>
                            <select id="Patient_Setting" name="Patient_Setting" class="form-control" required>
                                @php
                                    $selectedSetting = old('Patient_Setting', $user->Patient_Setting);
                                @endphp

                                <option value="Residential" {{ $selectedSetting == 'Residential' ? 'selected' : '' }}>
                                    Residential
                                </option>

                                <option value="Elderly Home" {{ $selectedSetting == 'Elderly Home' ? 'selected' : '' }}>
                                    Elderly Home
                                </option>
                            </select>
                        </div>
                    </div>

                    <div id="ElderlyHomeDetails" class="ee-elderly-home-box mb-4">
                        <h5>Elderly Home Details</h5>

                        <div class="mb-3">
                            <label>Name of Elderly Home</label>
                            <input type="text" name="Home_Name" id="Home_Name"
                                class="form-control @error('Home_Name') is-invalid @enderror"
                                value="{{ old('Home_Name', $user->Home_Name) }}">

                            @error('Home_Name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label>Home Location</label>
                            <input type="text" name="Home_Location" id="Home_Location"
                                class="form-control @error('Home_Location') is-invalid @enderror"
                                value="{{ old('Home_Location', $user->Home_Location) }}">

                            @error('Home_Location')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <hr>

                    <h4 class="mt-4">Change Password</h4>
                    <p class="text-muted">Leave this blank if you do not want to change your password.</p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>New Password</label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror">

                            @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label>Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary px-5 py-3">
                        Update Profile
                    </button>

                </form>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const setting = document.getElementById('Patient_Setting');
    const details = document.getElementById('ElderlyHomeDetails');
    const homeName = document.getElementById('Home_Name');
    const homeLocation = document.getElementById('Home_Location');

    function toggleElderlyHomeDetails() {
        if (setting.value === 'Elderly Home') {
            details.style.display = 'block';
            homeName.required = true;
            homeLocation.required = true;
        } else {
            details.style.display = 'none';
            homeName.required = false;
            homeLocation.required = false;
        }
    }

    toggleElderlyHomeDetails();
    setting.addEventListener('change', toggleElderlyHomeDetails);
});
</script>

@endsection
