@extends('layouts.app')

@section('title', 'Emberdrill Fire Training')
@section('meta_description', 'Emberdrill connects fire training admissions, fire science degree tracks, live burn training labs, nfpa certification desk, campus housing & registrar, and continuing fire service education on one ERP — so transcripts, placements, and adviser notes stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Emberdrill<br>Fire Service Training Center</h1>
        <p>Emberdrill connects fire training admissions, fire science degree tracks, live burn training labs, nfpa certification desk, campus housing & registrar, and continuing fire service education on one ERP — so transcripts, placements, and adviser notes stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a fire service training center admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore fire service training center programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Emberdrill offers Fire Training Admissions, Fire Science Degree Tracks, Live Burn Training Labs, NFPA Certification Desk, Campus Housing & Registrar, and Continuing Fire Service Education pathways across Phoenix, Glendale, Tempe, Mesa, Scottsdale & Maricopa County.</p>
        <div class="grid-3">
            @foreach([
                ['fire-training-admissions','Fire Training Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1577960112166-9fdb376924bf?auto=format&fit=crop&w=1600&q=80'],
                ['fire-science-degree-tracks','Fire Science Degree Tracks','Degree maps advisers share.','https://images.unsplash.com/photo-1543906962893-b402678cf0ee?auto=format&fit=crop&w=1600&q=80'],
                ['live-burn-training-labs','Live Burn Training Labs','Live Burn Training Labs linked to one timeline.','https://images.unsplash.com/photo-1587732905352-7cfc4e11f9e3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Scottsdale students choose Emberdrill</h2>
        <p class="lede">A fire service training center that treats admissions, degree programs, specialty services, housing, and lifelong learning as one student record — not six disconnected offices.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with visible milestones</h3>
                <p>Application checklists and document queues post to the student portal before committee review.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to degree audits</h3>
                <p>Faculty advisers share the same program map registrars use for clearance.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready student services</h3>
                <p>Wellness, housing, and specialty desk notes reference one identity timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Emberdrill ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>3,420</strong> Enrolled students</div>
                    <div class="metric"><strong>$8.6M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>186</strong> Admissions in review</div>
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
