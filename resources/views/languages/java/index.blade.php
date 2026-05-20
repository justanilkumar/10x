@extends('layouts.app')
@section('title', 'Java Tutorial')

@section('sidebar')
    @auth
        <div class="glass-panel" style="padding: 1rem; margin-bottom: 1.5rem; font-size: 0.85rem; border-color: rgba(255,255,255,0.05);">
            <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 0.25rem;">
                <span style="color: var(--text-muted);">Progress</span>
                <span id="sidebarProgressPct" style="color: var(--color-java)">0%</span>
            </div>
            <div style="background: rgba(255, 255, 255, 0.05); border-radius: 4px; height: 6px; overflow: hidden; position: relative;">
                <div id="sidebarProgressBar" style="background: var(--color-java); width: 0%; height: 100%; border-radius: 4px; transition: width 0.3s ease;"></div>
            </div>
        </div>
    @endauth
    <h3>Java Tutorial</h3>
    <ul>
        <li>
            <a href="#intro" class="sidebar-link {{ in_array('intro', $completedSections) ? 'completed' : '' }}" data-section="intro">
                <span>Java Intro</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('intro', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#syntax" class="sidebar-link {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax">
                <span>Java Syntax</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('syntax', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#output" class="sidebar-link {{ in_array('output', $completedSections) ? 'completed' : '' }}" data-section="output">
                <span>Java Output</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('output', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#comments" class="sidebar-link {{ in_array('comments', $completedSections) ? 'completed' : '' }}" data-section="comments">
                <span>Java Comments</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('comments', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#variables" class="sidebar-link {{ in_array('variables', $completedSections) ? 'completed' : '' }}" data-section="variables">
                <span>Java Variables</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('variables', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
    </ul>
    <h3>Java Classes</h3>
    <ul>
        <li>
            <a href="#oop" class="sidebar-link {{ in_array('oop', $completedSections) ? 'completed' : '' }}" data-section="oop">
                <span>Java OOP</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('oop', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#classes" class="sidebar-link {{ in_array('classes', $completedSections) ? 'completed' : '' }}" data-section="classes">
                <span>Java Classes/Objects</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('classes', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#attributes" class="sidebar-link {{ in_array('attributes', $completedSections) ? 'completed' : '' }}" data-section="attributes">
                <span>Java Class Attributes</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('attributes', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#methods" class="sidebar-link {{ in_array('methods', $completedSections) ? 'completed' : '' }}" data-section="methods">
                <span>Java Class Methods</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('methods', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#constructors" class="sidebar-link {{ in_array('constructors', $completedSections) ? 'completed' : '' }}" data-section="constructors">
                <span>Java Constructors</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-java); display: {{ in_array('constructors', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
    </ul>
    <h3>Practice</h3>
    <ul>
        <li><a href="#compiler">Online Compiler</a></li>
    </ul>
@endsection

@section('content')
    <h1 id="intro" style="color: var(--color-java)">Java Tutorial</h1>
    <p>Java is a popular programming language, created in 1995. It is owned by Oracle, and more than 3 billion devices run Java.</p>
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

    <h2 id="syntax" style="margin-top: 2rem; margin-bottom: 1rem;">Java Syntax</h2>
    <p>Every line of code that runs in Java must be inside a class. In our example, we named the class Main. A class should always start with an uppercase first letter.</p>
    <pre class="code-block"><code>
public class Main {
  public static void main(String[] args) {
    System.out.println("Hello World");
  }
}
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('syntax', $completedSections) ? 'completed' : '' }}" data-section="syntax" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('syntax', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('syntax', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="output" style="margin-top: 3rem;">Java Output</h2>
    <p>You can output values or print text in Java, you can use the <code>println()</code> method:</p>
    <pre class="code-block"><code>
System.out.println("Hello World!");
System.out.println("I am learning Java.");
System.out.println("It is awesome!");
    </code></pre>
    <p>There is also a <code>print()</code> method, which is similar to <code>println()</code>. The only difference is that it does not insert a new line at the end of the output.</p>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('output', $completedSections) ? 'completed' : '' }}" data-section="output" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('output', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('output', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="comments" style="margin-top: 3rem;">Java Comments</h2>
    <p>Comments can be used to explain Java code, and to make it more readable.</p>
    <pre class="code-block"><code>
// This is a single-line comment
System.out.println("Hello World"); // This is a comment

/* The code below will print the words Hello World
to the screen, and it is amazing */
System.out.println("Hello World");
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('comments', $completedSections) ? 'completed' : '' }}" data-section="comments" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('comments', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('comments', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="variables" style="margin-top: 3rem;">Java Variables</h2>
    <p>Variables are containers for storing data values. In Java, there are different types of variables, for example:</p>
    <ul>
        <li><code>String</code> - stores text, such as "Hello". String values are surrounded by double quotes</li>
        <li><code>int</code> - stores integers (whole numbers), without decimals, such as 123 or -123</li>
        <li><code>float</code> - stores floating point numbers, with decimals, such as 19.99 or -19.99</li>
        <li><code>char</code> - stores single characters, such as 'a' or 'B'. Char values are surrounded by single quotes</li>
        <li><code>boolean</code> - stores values with two states: true or false</li>
    </ul>
    <pre class="code-block"><code>
String name = "John";
int myNum = 15;
System.out.println(name);
System.out.println(myNum);
    </code></pre>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('variables', $completedSections) ? 'completed' : '' }}" data-section="variables" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('variables', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('variables', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <hr style="border: 1px solid var(--glass-border); margin: 3rem 0;">

    <h2 id="oop" style="margin-top: 3rem;">Java Object-Oriented Programming</h2>
    <p>OOP stands for Object-Oriented Programming. Procedural programming is about writing procedures or methods that perform operations on the data, while object-oriented programming is about creating objects that contain both data and methods.</p>
    <div style="margin-top: 1rem; margin-bottom: 2rem;">
        @auth
            <button class="progress-toggle-btn {{ in_array('oop', $completedSections) ? 'completed' : '' }}" data-section="oop" style="margin-left: 0;">
                <i class="fa-solid {{ in_array('oop', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('oop', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="classes" style="margin-top: 3rem;">Java Classes and Objects</h2>
    <p>A Class is like an object constructor, or a "blueprint" for creating objects.</p>
    <pre class="code-block"><code>
public class Main {
  int x = 5;

  public static void main(String[] args) {
    Main myObj = new Main();
    System.out.println(myObj.x);
  }
}
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=java+classes+and+objects+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('classes', $completedSections) ? 'completed' : '' }}" data-section="classes">
                <i class="fa-solid {{ in_array('classes', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('classes', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="attributes" style="margin-top: 3rem;">Java Class Attributes</h2>
    <p>In the previous chapter, we used the term "variable" for x in the example (as shown below). It is actually an attribute of the class. Or you could say that class attributes are variables within a class.</p>
    <pre class="code-block"><code>
public class Main {
  int x = 5;
  int y = 3;
}
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=java+class+attributes+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('attributes', $completedSections) ? 'completed' : '' }}" data-section="attributes">
                <i class="fa-solid {{ in_array('attributes', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('attributes', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="methods" style="margin-top: 3rem;">Java Class Methods</h2>
    <p>You learned from the Java Methods chapter that methods are declared within a class, and that they are used to perform certain actions.</p>
    <pre class="code-block"><code>
