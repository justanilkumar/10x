@extends('layouts.app')
@section('title', 'HTML Tutorial')

@section('sidebar')
    @auth
        <div class="glass-panel" style="padding: 1rem; margin-bottom: 1.5rem; font-size: 0.85rem; border-color: rgba(255,255,255,0.05);">
            <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 0.25rem;">
                <span style="color: var(--text-muted);">Progress</span>
                <span id="sidebarProgressPct" style="color: var(--color-html)">0%</span>
            </div>
            <div style="background: rgba(255, 255, 255, 0.05); border-radius: 4px; height: 6px; overflow: hidden; position: relative;">
                <div id="sidebarProgressBar" style="background: var(--color-html); width: 0%; height: 100%; border-radius: 4px; transition: width 0.3s ease;"></div>
            </div>
        </div>
    @endauth
    <h3>HTML Tutorial</h3>
    <ul>
        <li>
            <a href="#intro" class="sidebar-link {{ in_array('intro', $completedSections) ? 'completed' : '' }}" data-section="intro">
                <span>Introduction</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-html); display: {{ in_array('intro', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#elements" class="sidebar-link {{ in_array('elements', $completedSections) ? 'completed' : '' }}" data-section="elements">
                <span>Elements</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-html); display: {{ in_array('elements', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#attributes" class="sidebar-link {{ in_array('attributes', $completedSections) ? 'completed' : '' }}" data-section="attributes">
                <span>Attributes</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-html); display: {{ in_array('attributes', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#headings" class="sidebar-link {{ in_array('headings', $completedSections) ? 'completed' : '' }}" data-section="headings">
                <span>Headings</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-html); display: {{ in_array('headings', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#paragraphs" class="sidebar-link {{ in_array('paragraphs', $completedSections) ? 'completed' : '' }}" data-section="paragraphs">
                <span>Paragraphs</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-html); display: {{ in_array('paragraphs', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#links" class="sidebar-link {{ in_array('links', $completedSections) ? 'completed' : '' }}" data-section="links">
                <span>Links</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-html); display: {{ in_array('links', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
    </ul>
    <h3>Practice</h3>
    <ul>
        <li><a href="#compiler">Live Editor</a></li>
    </ul>
@endsection

@section('content')
    <h1 id="intro" style="color: var(--color-html)">HTML Tutorial</h1>
    <p>HTML is the standard markup language for Web pages. With HTML you can create your own Website.</p>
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

    <h2 id="elements" style="margin-top: 2rem; margin-bottom: 1rem;">HTML Elements</h2>
    <p>An HTML element is defined by a start tag, some content, and an end tag:</p>
    <pre class="code-block"><code>
&lt;tagname&gt; Content goes here... &lt;/tagname&gt;
    </code></pre>
    <p>The HTML element is everything from the start tag to the end tag:</p>
    <pre class="code-block"><code>
&lt;h1&gt;My First Heading&lt;/h1&gt;
&lt;p&gt;My first paragraph.&lt;/p>
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=html+elements+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('elements', $completedSections) ? 'completed' : '' }}" data-section="elements">
                <i class="fa-solid {{ in_array('elements', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('elements', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="attributes" style="margin-top: 3rem;">HTML Attributes</h2>
    <p>All HTML elements can have attributes. Attributes provide additional information about elements. Attributes are always specified in the start tag and usually come in name/value pairs like: <code>name="value"</code>.</p>
    <pre class="code-block"><code>
&lt;a href="https://www.w3schools.com"&gt;Visit W3Schools&lt;/a&gt;
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=html+attributes+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('attributes', $completedSections) ? 'completed' : '' }}" data-section="attributes">
                <i class="fa-solid {{ in_array('attributes', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('attributes', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="headings" style="margin-top: 3rem;">HTML Headings</h2>
    <p>HTML headings are defined with the <code>&lt;h1&gt;</code> to <code>&lt;h6&gt;</code> tags. <code>&lt;h1&gt;</code> defines the most important heading. <code>&lt;h6&gt;</code> defines the least important heading.</p>
    <pre class="code-block"><code>
&lt;h1&gt;Heading 1&lt;/h1&gt;
&lt;h2&gt;Heading 2&lt;/h2&gt;
&lt;h3&gt;Heading 3&lt;/h3&gt;
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('headings', $completedSections) ? 'completed' : '' }}" data-section="headings" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('headings', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('headings', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="paragraphs" style="margin-top: 3rem;">HTML Paragraphs</h2>
    <p>The HTML <code>&lt;p&gt;</code> element defines a paragraph. A paragraph always starts on a new line, and browsers automatically add some white space (a margin) before and after a paragraph.</p>
    <pre class="code-block"><code>
&lt;p&gt;This is a paragraph.&lt;/p&gt;
&lt;p&gt;This is another paragraph.&lt;/p>
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('paragraphs', $completedSections) ? 'completed' : '' }}" data-section="paragraphs" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('paragraphs', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('paragraphs', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="links" style="margin-top: 3rem;">HTML Links</h2>
    <p>HTML links are hyperlinks. You can click on a link and jump to another document. The HTML <code>&lt;a&gt;</code> tag defines a hyperlink.</p>
    <pre class="code-block"><code>
&lt;a href="url"&gt;link text&lt;/a&gt;
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('links', $completedSections) ? 'completed' : '' }}" data-section="links" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('links', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('links', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <div class="compiler-section" id="compiler">
        <h2 style="color: var(--color-html)"><i class="fa-solid fa-code"></i> HTML Live Editor</h2>
        <p>Write HTML code in the editor below and click "Run" to see the live preview!</p>
        <button class="run-btn" onclick="runHTML()"><i class="fa-solid fa-play"></i> Run</button>
        <div class="live-editor-container">
            <div>
                <div class="editor-label">Code</div>
                <textarea id="htmlEditor">&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;body&gt;

&lt;h1 style="color: #E34F26;"&gt;Hello World!&lt;/h1&gt;
&lt;p&gt;My first HTML page.&lt;/p&gt;
&lt;a href="#"&gt;This is a link&lt;/a&gt;

&lt;/body&gt;
&lt;/html&gt;</textarea>
            </div>
            <div>
                <div class="editor-label">Preview</div>
                <div class="live-preview">
                    <iframe id="htmlPreview"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        function runHTML() {
            const code = document.getElementById('htmlEditor').value;
            const preview = document.getElementById('htmlPreview');
            preview.srcdoc = code;
        }
        document.addEventListener('DOMContentLoaded', runHTML);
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
                        language: 'html',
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
