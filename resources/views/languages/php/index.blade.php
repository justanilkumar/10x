@extends('layouts.app')
@section('title', 'PHP Tutorial')

@section('sidebar')
    @auth
        <div class="glass-panel" style="padding: 1rem; margin-bottom: 1.5rem; font-size: 0.85rem; border-color: rgba(255,255,255,0.05);">
            <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 0.25rem;">
                <span style="color: var(--text-muted);">Progress</span>
                <span id="sidebarProgressPct" style="color: var(--color-php)">0%</span>
            </div>
            <div style="background: rgba(255, 255, 255, 0.05); border-radius: 4px; height: 6px; overflow: hidden; position: relative;">
                <div id="sidebarProgressBar" style="background: var(--color-php); width: 0%; height: 100%; border-radius: 4px; transition: width 0.3s ease;"></div>
            </div>
        </div>
    @endauth
    <h3>PHP Tutorial</h3>
    <ul>
        <li>
            <a href="#intro" class="sidebar-link {{ in_array('intro', $completedSections) ? 'completed' : '' }}" data-section="intro">
                <span>PHP Intro</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-php); display: {{ in_array('intro', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#syntax" class="sidebar-link {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax">
                <span>PHP Syntax</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-php); display: {{ in_array('syntax', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#comments" class="sidebar-link {{ in_array('comments', $completedSections) ? 'completed' : '' }}" data-section="comments">
                <span>PHP Comments</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-php); display: {{ in_array('comments', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#variables" class="sidebar-link {{ in_array('variables', $completedSections) ? 'completed' : '' }}" data-section="variables">
                <span>PHP Variables</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-php); display: {{ in_array('variables', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#echo" class="sidebar-link {{ in_array('echo', $completedSections) ? 'completed' : '' }}" data-section="echo">
                <span>PHP Echo / Print</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-php); display: {{ in_array('echo', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#datatypes" class="sidebar-link {{ in_array('datatypes', $completedSections) ? 'completed' : '' }}" data-section="datatypes">
                <span>PHP Data Types</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-php); display: {{ in_array('datatypes', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#strings" class="sidebar-link {{ in_array('strings', $completedSections) ? 'completed' : '' }}" data-section="strings">
                <span>PHP Strings</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-php); display: {{ in_array('strings', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
    </ul>
    <h3>Practice</h3>
    <ul>
        <li><a href="#compiler">Online Compiler</a></li>
    </ul>
@endsection

@section('content')
    <h1 id="intro" style="color: var(--color-php)">PHP Tutorial</h1>
    <p>PHP is a server scripting language, and a powerful tool for making dynamic and interactive Web pages.</p>
    <p>PHP is a widely-used, free, and efficient alternative to competitors such as Microsoft's ASP.</p>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('intro', $completedSections) ? 'completed' : '' }}" data-section="intro" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('intro', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('intro', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @else
            <a href="{{ route('login') }}" class="progress-toggle-btn" style="text-decoration: none; margin-left: 0;">
                <i class="fa-solid fa-lock"></i> Login to Track Progress
            </a>
        @endauth
    </div>

    <h2 id="syntax" style="margin-top: 2rem; margin-bottom: 1rem;">PHP Syntax</h2>
    <p>A PHP script is executed on the server, and the plain HTML result is sent back to the browser.</p>
    <pre class="code-block"><code>
&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;

&lt;h1&gt;My first PHP page&lt;/h1&gt;

&lt;?php
echo "Hello World!";
?&gt;

&lt;/body&gt;
&lt;/html&gt;
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=php+syntax+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax">
                <i class="fa-solid {{ in_array('syntax', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('syntax', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="comments" style="margin-top: 3rem;">PHP Comments</h2>
    <p>A comment in PHP code is a line that is not executed as a part of the program. Its only purpose is to be read by someone who is looking at the code.</p>
    <pre class="code-block"><code>
&lt;?php
// This is a single-line comment

# This is also a single-line comment

/*
This is a multiple-lines comment block
that spans over multiple
lines
*/
?&gt;
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('comments', $completedSections) ? 'completed' : '' }}" data-section="comments" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('comments', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('comments', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="variables" style="margin-top: 3rem;">PHP Variables</h2>
    <p>Variables are "containers" for storing information.</p>
    <p>In PHP, a variable starts with the <code>$</code> sign, followed by the name of the variable:</p>
    <pre class="code-block"><code>
&lt;?php
$txt = "Hello world!";
$x = 5;
$y = 10.5;

echo $txt;
echo "&lt;br&gt;";
echo $x;
echo "&lt;br&gt;";
echo $y;
?&gt;
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=php+variables+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('variables', $completedSections) ? 'completed' : '' }}" data-section="variables">
                <i class="fa-solid {{ in_array('variables', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('variables', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="echo" style="margin-top: 3rem;">PHP Echo and Print</h2>
    <p>There are some differences between <code>echo</code> and <code>print</code>:</p>
    <ul>
        <li><code>echo</code> has no return value while <code>print</code> has a return value of 1 so it can be used in expressions.</li>
        <li><code>echo</code> can take multiple parameters (although such usage is rare) while <code>print</code> can take one argument.</li>
        <li><code>echo</code> is marginally faster than <code>print</code>.</li>
    </ul>
    <pre class="code-block"><code>
&lt;?php
echo "&lt;h2&gt;PHP is Fun!&lt;/h2&gt;";
echo "Hello world!&lt;br&gt;";
echo "I'm about to learn PHP!&lt;br&gt;";
echo "This ", "string ", "was ", "made ", "with multiple parameters.";
?&gt;
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('echo', $completedSections) ? 'completed' : '' }}" data-section="echo" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('echo', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('echo', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="datatypes" style="margin-top: 3rem;">PHP Data Types</h2>
    <p>Variables can store data of different types, and different data types can do different things.</p>
    <p>PHP supports the following data types:</p>
    <ul>
        <li>String</li>
        <li>Integer</li>
        <li>Float (floating point numbers - also called double)</li>
        <li>Boolean</li>
        <li>Array</li>
        <li>Object</li>
        <li>NULL</li>
        <li>Resource</li>
    </ul>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('datatypes', $completedSections) ? 'completed' : '' }}" data-section="datatypes" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('datatypes', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('datatypes', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="strings" style="margin-top: 3rem;">PHP Strings</h2>
    <p>A string is a sequence of characters, like "Hello world!".</p>
    <pre class="code-block"><code>
&lt;?php
$x = "Hello world!";
$y = 'Hello world!';

echo $x;
echo "&lt;br&gt;";
echo $y;
?&gt;
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('strings', $completedSections) ? 'completed' : '' }}" data-section="strings" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('strings', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('strings', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <div class="compiler-section" id="compiler">
        <h2 style="color: var(--color-php)"><i class="fa-solid fa-terminal"></i> PHP Online Compiler</h2>
        <p>Write and run your PHP code directly in the browser. Try modifying the code below!</p>
        <div class="compiler-embed">
            <iframe src="https://onecompiler.com/embed/php?theme=dark" allowfullscreen></iframe>
        </div>
    </div>

    @auth
        <script>
            function toggleSectionCompletion(sectionId, btn) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                
                fetch('{{ route("progress.toggle") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        language: 'php',
                        section: sectionId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const isCompleted = data.completed;
                        const icon = btn.querySelector('i');
                        const label = btn.querySelector('span');
                        
                        if (isCompleted) {
                            btn.classList.add('completed');
                            icon.className = 'fa-solid fa-square-check';
                            label.innerText = 'Completed';
                        } else {
                            btn.classList.remove('completed');
                            icon.className = 'fa-regular fa-square';
                            label.innerText = 'Mark as Completed';
                        }
                        
                        // Update sidebar
                        const sidebarLink = document.querySelector(`.sidebar-link[data-section="${sectionId}"]`);
                        if (sidebarLink) {
                            const checkIcon = sidebarLink.querySelector('.check-icon');
                            if (isCompleted) {
                                sidebarLink.classList.add('completed');
                                checkIcon.style.display = 'inline-block';
                            } else {
                                sidebarLink.classList.remove('completed');
                                checkIcon.style.display = 'none';
                            }
                        }
                        
                        updateProgress(data.percentage);
                    }
                })
                .catch(err => console.error('Error toggling progress:', err));
            }
            
            function updateProgress(percentage) {
                const pctEl = document.getElementById('sidebarProgressPct');
                const barEl = document.getElementById('sidebarProgressBar');
                if (pctEl) pctEl.innerText = percentage + '%';
                if (barEl) barEl.style.width = percentage + '%';
            }

            document.addEventListener('DOMContentLoaded', () => {
                const totalSections = 7;
                const completedSections = {{ count($completedSections) }};
                const percentage = totalSections > 0 ? Math.round((completedSections / totalSections) * 100) : 0;
                updateProgress(percentage);

                document.querySelectorAll('.progress-toggle-btn[data-section]').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const section = btn.getAttribute('data-section');
                        toggleSectionCompletion(section, btn);
                    });
                });
            });
        </script>
    @endauth
@endsection