public class Main {
  // Create a fullThrottle() method
  public void fullThrottle() {
    System.out.println("The car is going as fast as it can!");
  }

  // Create a speed() method and add a parameter
  public void speed(int maxSpeed) {
    System.out.println("Max speed is: " + maxSpeed);
  }

  // Inside main, call the methods on the myCar object
  public static void main(String[] args) {
    Main myCar = new Main();   // Create a myCar object
    myCar.fullThrottle();      // Call the fullThrottle() method
    myCar.speed(200);          // Call the speed() method
  }
}
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=java+class+methods+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('methods', $completedSections) ? 'completed' : '' }}" data-section="methods">
                <i class="fa-solid {{ in_array('methods', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('methods', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="constructors" style="margin-top: 3rem;">Java Constructors</h2>
    <p>A constructor in Java is a special method that is used to initialize objects. The constructor is called when an object of a class is created. It can be used to set initial values for object attributes.</p>
    <pre class="code-block"><code>
public class Main {
  int x;  // Create a class attribute

  // Create a class constructor for the Main class
  public Main() {
    x = 5;  // Set the initial value for the class attribute x
  }

  public static void main(String[] args) {
    Main myObj = new Main(); // Create an object of class Main (This will call the constructor)
    System.out.println(myObj.x); // Print the value of x
  }
}
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=java+constructors+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('constructors', $completedSections) ? 'completed' : '' }}" data-section="constructors">
                <i class="fa-solid {{ in_array('constructors', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('constructors', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <div class="compiler-section" id="compiler">
        <h2 style="color: var(--color-java)"><i class="fa-solid fa-terminal"></i> Java Online Compiler</h2>
        <p>Write, compile, and run your Java code directly in the browser. Try modifying the code below!</p>
        <div class="compiler-embed">
            <iframe src="https://onecompiler.com/embed/java?theme=dark" allowfullscreen></iframe>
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
                        language: 'java',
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
                const totalSections = 10;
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