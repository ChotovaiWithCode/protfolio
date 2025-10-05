 // Theme Toggle
        const body = document.getElementById("mainBody");
        const brand = document.getElementById("brand");

        const toggleSwitches = [
            document.getElementById("themeToggle"),
            document.getElementById("themeToggleMobile")
        ];

        toggleSwitches.forEach(toggle => {
            if (toggle) {
                toggle.addEventListener("change", () => {
                    body.classList.toggle("bg-white");
                    body.classList.toggle("text-black");
                    body.classList.toggle("bg-[#121212]");
                    body.classList.toggle("text-white");


                    menuToggle.classList.toggle("text-black");
                    menuToggle.classList.toggle("text-white");




                    brand.classList.toggle("text-black");
                    brand.classList.toggle("text-white");


                   
                    document.querySelectorAll(".card").forEach(card => {
                        card.classList.toggle("bg-gray-100");
                        card.classList.toggle("text-black");
                        card.classList.toggle("bg-gray-900");
                        card.classList.toggle("text-white");
                    });


                    document.querySelectorAll(".project").forEach(project => {
                        project.classList.toggle("bg-gray-100");
                        project.classList.toggle("text-black");
                        project.classList.toggle("bg-gray-900");
                        project.classList.toggle("text-white");
                    });

                    document.querySelectorAll(".theme-card").forEach(card => {
                        card.classList.toggle("bg-gray-100");
                        card.classList.toggle("text-black");
                        card.classList.toggle("bg-gray-900");
                        card.classList.toggle("text-white");

                    });
                });
            }
        });