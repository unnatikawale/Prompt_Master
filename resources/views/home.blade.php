<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PromptMaster</title>

    <style>
            * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-blue: #0066ff;
            --secondary-blue: #0052cc;
            --light-blue: #e6f0ff;
            --white: #ffffff;
            --gray-light: #f5f7fa;
            --gray-dark: #1a1f36;
            --text-primary: #1a1f36;
            --text-secondary: #6b7c99;
            --shadow-sm: 0 2px 8px rgba(0, 102, 255, 0.08);
            --shadow-md: 0 4px 16px rgba(0, 102, 255, 0.12);
            --shadow-lg: 0 8px 32px rgba(0, 102, 255, 0.16);
            --gradient-primary: linear-gradient(135deg, #0066ff 0%, #0052cc 100%);
            --gradient-light: linear-gradient(135deg, #e6f0ff 0%, #f0f5ff 100%);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-primary);
            background-color: var(--white);
            line-height: 1.6;
        }

        /* Header & Navigation */
        header {
            background: var(--white);
            border-bottom: 1px solid rgba(0, 102, 255, 0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
        }

        nav {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-secondary);
            font-weight: 500;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        .nav-links a:hover {
            color: var(--primary-blue);
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn-login {
            background: none;
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: var(--light-blue);
        }

        .btn-signup {
            background: var(--gradient-primary);
            color: var(--white);
            border: none;
            padding: 0.8rem 1.8rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-md);
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* Hero Section */
        .hero {
            max-width: 1400px;
            margin: 0 auto;
            padding: 4rem 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: var(--text-primary);
        }

        .hero-content p {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
            line-height: 1.8;
        }

        .search-container {
            position: relative;
            margin-bottom: 2rem;
        }

        .search-box {
            width: 100%;
            padding: 1rem 1.5rem 1rem 3.5rem;
            border: 2px solid rgba(0, 102, 255, 0.2);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--gray-light);
        }

        .search-box:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: var(--white);
            box-shadow: var(--shadow-md);
        }

        .search-icon {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-blue);
            font-size: 1.3rem;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: var(--white);
            border: none;
            padding: 1rem 2rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-md);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .btn-secondary {
            background: var(--light-blue);
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            padding: 1rem 2rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--white);
        }

        .hero-visual {
            background: var(--gradient-light);
            border-radius: 16px;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .hero-visual::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(0, 102, 255, 0.2) 0%, transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(-50%, -50%); }
            50% { transform: translate(-50%, -60%); }
        }

        .hero-visual-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-visual-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        /* Categories Section */
        .categories-section {
            max-width: 1400px;
            margin: 3rem auto;
            padding: 0 2rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            color: var(--text-primary);
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .category-card {
            background: var(--white);
            border: 2px solid rgba(0, 102, 255, 0.1);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category-card:hover {
            border-color: var(--primary-blue);
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .category-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .category-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
        }

        .category-count {
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        /* Prompt Cards Grid */
        .prompts-section {
            max-width: 1400px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .prompts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .prompt-card {
            background: var(--white);
            border: 1px solid rgba(0, 102, 255, 0.1);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .prompt-card:hover {
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-blue);
            transform: translateY(-6px);
        }

        .prompt-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .prompt-category {
            background: var(--light-blue);
            color: var(--primary-blue);
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .prompt-favorite {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .prompt-favorite:hover {
            transform: scale(1.2);
        }

        .prompt-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
            color: var(--text-primary);
        }

        .prompt-description {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-bottom: 1.2rem;
            line-height: 1.6;
        }

        .prompt-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid rgba(0, 102, 255, 0.1);
        }

        .prompt-difficulty {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary-blue);
        }

        .btn-use {
            background: var(--gradient-primary);
            color: var(--white);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-use:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }

        /* Guide Section */
        .guide-section {
            max-width: 1400px;
            margin: 4rem auto;
            padding: 3rem 2rem;
            background: var(--gradient-light);
            border-radius: 16px;
        }

        .guide-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .guide-header h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .guide-header p {
            font-size: 1.1rem;
            color: var(--text-secondary);
        }

        .guide-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .guide-step {
            background: var(--white);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
        }

        .guide-step:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .guide-step h3 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
            color: var(--text-primary);
        }

        .guide-step p {
            color: var(--text-secondary);
            line-height: 1.8;
        }

        /* Tutorial Cards */
        .tutorials-section {
            max-width: 1400px;
            margin: 4rem auto;
            padding: 0 2rem;
        }

        .tutorials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .tutorial-card {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 102, 255, 0.1);
        }

        .tutorial-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-8px);
        }

        .tutorial-image {
            width: 100%;
            height: 200px;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }

        .tutorial-content {
            padding: 1.5rem;
        }

        .tutorial-content h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.8rem;
            color: var(--text-primary);
        }

        .tutorial-content p {
            font-size: 0.95rem;
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .tutorial-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            color: var(--text-secondary);
            padding-top: 1rem;
            border-top: 1px solid rgba(0, 102, 255, 0.1);
        }

        .duration {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* Footer */
        footer {
            background: var(--gray-dark);
            color: var(--white);
            margin-top: 4rem;
            padding: 3rem 2rem;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h4 {
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.8rem;
        }

        .footer-section a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-section a:hover {
            color: var(--primary-blue);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .hero-content h1 {
                font-size: 2.2rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .cta-buttons {
                flex-direction: column;
            }

            .hero-visual {
                height: 350px;
            }

            .prompts-grid {
                grid-template-columns: 1fr;
            }

            .categories-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Page Sections */
        .page-section {
            display: none;
        }

        .page-section.active {
            display: block;
        }

        .library-header {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .filter-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: var(--white);
            border: 2px solid rgba(0, 102, 255, 0.2);
            padding: 0.8rem 1.2rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filter-btn.active {
            background: var(--gradient-primary);
            color: var(--white);
            border-color: var(--primary-blue);
        }

        .filter-btn:hover {
            border-color: var(--primary-blue);
        }
    </style>

</head>
<body>
<!-- Header & Navigation -->
<header>
<nav>
<div class="logo">PromptMaster</div>
<ul class="nav-links">
<li><a href="{{ route('home') }}">Home</a></li>
<li><a href="{{ route('library') }}">Library</a></li>
<li><a href="{{ route('learn') }}">Learn</a></li>
<li><a href="{{ route('about') }}">About</a></li>
</ul>
<div class="nav-buttons">
<a href="{{ route('login') }}" class="btn-login">Login</a>
<a href="{{ route('signup') }}" class="btn-signup">Sign Up</a>
</div>
</nav>
</header>

<div id="home" class="page-section {{ ($active ?? 'home') === 'home' ? 'active' : '' }}">
<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Master the Art of AI Prompting</h1>
            <p>Learn, discover, and master the best prompt engineering techniques to unlock the full potential of AI.</p>
        <div class="search-container">
            <span class="search-icon">🔍</span>
            <input type="text" class="search-box" placeholder="Search prompts, tutorials, and guides...">
        </div>

        <div class="cta-buttons">
            <a href="{{ route('home') }}#guide" class="btn-primary">Start Learning</a>
            <a href="{{ route('library') }}" class="btn-secondary">Explore Prompts</a>
        </div>
    </div>


    <div class="hero-visual">
        <div class="hero-visual-content">
            <div class="hero-visual-icon">✨</div>
            <h3>4,200+ Ready-Made Prompts</h3>
        </div>
    </div>
</section>

</div>
<!-- Categories Section -->
<section class="categories-section">
    <h2 class="section-title">Browse by Category</h2>
    <div class="categories-grid">
        <div class="category-card">
            <div class="category-icon">💬</div>
            <div class="category-name">ChatGPT Prompts</div>
            <div class="category-count">1,240 prompts</div>
        </div>
        <div class="category-card">
            <div class="category-icon">📱</div>
            <div class="category-name">Marketing Prompts</div>
            <div class="category-count">680 prompts</div>
        </div>
        <div class="category-card">
            <div class="category-icon">💼</div>
                    <div class="category-name">Business Prompts</div>
                    <div class="category-count">920 prompts</div>
                </div>
                <div class="category-card">
                    <div class="category-icon">🎨</div>
                    <div class="category-name">Design Prompts</div>
                    <div class="category-count">560 prompts</div>
                </div>
            </div>
        </section>

        <!-- Featured Prompts -->
        <section class="prompts-section">
            <h2 class="section-title">Featured Prompts</h2>
            <div class="prompts-grid">
                <div class="prompt-card">
                    <div class="prompt-header">
                        <span class="prompt-category">ChatGPT</span>
                        <button class="prompt-favorite">🤍</button>
                    </div>
                    <h3 class="prompt-title">Content Writer Pro</h3>
                    <p class="prompt-description">Generate compelling blog posts, articles, and social media content with AI-powered writing assistance.</p>
                    <div class="prompt-footer">
                        <span class="prompt-difficulty">Beginner</span>
                        <button class="btn-use">Use Prompt</button>
                    </div>
                </div>

                <div class="prompt-card">
                    <div class="prompt-header">
                        <span class="prompt-category">Marketing</span>
                        <button class="prompt-favorite">🤍</button>
                    </div>
                    <h3 class="prompt-title">SEO Optimizer</h3>
                    <p class="prompt-description">Optimize your content for search engines with keyword research, meta descriptions, and SEO best practices.</p>
                    <div class="prompt-footer">
                        <span class="prompt-difficulty">Intermediate</span>
                        <button class="btn-use">Use Prompt</button>
                    </div>
                </div>

                <div class="prompt-card">
                    <div class="prompt-header">
                        <span class="prompt-category">Business</span>
                        <button class="prompt-favorite">🤍</button>
                    </div>
                    <h3 class="prompt-title">Business Plan Generator</h3>
                    <p class="prompt-description">Create comprehensive business plans, market analysis, and financial projections instantly.</p>
                    <div class="prompt-footer">
                        <span class="prompt-difficulty">Advanced</span>
                        <button class="btn-use">Use Prompt</button>
                    </div>
                </div>

                <div class="prompt-card">
                    <div class="prompt-header">
                        <span class="prompt-category">Design</span>
                        <button class="prompt-favorite">🤍</button>
                    </div>
                    <h3 class="prompt-title">UI/UX Designer</h3>
                    <p class="prompt-description">Generate design concepts, user flows, and interface specifications for modern applications.</p>
                    <div class="prompt-footer">
                        <span class="prompt-difficulty">Intermediate</span>
                        <button class="btn-use">Use Prompt</button>
                    </div>
                </div>

                <div class="prompt-card">
                    <div class="prompt-header">
                        <span class="prompt-category">ChatGPT</span>
                        <button class="prompt-favorite">🤍</button>
                    </div>
                    <h3 class="prompt-title">Code Generator</h3>
                    <p class="prompt-description">Write and debug code in multiple programming languages with explanations and best practices.</p>
                    <div class="prompt-footer">
                        <span class="prompt-difficulty">Intermediate</span>
                        <button class="btn-use">Use Prompt</button>
                    </div>
                </div>

                <div class="prompt-card">
                    <div class="prompt-header">
                        <span class="prompt-category">Marketing</span>
                        <button class="prompt-favorite">🤍</button>
                    </div>
                    <h3 class="prompt-title">Email Campaign Master</h3>
                    <p class="prompt-description">Create engaging email campaigns with subject lines, copy, and call-to-action optimization.</p>
                    <div class="prompt-footer">
                        <span class="prompt-difficulty">Beginner</span>
                        <button class="btn-use">Use Prompt</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Guide Section -->
        <div id="learn" class="page-section {{ ($active ?? 'home') === 'learn' ? 'active' : '' }}">
            <section id="guide" class="guide-section">
                <div class="guide-header">
                    <h2>How to Write Perfect AI Prompts</h2>
                    <p>Master the fundamentals of prompt engineering in 5 easy steps</p>
                </div>

                <div class="guide-steps">
                <div class="guide-step">
                    <div class="step-number">1</div>
                    <h3>Define Your Goal</h3>
                    <p>Clearly articulate what you want the AI to accomplish. Be specific about the task, outcome, and context.</p>
                </div>
                <div class="guide-step">
                    <div class="step-number">2</div>
                    <h3>Provide Context</h3>
                    <p>Give the AI background information about your needs. Include relevant details, constraints, and examples.</p>
                </div>
                <div class="guide-step">
                    <div class="step-number">3</div>
                    <h3>Set Parameters</h3>
                    <p>Specify tone, format, length, and style preferences. The more precise, the better the output.</p>
                </div>
                <div class="guide-step">
                    <div class="step-number">4</div>
                    <h3>Iterate & Refine</h3>
                    <p>Test your prompt, review results, and adjust accordingly. Refinement leads to better outcomes.</p>
                </div>
                <div class="guide-step">
                    <div class="step-number">5</div>
                    <h3>Save & Share</h3>
                    <p>Store your successful prompts for future use. Share with your team for consistent results.</p>
                </div>
            </div>
        </section>
    </div>

        <!-- Tutorials Section -->
        <section class="tutorials-section">
            <h2 class="section-title">Learn from Video Tutorials</h2>
            <div class="tutorials-grid">
                <div class="tutorial-card">
                    <div class="tutorial-image">▶️</div>
                    <div class="tutorial-content">
                        <h3>Prompt Engineering Basics</h3>
                        <p>Learn the fundamental principles of writing effective prompts for any AI model.</p>
                        <div class="tutorial-meta">
                            <span class="duration">⏱️ 12 min</span>
                            <span>👁️ 2.4K views</span>
                        </div>
                    </div>
                </div>

                <div class="tutorial-card">
                    <div class="tutorial-image">▶️</div>
                    <div class="tutorial-content">
                        <h3>Advanced Prompt Techniques</h3>
                        <p>Master advanced strategies like chain-of-thought, role-playing, and multi-step prompts.</p>
                        <div class="tutorial-meta">
                            <span class="duration">⏱️ 18 min</span>
                            <span>👁️ 1.8K views</span>
                        </div>
                    </div>
                </div>

                <div class="tutorial-card">
                    <div class="tutorial-image">▶️</div>
                    <div class="tutorial-content">
                        <h3>Prompting for Different Use Cases</h3>
                        <p>Explore tailored prompting strategies for marketing, coding, design, and business tasks.</p>
                        <div class="tutorial-meta">
                            <span class="duration">⏱️ 15 min</span>
                            <span>👁️ 3.2K views</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

<!-- FOOTER -->
<footer>
        <div class="footer-content">
            <div class="footer-section">
                <h4>Product</h4>
                <ul>
                    <li><a href="#">Features</a></li>
                    <li><a href="#">Pricing</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            © {{ date('Y') }} PromptMaster. All rights reserved.
        </div>
    </footer>

    <script>
        // Optional JS for switching pages without reload
        function showPage(id) {
            document.querySelectorAll('.page-section').forEach(
                el => el.classList.remove('active')
            );
            const target = document.getElementById(id);
            if (target) target.classList.add('active');
        }
    </script>

</body>
</html>
