@extends('layouts.app')
@section('title', 'JavaScript Tutorial')

@section('sidebar')
    @auth
        <div class="glass-panel" style="padding: 1rem; margin-bottom: 1.5rem; font-size: 0.85rem; border-color: rgba(255,255,255,0.05);">
            <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 0.25rem;">
                <span style="color: var(--text-muted);">Progress</span>
                <span id="sidebarProgressPct" style="color: var(--color-js)">0%</span>
            </div>
            <div style="background: rgba(255, 255, 255, 0.05); border-radius: 4px; height: 6px; overflow: hidden; position: relative;">
                <div id="sidebarProgressBar" style="background: var(--color-js); width: 0%; height: 100%; border-radius: 4px; transition: width 0.3s ease;"></div>
            </div>
        </div>
    @endauth
    <h3>JS Tutorial</h3>
    <ul>
        <li>
            <a href="#intro" class="sidebar-link {{ in_array('intro', $completedSections) ? 'completed' : '' }}" data-section="intro">
                <span>Introduction</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-js); display: {{ in_array('intro', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#syntax" class="sidebar-link {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax">
                <span>Syntax</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-js); display: {{ in_array('syntax', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#statements" class="sidebar-link {{ in_array('statements', $completedSections) ? 'completed' : '' }}" data-section="statements">
                <span>Statements</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-js); display: {{ in_array('statements', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#comments" class="sidebar-link {{ in_array('comments', $completedSections) ? 'completed' : '' }}" data-section="comments">
                <span>Comments</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-js); display: {{ in_array('comments', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#variables" class="sidebar-link {{ in_array('variables', $completedSections) ? 'completed' : '' }}" data-section="variables">
                <span>Variables</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-js); display: {{ in_array('variables', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#let" class="sidebar-link {{ in_array('let', $completedSections) ? 'completed' : '' }}" data-section="let">
                <span>Let</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-js); display: {{ in_array('let', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#const" class="sidebar-link {{ in_array('const', $completedSections) ? 'completed' : '' }}" data-section="const">
                <span>Const</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-js); display: {{ in_array('const', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#operators" class="sidebar-link {{ in_array('operators', $completedSections) ? 'completed' : '' }}" data-section="operators">
                <span>Operators</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-js); display: {{ in_array('operators', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
    </ul>
    <h3>Practice</h3>
    <ul>
        <li><a href="#compiler">Live Editor</a></li>
    </ul>
@endsection

@section('content')
    <h1 id="intro" style="color: var(--color-js)">JavaScript Tutorial</h1>
    <p>JavaScript is the world's most popular programming language. JavaScript is the programming language of the Web. JavaScript is easy to learn.</p>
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

    <h2 id="syntax" style="margin-top: 2rem; margin-bottom: 1rem;">JavaScript Syntax</h2>
    <p>JavaScript syntax is the set of rules, how JavaScript programs are constructed:</p>
    <pre class="code-block"><code>
// How to create variables:
var x;
let y;

// How to use variables:
x = 5;
y = 6;
let z = x + y;
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=javascript+syntax+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax">
                <i class="fa-solid {{ in_array('syntax', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('syntax', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="statements" style="margin-top: 3rem;">JavaScript Statements</h2>
    <p>A computer program is a list of "instructions" to be "executed" by a computer. In a programming language, these programming instructions are called statements.</p>
    <pre class="code-block"><code>
let x, y, z;  // Statement 1
x = 5;        // Statement 2
y = 6;        // Statement 3
z = x + y;    // Statement 4
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('statements', $completedSections) ? 'completed' : '' }}" data-section="statements" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('statements', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('statements', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="comments" style="margin-top: 3rem;">JavaScript Comments</h2>
    <p>JavaScript comments can be used to explain JavaScript code, and to make it more readable. JavaScript comments can also be used to prevent execution, when testing alternative code.</p>
    <pre class="code-block"><code>
// This is a single line comment

/*
This is a multi-line comment
that spans across multiple lines.
*/
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('comments', $completedSections) ? 'completed' : '' }}" data-section="comments" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('comments', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('comments', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="variables" style="margin-top: 3rem;">JavaScript Variables</h2>
    <p>Variables are containers for storing data (storing data values). In this example, <code>x</code>, <code>y</code>, and <code>z</code>, are variables, declared with the <code>var</code> keyword:</p>
    <pre class="code-block"><code>
var x = 5;
var y = 6;
var z = x + y;
    </code></pre>
    <p>Much like algebra, JavaScript variables can be used to hold values (<code>x = 5</code>) or expressions (<code>z = x + y</code>).</p>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=javascript+variables+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('variables', $completedSections) ? 'completed' : '' }}" data-section="variables">
                <i class="fa-solid {{ in_array('variables', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('variables', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="let" style="margin-top: 3rem;">JavaScript Let</h2>
    <p>The <code>let</code> keyword was introduced in ES6 (2015). Variables defined with <code>let</code> cannot be Redeclared. Variables defined with <code>let</code> must be Declared before use. Variables defined with <code>let</code> have Block Scope.</p>
    <pre class="code-block"><code>
let x = "John Doe";
let x = 0; // SyntaxError: 'x' has already been declared
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('let', $completedSections) ? 'completed' : '' }}" data-section="let" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('let', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('let', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="const" style="margin-top: 3rem;">JavaScript Const</h2>
    <p>The <code>const</code> keyword was introduced in ES6 (2015). Variables defined with <code>const</code> cannot be Redeclared. Variables defined with <code>const</code> cannot be Reassigned. Variables defined with <code>const</code> have Block Scope.</p>
    <pre class="code-block"><code>
const PI = 3.141592653589793;
PI = 3.14; // This will give an error
PI = PI + 10; // This will also give an error
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('const', $completedSections) ? 'completed' : '' }}" data-section="const" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('const', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('const', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="operators" style="margin-top: 3rem;">JavaScript Operators</h2>
    <p>JavaScript operators are used to assign values, compare values, perform arithmetic operations, and more.</p>
    <pre class="code-block"><code>
let x = 5;         // assign the value 5 to x
let y = 2;         // assign the value 2 to y
let z = x + y;     // assign the value 7 to z (5 + 2)
let a = x * y;     // assign the value 10 to a (5 * 2)
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('operators', $completedSections) ? 'completed' : '' }}" data-section="operators" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('operators', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('operators', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <div class="compiler-section" id="compiler">
        <h2 style="color: var(--color-js)"><i class="fa-solid fa-code"></i> JavaScript Live Editor</h2>
        <p>Write JavaScript code in the editor below and click "Run" to see the output!</p>
        <button class="run-btn" onclick="runJS()"><i class="fa-solid fa-play"></i> Run</button>
        <div class="live-editor-container">
            <div>
                <div class="editor-label">Code</div>
                <textarea id="jsEditor">// Try your JavaScript here!
let x = 5;
let y = 10;
let sum = x + y;

document.write("&lt;h2 style='color: #F7DF1E;'&gt;JavaScript Output&lt;/h2&gt;");
document.write("&lt;p&gt;x = " + x + "&lt;/p&gt;");
document.write("&lt;p&gt;y = " + y + "&lt;/p&gt;");
document.write("&lt;p&gt;Sum = " + sum + "&lt;/p&gt;");

for (let i = 1; i <= 5; i++) {
  document.write("&lt;p&gt;Loop iteration: " + i + "&lt;/p&gt;");
}</textarea>
            </div>
            <div>
                <div class="editor-label">Output</div>
                <div class="live-preview">
                    <iframe id="jsPreview"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        function runJS() {
            const code = document.getElementById('jsEditor').value;
            const preview = document.getElementById('jsPreview');
            const html = `<!DOCTYPE html><html><head><style>body{font-family:sans-serif;padding:20px;}</style></head><body><script>${code}<\/script></body></html>`;
            preview.srcdoc = html;
        }
        document.addEventListener('DOMContentLoaded', runJS);
    </script>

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
                        language: 'js',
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
                const totalSections = 8;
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
