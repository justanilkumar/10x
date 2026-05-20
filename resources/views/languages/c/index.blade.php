@extends('layouts.app')
@section('title', 'C Tutorial')

@section('sidebar')
    @auth
        <div class="glass-panel" style="padding: 1rem; margin-bottom: 1.5rem; font-size: 0.85rem; border-color: rgba(255,255,255,0.05);">
            <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 0.25rem;">
                <span style="color: var(--text-muted);">Progress</span>
                <span id="sidebarProgressPct" style="color: var(--color-c)">0%</span>
            </div>
            <div style="background: rgba(255, 255, 255, 0.05); border-radius: 4px; height: 6px; overflow: hidden; position: relative;">
                <div id="sidebarProgressBar" style="background: var(--color-c); width: 0%; height: 100%; border-radius: 4px; transition: width 0.3s ease;"></div>
            </div>
        </div>
    @endauth
    <h3>C Tutorial</h3>
    <ul>
        <li>
            <a href="#intro" class="sidebar-link {{ in_array('intro', $completedSections) ? 'completed' : '' }}" data-section="intro">
                <span>C Intro</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-c); display: {{ in_array('intro', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#syntax" class="sidebar-link {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax">
                <span>C Syntax</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-c); display: {{ in_array('syntax', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#output" class="sidebar-link {{ in_array('output', $completedSections) ? 'completed' : '' }}" data-section="output">
                <span>C Output</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-c); display: {{ in_array('output', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#comments" class="sidebar-link {{ in_array('comments', $completedSections) ? 'completed' : '' }}" data-section="comments">
                <span>C Comments</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-c); display: {{ in_array('comments', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#variables" class="sidebar-link {{ in_array('variables', $completedSections) ? 'completed' : '' }}" data-section="variables">
                <span>C Variables</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-c); display: {{ in_array('variables', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#datatypes" class="sidebar-link {{ in_array('datatypes', $completedSections) ? 'completed' : '' }}" data-section="datatypes">
                <span>C Data Types</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-c); display: {{ in_array('datatypes', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#constants" class="sidebar-link {{ in_array('constants', $completedSections) ? 'completed' : '' }}" data-section="constants">
                <span>C Constants</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-c); display: {{ in_array('constants', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
    </ul>
    <h3>Practice</h3>
    <ul>
        <li><a href="#compiler">Online Compiler</a></li>
    </ul>
@endsection

@section('content')
    <h1 id="intro" style="color: var(--color-c)">C Tutorial</h1>
    <p>C is a general-purpose programming language created by Dennis Ritchie at the Bell Laboratories in 1972.</p>
    <p>It is a very popular language, despite being old. The main reason for its popularity is because it is a fundamental language in the field of computer science.</p>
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

    <h2 id="syntax" style="margin-top: 2rem; margin-bottom: 1rem;">C Syntax</h2>
    <p>You have already seen the following code a couple of times in the first chapters. Let's break it down to understand it better:</p>
    <pre class="code-block"><code>
#include &lt;stdio.h&gt;

int main() {
  printf("Hello World!");
  return 0;
}
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c+programming+syntax+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax">
                <i class="fa-solid {{ in_array('syntax', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('syntax', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="output" style="margin-top: 3rem;">C Output (Print Text)</h2>
    <p>To output values or print text in C, you can use the <code>printf()</code> function:</p>
    <pre class="code-block"><code>
#include &lt;stdio.h&gt;

int main() {
  printf("Hello World!");
  printf("I am learning C.");
  return 0;
}
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c+programming+printf+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('output', $completedSections) ? 'completed' : '' }}" data-section="output">
                <i class="fa-solid {{ in_array('output', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('output', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="comments" style="margin-top: 3rem;">C Comments</h2>
    <p>Comments can be used to explain code, and to make it more readable. It can also be used to prevent execution when testing alternative code.</p>
    <pre class="code-block"><code>
// This is a single-line comment
printf("Hello World!"); // This is a comment

/* The code below will print the words Hello World!
to the screen, and it is amazing */
printf("Hello World!");
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('comments', $completedSections) ? 'completed' : '' }}" data-section="comments" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('comments', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('comments', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="variables" style="margin-top: 3rem;">C Variables</h2>
    <p>Variables are containers for storing data values, like numbers and characters.</p>
    <p>In C, there are different types of variables (defined with different keywords), for example:</p>
    <ul>
        <li><code>int</code> - stores integers (whole numbers), without decimals, such as 123 or -123</li>
        <li><code>float</code> - stores floating point numbers, with decimals, such as 19.99 or -19.99</li>
        <li><code>char</code> - stores single characters, such as 'a' or 'B'. Char values are surrounded by single quotes</li>
    </ul>
    <pre class="code-block"><code>
int myNum = 15;
float myFloatNum = 5.99;
char myLetter = 'D';

// Print variables
printf("%d\n", myNum);
printf("%f\n", myFloatNum);
printf("%c\n", myLetter);
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c+programming+variables+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('variables', $completedSections) ? 'completed' : '' }}" data-section="variables">
                <i class="fa-solid {{ in_array('variables', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('variables', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="datatypes" style="margin-top: 3rem;">C Data Types</h2>
    <p>As explained in the Variables chapter, a variable in C must be a specified data type, and you must use a format specifier inside the <code>printf()</code> function to display it:</p>
    <pre class="code-block"><code>
// Create variables
int myNum = 5;               // Integer (whole number)
float myFloatNum = 5.99;     // Floating point number
char myLetter = 'D';         // Character

// Print variables
printf("%d\n", myNum);
printf("%f\n", myFloatNum);
printf("%c\n", myLetter);
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('datatypes', $completedSections) ? 'completed' : '' }}" data-section="datatypes" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('datatypes', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('datatypes', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="constants" style="margin-top: 3rem;">C Constants</h2>
    <p>If you don't want others (or yourself) to override existing variable values, use the <code>const</code> keyword (this will declare the variable as "constant", which means unchangeable and read-only):</p>
    <pre class="code-block"><code>
const int myNum = 15;  // myNum will always be 15
myNum = 10;  // error: assignment of read-only variable 'myNum'
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('constants', $completedSections) ? 'completed' : '' }}" data-section="constants" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('constants', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('constants', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <div class="compiler-section" id="compiler">
        <h2 style="color: var(--color-c)"><i class="fa-solid fa-terminal"></i> C Online Compiler</h2>
        <p>Write, compile, and run your C code directly in the browser. Try modifying the code below!</p>
        <div class="compiler-embed">
            <iframe src="https://onecompiler.com/embed/c?theme=dark" allowfullscreen></iframe>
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
                        language: 'c',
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