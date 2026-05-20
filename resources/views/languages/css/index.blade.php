@extends('layouts.app')
@section('title', 'CSS Tutorial')

@section('sidebar')
    @auth
        <div class="glass-panel" style="padding: 1rem; margin-bottom: 1.5rem; font-size: 0.85rem; border-color: rgba(255,255,255,0.05);">
            <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 0.25rem;">
                <span style="color: var(--text-muted);">Progress</span>
                <span id="sidebarProgressPct" style="color: var(--color-css)">0%</span>
            </div>
            <div style="background: rgba(255, 255, 255, 0.05); border-radius: 4px; height: 6px; overflow: hidden; position: relative;">
                <div id="sidebarProgressBar" style="background: var(--color-css); width: 0%; height: 100%; border-radius: 4px; transition: width 0.3s ease;"></div>
            </div>
        </div>
    @endauth
    <h3>CSS Tutorial</h3>
    <ul>
        <li>
            <a href="#intro" class="sidebar-link {{ in_array('intro', $completedSections) ? 'completed' : '' }}" data-section="intro">
                <span>Introduction</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-css); display: {{ in_array('intro', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#syntax" class="sidebar-link {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax">
                <span>Syntax</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-css); display: {{ in_array('syntax', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#selectors" class="sidebar-link {{ in_array('selectors', $completedSections) ? 'completed' : '' }}" data-section="selectors">
                <span>Selectors</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-css); display: {{ in_array('selectors', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#colors" class="sidebar-link {{ in_array('colors', $completedSections) ? 'completed' : '' }}" data-section="colors">
                <span>Colors</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-css); display: {{ in_array('colors', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#backgrounds" class="sidebar-link {{ in_array('backgrounds', $completedSections) ? 'completed' : '' }}" data-section="backgrounds">
                <span>Backgrounds</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-css); display: {{ in_array('backgrounds', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#borders" class="sidebar-link {{ in_array('borders', $completedSections) ? 'completed' : '' }}" data-section="borders">
                <span>Borders</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-css); display: {{ in_array('borders', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
    </ul>
    <h3>Practice</h3>
    <ul>
        <li><a href="#compiler">Live Editor</a></li>
    </ul>
@endsection

@section('content')
    <h1 id="intro" style="color: var(--color-css)">CSS Tutorial</h1>
    <p>CSS is the language we use to style an HTML document. CSS describes how HTML elements should be displayed. This tutorial will teach you CSS from basic to advanced.</p>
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

    <h2 id="syntax" style="margin-top: 2rem; margin-bottom: 1rem;">CSS Syntax</h2>
    <p>A CSS rule consists of a selector and a declaration block.</p>
    <pre class="code-block"><code>
h1 {
  color: blue;
  font-size: 12px;
}
    </code></pre>
    <p>The selector points to the HTML element you want to style. The declaration block contains one or more declarations separated by semicolons. Each declaration includes a CSS property name and a value, separated by a colon.</p>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=css+syntax+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax">
                <i class="fa-solid {{ in_array('syntax', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('syntax', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="selectors" style="margin-top: 3rem;">CSS Selectors</h2>
    <p>CSS selectors are used to "find" (or select) the HTML elements you want to style. We can divide CSS selectors into five categories:</p>
    <ul>
        <li><strong>Simple selectors</strong> (select elements based on name, id, class)</li>
        <li><strong>Combinator selectors</strong> (select elements based on a specific relationship between them)</li>
        <li><strong>Pseudo-class selectors</strong> (select elements based on a certain state)</li>
        <li><strong>Pseudo-elements selectors</strong> (select and style a part of an element)</li>
        <li><strong>Attribute selectors</strong> (select elements based on an attribute or attribute value)</li>
    </ul>
    <pre class="code-block"><code>
/* Element Selector */
p {
  text-align: center;
  color: red;
}

/* ID Selector */
#para1 {
  text-align: center;
  color: red;
}

/* Class Selector */
.center {
  text-align: center;
  color: red;
}
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=css+selectors+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('selectors', $completedSections) ? 'completed' : '' }}" data-section="selectors">
                <i class="fa-solid {{ in_array('selectors', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('selectors', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="colors" style="margin-top: 3rem;">CSS Colors</h2>
    <p>Colors are specified using predefined color names, or RGB, HEX, HSL, RGBA, HSLA values.</p>
    <pre class="code-block"><code>
&lt;h1 style="background-color:DodgerBlue;"&gt;Hello World&lt;/h1&gt;
&lt;p style="background-color:Tomato;"&gt;Lorem ipsum...&lt;/p>
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('colors', $completedSections) ? 'completed' : '' }}" data-section="colors" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('colors', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('colors', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="backgrounds" style="margin-top: 3rem;">CSS Backgrounds</h2>
    <p>The CSS background properties are used to add background effects for elements. Examples of background properties include <code>background-color</code>, <code>background-image</code>, <code>background-repeat</code>, <code>background-attachment</code>, and <code>background-position</code>.</p>
    <pre class="code-block"><code>
body {
  background-color: lightblue;
}
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('backgrounds', $completedSections) ? 'completed' : '' }}" data-section="backgrounds" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('backgrounds', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('backgrounds', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="borders" style="margin-top: 3rem;">CSS Borders</h2>
    <p>The CSS <code>border</code> properties allow you to specify the style, width, and color of an element's border.</p>
    <pre class="code-block"><code>
p {
  border-style: solid;
  border-width: 5px;
  border-color: red;
}
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('borders', $completedSections) ? 'completed' : '' }}" data-section="borders" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('borders', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('borders', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <div class="compiler-section" id="compiler">
        <h2 style="color: var(--color-css)"><i class="fa-solid fa-code"></i> CSS Live Editor</h2>
        <p>Write HTML + CSS code in the editor below and click "Run" to see the live preview!</p>
        <button class="run-btn" onclick="runCSS()"><i class="fa-solid fa-play"></i> Run</button>
        <div class="live-editor-container">
            <div>
                <div class="editor-label">Code</div>
                <textarea id="cssEditor">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
&lt;style&gt;
body { font-family: sans-serif; padding: 20px; }
h1 { color: #1572B6; text-align: center; }
p {
  background-color: #f0f8ff;
  padding: 15px;
  border-left: 4px solid #1572B6;
  border-radius: 4px;
}
&lt;/style&gt;
&lt;/head&gt;
&lt;body&gt;

&lt;h1&gt;CSS is Amazing!&lt;/h1&gt;
&lt;p&gt;Try changing the styles above.&lt;/p&gt;

&lt;/body&gt;
&lt;/html&gt;</textarea>
            </div>
            <div>
                <div class="editor-label">Preview</div>
                <div class="live-preview">
                    <iframe id="cssPreview"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        function runCSS() {
            const code = document.getElementById('cssEditor').value;
            const preview = document.getElementById('cssPreview');
            preview.srcdoc = code;
        }
        document.addEventListener('DOMContentLoaded', runCSS);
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
                        language: 'css',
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
                const totalSections = 6;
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
