<footer class="bg-[#1A1A1A] text-white py-12">
    <div class="container mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-8">
            {{-- Brand Column --}}
            <div>
                <a href="/" class="flex items-center space-x-2 mb-4 group">
                    <div class="w-10 h-10 bg-[#8B5A2B] rounded-full flex items-center justify-center">
                        <span class="text-white text-xl font-bold">V</span>
                    </div>
                    <span class="text-xl font-semibold">Vumbi Ventures</span>
                </a>
                <p class="text-[#C7B5A6] text-sm leading-relaxed">
                    Honest guides, upfront prices and vetted local partners for safaris, culture and adventure across
                    Kenya and East Africa.
                </p>

                <address class="not-italic text-sm text-[#C7B5A6] mt-4 space-y-1">
                    <p>Nakuru, Kenya</p>
                    <p><a href="mailto:{{ config('seo.email') }}" class="hover:text-white">{{ config('seo.email') }}</a></p>
                    <p><a href="tel:{{ config('seo.telephone') }}" class="hover:text-white">{{ config('seo.telephone') }}</a></p>
                </address>

                {{-- Social Links --}}
                <div class="flex gap-3 mt-6">
                    <a href="https://twitter.com/vumbiventures" target="_blank" rel="noopener noreferrer"
                        class="w-10 h-10 bg-[#2A2A2A] rounded-full flex items-center justify-center hover:bg-[#8B5A2B] transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84">
                            </path>
                        </svg>
                    </a>
                    <a href="https://linkedin.com/company/vumbi-ventures" target="_blank" rel="noopener noreferrer"
                        class="w-10 h-10 bg-[#2A2A2A] rounded-full flex items-center justify-center hover:bg-[#8B5A2B] transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C0.792 0 0 0.774 0 1.729v20.542C0 23.227 0.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 0.774 23.2 0 22.222 0h.003z">
                            </path>
                        </svg>
                    </a>
                    <a href="https://instagram.com/vumbiventures" target="_blank" rel="noopener noreferrer"
                        class="w-10 h-10 bg-[#2A2A2A] rounded-full flex items-center justify-center hover:bg-[#8B5A2B] transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zM5.838 12a6.162 6.162 0 1112.324 0 6.162 6.162 0 01-12.324 0zM12 16a4 4 0 110-8 4 4 0 010 8zm4.965-10.405a1.44 1.44 0 112.881.001 1.44 1.44 0 01-2.881-.001z">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div>
                <h4 class="font-semibold mb-4 text-white">Quick Links</h4>
                <ul class="space-y-2 text-[#C7B5A6]">
                    <li><a href="/about" class="hover:text-white transition">About Us</a></li>
                    <li><a href="/services" class="hover:text-white transition">Services</a></li>
                    <li><a href="/culture" class="hover:text-white transition">People & Culture</a></li>
                    <li><a href="/blog" class="hover:text-white transition">Field Notes</a></li>
                    <li><a href="/contact" class="hover:text-white transition">Contact</a></li>
                </ul>
            </div>

            {{-- Our Platforms --}}
            <div>
                <h4 class="font-semibold mb-4 text-white">Explore</h4>
                <ul class="space-y-2 text-[#C7B5A6]">
                    <li><a href="https://skilldna.vumbiventures.com" target="_blank" rel="noopener noreferrer"
                            class="hover:text-white transition flex items-center gap-1">SkillDNA <svg class="w-3 h-3"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linecap="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                </path>
                            </svg></a></li>
                    <li><a href="https://discoverafrica.vumbiventures.com" target="_blank" rel="noopener noreferrer"
                            class="hover:text-white transition flex items-center gap-1">Discover Africa <svg
                                class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linecap="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                </path>
                            </svg></a></li>
                    <li><a href="/blog" class="hover:text-white transition">Field Notes</a></li>
                    <li><a href="/discover" class="hover:text-white transition">Find My Trip</a></li>
                    <li><a href="{{ route('safari-checklist') }}" class="hover:text-white transition">Free Safari Checklist</a></li>
                    <li><a href="/destinations" class="hover:text-white transition">Explore Destinations</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-white transition">FAQ</a></li>
                    <li><a href="/studio" class="hover:text-white transition">Vumbi Tech Studio</a></li>
                </ul>
            </div>

            {{-- Newsletter --}}
            <div>
                <h4 class="font-semibold mb-4 text-white">Stay Connected</h4>
                <p class="text-[#C7B5A6] text-sm mb-4">Get Field Notes delivered to your inbox. Monthly stories from
                    overlooked places.</p>
                @livewire('newsletter-subscribe', ['placement' => 'footer'])
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div
            class="border-t border-[#2A2A2A] mt-8 pt-8 flex flex-col md:flex-row justify-between items-center text-[#C7B5A6] text-sm">
            <p>&copy; {{ date('Y') }} Vumbi Ventures. All rights reserved. Built from the spirit of Africa.</p>
            <div class="flex gap-6 mt-4 md:mt-0">
                <a href="{{ route('privacy') }}" class="hover:text-white transition">Privacy Policy</a>
                <a href="{{ route('terms') }}" class="hover:text-white transition">Terms of Service</a>
                <a href="/portfolio" class="hover:text-white transition">Portfolio</a>
                <a href="{{ url('/sitemap.xml') }}" class="hover:text-white transition">Sitemap</a>
            </div>
        </div>
    </div>
</footer>