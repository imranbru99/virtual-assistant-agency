@extends('layouts.app')

@section('title', 'Relaydesk Assistants')
@section('meta_description', 'Austin VA agency for inbox triage, calendar ops, and research pods — hours, SOPs, and client briefs tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Relaydesk<br>Assistants</h1>
        <p>Austin VA agency for inbox triage, calendar ops, and research pods — hours, SOPs, and client briefs tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a VA match</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See assistant services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Relaydesk offers inbox triage, calendar ops, research briefs, light bookkeeping support, travel desks, and surge coverage for Austin and remote US teams.</p>
        <div class="grid-3">
            @foreach([
                ['inbox-triage','Inbox Triage','Priority sorting and drafts.','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['calendar-ops','Calendar Ops','Scheduling with buffer rules.','https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80'],
                ['research-briefs','Research Briefs','Digests founders actually read.','https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin founders choose Relaydesk</h2>
        <p class="lede">An agency that staffs pods with SOPs and hour tracking — not random freelancers who disappear mid-sprint.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Matched pods</h3>
                <p>Assistants are paired to skill lanes: inbox, calendar, research, ops.</p>
            </div>
            <div class="panel">
                <h3>SOP libraries</h3>
                <p>Client playbooks live on the engagement so coverage survives vacations.</p>
            </div>
            <div class="panel">
                <h3>ERP hour boards</h3>
                <p>Retainers, overages, and invoices stay attached to the same client job.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Relaydesk ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>58</strong> Active pods</div>
                    <div class="metric"><strong>$112k</strong> Retainer pipeline</div>
                    <div class="metric"><strong>14</strong> Hours due</div>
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
