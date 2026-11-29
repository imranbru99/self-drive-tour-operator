@extends('layouts.app')

@section('title', 'Mileledger Self-Drive')
@section('meta_description', 'Denver self-drive tours with itinerary boards, rental windows, and scenic holds on one chart - not a PDF that loses the next timed entry.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Mileledger<br>Self-Drive</h1>
        <p>Denver self-drive tours with itinerary boards, rental windows, and scenic holds on one chart - not a PDF that loses the next timed entry.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a self-drive tour</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse route services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Mileledger provides route briefs, rental-match desks, scenic stacks, kit routing, lodging logistics, and tour-week support across Denver self-drive corridors.</p>
        <div class="grid-3">
            @foreach([
                ['route-brief','Route Brief','Dates and miles captured first.','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
                ['rental-match-desk','Rental Match Desk','Vehicle notes before tickets.','https://images.unsplash.com/photo-1485291571150-772bcfc10da5?auto=format&fit=crop&w=1600&q=80'],
                ['scenic-stack','Scenic Stack','Stops through last overlook.','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver travelers choose Mileledger</h2>
        <p class="lede">A self-drive tour operator that treats route briefs, rental desks, and scenic logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Itinerary boards that stick</h3>
                <p>Stops and rental notes live with the tour.</p>
            </div>
            <div class="panel">
                <h3>Rental windows that do not drift</h3>
                <p>Scenic holds sit beside lodging maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run self-drive ops</h3>
                <p>Tours, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Mileledger ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>47</strong> Self-drive tours in pipeline</div>
                    <div class="metric"><strong>$510k</strong> Booking pipeline</div>
                    <div class="metric"><strong>18</strong> Open brief slots</div>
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
