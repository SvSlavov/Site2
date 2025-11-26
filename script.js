document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navLinks = document.getElementById('navLinks');
    
    if (mobileMenuToggle) {
        mobileMenuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    const deleteButtons = document.querySelectorAll('.delete-btn');
    
    deleteButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            if (!confirm('Are you sure you want to delete this listing?')) {
                e.preventDefault();
            }
        });
    });

    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease-out';
        observer.observe(card);
    });

    const searchForm = document.querySelector('.search-form');
    const gridContainer = document.querySelector('.grid');

    if (searchForm && gridContainer) {
        const inputs = searchForm.querySelectorAll('input');
        
        const fetchResults = async () => {
            const formData = new FormData(searchForm);
            const params = new URLSearchParams(formData);
            
            try {
                const response = await fetch(`search.php?${params.toString()}`);
                const cars = await response.json();
                
                gridContainer.innerHTML = '';
                
                if (cars.length > 0) {
                    cars.forEach(car => {
                        const card = document.createElement('div');
                        card.className = 'card';
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        card.innerHTML = `
                            <img src="${car.image_url}" alt="${car.make} ${car.model}">
                            <div class="card-content">
                                <h3>${car.year} ${car.make} ${car.model}</h3>
                                <p class="price">$${parseFloat(car.price).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})}</p>
                                <p><i class="fas fa-tachometer-alt"></i> ${parseInt(car.mileage).toLocaleString()} miles • <i class="fas fa-gas-pump"></i> ${car.fuel}</p>
                                <a href="car-details.php?id=${car.id}" class="btn" style="width: 100%; margin-top: 1rem;">View Details</a>
                            </div>
                        `;
                        gridContainer.appendChild(card);
                        
                        observer.observe(card);
                    });
                } else {
                    gridContainer.innerHTML = '<p>No vehicles found matching your criteria.</p>';
                }
            } catch (error) {
                console.error('Error fetching results:', error);
            }
        };

        inputs.forEach(input => {
            input.addEventListener('input', () => {
                fetchResults();
            });
        });
        
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            fetchResults();
        });
    }

    const canvas = document.getElementById('bg-canvas');
    const ctx = canvas.getContext('2d');
    let particlesArray;

    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    class Particle {
        constructor(x, y, directionX, directionY, size, color) {
            this.x = x;
            this.y = y;
            this.directionX = directionX;
            this.directionY = directionY;
            this.size = size;
            this.color = color;
        }
        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2, false);
            ctx.fillStyle = this.color;
            ctx.fill();
        }
        update() {
            if (this.x > canvas.width || this.x < 0) {
                this.directionX = -this.directionX;
            }
            if (this.y > canvas.height || this.y < 0) {
                this.directionY = -this.directionY;
            }
            this.x += this.directionX;
            this.y += this.directionY;
            this.draw();
        }
    }

    function init() {
        particlesArray = [];
        let numberOfParticles = (canvas.height * canvas.width) / 9000;
        for (let i = 0; i < numberOfParticles; i++) {
            let size = (Math.random() * 5) + 1;
            let x = (Math.random() * ((innerWidth - size * 2) - (size * 2)) + size * 2);
            let y = (Math.random() * ((innerHeight - size * 2) - (size * 2)) + size * 2);
            let directionX = (Math.random() * 2) - 1;
            let directionY = (Math.random() * 2) - 1;
            let color = '#2563eb22';

            particlesArray.push(new Particle(x, y, directionX, directionY, size, color));
        }
    }

    function animate() {
        requestAnimationFrame(animate);
        ctx.clearRect(0, 0, innerWidth, innerHeight);
        for (let i = 0; i < particlesArray.length; i++) {
            particlesArray[i].update();
        }
        connect();
    }

    function connect() {
        let opacityValue = 1;
        for (let a = 0; a < particlesArray.length; a++) {
            for (let b = a; b < particlesArray.length; b++) {
                let distance = ((particlesArray[a].x - particlesArray[b].x) * (particlesArray[a].x - particlesArray[b].x))
                    + ((particlesArray[a].y - particlesArray[b].y) * (particlesArray[a].y - particlesArray[b].y));
                if (distance < (canvas.width/7) * (canvas.height/7)) {
                    opacityValue = 1 - (distance/20000);
                    ctx.strokeStyle = 'rgba(37, 99, 235,' + opacityValue + ')';
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
                    ctx.lineTo(particlesArray[b].x, particlesArray[b].y);
                    ctx.stroke();
                }
            }
        }
    }

    window.addEventListener('resize', () => {
        canvas.width = innerWidth;
        canvas.height = innerHeight;
        init();
    });

    init();
    animate();
});