@extends('layouts.marketing')

@section('title', 'Contact Aayush Nepal - Digital Marketing Expert | Get Free Consultation')
@section('description', 'Contact Aayush Nepal, top digital marketing expert in Nepal. Get free consultation for social media marketing, lead generation, and performance marketing services. Located in Kathmandu.')
@section('keywords', 'contact digital marketer Nepal, marketing consultation Kathmandu, social media marketing expert contact, lead generation specialist Nepal, digital marketing services contact')
@section('og_title', 'Contact Marketing Expert Aayush Nepal - Free Consultation Available')
@section('og_description', 'Ready to grow your business? Contact Aayush Nepal for expert digital marketing consultation. Specializing in social media marketing and lead generation in Nepal.')

@section('content')
    <section class="w-full py-12 md:py-20 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12 md:mb-16">
                <h1 class="text-3xl md:text-5xl font-bold leading-tight text-peacock mb-4">
                    Contact Digital Marketing Expert in Nepal
                </h1>
                <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto">
                    Get expert digital marketing consultation to grow your business in Nepal. Specializing in social media marketing, lead generation, and performance marketing.
                </p>
            </div>

            <div class="lg:flex lg:gap-12 text-peacock">
                <!-- Contact Info -->
                <div class="lg:w-1/2 mb-10 lg:mb-0">
                    <h2 class="text-2xl md:text-3xl font-bold mb-8 text-peacock">
                        Contact <span class="text-orange-500">Info</span>
                    </h2>

                    <div class="space-y-6">
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                            <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-envelope text-white"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-peacock">Email</h4>
                                <a href="mailto:aayushnepal@marketingwithaayush.com"
                                    class="text-gray-700 hover:text-orange-500 transition-colors">
                                    aayushnepal@marketingwithaayush.com
                                </a>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                            <div class="w-12 h-12 bg-peacock rounded-full flex items-center justify-center">
                                <i class="fas fa-phone text-white"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-peacock">Phone</h4>
                                <div class="flex flex-col gap-1">
                                    <a href="tel:+9779861824111" class="text-gray-700 hover:text-orange-500 transition-colors">
                                        +977 9861824111
                                    </a>
                                    <a href="https://wa.me/message/QEQIYOGO4ZX7M1" class="text-green-600 hover:text-green-700 transition-colors text-sm">
                                        <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                            <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-semibold text-peacock">Location</h4>
                                <p class="text-gray-700">Kathmandu, Nepal</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:w-1/2">
                    <div class="bg-gray-50 rounded-2xl p-6 md:p-8">
                        <h3 class="text-xl md:text-2xl font-bold text-peacock mb-2">
                            Want to Discuss How to <span class="text-orange-500">Elevate</span> Your Business?
                        </h3>
                        <p class="text-gray-700 mb-6">
                            Fill out the form, and I'll be in touch soon to discuss how we can work together.
                        </p>

                        <form id="contactForm" class="space-y-4">
                            @csrf
                            <div>
                                <label for="name" class="block text-peacock font-semibold mb-2">
                                    Name of Company/Individual <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" name="name" placeholder="Enter company or individual name"
                                    required
                                    class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:border-orange-500 transition-colors duration-300" />
                            </div>

                            <div>
                                <label for="service" class="block text-peacock font-semibold mb-2">
                                    Required Service <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="service" name="service" placeholder="Enter required service" required
                                    class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:border-orange-500 transition-colors duration-300" />
                            </div>

                            <div>
                                <label for="email" class="block text-peacock font-semibold mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" id="email" name="email" placeholder="you@example.com" required
                                    class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:border-orange-500 transition-colors duration-300" />
                            </div>

                            <div>
                                <label for="whatsapp" class="block text-peacock font-semibold mb-2">
                                    WhatsApp Number <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" id="whatsapp" name="whatsapp" placeholder="Enter WhatsApp number" required
                                    class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:border-orange-500 transition-colors duration-300" />
                            </div>

                            <div>
                                <label for="message" class="block text-peacock font-semibold mb-2">
                                    Your Message <span class="text-red-500">*</span>
                                </label>
                                <textarea id="message" name="message"
                                    placeholder="Tell us about your project or marketing goals" rows="4" required
                                    class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:border-orange-500 transition-colors duration-300 resize-none"></textarea>
                            </div>

                            <div class="pt-4">
                                <button type="submit"
                                    class="w-full bg-peacock text-white px-8 py-4 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-500">
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('contactForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.innerHTML = 'Sending...';
            submitBtn.disabled = true;

            fetch('{{ route("contact.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Message Sent!',
                            text: data.message,
                            confirmButtonColor: '#1e40af'
                        });
                        this.reset();

                        // Track contact event
                        if (typeof trackContact === 'function') {
                            trackContact();
                        }
                    } else {
                        throw new Error(data.message || 'Something went wrong');
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: error.message || 'Failed to send message. Please try again.',
                        confirmButtonColor: '#dc2626'
                    });
                })
                .finally(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
        });
    </script>
@endpush