@extends('layouts.app')
@section('title', 'C++ Tutorial - OOP')

@section('sidebar')
    @auth
        <div class="glass-panel" style="padding: 1rem; margin-bottom: 1.5rem; font-size: 0.85rem; border-color: rgba(255,255,255,0.05);">
            <div style="display: flex; justify-content: space-between; font-weight: 600; margin-bottom: 0.25rem;">
                <span style="color: var(--text-muted);">Progress</span>
                <span id="sidebarProgressPct" style="color: var(--color-cpp)">0%</span>
            </div>
            <div style="background: rgba(255, 255, 255, 0.05); border-radius: 4px; height: 6px; overflow: hidden; position: relative;">
                <div id="sidebarProgressBar" style="background: var(--color-cpp); width: 0%; height: 100%; border-radius: 4px; transition: width 0.3s ease;"></div>
            </div>
        </div>
    @endauth
    <h3>C++ Basics</h3>
    <ul>
        <li><a href="#intro">Introduction</a></li>
        <li><a href="#example">Syntax Example</a></li>
    </ul>
    <h3>Object Oriented</h3>
    <ul>
        <li>
            <a href="#classes" class="sidebar-link {{ in_array('classes', $completedSections) ? 'completed' : '' }}" data-section="classes">
                <span>Classes/Objects</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-cpp); display: {{ in_array('classes', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#methods" class="sidebar-link {{ in_array('methods', $completedSections) ? 'completed' : '' }}" data-section="methods">
                <span>Class Methods</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-cpp); display: {{ in_array('methods', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#constructors" class="sidebar-link {{ in_array('constructors', $completedSections) ? 'completed' : '' }}" data-section="constructors">
                <span>Constructors</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-cpp); display: {{ in_array('constructors', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#access" class="sidebar-link {{ in_array('access', $completedSections) ? 'completed' : '' }}" data-section="access">
                <span>Access Specifiers</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-cpp); display: {{ in_array('access', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#encapsulation" class="sidebar-link {{ in_array('encapsulation', $completedSections) ? 'completed' : '' }}" data-section="encapsulation">
                <span>Encapsulation</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-cpp); display: {{ in_array('encapsulation', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#inheritance" class="sidebar-link {{ in_array('inheritance', $completedSections) ? 'completed' : '' }}" data-section="inheritance">
                <span>Inheritance</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-cpp); display: {{ in_array('inheritance', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
        <li>
            <a href="#polymorphism" class="sidebar-link {{ in_array('polymorphism', $completedSections) ? 'completed' : '' }}" data-section="polymorphism">
                <span>Polymorphism</span>
                <i class="fa-solid fa-circle-check check-icon" style="color: var(--color-cpp); display: {{ in_array('polymorphism', $completedSections) ? 'inline-block' : 'none' }};"></i>
            </a>
        </li>
    </ul>
    <h3>Practice</h3>
    <ul>
        <li><a href="#compiler">Online Compiler</a></li>
    </ul>
@endsection

@section('content')
    <h1 id="intro" style="color: var(--color-cpp)">C++ Tutorial</h1>
    <p>C++ is a popular cross-platform language that can be used to create high-performance applications. It was developed by Bjarne Stroustrup, as an extension to the C language.</p>

    <h2 id="example" style="margin-top: 2rem; margin-bottom: 1rem;">Syntax Example</h2>
    <pre class="code-block"><code>
#include &lt;iostream&gt;
using namespace std;

int main() {
  cout &lt;&lt; "Hello World!";
  return 0;
}
    </code></pre>

    <hr style="border: 1px solid var(--glass-border); margin: 3rem 0;">

    <h1 style="color: var(--color-cpp); margin-bottom: 1.5rem;">C++ Object Oriented Programming</h1>

    <h2 id="classes" style="margin-top: 2rem;">Classes and Objects</h2>
    <p>C++ is an object-oriented programming language. Everything in C++ is associated with classes and objects, along with its attributes and methods. For example: in real life, a car is an object. The car has attributes, such as weight and color, and methods, such as drive and brake.</p>
    <pre class="code-block"><code>
class MyClass {       // The class
  public:             // Access specifier
    int myNum;        // Attribute (int variable)
    string myString;  // Attribute (string variable)
};

int main() {
  MyClass myObj;  // Create an object of MyClass
  myObj.myNum = 15;
  myObj.myString = "Some text";
  return 0;
}
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c%2B%2B+classes+and+objects+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('classes', $completedSections) ? 'completed' : '' }}" data-section="classes">
                <i class="fa-solid {{ in_array('classes', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('classes', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @else
            <a href="{{ route('login') }}" class="progress-toggle-btn" style="text-decoration: none;">
                <i class="fa-solid fa-lock"></i> Login to Track Progress
            </a>
        @endauth
    </div>

    <h2 id="methods" style="margin-top: 3rem;">Class Methods</h2>
    <p>Methods are functions that belong to the class. There are two ways to define functions that belongs to a class: Inside class definition, and Outside class definition.</p>
    <pre class="code-block"><code>
class MyClass {        // The class
  public:              // Access specifier
    void myMethod() {  // Method/function defined inside the class
      cout &lt;&lt; "Hello World!";
    }
};
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c%2B%2B+class+methods+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('methods', $completedSections) ? 'completed' : '' }}" data-section="methods">
                <i class="fa-solid {{ in_array('methods', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('methods', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="constructors" style="margin-top: 3rem;">Constructors</h2>
    <p>A constructor in C++ is a special method that is automatically called when an object of a class is created. To create a constructor, use the same name as the class, followed by parentheses ().</p>
    <pre class="code-block"><code>
class MyClass {     // The class
  public:           // Access specifier
    MyClass() {     // Constructor
      cout &lt;&lt; "Hello World!";
    }
};

int main() {
  MyClass myObj;    // Create an object of MyClass (this will call the constructor)
  return 0;
}
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c%2B%2B+constructors+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('constructors', $completedSections) ? 'completed' : '' }}" data-section="constructors">
                <i class="fa-solid {{ in_array('constructors', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('constructors', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="access" style="margin-top: 3rem;">Access Specifiers</h2>
    <p>By now, you are quite familiar with the <code>public</code> keyword. The <code>public</code> keyword is an access specifier. Access specifiers define how the members (attributes and methods) of a class can be accessed.</p>
    <ul>
        <li style="margin-bottom: 0.5rem;"><strong>public</strong> - members are accessible from outside the class</li>
        <li style="margin-bottom: 0.5rem;"><strong>private</strong> - members cannot be accessed (or viewed) from outside the class</li>
        <li style="margin-bottom: 0.5rem;"><strong>protected</strong> - members cannot be accessed from outside the class, however, they can be accessed in inherited classes.</li>
    </ul>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c%2B%2B+access+specifiers+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('access', $completedSections) ? 'completed' : '' }}" data-section="access">
                <i class="fa-solid {{ in_array('access', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('access', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="encapsulation" style="margin-top: 3rem;">Encapsulation</h2>
    <p>The meaning of Encapsulation, is to make sure that "sensitive" data is hidden from users. To achieve this, you must declare class variables/attributes as <code>private</code> (cannot be accessed from outside the class). If you want others to read or modify the value of a private member, you can provide public get and set methods.</p>
    <pre class="code-block"><code>
class Employee {
  private:
    // Private attribute
    int salary;

  public:
    // Setter
    void setSalary(int s) {
      salary = s;
    }
    // Getter
    int getSalary() {
      return salary;
    }
};
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c%2B%2B+encapsulation+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('encapsulation', $completedSections) ? 'completed' : '' }}" data-section="encapsulation">
                <i class="fa-solid {{ in_array('encapsulation', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('encapsulation', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="inheritance" style="margin-top: 3rem;">Inheritance</h2>
    <p>In C++, it is possible to inherit attributes and methods from one class to another. We group the "inheritance concept" into two categories:</p>
    <ul>
        <li><strong>derived class</strong> (child) - the class that inherits from another class</li>
        <li><strong>base class</strong> (parent) - the class being inherited from</li>
    </ul>
    <p>To inherit from a class, use the <code>:</code> symbol.</p>
    <pre class="code-block"><code>
// Base class
class Vehicle {
  public:
    string brand = "Ford";
    void honk() { cout &lt;&lt; "Tuut, tuut! \n" ; }
};

// Derived class
class Car: public Vehicle {
  public:
    string model = "Mustang";
};
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c%2B%2B+inheritance+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('inheritance', $completedSections) ? 'completed' : '' }}" data-section="inheritance">
                <i class="fa-solid {{ in_array('inheritance', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('inheritance', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <h2 id="polymorphism" style="margin-top: 3rem;">Polymorphism</h2>
    <p>Polymorphism means "many forms", and it occurs when we have many classes that are related to each other by inheritance. Polymorphism uses those methods to perform different tasks. This allows us to perform a single action in different ways.</p>
    <pre class="code-block"><code>
// Base class
class Animal {
  public:
    void animalSound() { cout &lt;&lt; "The animal makes a sound \n"; }
};

// Derived class
class Pig : public Animal {
  public:
    void animalSound() { cout &lt;&lt; "The pig says: wee wee \n"; }
};

// Derived class
class Dog : public Animal {
  public:
    void animalSound() { cout &lt;&lt; "The dog says: bow wow \n"; }
};
    </code></pre>
    <div style="display: flex; align-items: center; gap: 1rem; flex-wrap: wrap;">
        <a href="https://www.youtube.com/results?search_query=c%2B%2B+polymorphism+tutorial" target="_blank" class="video-link" style="margin-bottom: 2rem;"><i class="fa-brands fa-youtube"></i> Watch Video Tutorial</a>
        @auth
            <button class="progress-toggle-btn {{ in_array('polymorphism', $completedSections) ? 'completed' : '' }}" data-section="polymorphism">
                <i class="fa-solid {{ in_array('polymorphism', $completedSections) ? 'fa-square-check' : 'fa-square' }}"></i> 
                <span>{{ in_array('polymorphism', $completedSections) ? 'Completed' : 'Mark as Completed' }}</span>
            </button>
        @endauth
    </div>

    <div class="compiler-section" id="compiler">
        <h2 style="color: var(--color-cpp)"><i class="fa-solid fa-terminal"></i> C++ Online Compiler</h2>
        <p>Write, compile, and run your C++ code directly in the browser. Try modifying the code below!</p>
        <div class="compiler-embed">
            <iframe src="https://onecompiler.com/embed/cpp?theme=dark" allowfullscreen></iframe>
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
                        language: 'cpp',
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