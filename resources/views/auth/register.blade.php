{{-- 🚨 Pointing to your actual working layout 🚨 --}}
@extends('components.mylayouts.layout-default')

@section('content')
{{-- Hero Header to match Home/Shop --}}
<div class="hero-wrap hero-bread" style="background: var(--luxury-teal); padding: 4em 0;">
    <div class="container text-center">
        <h1 style="color: white !important; font-weight: 800;">Join ElderEase TT</h1>
        <p style="color: var(--luxury-gold); font-weight: 600; text-transform: uppercase;">Professional Caregiver Registration</p>
    </div>
</div>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 ftco-animate">
            <div class="card shadow-lg border-0" style="border-radius: 15px;">
                <div class="card-header text-white text-center py-3" style="background-color: var(--luxury-teal); border-radius: 15px 15px 0 0;">
                    <h4 class="mb-0">Caregiver Account Details</h4>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: var(--luxury-teal);">First Name</label>
                                <input type="text" name="Firstname" class="form-control @error('Firstname') is-invalid @enderror" value="{{ old('Firstname') }}" required style="border-radius: 8px;">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: var(--luxury-teal);">Last Name</label>
                                <input type="text" name="Lastname" class="form-control @error('Lastname') is-invalid @enderror" value="{{ old('Lastname') }}" required style="border-radius: 8px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: var(--luxury-teal);">Email Address</label>
                            <input type="email" name="Email_Address" class="form-control @error('Email_Address') is-invalid @enderror" value="{{ old('Email_Address') }}" required style="border-radius: 8px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: var(--luxury-teal);">Contact Number</label>
                            <input type="text" name="Contact_Number" class="form-control" placeholder="+1 (868) ..." required style="border-radius: 8px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" style="color: var(--luxury-teal);">Home Address</label>
                            <textarea name="Home_Address" class="form-control" rows="2" required style="border-radius: 8px;"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: var(--luxury-teal);">Relationship to Patient</label>
                                <select name="Relationship_To_Patient" class="form-control" required style="border-radius: 8px; height: 50px !important;">
                                    <option value="Daughter">Daughter</option>
                                    <option value="Son">Son</option>
                                    <option value="Spouse">Spouse</option>
                                    <option value="Professional Nurse">Professional Nurse</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" style="color: var(--luxury-teal);">Patient Setting</label>
                                <select id="Patient_Setting" name="Patient_Setting" class="form-control" required style="border-radius: 8px; height: 50px !important;">
                                    <option value="Residential">Residential</option>
                                    <option value="Elderly Home">Elderly Home</option>
                                </select>
                            </div>
                        </div>

                        {{-- Hidden Details Section --}}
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
                                <label class="form-label fw-bold" style="color: var(--luxury-teal);">Password</label>
                                <input type="password" name="password" class="form-control" required style="border-radius: 8px;">
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold" style="color: var(--luxury-teal);">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required style="border-radius: 8px;">
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-3 fw-bold" style="background-color: var(--luxury-teal) !important; border-radius: 8px; width: 100%;">
                                Create My Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Keep your dynamic form script --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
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
});
</script>
@endsection
