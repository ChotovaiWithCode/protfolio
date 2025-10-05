<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portfolio' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
    <style>
    #mobileMenu {
        transition: max-height 0.3s ease-in-out;
        overflow: hidden;
        max-height: 0;
    }

    #mobileMenu.show {
        max-height: 500px;
    }

    #sliderWrapper {
        overflow: hidden;
    }

    #slider {
        transition: transform 0.5s ease-in-out;
    }
    </style>
</head>

<body class="bg-[#121212] text-white font-sans transition-colors duration-300" id="mainBody">

    {{-- Navbar (available on all pages) --}}
    <header class="bg-[#1a1a1a] text-white px-40">
        <nav class="px-4 py-4 ">
            <div class="h-16 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <img src="{{ asset('images/250.jpg') }}" alt="Logo" class="w-16 h-16 rounded-full">
                    <span class=" font-bold text-4xl" id="brand">CWC</span>
                </div>
                <div class="flex items-center space-x-3 md:hidden">

                    <button id="menuToggle" class="text-white text-2xl focus:outline-none">
                        <i class="fas fa-bars text-3xl"></i>
                    </button>
                </div>
                <div class="hidden md:flex items-center space-x-4 text-lg gap-[40px]">
                    <a href="{{ url('/') }}" class="hover:text-orange-500">Home</a>
                    <a href="#about" class="hover:text-orange-500">About Me</a>
                    <a href="#services" class="hover:text-orange-500">Services</a>
                    <a href="#projects" class="hover:text-orange-500">Projects</a>
                    <a href="#skill" class="hover:text-orange-500">Skill</a>
                    <a href="{{ url('/contact') }}" class="hover:text-orange-500">Contact</a>
                    <button id="downloadBtn"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-md text-sm">
                        Download CV
                    </button>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="themeToggle" class="sr-only peer">
                        <div
                            class="w-16 h-8 bg-gray-300 rounded-full peer peer-checked:bg-orange-500 transition-colors">
                        </div>
                        <div
                            class="absolute left-0.5 top-0.5 w-[1.9rem] h-[1.75rem] bg-white rounded-full shadow transform transition-transform peer-checked:translate-x-full">
                        </div>
                    </label>
                </div>
            </div>

            <div id="mobileMenu" class="md:hidden flex flex-col mt-4 space-y-2 text-sm">
                <a href="{{ url('/') }}" class="hover:text-orange-500">Home</a>
                <a href="#about" class="hover:text-orange-500">About Me</a>
                <a href="#services" class="hover:text-orange-500">Services</a>
                <a href="#projects" class="hover:text-orange-500">Projects</a>
                <a href="#testimonials" class="hover:text-orange-500">Testimonials</a>
                <a href="{{ url('/contact') }}" class="hover:text-orange-500">Contact</a>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="themeToggleMobile" class="sr-only peer">
                    <div class="w-16 h-8 bg-gray-300 rounded-full peer peer-checked:bg-orange-500 transition-colors">
                    </div>
                    <div
                        class="absolute left-0.5 top-0.5 w-[1.9rem] h-[1.75rem] bg-white rounded-full shadow transform transition-transform peer-checked:translate-x-full">
                    </div>
                </label>
                <button
                    class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-md text-sm w-full">Download
                    CV</button>

            </div>
        </nav>

    </header>
    <div class="container mx-auto">



        {{-- Main page content --}}
        @yield('content')

    </div>
    <footer class="bg-[#1a1a1a] text-white text-sm pt-10 pb-4">
        <div class="container mx-auto px-4">


            <!-- Navigation Links -->
            <div class="flex flex-wrap justify-center gap-4 md:gap-8 text-center mb-6">
                <a href="#home" class="hover:text-orange-500 transition">Home</a>
                <a href="#about" class="hover:text-orange-500 transition">About Me</a>
                <a href="#services" class="hover:text-orange-500 transition">Services</a>
                <a href="#projects" class="hover:text-orange-500 transition">Projects</a>
                <a href="#testimonials" class="hover:text-orange-500 transition">Testimonials</a>
                <a href="#contact" class="hover:text-orange-500 transition">Contact</a>
            </div>

            <!-- Social Icons -->
            <div class="flex justify-center gap-6 mb-6">
                <a href="#" class="hover:text-orange-500 text-lg"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="hover:text-orange-500 text-lg"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-orange-500 text-lg"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-orange-500 text-lg"><i class="fab fa-linkedin-in"></i></a>
            </div>

            <!-- Divider -->
            <div class="border-t border-gray-700 my-4"></div>

            <!-- Copyright -->
            <p class="text-center text-gray-400 text-xs">
                © 2023 <span class="text-orange-500 font-semibold">Chotovai</span> All Rights Reserved , Inc.
            </p>
        </div>
    </footer>


    @stack('scripts')
    <script>
    document.getElementById("downloadBtn").addEventListener("click", () => {
        const a = document.createElement("a");
        a.href = "files/Dip_Sarker_CV.pdf"; 
        a.download = "Dip_Sarker_CV.pdf";
        a.click();
    });
    </script>
</body>

</html>