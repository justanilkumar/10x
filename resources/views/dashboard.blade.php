@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div style="max-width: 900px; margin: 0 auto; padding-top: 2rem;">
    @if(session('error'))
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); color: #ef4444; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center; font-weight: 500;">
            <i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}
        </div>
    @endif

    <div class="glass-panel" style="padding: 3rem; text-align: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem; background: linear-gradient(135deg, #fff, var(--text-muted)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            Welcome back, {{ auth()->user()->name }}!
        </h1>
        <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 2rem;">
            Track your progress across the courses and claim your official 10X Developer Certificates.
        </p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 2rem; text-align: left;">
            @php
                $languages = [
                    'cpp' => ['name' => 'C++', 'route' => 'cpp', 'color' => 'var(--color-cpp)'],
                    'java' => ['name' => 'Java', 'route' => 'java', 'color' => 'var(--color-java)'],
                    'c' => ['name' => 'C', 'route' => 'c', 'color' => 'var(--color-c)'],
                    'php' => ['name' => 'PHP', 'route' => 'php', 'color' => 'var(--color-php)'],
                    'html' => ['name' => 'HTML', 'route' => 'html', 'color' => 'var(--color-html)'],
                    'css' => ['name' => 'CSS', 'route' => 'css', 'color' => 'var(--color-css)'],
                    'js' => ['name' => 'JavaScript', 'route' => 'js', 'color' => 'var(--color-js)'],
                ];
            @endphp

            @foreach($languages as $key => $lang)
                @php
                    $stats = $progressStats[$key] ?? ['percentage' => 0, 'completed' => 0, 'total' => 0, 'is_certified' => false];
                @endphp
                <div class="glass-panel" style="padding: 1.5rem; position: relative; border-color: {{ $stats['is_certified'] ? '#d4af37' : 'var(--glass-border)' }}; transition: var(--transition-smooth); display: flex; flex-direction: column; justify-content: space-between;">
                    @if($stats['is_certified'])
                        <div style="position: absolute; top: -10px; right: 15px; background: #d4af37; color: #0b0d10; font-size: 0.7rem; font-weight: 800; padding: 0.15rem 0.5rem; border-radius: 10px; text-transform: uppercase; letter-spacing: 0.5px; box-shadow: 0 4px 10px rgba(212, 175, 55, 0.4);">
                            <i class="fa-solid fa-certificate"></i> Certified
                        </div>
                    @endif

                    <div>
                        <h3 style="color: {{ $lang['color'] }}; margin-bottom: 0.5rem; font-size: 1.2rem; font-weight: 600;">
                            {{ $lang['name'] }}
                        </h3>
                        <div style="font-size: 0.85rem; color: var(--text-muted); display: flex; justify-content: space-between;">
                            <span>Progress</span>
                            <span>{{ $stats['percentage'] }}%</span>
                        </div>

                        <!-- Elegant visual progress bar -->
                        <div style="background: rgba(255, 255, 255, 0.05); border-radius: 4px; height: 8px; margin: 0.5rem 0 1rem 0; overflow: hidden; position: relative;">
                            <div style="background: {{ $lang['color'] }}; width: {{ $stats['percentage'] }}%; height: 100%; border-radius: 4px; transition: width 0.5s ease-out; box-shadow: 0 0 8px {{ $lang['color'] }}"></div>
                        </div>

                        <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                            <i class="fa-regular fa-square-check"></i> {{ $stats['completed'] }} of {{ $stats['total'] }} lessons completed
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <a href="{{ route($lang['route']) }}" class="btn-primary" style="padding: 0.6rem; border-radius: 8px; text-align: center; font-size: 0.85rem; background: {{ $lang['color'] }}; color: {{ $key === 'js' || $key === 'c' ? '#0b0d10' : '#fff' }}; box-shadow: none;">
                            <i class="fa-solid fa-play"></i> {{ $stats['percentage'] > 0 ? 'Resume Course' : 'Start Learning' }}
                        </a>

                        @if($stats['is_certified'])
                            <a href="{{ route('certificate.show', ['language' => $key]) }}" class="glass-panel" style="padding: 0.6rem; border-radius: 8px; text-align: center; font-size: 0.85rem; font-weight: 700; color: #d4af37; border-color: #d4af37; background: rgba(212, 175, 55, 0.05); text-decoration: none; transition: var(--transition-smooth); display: flex; align-items: center; justify-content: center; gap: 0.4rem;">
                                <i class="fa-solid fa-award"></i> Claim 10X Certificate
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
