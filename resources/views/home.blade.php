@extends('layouts.app')

@section('content')

<body class="bg-[#121212] text-white font-sans transition-colors duration-300" id="mainBody">

    <div class="container mx-auto ">



        <!-- Hero Section -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center px-4 py-16">
            <div>
                <p class="text-sm mb-2">Hi I am</p>
                <h2 class="text-orange-400 text-lg font-semibold">Dip Sarker</h2>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold leading-tight">Web Developer</h1>
                <p class="mt-4 mb-4 text-gray-400 text-sm sm:text-base">Motivated and detail-oriented professional with
                    strong
                    problemsolving abilities and a passion for learning. Skilled in communication, adaptability, and
                    project
                    development. Committed to delivering quality results and continuous growth.
                </p>
                <a href="{{ url('/contact') }}" class="mt-6 bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md text-sm">Hire
                    Me</a>
            </div>
            <div class="flex justify-center">
                <img src="{{ asset('images/im.png') }}" alt="Dip"
                    class="rounded-full w-40 h-40 sm:w-52 sm:h-52 md:w-60 md:h-60 object-cover border-4 border-orange-500">
            </div>
        </section>

        <!-- About Me Section -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center px-4 py-12">
            <div class="">
                <h2 class="text-2xl sm:text-3xl font-bold mb-4">About Me</h2>
                <p class="text-gray-400 mb-6 text-sm sm:text-base">Lorem ipsum dolor sit amet consectetur. Tristique
                    amet
                    sed massa nibh lectus netus in. Aliquet donec morbi convallis pretium. Turpis tempus pharetra</p>
            </div>
            <div>

                <div class="space-y-4">
                    <skillbar name="HTML" value="98"></skillbar>
                    <skillbar name="CSS" value="97"></skillbar>
                    <skillbar name="JavaScript" value="85"></skillbar>
                    <skillbar name="PHP" value="90"></skillbar>


                </div>
                <button
                    class="mt-6 bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md text-sm float-right">See
                    More</button>
            </div>
        </section>

        <!-- Services Section -->
        <section class="text-center py-12 px-4">
            <h2 class="text-4xl font-bold mb-4">Services</h2>
            <p class="max-w-xl mx-auto text-gray-400 mb-10">
                Lorem ipsum dolor sit amet consectetur. Tristique amet sed massa nibh lectus netus in. Aliquet donec
                morbi convallis pretium
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto" id="serviceCards">

            </div>
        </section>

        <!-- My Projects Section -->
        <section class="text-center py-12 px-4">
            <h2 class="text-4xl font-bold mb-4">My Projects</h2>
            <p class="max-w-xl mx-auto text-gray-400 mb-8">
                Lorem ipsum dolor sit amet consectetur. Mollis erat duis aliquam mauris est risus lectus. Phasellus
                consequat urna tellus
            </p>

            <!-- Filter Buttons -->
            <div class="flex flex-wrap justify-center gap-4 mb-8">

                <button data-category="all" onclick="filterProjects('all')"
                    class="filter-btn bg-orange-500 text-white px-4 py-1 rounded-full">All</button>
                <button data-category="uiux" onclick="filterProjects('uiux')"
                    class="filter-btn bg-gray-400 text-black px-4 py-1 rounded-full">UI/UX</button>
                <button data-category="web" onclick="filterProjects('web')"
                    class="filter-btn bg-gray-400 text-black px-4 py-1 rounded-full">Web Design</button>
                <button data-category="app" onclick="filterProjects('app')"
                    class="filter-btn bg-gray-400 text-black px-4 py-1 rounded-full">App Design</button>
                <button data-category="graphic" onclick="filterProjects('graphic')"
                    class="filter-btn bg-gray-400 text-black px-4 py-1 rounded-full">Graphic Design</button>


            </div>

            <!-- Projects Grid -->
            <div id="projectGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
                <div class="project uiux bg-white text-black rounded-xl p-6">UI/UX Project</div>
                <div class="project web bg-white text-black rounded-xl p-6">Web Design Project</div>
                <div class="project graphic bg-white text-black rounded-xl p-6">Graphic Design Project</div>
            </div>
        </section>


        <!-- Portfolio Section -->
        <section class="py-12 px-4 md:px-8 lg:px-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                <!-- Card 1 -->
                <div class="theme-card bg-white text-black  p-6 rounded-xl overflow-hidden shadow-lg">

                    <img src="crud.PNG" alt="AirCalling" class="w-full h-[300px] object-cover">
                    <div class="p-4">
                        <p class="text-sm text-orange-400 font-medium">Web Design</p>
                        <h3 class="font-semibold text-lg mt-1">AirCalling Landing Page Design</h3>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="theme-card bg-white text-black p-6  rounded-xl overflow-hidden shadow-lg">

                    <img src="c.PNG" alt="Business" class="w-full h-[300px] object-cover">
                    <div class="p-4">
                        <p class="text-sm text-orange-400 font-medium">Web Design</p>
                        <h3 class="font-semibold text-lg mt-1">Business Landing Page Design</h3>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="theme-card  bg-white text-black p-6 rounded-xl overflow-hidden shadow-lg">

                    <img src="dashboard2.PNG" alt="Ecom" class="w-full h-[300px] object-cover">
                    <div class="p-4">
                        <p class="text-sm text-orange-400 font-medium">Web Design</p>
                        <h3 class="font-semibold text-lg mt-1">Ecom Web Page Design</h3>
                    </div>
                </div>

            </div>
        </section>

        <!-- Testimonials Section -->
        <section class="text-center py-16 px-6 md:px-12 lg:px-24">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Testimonials</h2>
            <p class="text-gray-400 max-w-2xl mx-auto text-sm md:text-base">
                Lorem ipsum dolor sit amet consectetur. Tristique amet sed massa nibh lectus netus in.
                Aliquet donec morbi convallis pretium
            </p>



            <div class="overflow-hidden max-w-full mt-10 sm:max-w-[600px] md:max-w-[700px] mx-auto">
                <div id="slider" class="flex transition-transform duration-700 ease-in-out"></div>
            </div>
            <div id="dots" class="flex justify-center mt-4 space-x-2"></div>

        </section>

        <!-- mail Section -->
        <section class="text-center py-16 px-6 md:px-12 lg:px-24">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Let's Design Together</h2>
            <p class="text-gray-400 max-w-2xl mx-auto text-sm md:text-base">
                Lorem ipsum dolor sit amet consectetur. Tristique amet sed massa nibh lectus netus in.
                Aliquet donec morbi convallis pretium
            </p>

            <form method="GET" action="/contact"
                class="mt-6 flex flex-col sm:flex-row gap-4 sm:justify-center max-w-xl mx-auto w-full">
                <input type="email" name="email" placeholder="Enter your email"
                    class="text-black px-6 py-2 rounded-md text-sm w-full sm:w-auto flex-1" required />
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md text-sm w-full sm:w-auto">
                    Contact Me
                </button>
            </form>
     
        </section>




    </div>


</body>

@endsection

@push('scripts')
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/theme.js') }}"></script>

@endpush