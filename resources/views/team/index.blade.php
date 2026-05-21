@extends('layouts.app')

@section('title', 'Tim Kami - VERONIKA Fashion')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-users"></i> Tim Kami</h1>
    <p>Kenali tim profesional di balik VERONIKA Fashion</p>
</div>

<div style="max-width: 1200px;">
    <div style="text-align: center; margin-bottom: 3rem;">
        <h2 style="font-size: 2rem; color: #1f2937; margin-bottom: 1rem;">Tim Produksi VERONIKA Fashion</h2>
        <p style="color: var(--secondary); font-size: 1.05rem; max-width: 600px; margin: 0 auto;">
            Kami adalah tim yang berdedikasi untuk memberikan pelayanan terbaik kepada setiap pelanggan VERONIKA Fashion
        </p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
        @foreach($team as $member)
            <div class="card" style="text-align: center; transition: all 0.3s; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden;">
                <div class="card-body">
                    @if($member->image && file_exists(public_path('gambar/' . $member->image)))
                        <img src="/gambar/{{ $member->image }}" alt="{{ $member->name }}" 
                            style="width: 120px; height: 120px; border-radius: 50%; margin: 0 auto 1.5rem; object-fit: cover; border: 4px solid var(--primary);">
                    @else
                        <div style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--primary) 0%, #ec4899 100%); border-radius: 50%; margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: white;">
                            <i class="fas {{ $member->icon }}"></i>
                        </div>
                    @endif
                    <h3 style="color: #1f2937; margin: 0 0 0.5rem 0; font-size: 1.2rem;">{{ $member->name }}</h3>
                    <div style="display: inline-block; background: var(--primary); color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.9rem; margin-bottom: 1rem;">
                        {{ $member->position }}
                    </div>
                    <p style="color: var(--secondary); margin: 1rem 0; line-height: 1.6;">
                        {{ $member->description }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
