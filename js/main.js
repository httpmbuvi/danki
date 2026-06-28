document.addEventListener('DOMContentLoaded', () => {
    // Theme Toggler
    const themeToggle = document.getElementById('themeToggle');
    const body = document.documentElement;
    const currentTheme = localStorage.getItem('theme') || 'light';
    
    body.setAttribute('data-theme', currentTheme);
    updateToggleIcon(currentTheme);

    if(themeToggle) {
        themeToggle.addEventListener('click', () => {
            let targetTheme = 'light';
            if (body.getAttribute('data-theme') === 'light') {
                targetTheme = 'dark';
            }
            body.setAttribute('data-theme', targetTheme);
            localStorage.setItem('theme', targetTheme);
            updateToggleIcon(targetTheme);
        });
    }

    function updateToggleIcon(theme) {
        if(!themeToggle) return;
        if(theme === 'dark') {
            themeToggle.innerHTML = '<i class="fa-solid fa-sun text-warning"></i>';
        } else {
            themeToggle.innerHTML = '<i class="fa-solid fa-moon"></i>';
        }
    }

    // Navbar Scroll Effect & Back to Top
    const navbar = document.querySelector('.navbar');
    const backToTop = document.getElementById('backToTop');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        if (window.scrollY > 300) {
            if(backToTop) backToTop.classList.add('show');
        } else {
            if(backToTop) backToTop.classList.remove('show');
        }
    });

    if(backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Scroll Reveal Animation
    function reveal() {
        var reveals = document.querySelectorAll(".reveal");
        var windowHeight = window.innerHeight;
        
        reveals.forEach(element => {
            var elementTop = element.getBoundingClientRect().top;
            var elementVisible = 100;
            if (elementTop < windowHeight - elementVisible) {
                element.classList.add("active");
                
                // Animated Counters logic inside reveal
                if(element.classList.contains('stats-section')) {
                    const counters = document.querySelectorAll('.counter');
                    counters.forEach(counter => {
                        if(counter.getAttribute('data-animated') !== 'true') {
                            const target = +counter.getAttribute('data-target');
                            const increment = target / 100;
                            let count = 0;
                            const updateCount = () => {
                                count += increment;
                                if(count < target) {
                                    counter.innerText = Math.ceil(count);
                                    requestAnimationFrame(updateCount);
                                } else {
                                    counter.innerText = target;
                                }
                            };
                            updateCount();
                            counter.setAttribute('data-animated', 'true');
                        }
                    });
                }
            }
        });
    }
    window.addEventListener("scroll", reveal);
    reveal(); // Trigger on load

    // Smooth Scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if(targetId === '#') return;
            const target = document.querySelector(targetId);
            if(target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // Fetch Projects for Home
    const featuredProjects = document.getElementById('featuredProjects');
    if (featuredProjects) {
        fetch('api/projects.php')
            .then(res => res.json())
            .then(data => {
                if(data.success && data.data.length > 0) {
                    let html = '';
                    const toShow = data.data.slice(0, 6);
                    toShow.forEach(p => {
                        html += `
                        <div class="col-lg-4 col-md-6 mb-4 reveal zoom-in">
                            <div class="portfolio-card glass h-100">
                                <img src="${p.thumbnail || 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&auto=format&fit=crop&q=60'}" alt="${p.title}">
                                <div class="portfolio-overlay">
                                    <h4 class="fw-bold mb-2">${p.title}</h4>
                                    <p class="small mb-4">${p.category}</p>
                                    <a href="portfolio.html" class="btn btn-premium btn-sm rounded-pill px-4">View Project</a>
                                </div>
                            </div>
                        </div>`;
                    });
                    featuredProjects.innerHTML = html;
                    reveal(); // Re-trigger reveal for new elements
                }
            });
    }
    
    // Fetch Tutorials for Preview
    const tutorialsPreview = document.getElementById('tutorialsPreview');
    if (tutorialsPreview) {
        fetch('api/tutorials.php')
            .then(res => res.json())
            .then(data => {
                if(data.success && data.data.length > 0) {
                    let html = '';
                    const toShow = data.data.slice(0, 3);
                    toShow.forEach(t => {
                        html += `
                        <div class="col-lg-4 col-md-6 mb-4 reveal fade-up">
                            <div class="glass p-0 h-100 overflow-hidden" style="border-radius:20px; transition:transform 0.3s; cursor:pointer;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'">
                                <img src="${t.thumbnail_path || 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&auto=format&fit=crop&q=60'}" class="img-fluid w-100" style="height:200px; object-fit:cover;">
                                <div class="p-4">
                                    <span class="badge bg-primary mb-3">${t.category}</span>
                                    <h5 class="fw-bold mb-3">${t.title}</h5>
                                    <p class="text-muted small mb-4">${t.content.substring(0, 100)}...</p>
                                    <a href="tutorials.html" class="text-primary fw-bold text-decoration-none">Read More <i class="fa-solid fa-arrow-right ms-2"></i></a>
                                </div>
                            </div>
                        </div>`;
                    });
                    tutorialsPreview.innerHTML = html;
                    reveal();
                }
            });
    }
});
