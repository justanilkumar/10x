@extends('layouts.app')
@section('title', 'Master the Core of Programming')

@section('content')
<div class="welcome-container">
    <!-- 1. Hero Section -->
    <section class="welcome-hero">
        <div class="hero-left">
            <div class="hero-pill">
                <span style="display: inline-block; width: 8px; height: 8px; background: #22c55e; border-radius: 50%; box-shadow: 0 0 8px #22c55e; animation: pulseGlow 2s infinite;"></span>
                Join 100K+ enrolled students today
            </div>
            <h1 class="hero-title-main">Master the Core<br>of Programming</h1>
            <p class="hero-subtitle-main">
                Dive into comprehensive tutorials for the most foundational and powerful programming languages. Build your skills from basic syntax to advanced algorithms with built-in compilers.
            </p>
            <div class="hero-btn-group">
                <a href="#courses" class="btn-explore">
                    Explore Courses <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="#compiler-section" class="btn-secondary-glass">
                    Learn More
                </a>
            </div>
        </div>

        <div class="hero-right-container">
            <div class="frame-layer-bg"></div>
            <div class="frame-layer-bg-2"></div>
            <div class="frame-main">
                <img src="{{ asset('images/hero_dev.png') }}" alt="10X Developer Illustration">
                
                <!-- Floating Brackets Tags -->
                <div class="floating-tag" style="top: -15px; left: -20px;">
                    <span style="color: #ef4444;"><i class="fa-solid fa-code"></i></span> &lt;cpp&gt;
                </div>
                <div class="floating-tag" style="top: 20%; right: -25px;">
                    <span style="color: #f97316;"><i class="fa-brands fa-java"></i></span> Java
                </div>
                <div class="floating-tag" style="bottom: 10px; left: -30px;">
                    <span style="color: #f7df1e;"><i class="fa-brands fa-js"></i></span> JavaScript
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Stats Banner -->
    <section class="stats-banner">
        <div class="stat-item">
            <div class="stat-val">100K+</div>
            <div class="stat-lbl">Active Students Enrolled</div>
        </div>
        <div class="stat-item">
            <div class="stat-val">10X</div>
            <div class="stat-lbl">Learning Performance Boost</div>
        </div>
        <div class="stat-item">
            <div class="stat-val">100%</div>
            <div class="stat-lbl">Free &amp; Open Source</div>
        </div>
    </section>

    <!-- 3. Featured Cohorts/Courses -->
    <section id="courses" style="padding: 4rem 0;">
        <h2 class="welcome-section-title">Featured Cohorts</h2>
        <p class="welcome-section-subtitle">Choose a language and start your journey to becoming a 10X developer</p>

        <div class="cohort-grid">
            <!-- C++ -->
            <div class="cohort-card">
                <div style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.08), rgba(239, 68, 68, 0.18)); border-bottom: 1px solid rgba(239, 68, 68, 0.15); height: 180px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <div style="position: absolute; width: 120px; height: 120px; background: rgba(239, 68, 68, 0.25); filter: blur(40px); top: 30px; left: 30px;"></div>
                    <div style="font-size: 4.5rem; color: #ef4444; filter: drop-shadow(0 0 15px rgba(239,68,68,0.4)); font-weight: 800; font-family: var(--font-mono);">&lt;C++&gt;</div>
                </div>
                <div class="cohort-body">
                    <div class="cohort-rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <span>4.9 (12,483 reviews)</span>
                    </div>
                    <h3>C++ Programming Cohort</h3>
                    <p>Master object-oriented design, methods, encapsulation, inheritance, and fast algorithmic workflows.</p>
                    <div class="cohort-footer">
                        <div class="cohort-price-container">
                            <div class="cohort-price-row">
                                <span class="cohort-price">Free</span>
                                <span class="cohort-original-price">₹4,999</span>
                            </div>
                            <span class="cohort-discount-badge" style="align-self: flex-start; margin-top: 2px;">100% off</span>
                        </div>
                        <a href="{{ route('cpp') }}" class="btn-cohort-view">Start Learning</a>
                    </div>
                </div>
            </div>

            <!-- Java -->
            <div class="cohort-card">
                <div style="background: linear-gradient(135deg, rgba(249, 115, 22, 0.08), rgba(249, 115, 22, 0.18)); border-bottom: 1px solid rgba(249, 115, 22, 0.15); height: 180px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <div style="position: absolute; width: 120px; height: 120px; background: rgba(249, 115, 22, 0.25); filter: blur(40px); top: 30px; left: 30px;"></div>
                    <div style="font-size: 4.5rem; color: #f97316; filter: drop-shadow(0 0 15px rgba(249,115,22,0.4)); font-weight: 800; font-family: var(--font-mono);"><i class="fa-brands fa-java"></i></div>
                </div>
                <div class="cohort-body">
                    <div class="cohort-rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <span>4.9 (15,102 reviews)</span>
                    </div>
                    <h3>Java Enterprise Cohort</h3>
                    <p>Build enterprise grade systems and learn dynamic backend APIs and architecture models.</p>
                    <div class="cohort-footer">
                        <div class="cohort-price-container">
                            <div class="cohort-price-row">
                                <span class="cohort-price">Free</span>
                                <span class="cohort-original-price">₹5,999</span>
                            </div>
                            <span class="cohort-discount-badge" style="align-self: flex-start; margin-top: 2px;">100% off</span>
                        </div>
                        <a href="{{ route('java') }}" class="btn-cohort-view">Start Learning</a>
                    </div>
                </div>
            </div>

            <!-- C -->
            <div class="cohort-card">
                <div style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.08), rgba(59, 130, 246, 0.18)); border-bottom: 1px solid rgba(59, 130, 246, 0.15); height: 180px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <div style="position: absolute; width: 120px; height: 120px; background: rgba(59, 130, 246, 0.25); filter: blur(40px); top: 30px; left: 30px;"></div>
                    <div style="font-size: 4.5rem; color: #3b82f6; filter: drop-shadow(0 0 15px rgba(59,130,246,0.4)); font-weight: 800; font-family: var(--font-mono);">&lt;C&gt;</div>
                </div>
                <div class="cohort-body">
                    <div class="cohort-rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                        <span>4.8 (8,941 reviews)</span>
                    </div>
                    <h3>C Systems Programming</h3>
                    <p>The core of computer science. Learn variables, syntax, structures, and low-level engineering.</p>
                    <div class="cohort-footer">
                        <div class="cohort-price-container">
                            <div class="cohort-price-row">
                                <span class="cohort-price">Free</span>
                                <span class="cohort-original-price">₹3,999</span>
                            </div>
                            <span class="cohort-discount-badge" style="align-self: flex-start; margin-top: 2px;">100% off</span>
                        </div>
                        <a href="{{ route('c') }}" class="btn-cohort-view">Start Learning</a>
                    </div>
                </div>
            </div>

            <!-- PHP -->
            <div class="cohort-card">
                <div style="background: linear-gradient(135deg, rgba(168, 85, 247, 0.08), rgba(168, 85, 247, 0.18)); border-bottom: 1px solid rgba(168, 85, 247, 0.15); height: 180px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <div style="position: absolute; width: 120px; height: 120px; background: rgba(168, 85, 247, 0.25); filter: blur(40px); top: 30px; left: 30px;"></div>
                    <div style="font-size: 4.5rem; color: #a855f7; filter: drop-shadow(0 0 15px rgba(168,85,247,0.4)); font-weight: 800; font-family: var(--font-mono);"><i class="fa-brands fa-php"></i></div>
                </div>
                <div class="cohort-body">
                    <div class="cohort-rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <span>4.9 (9,234 reviews)</span>
                    </div>
                    <h3>PHP Web Backend Cohort</h3>
                    <p>Build dynamic, server-side web backends, variables, comments, templates, and secure systems.</p>
                    <div class="cohort-footer">
                        <div class="cohort-price-container">
                            <div class="cohort-price-row">
                                <span class="cohort-price">Free</span>
                                <span class="cohort-original-price">₹4,499</span>
                            </div>
                            <span class="cohort-discount-badge" style="align-self: flex-start; margin-top: 2px;">100% off</span>
                        </div>
                        <a href="{{ route('php') }}" class="btn-cohort-view">Start Learning</a>
                    </div>
                </div>
            </div>

            <!-- HTML -->
            <div class="cohort-card">
                <div style="background: linear-gradient(135deg, rgba(227, 79, 38, 0.08), rgba(227, 79, 38, 0.18)); border-bottom: 1px solid rgba(227, 79, 38, 0.15); height: 180px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <div style="position: absolute; width: 120px; height: 120px; background: rgba(227, 79, 38, 0.25); filter: blur(40px); top: 30px; left: 30px;"></div>
                    <div style="font-size: 4.5rem; color: #E34F26; filter: drop-shadow(0 0 15px rgba(227,79,38,0.4)); font-weight: 800; font-family: var(--font-mono);"><i class="fa-brands fa-html5"></i></div>
                </div>
                <div class="cohort-body">
                    <div class="cohort-rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <span>4.9 (24,198 reviews)</span>
                    </div>
                    <h3>HTML Markup Essentials</h3>
                    <p>Build foundational structures for any web application with modern web semantic elements.</p>
                    <div class="cohort-footer">
                        <div class="cohort-price-container">
                            <div class="cohort-price-row">
                                <span class="cohort-price">Free</span>
                                <span class="cohort-original-price">₹2,999</span>
                            </div>
                            <span class="cohort-discount-badge" style="align-self: flex-start; margin-top: 2px;">100% off</span>
                        </div>
                        <a href="{{ route('html') }}" class="btn-cohort-view">Start Learning</a>
                    </div>
                </div>
            </div>

            <!-- CSS -->
            <div class="cohort-card">
                <div style="background: linear-gradient(135deg, rgba(21, 114, 182, 0.08), rgba(21, 114, 182, 0.18)); border-bottom: 1px solid rgba(21, 114, 182, 0.15); height: 180px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <div style="position: absolute; width: 120px; height: 120px; background: rgba(21, 114, 182, 0.25); filter: blur(40px); top: 30px; left: 30px;"></div>
                    <div style="font-size: 4.5rem; color: #1572B6; filter: drop-shadow(0 0 15px rgba(21,114,182,0.4)); font-weight: 800; font-family: var(--font-mono);"><i class="fa-brands fa-css3-alt"></i></div>
                </div>
                <div class="cohort-body">
                    <div class="cohort-rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <span>4.9 (18,482 reviews)</span>
                    </div>
                    <h3>CSS Styling Design</h3>
                    <p>Create visual masterpieces with grids, variables, media queries, selectors, colors, and keyframe animations.</p>
                    <div class="cohort-footer">
                        <div class="cohort-price-container">
                            <div class="cohort-price-row">
                                <span class="cohort-price">Free</span>
                                <span class="cohort-original-price">₹3,499</span>
                            </div>
                            <span class="cohort-discount-badge" style="align-self: flex-start; margin-top: 2px;">100% off</span>
                        </div>
                        <a href="{{ route('css') }}" class="btn-cohort-view">Start Learning</a>
                    </div>
                </div>
            </div>

            <!-- JavaScript -->
            <div class="cohort-card">
                <div style="background: linear-gradient(135deg, rgba(247, 223, 30, 0.08), rgba(247, 223, 30, 0.18)); border-bottom: 1px solid rgba(247, 223, 30, 0.15); height: 180px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                    <div style="position: absolute; width: 120px; height: 120px; background: rgba(247, 223, 30, 0.25); filter: blur(40px); top: 30px; left: 30px;"></div>
                    <div style="font-size: 4.5rem; color: #f7df1e; filter: drop-shadow(0 0 15px rgba(247,223,30,0.4)); font-weight: 800; font-family: var(--font-mono);"><i class="fa-brands fa-js"></i></div>
                </div>
                <div class="cohort-body">
                    <div class="cohort-rating">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <span>5.0 (31,489 reviews)</span>
                    </div>
                    <h3>JavaScript Logic Cohort</h3>
                    <p>Unleash the full logic of the web. Learn statements, objects, closures, async loops, and dynamic DOM flows.</p>
                    <div class="cohort-footer">
                        <div class="cohort-price-container">
                            <div class="cohort-price-row">
                                <span class="cohort-price">Free</span>
                                <span class="cohort-original-price">₹5,999</span>
                            </div>
                            <span class="cohort-discount-badge" style="align-self: flex-start; margin-top: 2px;">100% off</span>
                        </div>
                        <a href="{{ route('js') }}" class="btn-cohort-view">Start Learning</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. "Having doubts? Let's get in touch!" Doubt Panel -->
    <section id="contact-section" class="contact-doubt-panel">
        <div class="contact-left">
            <div class="globe-wrapper">
                <svg viewBox="0 0 400 400" width="320" height="320" style="display: block; margin: 0 auto; filter: drop-shadow(0 0 25px rgba(6,182,212,0.25));">
                    <!-- Globe boundary outline -->
                    <circle cx="200" cy="200" r="150" fill="none" stroke="rgba(6,182,212,0.15)" stroke-width="2" />
                    <!-- Globe grid parallels and meridians -->
                    <path d="M 50,200 A 150,150 0 0,0 350,200" fill="none" stroke="rgba(6,182,212,0.12)" stroke-width="1.5" />
                    <path d="M 50,200 A 150,75 0 0,0 350,200" fill="none" stroke="rgba(6,182,212,0.12)" stroke-width="1.5" />
                    <path d="M 50,200 A 150,150 0 0,1 350,200" fill="none" stroke="rgba(6,182,212,0.12)" stroke-width="1.5" />
                    <path d="M 50,200 A 150,75 0 0,1 350,200" fill="none" stroke="rgba(6,182,212,0.12)" stroke-width="1.5" />
                    
                    <path d="M 200,50 A 75,150 0 0,0 200,350" fill="none" stroke="rgba(6,182,212,0.12)" stroke-width="1.5" />
                    <path d="M 200,50 A 150,150 0 0,0 200,350" fill="none" stroke="rgba(6,182,212,0.12)" stroke-width="1.5" />
                    <path d="M 200,50 A 75,150 0 0,1 200,350" fill="none" stroke="rgba(6,182,212,0.12)" stroke-width="1.5" />
                    
                    <!-- Floating Nodes with Bracket labels -->
                    <g class="pulse-node" style="animation: pulseGlobe 3s infinite;">
                        <circle cx="120" cy="180" r="16" fill="rgba(6, 182, 212, 0.2)" stroke="#22d3ee" stroke-width="1.5" />
                        <text x="120" y="184" font-size="10" fill="white" font-weight="bold" text-anchor="middle">&lt;/&gt;</text>
                    </g>
                    <g class="pulse-node" style="animation: pulseGlobe 3s infinite 1s;">
                        <circle cx="280" cy="140" r="16" fill="rgba(6, 182, 212, 0.2)" stroke="#22d3ee" stroke-width="1.5" />
                        <text x="280" y="144" font-size="10" fill="white" font-weight="bold" text-anchor="middle">&lt;/&gt;</text>
                    </g>
                    <g class="pulse-node" style="animation: pulseGlobe 3s infinite 2s;">
                        <circle cx="210" cy="280" r="16" fill="rgba(6, 182, 212, 0.2)" stroke="#22d3ee" stroke-width="1.5" />
                        <text x="210" y="284" font-size="10" fill="white" font-weight="bold" text-anchor="middle">&lt;/&gt;</text>
                    </g>
                    <g class="pulse-node" style="animation: pulseGlobe 3s infinite 1.5s;">
                        <circle cx="150" cy="100" r="16" fill="rgba(6, 182, 212, 0.2)" stroke="#22d3ee" stroke-width="1.5" />
                        <text x="150" y="104" font-size="10" fill="white" font-weight="bold" text-anchor="middle">&lt;/&gt;</text>
                    </g>
                </svg>
                <style>
                    @keyframes pulseGlobe {
                        0% { transform: scale(1); filter: drop-shadow(0 0 2px rgba(6,182,212,0.4)); }
                        50% { transform: scale(1.08); filter: drop-shadow(0 0 12px rgba(6,182,212,0.8)); }
                        100% { transform: scale(1); filter: drop-shadow(0 0 2px rgba(6,182,212,0.4)); }
                    }
                    @keyframes pulseGlow {
                        0% { transform: scale(1); opacity: 0.6; }
                        50% { transform: scale(1.3); opacity: 1; }
                        100% { transform: scale(1); opacity: 0.6; }
                    }
                    .pulse-node {
                        transform-origin: center;
                    }
                </style>
            </div>
        </div>
        
        <div class="contact-right">
            <h2>Having doubts? Let's get in touch!</h2>
            <p style="margin-bottom: 20px;">Send us your queries and we'll get back to you soon.</p>
            
            @if (session('status'))
                <div style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.3); color: #22c55e; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #ef4444; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 0.95rem;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px; font-weight: 600;">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Please correct the errors below:</span>
                    </div>
                    <ul style="margin: 0; padding-left: 20px; font-size: 0.9rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.send') }}" class="contact-form-grid">
                @csrf
                <input type="text" name="name" class="contact-input" placeholder="Your name" value="{{ old('name') }}" required>
                <input type="email" name="email" class="contact-input" placeholder="Your email address" value="{{ old('email') }}" required>
                <input type="text" name="phone" class="contact-input" placeholder="Your contact number" value="{{ old('phone') }}" required>
                <textarea name="message" class="contact-input" placeholder="Type your query here..." style="min-height: 120px; resize: vertical;" required>{{ old('message') }}</textarea>
                
                <button type="submit" class="btn-contact-submit">Submit</button>
            </form>
        </div>
    </section>

    <!-- 5. Stunning Black Footer -->
    <footer class="custom-footer">
        <div class="footer-content">
            <div class="footer-logo-col">
                <a href="/" class="footer-logo">10X<span>Knowledge</span></a>
                <p style="color: #64748b; font-size: 0.9rem; line-height: 1.5; margin-top: 0.5rem; max-width: 280px;">
                    Deep foundational computer science tutorials built with dynamic code editors, tracking performance checklists, and certifiably 10X learning systems.
                </p>
                <div class="footer-copyright">
                    &copy; 2026 10X Knowledge. All rights reserved.
                </div>
            </div>

            <div class="footer-links-col">
                <h4 style="color: #fff; font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem;">Policies</h4>
                <a href="#">Terms &amp; Conditions</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Refund &amp; Cancellation</a>
            </div>

            <div class="footer-social-col">
                <h4 style="color: #fff; font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; align-self: flex-end;">Connect</h4>
                <div class="footer-social-row">
                    <a href="https://youtube.com" target="_blank" class="footer-social-icon"><i class="fa-brands fa-youtube"></i></a>
                    <a href="https://twitter.com" target="_blank" class="footer-social-icon"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="https://instagram.com" target="_blank" class="footer-social-icon"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://linkedin.com" target="_blank" class="footer-social-icon"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        
        <!-- Massive Watermark Background -->
        <div class="footer-watermark">10X KNOWLEDGE</div>
    </footer>
</div>

<style>
/* Adjust main content for clean header-to-footer fullbleed spacing */
.main-content {
    max-width: 100% !important;
    width: 100% !important;
    padding: 0 5% !important;
    overflow-x: hidden;
}
</style>
@endsection
