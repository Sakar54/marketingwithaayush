@extends('layouts.marketing')

@section('title', 'Contact Us - Marketing With Aayush')

@section('content')
<section class="w-full py-12 md:py-20 px-4 sm:px-6 md:px-12 lg:px-16 bg-white">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12 md:mb-16">
            <h1 class="text-3xl md:text-5xl font-bold leading-tight text-peacock mb-4">
                I'm Here to Help
            </h1>
            <p class="text-lg md:text-xl text-gray-600 max-w-2xl mx-auto">
                Let's discuss how we can work together to elevate your business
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
                            <a href="mailto:aayu***rtwork@gmail.com" class="text-gray-700 hover:text-orange-500 transition-colors">
                                aayu***rtwork@gmail.com
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                        <div class="w-12 h-12 bg-peacock rounded-full flex items-center justify-center">
                            <i class="fas fa-phone text-white"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-peacock">Phone</h4>
                            <a href="tel:+977986**24111" class="text-gray-700 hover:text-orange-500 transition-colors">
                                +977 98***24111
                            </a>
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
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-peacock font-semibold mb-2">
                                    Name <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="name" name="name" placeholder="Enter your name" required 
                                       class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:border-orange-500 transition-colors duration-300" />
                            </div>
                            <div>
                                <label for="mobile" class="block text-peacock font-semibold mb-2">
                                    Mobile Number <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" id="mobile" name="mobile" placeholder="Enter your mobile number" required 
                                       class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:border-orange-500 transition-colors duration-300" />
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-peacock font-semibold mb-2">
                                Email ID <span class="text-red-500">*</span>
                            </label>
                            <input type="email" id="email" name="email" placeholder="you@example.com" required 
                                   class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:border-orange-500 transition-colors duration-300" />
                        </div>

                        <div>
                            <label for="message" class="block text-peacock font-semibold mb-2">Message</label>
                            <textarea id="message" name="message" placeholder="Tell us about your project or marketing goals" rows="4" 
                                      class="w-full border-2 border-gray-300 rounded-xl px-4 py-3 text-gray-800 focus:outline-none focus:border-orange-500 transition-colors duration-300 resize-none"></textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-peacock text-white px-8 py-4 rounded-tr-3xl rounded-bl-3xl rounded-br-3xl font-semibold transform transition-all duration-300 hover:-translate-y-1 hover:scale-105 hover:bg-orange-500">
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
    document.getElementById('contactForm').addEventListener('submit', function(e) {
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