@extends('layouts.app')

@section('title', 'Taskbond Service Dogs')
@section('meta_description', 'Task training, public access coaching, and handler education for Wisconsin teams — progress logs and gear kits tracked from foundation to readiness reviews.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Taskbond<br>Service Dogs</h1>
        <p>Task training, public access coaching, and handler education for Wisconsin teams — progress logs and gear kits tracked from foundation to readiness reviews.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a team intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View training programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Taskbond provides foundation manners, medical alert task work, mobility assist training, public access coaching, owner-trainer mentoring, and readiness review days across South Central Wisconsin.</p>
        <div class="grid-3">
            @foreach([
                ['foundation-manners','Foundation Manners','Focus and impulse control for task dogs.','https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=1600&q=80'],
                ['medical-alert-tasks','Medical Alert Tasks','Alert protocols with recovery plans.','https://images.unsplash.com/photo-1530281700549-e82e7bf110d6?auto=format&fit=crop&w=1600&q=80'],
                ['public-access','Public Access Coaching','Real-route practice with advocacy scripts.','https://images.unsplash.com/photo-1477884213360-7e9d7dcc1e48?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why handlers choose Taskbond</h2>
        <p class="lede">Service work that respects disability needs and dog welfare — clear task criteria, honest timelines, and public access practice that is not theater.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Task criteria first</h3>
                <p>We define measurable task goals before public access so teams train the job, not vibes.</p>
            </div>
            <div class="panel">
                <h3>Handler education</h3>
                <p>Handlers learn cue timing, relief plans, and advocacy scripts that travel with the team.</p>
            </div>
            <div class="panel">
                <h3>ERP-run programs</h3>
                <p>Sessions, gear, invoices, and readiness notes stay visible for staff and clients.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Taskbond ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Active teams</div>
                    <div class="metric"><strong>$128k</strong> Pipeline</div>
                    <div class="metric"><strong>34</strong> Gear kits</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
