@extends('layouts.app')

@section('content')
<body class="bg-[#121212] text-white font-sans transition-colors duration-300" id="mainBody">

<!-- Contact Section -->
<section class=" py-16 px-6 ">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        
        <!-- Contact Text & Info -->
        <div>
            <h2 class="text-4xl sm:text-5xl font-bold mb-6 text-orange-500">Let's Talk</h2>
            <p class="text-gray-400 mb-8">Feel free to reach out to me through this form. Whether you have a project in mind, a question, or just want to say hi — I'm always open to discussing new ideas and opportunities.</p>
            
            <div class="space-y-4 text-gray-300">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-envelope text-orange-500 text-xl"></i>
                    <span>youremail@example.com</span>
                </div>
                <div class="flex items-center space-x-4">
                    <i class="fas fa-phone-alt text-orange-500 text-xl"></i>
                    <span>+880 1234 567 890</span>
                </div>
                <div class="flex items-center space-x-4">
                    <i class="fas fa-map-marker-alt text-orange-500 text-xl"></i>
                    <span>Dhaka, Bangladesh</span>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="bg-[#1e1e1e] rounded-xl p-8 shadow-xl">
            <form method="POST" action="{{ route('contact.send') }}" class="space-y-6">
                @csrf

                <div class="relative">
                    <input type="text" name="name" id="name" required
                        class="peer w-full p-4 py-6 bg-transparent border border-gray-600 rounded-md text-white placeholder-transparent focus:outline-none focus:border-orange-500" 
                        placeholder="Your Name">
                    <label for="name"
                        class="absolute left-4 top-1 text-gray-400 text-sm transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-500 peer-focus:top-2 peer-focus:text-sm peer-focus:text-orange-500">Name</label>
                </div>

                <div class="relative">
                    <input type="email" name="email" id="email" value="{{request('email')}}" required
                        class="peer w-full p-4 py-6 bg-transparent border border-gray-600 rounded-md text-white placeholder-transparent focus:outline-none focus:border-orange-500" 
                        placeholder="Your Email">
                    <label for="email"
                        class="absolute left-4 top-1 text-gray-400 text-sm transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-500 peer-focus:top-2 peer-focus:text-sm peer-focus:text-orange-500">Email</label>
                </div>

                <div class="relative">
                    <textarea name="message" id="message" rows="4" required
                        class="peer w-full p-4 py-6 bg-transparent border border-gray-600 rounded-md text-white placeholder-transparent focus:outline-none focus:border-orange-500 resize-none" 
                        placeholder="Your Message"></textarea>
                    <label for="message"
                        class="absolute left-4 top-1 text-gray-400 text-sm transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-500 peer-focus:top-2 peer-focus:text-sm peer-focus:text-orange-500">Message</label>
                </div>

                <button type="submit"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-md font-semibold transition duration-300">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</section>

@endsection


@push('scripts')
<script src="{{ asset('js/main.js') }}"></script>
<script src="{{ asset('js/theme.js') }}"></script>

@endpush
</body>


