<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio | Creative Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #3b82f6;
            --secondary: #1e40af;
            --accent: #10b981;
            --dark: #1f2937;
            --light: #f9fafb;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }
        
        .skill-bar {
            transition: width 1.5s ease-in-out;
        }
        
        .hero-pattern {
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        
        .typewriter {
            border-right: 2px solid var(--primary);
            white-space: nowrap;
            overflow: hidden;
            animation: typing 3s steps(30, end), blink-caret 0.75s step-end infinite;
        }
        
        @keyframes typing {
            from { width: 0 }
            to { width: 100% }
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: var(--primary) }
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Navigation -->
    <nav class="glass-effect fixed w-full z-50 py-4 px-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="text-white text-2xl font-bold">
                <span class="bg-gradient-to-r from-blue-400 to-purple-600 bg-clip-text text-transparent">Portfolio</span>
            </div>
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="text-white hover:text-blue-300 transition-colors">Home</a>
                <a href="#about" class="text-white hover:text-blue-300 transition-colors">About</a>
                <a href="#skills" class="text-white hover:text-blue-300 transition-colors">Skills</a>
                <a href="#projects" class="text-white hover:text-blue-300 transition-colors">Projects</a>
                <a href="#contact" class="text-white hover:text-blue-300 transition-colors">Contact</a>
            </div>
            <div class="md:hidden">
                <button class="text-white text-2xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <div class="hero-pattern absolute inset-0"></div>
        <div class="max-w-7xl mx-auto px-6 text-center z-10">
            <div class="glass-effect rounded-2xl p-8 md:p-12 backdrop-blur-lg">
                <div class="mb-8">
                    <div class="w-32 h-32 mx-auto mb-6 rounded-full overflow-hidden border-4 border-white border-opacity-20">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/0d7b4282-e9d7-4f36-935c-fe77ee88d4e5.png" alt="Professional portrait of a modern web developer with smiling expression and professional attire" class="w-full h-full object-cover" onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg, #667eea, #764ba2)'">
                    </div>
                    <h1 class="text-4xl md:text-6xl font-bold text-white mb-4">John Developer</h1>
                    <div class="typewriter text-xl md:text-2xl text-blue-200 font-mono mb-6">
                        Full Stack Developer & UI/UX Enthusiast
                    </div>
                    <p class="text-lg text-white text-opacity-80 max-w-2xl mx-auto">
                        I create digital experiences that combine beautiful design with powerful functionality.
                        Passionate about clean code and user-centered solutions.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg transition-all transform hover:scale-105">
                        View My Work
                    </button>
                    <button class="border-2 border-white border-opacity-30 hover:border-opacity-100 text-white px-8 py-3 rounded-lg transition-all transform hover:scale-105">
                        Download CV
                    </button>
                </div>
            </div>
        </div>
        <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2">
            <div class="animate-bounce text-white text-2xl">
                <i class="fas fa-chevron-down"></i>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">About Me</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-500 to-purple-600 mx-auto"></div>
            </div>
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <div class="floating">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/b28dd856-4e39-4218-9e7d-8ca1991ee810.png" alt="Developer working on modern laptop in a creative workspace with plants and natural light" class="rounded-2xl shadow-2xl" onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg, #e0e7ff, #ddd6fe)'">
                    </div>
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-blue-500 rounded-2xl -z-10"></div>
                </div>
                <div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-6">Crafting Digital Excellence</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        With over 5 years of experience in web development, I specialize in creating responsive, 
                        accessible, and performant web applications. My passion lies in solving complex problems 
                        through elegant code and intuitive design.
                    </p>
                    <p class="text-gray-600 mb-8 leading-relaxed">
                        I believe in continuous learning and staying updated with the latest technologies 
                        to deliver cutting-edge solutions that exceed client expectations.
                    </p>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-code text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Web Development</h4>
                                <p class="text-sm text-gray-600">Full Stack</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-paint-brush text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">UI/UX Design</h4>
                                <p class="text-sm text-gray-600">User Centric</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Technical Skills</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-500 to-purple-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                <div class="card-hover bg-white p-6 rounded-2xl shadow-lg text-center">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-js text-blue-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">JavaScript</h3>
                    <p class="text-gray-600">Advanced proficiency in modern JS frameworks</p>
                </div>
                
                <div class="card-hover bg-white p-6 rounded-2xl shadow-lg text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fab fa-react text-red-600 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">React</h3>
                    <p class="text-gray-600">Expert in React and React Native development</p>
                </div>
                
                <div class="card-hover bg-white p-6 rounded-2xl shadow-lg text-center">
                    <div class="w-16 h-16 bg-node-100 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background-color: #68a063; color: white;">
                        <i class="fab fa-node-js text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Node.js</h3>
                    <p class="text-gray-600">Backend development with Express & MongoDB</p>
                </div>
                
                <div class="card-hover bg-white p-6 rounded-2xl shadow-lg text-center">
                    <div class="w-16 h-16 bg-css-100 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background-color: #264de4; color: white;">
                        <i class="fab fa-css3-alt text-white text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">CSS/SCSS</h3>
                    <p class="text-gray-600">Modern styling with responsive design</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-lg">
                <h3 class="text-2xl font-semibold mb-8 text-center">Skill Proficiency</h3>
                <div class="space-y-6">
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold">React & Next.js</span>
                            <span class="text-blue-600">95%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="skill-bar bg-blue-600 h-3 rounded-full" style="width: 95%"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold">JavaScript/TypeScript</span>
                            <span class="text-blue-600">90%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="skill-bar bg-blue-600 h-3 rounded-full" style="width: 90%"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold">Node.js & Express</span>
                            <span class="text-blue-600">88%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="skill-bar bg-blue-600 h-3 rounded-full" style="width: 88%"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold">UI/UX Design</span>
                            <span class="text-blue-600">85%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="skill-bar bg-blue-600 h-3 rounded-full" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section -->
    <section id="projects" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Featured Projects</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-500 to-purple-600 mx-auto"></div>
                <p class="text-gray-600 mt-4">A selection of my recent work</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Project 1 -->
                <div class="card-hover bg-white rounded-2xl overflow-hidden shadow-lg group">
                    <div class="relative overflow-hidden">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/6c42221b-096c-4625-ae45-2ea6616c130d.png" alt="Modern e-commerce dashboard interface with analytics charts and product management" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300" onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg, #f0f9ff, #e0f2fe)'">
                        <div class="absolute top-4 right-4">
                            <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm">React</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">E-Commerce Platform</h3>
                        <p class="text-gray-600 mb-4">Full-stack e-commerce solution with React and Node.js</p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-blue-600 hover:text-blue-800">
                                <i class="fab fa-github"></i> Code
                            </a>
                            <a href="#" class="text-green-600 hover:text-green-800">
                                <i class="fas fa-external-link-alt"></i> Live Demo
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="card-hover bg-white rounded-2xl overflow-hidden shadow-lg group">
                    <div class="relative overflow-hidden">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/140d3675-17ba-4efb-8b13-b2e1b8425040.png" alt="Mobile banking app interface with clean design and financial tracking features" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300" onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg, #f0fdf4, #dcfce7)'">
                        <div class="absolute top-4 right-4">
                            <span class="bg-green-600 text-white px-3 py-1 rounded-full text-sm">React Native</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Banking Mobile App</h3>
                        <p class="text-gray-600 mb-4">Cross-platform mobile banking application</p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-blue-600 hover:text-blue-800">
                                <i class="fab fa-github"></i> Code
                            </a>
                            <a href="#" class="text-green-600 hover:text-green-800">
                                <i class="fas fa-external-link-alt"></i> Live Demo
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Project 3 -->
                <div class="card-hover bg-white rounded-2xl overflow-hidden shadow-lg group">
                    <div class="relative overflow-hidden">
                        <img src="https://storage.googleapis.com/workspace-0f70711f-8b4e-4d94-86f1-2a93ccde5887/image/c0df6207-60c1-4e48-bfc1-fda9a95309f2.png" alt="Dashboard analytics platform with data visualization charts and metrics" class="w-full h-48 object-cover group-hover:scale-110 transition-transform duration-300" onerror="this.style.display='none'; this.parentElement.style.background='linear-gradient(135deg, #fdf2f8, #fce7f3)'">
                        <div class="absolute top-4 right-4">
                            <span class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm">Vue.js</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Analytics Dashboard</h3>
                        <p class="text-gray-600 mb-4">Real-time data visualization platform</p>
                        <div class="flex space-x-4">
                            <a href="#" class="text-blue-600 hover:text-blue-800">
                                <i class="fab fa-github"></i> Code
                            </a>
                            <a href="#" class="text-green-600 hover:text-green-800">
                                <i class="fas fa-external-link-alt"></i> Live Demo
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg transition-all transform hover:scale-105">
                    View All Projects
                </button>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Get In Touch</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-blue-400 to-purple-500 mx-auto"></div>
                <p class="text-gray-300 mt-4">Let's work together on your next project</p>
            </div>

            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-semibold mb-6">Let's Connect</h3>
                    <p class="text-gray-300 mb-8">
                        I'm always interested in new opportunities and exciting projects. 
                        Whether you have a question or just want to say hi, feel free to reach out!
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Email</h4>
                                <p class="text-gray-300">hello@portfolio.com</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Phone</h4>
                                <p class="text-gray-300">+1 (555) 123-4567</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold">Location</h4>
                                <p class="text-gray-300">San Francisco, CA</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex space-x-4 mt-8">
                        <a href="#" class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                            <i class="fab fa-github"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center hover:bg-blue-700 transition-colors">
                            <i class="fab fa-dribbble"></i>
                        </a>
                    </div>
                </div>

                <div class="glass-effect rounded-2xl p-8">
                    <h3 class="text-2xl font-semibold mb-6">Send Message</h3>
                    <form class="space-y-6">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-2">Name</label>
                                <input type="text" class="w-full bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Your Name">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2">Email</label>
                                <input type="email" class="w-full bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="your@email.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Subject</label>
                            <input type="text" class="w-full bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Project Discussion">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Message</label>
                            <textarea rows="5" class="w-full bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Tell me about your project..."></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg transition-colors transform hover:scale-105">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="flex justify-center mb-6">
                <div class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-600 bg-clip-text text
