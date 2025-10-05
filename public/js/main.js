  // Mobile Menu Toggle
        const menuToggle = document.getElementById("menuToggle");
        const mobileMenu = document.getElementById("mobileMenu");
        menuToggle.addEventListener("click", () => {
            mobileMenu.classList.toggle("show");
        });

        // Replace <SkillBar /> with progress bars
        document.querySelectorAll("skillbar").forEach(bar => {
            const name = bar.getAttribute("name");
            const value = bar.getAttribute("value");
            const container = document.createElement("div");
            container.innerHTML = `
        <div>
            <div class="flex justify-between text-sm">
                <span>${name}</span>
                <span>${value}%</span>
            </div>
            <div class="w-full bg-gray-700 rounded-full h-2">
                <div class="bg-orange-500 h-2 rounded-full" style="width: ${value}%"></div>
            </div>
        </div>
    `;
            bar.replaceWith(container);
        });


       //project card filter

        function filterProjects(category) {
            const projects = document.querySelectorAll('.project');
            const buttons = document.querySelectorAll('.filter-btn');

            // Filter project cards
            projects.forEach(project => {
                project.style.display = (category === 'all' || project.classList.contains(category)) ? 'block' : 'none';
            });

            // Reset all buttons
            buttons.forEach(btn => {
                btn.classList.remove('bg-orange-500', 'text-white');
                btn.classList.add('bg-gray-400', 'text-black');
            });

            // Highlight the active button
            const activeBtn = document.querySelector(`[data-category="${category}"]`);
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'text-black');
                activeBtn.classList.add('bg-orange-500', 'text-white');
            }
        }


        //api use 
        const image_api = "D0gZPFR2_JoDkjwTA3rT-X9FoIgPZ7dtAjd71aS7Tm0";

        const services = [
            { title: "UI/UX", description: "Design intuitive user interfaces", keyword: "coding" },
            { title: "Web Development", description: "Beautiful web applications", keyword: "app design" },
            { title: "Graphic Design", description: "Creative graphic artwork", keyword: "graphic design" }
        ];

        const cardContainer = document.getElementById("serviceCards");

        async function fetchImage(keyword) {
            try {
                const url = `https://api.unsplash.com/photos/random?query=${encodeURIComponent(keyword)}&client_id=${image_api}`;
                const response = await fetch(url);

                if (!response.ok) throw new Error("Unsplash API error");

                const data = await response.json();
                return data.urls?.regular || "https://via.placeholder.com/600x400?text=Image+Not+Found";
            } catch (error) {
                console.error("Failed to fetch image:", error);
                return "https://via.placeholder.com/600x400?text=No+Image";
            }
        }


        async function loadCards() {
            for (const service of services) {
                const imgUrl = await fetchImage(service.keyword);

                const card = document.createElement("div");
                card.className = "card bg-white text-black rounded-xl p-6 text-left space-y-4";

                card.innerHTML = `
            <img src="${imgUrl}" alt="${service.title}" class="h-[300px] w-[400px] object-cover rounded-lg mx-auto">
            <h3 class="text-xl font-semibold">${service.title}</h3>
            <p class="text-gray-500">${service.description}</p>
            `;


                cardContainer.appendChild(card);
            }
        }

        loadCards();


//slide api
const slider = document.getElementById("slider");
const dotsContainer = document.getElementById("dots");

const keywords = ["nature", "technology", "city"];
const accessKey = "BFoukXtsUfVzWxbbcIK28ucUMgSzObj3uj2jqO1Dv6Y";
let index = 0;
let imageWidth = 0;
let totalImages = 0;
let dots = [];

function updateImageWidth() {
    imageWidth = slider.parentElement.clientWidth;
}

window.addEventListener("resize", () => {
    updateImageWidth();
    updateSlider();
});

async function loadImages() {
    updateImageWidth();

    for (let keyword of keywords) {
        try {
            const res = await fetch(`https://api.unsplash.com/photos/random?query=${keyword}&client_id=${accessKey}`);
            if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
            const data = await res.json();
            const imgUrl = `${data.urls.raw}&w=700&h=300&fit=crop`;

            const img = document.createElement("img");
            img.src = imgUrl;
            img.alt = keyword;
            img.className = "w-full aspect-[7/3] object-cover inline-block";
            slider.appendChild(img);
        } catch (error) {
            const fallbackImg = document.createElement("img");
            fallbackImg.src = "https://via.placeholder.com/700x300?text=Error";
            fallbackImg.alt = "Fallback";
            fallbackImg.className = "w-full aspect-[7/3] object-cover inline-block";
            slider.appendChild(fallbackImg);
        }

        const dot = document.createElement("button");
        dot.className = "w-5 h-3 rounded-full bg-gray-400 hover:bg-gray-600 transition-all";
        dot.addEventListener("click", () => goToSlide(totalImages));
        dotsContainer.appendChild(dot);
        dots.push(dot);
        totalImages++;
    }

    highlightDot(index);
    setInterval(autoSlide, 3000);
}

function autoSlide() {
    index = (index + 1) % totalImages;
    updateSlider();
}

function goToSlide(i) {
    index = i;
    updateSlider();
}

function updateSlider() {
    slider.style.transform = `translateX(-${index * imageWidth}px)`;
    highlightDot(index);
}

function highlightDot(activeIndex) {
    dots.forEach((dot, i) => {
        dot.classList.toggle("bg-orange-600", i === activeIndex);
        dot.classList.toggle("bg-gray-300", i !== activeIndex);
    });
}

loadImages();
