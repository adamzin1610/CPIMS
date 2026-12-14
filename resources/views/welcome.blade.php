
@extends('layouts.app')

@section('title', 'Home | C-PIMS')

@section('content')

<style>
    .hero {
        background: linear-gradient(135deg, #173b57, #287a70);
        color: white;
        padding: 85px 8%;
        text-align: left;
    }

    .hero-content {
        max-width: 850px;
        margin: auto;
    }

    .hero h1 {
        font-size: 42px;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .hero p {
        font-size: 17px;
        line-height: 1.8;
        margin-bottom: 30px;
        color: #e5f0f2;
    }

    .hero-button {
        display: inline-block;
        background: #ffffff;
        color: #173b57;
        text-decoration: none;
        padding: 13px 23px;
        border-radius: 6px;
        font-weight: bold;
    }

    .hero-button:hover {
        background: #dceee9;
    }

    .features {
        max-width: 1100px;
        width: 90%;
        margin: 45px auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 22px;
    }

    .feature {
        background: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    }

    .feature h3 {
        color: #173b57;
        margin-bottom: 12px;
    }

    .feature p {
        color: #61717d;
        line-height: 1.7;
        font-size: 14px;
    }

    .section-heading {
        text-align: center;
        margin-top: 45px;
        color: #173b57;
    }
</style>

<section class="hero">
    <div class="hero-content">
        <h1>
            Construction Project Issue & Progress Management System
        </h1>

        <p>
            C-PIMS provides a centralised platform to report construction
            site issues, assign corrective tasks, monitor project progress
            and manage issue resolution.
        </p>

        @auth
            <a href="{{ route('dashboard') }}" class="hero-button">
                Go to Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="hero-button">
                Login to System
            </a>
        @endauth
    </div>
</section>

<h2 class="section-heading">System Features</h2>

<section class="features">

    <div class="feature">
        <h3>Project Management</h3>
        <p>
            Organise construction projects and manage project information
            from one central location.
        </p>
    </div>

    <div class="feature">
        <h3>Issue Reporting</h3>
        <p>
            Record construction defects and site issues with descriptions,
            severity levels and location references.
        </p>
    </div>

    <div class="feature">
        <h3>Task Assignment</h3>
        <p>
            Assign corrective work to contractors and monitor task deadlines
            and completion status.
        </p>
    </div>

    <div class="feature">
        <h3>Progress Monitoring</h3>
        <p>
            Track issue progress and review completed corrective work
            before closing reported issues.
        </p>
    </div>

</section>

@endsection
