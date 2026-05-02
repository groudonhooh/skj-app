@extends('layouts.app')

@section('no-sidebar', true)

@section('content')
<div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center px-4">
    <div class="container">
        <div class="row align-items-center py-5 py-lg-5">
            
            <!-- Left Section -->
            <div class="col-lg-7 text-center text-lg-start mb-5 mb-lg-0">
                <h1 class="display-1 fw-bold text-primary mb-3" style="color: #1877f2 !important;">Sokaraja Form Manager</h1>
                <p class="h2 text-dark fw-normal leading-tight">
                    Sokaraja Form Manager helps you create dynamic forms and capture data effortlessly for your business.
                </p>
            </div>

            <!-- Right Section -->
            <div class="col-lg-5 d-flex justify-content-center justify-content-lg-end">
                <div class="w-100" style="max-width: 400px;">
                    <div class="card p-4 shadow-lg border-0">
                        <div class="card-body p-0">
                            <h2 class="h5 fw-semibold text-dark text-center mb-4">Quick Start</h2>
                            
                            <a href="{{ route('forms.create') }}" class="btn btn-primary w-100 py-3 fw-bold mb-3" style="background-color: #1877f2; border: none; font-size: 1.25rem;">
                                Create New Form
                            </a>
                            
                            <hr class="my-4">
                            
                            <div class="d-flex justify-content-center">
                                <a href="{{ route('forms.index') }}" class="btn btn-success px-4 py-3 fw-bold" style="background-color: #42b72a; border: none; font-size: 1.1rem;">
                                    View My Dashboard
                                </a>
                            </div>
                        </div>
                    </div>
                    <p class="mt-4 text-center text-lg-start text-muted" style="font-size: 0.9rem;">
                        <a href="#" class="text-dark fw-bold text-decoration-none hover-underline">Create a Page</a> for a celebrity, brand or business.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer mimicking FB style -->
    <footer class="container mt-auto py-5 text-muted" style="font-size: 0.75rem; max-width: 980px;">
        <div class="d-flex flex-wrap gap-3 mb-2 border-bottom pb-2">
            <span>English (UK)</span>
            <span>Bahasa Indonesia</span>
            <span>Basa Jawa</span>
            <span>Bahasa Melayu</span>
            <span>日本語</span>
            <span>Español</span>
            <span>Português (Brasil)</span>
            <span>Français (France)</span>
            <span>Deutsch</span>
            <span>Italiano</span>
            <span>العربية</span>
        </div>
        <div class="d-flex flex-wrap gap-x-3 gap-y-1">
            <span>Sign Up</span>
            <span>Log In</span>
            <span>Messenger</span>
            <span>Facebook Lite</span>
            <span>Video</span>
            <span>Places</span>
            <span>Games</span>
            <span>Marketplace</span>
            <span>Meta Pay</span>
            <span>Meta Store</span>
            <span>Meta Quest</span>
            <span>Instagram</span>
            <span>Threads</span>
            <span>Fundraisers</span>
            <span>Services</span>
            <span>Voting Information Centre</span>
            <span>Privacy Policy</span>
            <span>Privacy Centre</span>
            <span>Groups</span>
            <span>About</span>
            <span>Create ad</span>
            <span>Create Page</span>
            <span>Developers</span>
            <span>Careers</span>
            <span>Cookies</span>
            <span>AdChoices</span>
            <span>Terms</span>
            <span>Help</span>
            <span>Contact uploading and non-users</span>
        </div>
        <div class="mt-3">
            Meta © {{ date('Y') }}
        </div>
    </footer>
</div>

<style>
    .hover-underline:hover {
        text-decoration: underline !important;
    }
</style>
@endsection
