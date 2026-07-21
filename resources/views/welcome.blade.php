@extends('master.frontend.master')

@section('title', 'हामी चित्रपदन – बचत तथा ऋण सहकारी')
@section('description', 'हामी चित्रपदन बचत तथा ऋण सहकारी संस्था लिमिटेड – भरतपुर-११, चितवन।')

@section('content')
    <!-- ===== HERO SLIDER ===== -->
    <section id="home" class="relative bg-gray-900">
        <div class="relative overflow-hidden w-full h-[400px] md:h-[500px] lg:h-[600px]">
            <div id="heroSliderTrack" class="flex slider-transition w-full h-full">
                <!-- slides injected by JS -->
            </div>
            <div id="heroDots" class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5 z-10"></div>
            <button id="heroPrev" class="absolute left-2 top-1/2 -translate-y-1/2 z-10 w-8 h-8 md:w-10 md:h-10 rounded-full bg-white/20 backdrop-blur-sm hover:bg-white/40 transition flex items-center justify-center text-white text-sm md:text-lg" aria-label="Previous">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button id="heroNext" class="absolute right-2 top-1/2 -translate-y-1/2 z-10 w-8 h-8 md:w-10 md:h-10 rounded-full bg-white/20 backdrop-blur-sm hover:bg-white/40 transition flex items-center justify-center text-white text-sm md:text-lg" aria-label="Next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div class="absolute inset-0 flex items-center justify-center bg-black/40 px-4 pointer-events-none">
            <div class="text-center text-white max-w-4xl pointer-events-auto">
                <h2 class="text-3xl md:text-5xl font-bold flex items-center justify-center gap-2 flex-wrap">
                    <i class="fas fa-handshake text-amber-400"></i>
                    <span>उत्कृष्ट संस्था</span>
                    <span class="bg-amber-500/20 text-amber-200 px-4 py-1 rounded-full text-xl md:text-3xl font-semibold">समृद्ध सदस्य</span>
                </h2>
                <p class="mt-2 text-sm md:text-base text-white/90 max-w-2xl mx-auto">
                    हामी चित्रपदन बचत तथा ऋण सहकारी संस्था लिमिटेड — तपाईंको आर्थिक साझेदार, विश्वासको आधार।
                    सहकारीको मूल मन्त्र: <strong class="text-amber-300">परिवर्तनशीलता र विकास</strong>।
                </p>
                <div class="flex flex-wrap gap-2 justify-center mt-4">
                    <span class="bg-[#0b1a2e]/80 text-amber-100 px-4 py-1 rounded-full text-xs font-medium flex items-center gap-1.5 backdrop-blur-sm">
                        <i class="fas fa-check-circle text-amber-500"></i> विश्वासको आधार
                    </span>
                    <span class="bg-amber-500/80 text-[#0b1a2e] px-4 py-1 rounded-full text-xs font-medium flex items-center gap-1.5 backdrop-blur-sm">
                        <i class="fas fa-chart-line"></i> समृद्धिको यात्रा
                    </span>
                </div>
                <div class="mt-4 flex flex-wrap gap-3 justify-center pointer-events-auto">
                    <a href="#about" class="bg-[#0b1a2e] text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-[#1a3a5a] transition shadow-md">हाम्रो बारे</a>
                    <a href="#services" class="bg-amber-500 text-[#0b1a2e] px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-amber-400 transition shadow-md">सेवाहरू</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== STATS STRIP ===== -->
    <div class="bg-[#0b1a2e] px-4 py-3 md:px-10 md:py-4 flex flex-wrap items-center justify-center gap-4 md:gap-8 border-y border-amber-500/20">
        <div class="flex items-center gap-2 text-white/90 text-xs md:text-sm font-medium">
            <i class="fas fa-users text-amber-500 text-base"></i> 500+ <span class="text-white/60 font-normal">सक्रिय सदस्य</span>
        </div>
        <div class="flex items-center gap-2 text-white/90 text-xs md:text-sm font-medium">
            <i class="fas fa-coins text-amber-500 text-base"></i> ₹2.8 Cr <span class="text-white/60 font-normal">कुल बचत</span>
        </div>
        <div class="flex items-center gap-2 text-white/90 text-xs md:text-sm font-medium">
            <i class="fas fa-award text-amber-500 text-base"></i> ACCES <span class="text-white/60 font-normal">SILVER मान्यता</span>
        </div>
        <div class="flex items-center gap-2 text-white/90 text-xs md:text-sm font-medium">
            <i class="fas fa-calendar-alt text-amber-500 text-base"></i> 15+ <span class="text-white/60 font-normal">सेवा वर्ष</span>
        </div>
    </div>

    <!-- ===== ABOUT US ===== -->
    <section id="about" class="px-4 py-10 md:px-10 md:py-14 bg-white">
        <div class="max-w-5xl mx-auto">
            <h3 class="text-2xl md:text-3xl font-bold text-[#0b1a2e] flex items-center justify-center gap-2">
                <i class="fas fa-info-circle text-amber-500"></i> हाम्रो बारेमा
            </h3>
            <div class="w-16 h-1 bg-amber-500 mx-auto mt-2 rounded-full"></div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <div>
                        <h4 class="text-xl font-bold text-[#0b1a2e]">हामी चित्रपदन बचत तथा ऋण सहकारी संस्था लिमिटेड</h4>
                        <p class="text-amber-600 font-medium">"सहकारीको सामूहिक भावना, समृद्धिको यात्रा"</p>
                    </div>
                    <p><span class="font-semibold">स्थापना:</span> २०५१ साल</p>
                    <p><span class="font-semibold">ठेगाना:</span> भरतपुर-११, चितवन, नेपाल</p>
                    <p><span class="font-semibold">फोन:</span> ०५६-५२३९८७</p>
                    <p><span class="font-semibold">इमेल:</span> <a href="mailto:info@hamrichitrawan.org" class="text-amber-600 hover:underline">info@hamrichitrawan.org</a></p>
                    <p><span class="font-semibold">वेबसाइट:</span> <a href="#" class="text-amber-600 hover:underline">www.hamrichitrawan.org</a></p>
                    <p><span class="font-semibold">अध्यक्ष:</span> श्री रामप्रसाद अधिकारी</p>
                    <p><span class="font-semibold">व्यवस्थापक:</span> श्रीमती सीता देवकोटा</p>
                    <div class="mt-2">
                        <p class="text-gray-700 leading-relaxed">
                            हामी चित्रपदन बचत तथा ऋण सहकारी संस्था लिमिटेड सन् २०५१ सालमा स्थापना भई आफ्ना सदस्यहरूको
                            आर्थिक उत्थान र सामुदायिक विकासमा निरन्तर सक्रिय छ। हामी पारदर्शी, भरपर्दो र समावेशी
                            वित्तीय सेवा प्रदान गर्दै आएका छौं।
                        </p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <h5 class="font-bold text-[#0b1a2e] flex items-center gap-2">
                            <i class="fas fa-eye text-amber-500"></i> हाम्रो लक्ष्य (Vision)
                        </h5>
                        <p class="text-sm text-gray-600 mt-1">सदस्यहरूको जीवनस्तर सुधार्न सहज, सस्तो र सुरक्षित वित्तीय सेवा उपलब्ध गराउने।</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <h5 class="font-bold text-[#0b1a2e] flex items-center gap-2">
                            <i class="fas fa-bullseye text-amber-500"></i> हाम्रो उद्देश्य (Mission)
                        </h5>
                        <p class="text-sm text-gray-600 mt-1">बचत संस्कृतिलाई प्रोत्साहन गर्ने, उद्यमशीलतालाई समर्थन गर्ने, र सामूहिक विकासलाई अगाडि बढाउने।</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                        <h5 class="font-bold text-[#0b1a2e] flex items-center gap-2">
                            <i class="fas fa-list-check text-amber-500"></i> प्रमुख उद्देश्यहरू
                        </h5>
                        <ul class="list-disc list-inside text-sm text-gray-600 mt-1 space-y-0.5">
                            <li>सदस्यहरूको बचतलाई सुरक्षित रूपमा परिचालन गर्ने</li>
                            <li>उत्पादनशील क्षेत्रमा ऋण लगानी गर्ने</li>
                            <li>सहकारी शिक्षा र वित्तीय साक्षरता अभिवृद्धि गर्ने</li>
                            <li>सामुदायिक विकासका कार्यक्रम सञ्चालन गर्ने</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

   <!-- ===== SERVICES ===== -->
        <section id="services" class="px-4 py-10 md:px-10 md:py-14 bg-gray-50">
            <div class="max-w-6xl mx-auto">
                <h3 class="text-2xl md:text-3xl font-bold text-[#0b1a2e] flex items-center justify-center gap-2">
                    <i class="fas fa-concierge-bell text-amber-500"></i> हाम्रा सेवाहरू
                </h3>
                <div class="w-16 h-1 bg-amber-500 mx-auto mt-2 rounded-full"></div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition border border-gray-100">
                        <div class="w-12 h-12 bg-amber-500/10 rounded-full flex items-center justify-center text-amber-500 text-2xl mb-4">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <h4 class="text-lg font-bold text-[#0b1a2e]">बचत खाता</h4>
                        <p class="text-sm text-gray-600 mt-1">सुरक्षित बचत, आकर्षक ब्याजदर र सजिलो निकासी।</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition border border-gray-100">
                        <div class="w-12 h-12 bg-amber-500/10 rounded-full flex items-center justify-center text-amber-500 text-2xl mb-4">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h4 class="text-lg font-bold text-[#0b1a2e]">ऋण सेवा</h4>
                        <p class="text-sm text-gray-600 mt-1">व्यक्तिगत, कृषि, व्यवसायिक ऋण – सजिलो किस्ता।</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition border border-gray-100">
                        <div class="w-12 h-12 bg-amber-500/10 rounded-full flex items-center justify-center text-amber-500 text-2xl mb-4">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="text-lg font-bold text-[#0b1a2e]">बिमा सेवा</h4>
                        <p class="text-sm text-gray-600 mt-1">जीवन र स्वास्थ्य बिमा – सुरक्षित भविष्यको लागि।</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition border border-gray-100">
                        <div class="w-12 h-12 bg-amber-500/10 rounded-full flex items-center justify-center text-amber-500 text-2xl mb-4">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 class="text-lg font-bold text-[#0b1a2e]">लगानी योजना</h4>
                        <p class="text-sm text-gray-600 mt-1">दीर्घकालीन लगानीका लागि उपयुक्त योजनाहरू।</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition border border-gray-100">
                        <div class="w-12 h-12 bg-amber-500/10 rounded-full flex items-center justify-center text-amber-500 text-2xl mb-4">
                            <i class="fas fa-university"></i>
                        </div>
                        <h4 class="text-lg font-bold text-[#0b1a2e]">वित्तीय साक्षरता</h4>
                        <p class="text-sm text-gray-600 mt-1">सदस्यहरूको लागि वित्तीय शिक्षा तथा तालिम।</p>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-lg transition border border-gray-100">
                        <div class="w-12 h-12 bg-amber-500/10 rounded-full flex items-center justify-center text-amber-500 text-2xl mb-4">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4 class="text-lg font-bold text-[#0b1a2e]">डिजिटल बैंकिङ</h4>
                        <p class="text-sm text-gray-600 mt-1">एसएमएस, मोबाइल एप मार्फत सेवा सजिलै।</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== ACHIEVEMENTS ===== -->
        <section id="achievements" class="px-4 py-10 md:px-10 md:py-14 bg-white">
            <div class="max-w-6xl mx-auto">
                <h3 class="text-2xl md:text-3xl font-bold text-[#0b1a2e] flex items-center justify-center gap-2">
                    <i class="fas fa-trophy text-amber-500"></i> हाम्रा उपलब्धिहरू
                </h3>
                <div class="w-16 h-1 bg-amber-500 mx-auto mt-2 rounded-full"></div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mt-8">
                    <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl text-amber-500 mb-1"><i class="fas fa-award"></i></div>
                        <div class="text-xl font-bold text-[#0b1a2e]">१,२००+</div>
                        <div class="text-xs text-gray-500">सक्रिय सदस्य</div>
                    </div>
                    <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl text-amber-500 mb-1"><i class="fas fa-coins"></i></div>
                        <div class="text-xl font-bold text-[#0b1a2e]">₹२.८ करोड</div>
                        <div class="text-xs text-gray-500">कुल बचत</div>
                    </div>
                    <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl text-amber-500 mb-1"><i class="fas fa-hand-holding-usd"></i></div>
                        <div class="text-xl font-bold text-[#0b1a2e]">₹१.२ करोड</div>
                        <div class="text-xs text-gray-500">कुल ऋण लगानी</div>
                    </div>
                    <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl text-amber-500 mb-1"><i class="fas fa-calendar-check"></i></div>
                        <div class="text-xl font-bold text-[#0b1a2e]">१५+</div>
                        <div class="text-xs text-gray-500">सेवा वर्ष</div>
                    </div>
                    <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl text-amber-500 mb-1"><i class="fas fa-star"></i></div>
                        <div class="text-xl font-bold text-[#0b1a2e]">ACCES</div>
                        <div class="text-xs text-gray-500">SILVER मान्यता</div>
                    </div>
                    <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl shadow-sm border border-gray-100 text-center">
                        <div class="text-3xl text-amber-500 mb-1"><i class="fas fa-users"></i></div>
                        <div class="text-xl font-bold text-[#0b1a2e]">२५+</div>
                        <div class="text-xs text-gray-500">समुदाय परियोजना</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== NEWS ===== -->
        <section id="news" class="px-4 py-10 md:px-10 md:py-14 bg-gray-50">
            <div class="max-w-6xl mx-auto">
                <h3 class="text-2xl md:text-3xl font-bold text-[#0b1a2e] flex items-center justify-center gap-2">
                    <i class="fas fa-newspaper text-amber-500"></i> समाचार र सूचना
                </h3>
                <div class="w-16 h-1 bg-amber-500 mx-auto mt-2 rounded-full"></div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="text-xs text-amber-500 font-semibold mb-1">२०८२ फागुन १२</div>
                        <h4 class="font-bold text-[#0b1a2e]">वार्षिक साधारण सभा २०८२</h4>
                        <p class="text-sm text-gray-600 mt-1">सबै सदस्यलाई सहभागी हुन अनुरोध।</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="text-xs text-amber-500 font-semibold mb-1">२०८२ माघ ५</div>
                        <h4 class="font-bold text-[#0b1a2e]">नयाँ बचत योजना "सुनौलो भविष्य"</h4>
                        <p class="text-sm text-gray-600 mt-1">विशेष ब्याजदर – आजै सम्पर्क गर्नुहोस्।</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                        <div class="text-xs text-amber-500 font-semibold mb-1">२०८२ पुस २०</div>
                        <h4 class="font-bold text-[#0b1a2e]">सहकारी प्रशिक्षण कार्यक्रम</h4>
                        <p class="text-sm text-gray-600 mt-1">वित्तीय साक्षरता – नि:शुल्क।</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== GALLERY ===== -->
        <section id="gallery" class="px-4 py-10 md:px-10 md:py-14 bg-white">
            <div class="max-w-6xl mx-auto">
                <h3 class="text-2xl md:text-3xl font-bold text-[#0b1a2e] flex items-center justify-center gap-2">
                    <i class="fas fa-images text-amber-500"></i> ग्यालरी
                </h3>
                <div class="w-16 h-1 bg-amber-500 mx-auto mt-2 rounded-full"></div>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 mt-8">
                    <div class="overflow-hidden rounded-xl shadow-sm hover:shadow-md transition aspect-square">
                        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=400&h=300&fit=crop" alt="Gallery 1" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="overflow-hidden rounded-xl shadow-sm hover:shadow-md transition aspect-square">
                        <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?w=400&h=300&fit=crop" alt="Gallery 2" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="overflow-hidden rounded-xl shadow-sm hover:shadow-md transition aspect-square">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=400&h=300&fit=crop" alt="Gallery 3" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="overflow-hidden rounded-xl shadow-sm hover:shadow-md transition aspect-square">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=400&h=300&fit=crop" alt="Gallery 4" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="overflow-hidden rounded-xl shadow-sm hover:shadow-md transition aspect-square">
                        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=400&h=300&fit=crop" alt="Gallery 5" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                    <div class="overflow-hidden rounded-xl shadow-sm hover:shadow-md transition aspect-square">
                        <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?w=400&h=300&fit=crop" alt="Gallery 6" class="w-full h-full object-cover" loading="lazy" />
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== DOWNLOADS ===== -->
        <section id="downloads" class="px-4 py-10 md:px-10 md:py-14 bg-gray-50">
            <div class="max-w-4xl mx-auto">
                <h3 class="text-2xl md:text-3xl font-bold text-[#0b1a2e] flex items-center justify-center gap-2">
                    <i class="fas fa-download text-amber-500"></i> डाउनलोड
                </h3>
                <div class="w-16 h-1 bg-amber-500 mx-auto mt-2 rounded-full"></div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
                    <a href="#" target="_blank" rel="noopener noreferrer" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3 hover:bg-amber-50 transition">
                        <i class="fas fa-file-pdf text-amber-500 text-xl"></i>
                        <span class="text-sm font-medium text-[#0b1a2e]">सदस्यता फारम</span>
                    </a>
                    <a href="#" target="_blank" rel="noopener noreferrer" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3 hover:bg-amber-50 transition">
                        <i class="fas fa-file-pdf text-amber-500 text-xl"></i>
                        <span class="text-sm font-medium text-[#0b1a2e]">ऋण आवेदन पत्र</span>
                    </a>
                    <a href="#" target="_blank" rel="noopener noreferrer" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3 hover:bg-amber-50 transition">
                        <i class="fas fa-file-alt text-amber-500 text-xl"></i>
                        <span class="text-sm font-medium text-[#0b1a2e]">वार्षिक प्रतिवेदन २०८१</span>
                    </a>
                    <a href="#" target="_blank" rel="noopener noreferrer" class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3 hover:bg-amber-50 transition">
                        <i class="fas fa-file-pdf text-amber-500 text-xl"></i>
                        <span class="text-sm font-medium text-[#0b1a2e]">बचत योजना ब्रोसर</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- ===== REPORTS ===== -->
        <section id="reports" class="px-4 py-10 md:px-10 md:py-14 bg-white">
            <div class="max-w-4xl mx-auto text-center">
                <h3 class="text-2xl md:text-3xl font-bold text-[#0b1a2e] flex items-center justify-center gap-2">
                    <i class="fas fa-chart-pie text-amber-500"></i> वित्तीय प्रतिवेदन
                </h3>
                <div class="w-16 h-1 bg-amber-500 mx-auto mt-2 rounded-full"></div>
                <p class="text-gray-600 mt-4">हाम्रा वार्षिक प्रतिवेदनहरू यहाँ उपलब्ध छन्।</p>
                <div class="flex flex-wrap justify-center gap-4 mt-6">
                    <a href="#" class="bg-[#0b1a2e] text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-[#1a3a5a] transition">
                        आर्थिक वर्ष २०८१
                    </a>
                    <a href="#" class="bg-gray-200 text-[#0b1a2e] px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-300 transition">
                        आर्थिक वर्ष २०८०
                    </a>
                </div>
            </div>
        </section>

        <!-- ===== CONTACT ===== -->
        <section id="contact" class="px-4 py-10 md:px-10 md:py-14 bg-gray-50">
            <div class="max-w-6xl mx-auto">
                <h3 class="text-2xl md:text-3xl font-bold text-[#0b1a2e] flex items-center justify-center gap-2">
                    <i class="fas fa-phone-alt text-amber-500"></i> सम्पर्क
                </h3>
                <div class="w-16 h-1 bg-amber-500 mx-auto mt-2 rounded-full"></div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-amber-500 mt-1"></i>
                            <div>
                                <div class="font-semibold text-[#0b1a2e]">ठेगाना</div>
                                <div class="text-sm text-gray-600">भरतपुर-११, चितवन, नेपाल</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fas fa-phone text-amber-500 mt-1"></i>
                            <div>
                                <div class="font-semibold text-[#0b1a2e]">फोन</div>
                                <div class="text-sm text-gray-600">०५६-५२३९८७</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fas fa-envelope text-amber-500 mt-1"></i>
                            <div>
                                <div class="font-semibold text-[#0b1a2e]">इमेल</div>
                                <div class="text-sm text-gray-600">info@hamrichitrawan.org</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fas fa-clock text-amber-500 mt-1"></i>
                            <div>
                                <div class="font-semibold text-[#0b1a2e]">कार्यालय समय</div>
                                <div class="text-sm text-gray-600">आइत–शुक्र: १०:०० – ५:००</div>
                            </div>
                        </div>
                        <div>
                            <div class="font-semibold text-[#0b1a2e]">Manager</div>
                            <div class="text-sm text-gray-600">श्रीमती सीता देवकोटा</div>
                        </div>
                        <div>
                            <div class="font-semibold text-[#0b1a2e]">Website</div>
                            <div class="text-sm text-gray-600">www.hamrichitrawan.org</div>
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 h-64 md:h-auto">
                        <iframe
                        title="Map"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d220.81155922932703!2d84.44019641338794!3d27.68686010236069!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3994e5003c6ea97d%3A0xc7ac8905e31f3b33!2sHAMRO%20CHITRAWAN%20SACCOS%2C%20DEEPJYOTI%20BHAWAN!5e0!3m2!1sen!2snp!4v1783915973575!5m2!1sen!2snp"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="border-t border-gray-200 bg-gray-50/50 px-4 py-4 md:px-8 md:py-5 flex flex-col md:flex-row items-center justify-between gap-2 text-xs text-gray-500">
        <span>
            <i class="fas fa-copyright"></i> 2026 हामी चित्रपदन — सबै अधिकार सुरक्षित &bull;
            <a href="#" class="text-[#0b1a2e] hover:text-amber-600 border-b border-dotted border-gray-300 hover:border-amber-600 no-underline ml-1">गोपनीयता</a>
            <a href="#" class="text-[#0b1a2e] hover:text-amber-600 border-b border-dotted border-gray-300 hover:border-amber-600 no-underline ml-1">सर्तहरू</a>
        </span>
        <span class="flex gap-3">
            <a href="#" aria-label="Facebook" class="text-gray-400 hover:text-amber-600 transition"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Twitter" class="text-gray-400 hover:text-amber-600 transition"><i class="fab fa-twitter"></i></a>
            <a href="#" aria-label="Instagram" class="text-gray-400 hover:text-amber-600 transition"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="YouTube" class="text-gray-400 hover:text-amber-600 transition"><i class="fab fa-youtube"></i></a>
        </span>
    </footer>

@endsection

@push('scripts')
    <script>
        // ===== Navigation & Slider JavaScript (copied from the HTML) =====
        (function() {
            // navigation links data
            const navLinks = [
                { id: 'home', icon: 'fa-home', label: 'Home', href: '#home' },
                { id: 'about', icon: 'fa-info-circle', label: 'About Us', href: '#about' },
                { id: 'services', icon: 'fa-concierge-bell', label: 'Services', href: '#services' },
                { id: 'achievements', icon: 'fa-trophy', label: 'Achievements', href: '#achievements' },
                { id: 'news', icon: 'fa-newspaper', label: 'News', href: '#news' },
                { id: 'gallery', icon: 'fa-images', label: 'Gallery', href: '#gallery' },
                { id: 'downloads', icon: 'fa-download', label: 'Downloads', href: '#downloads' },
                { id: 'reports', icon: 'fa-chart-pie', label: 'Reports', href: '#reports' },
                { id: 'contact', icon: 'fa-phone-alt', label: 'Contact', href: '#contact' },
            ];

            const navList = document.getElementById('navLinks');
            const hamburgerBtn = document.getElementById('hamburgerBtn');
            const mainNav = document.getElementById('mainNav');

            // build nav
            function buildNav() {
                navList.innerHTML = '';
                navLinks.forEach((link) => {
                    const li = document.createElement('li');
                    const a = document.createElement('a');
                    a.href = link.href;
                    a.className = 'flex items-center gap-2 px-3 md:px-4 py-2 md:py-1.5 rounded-lg md:rounded-full text-sm md:text-sm font-medium transition nav-link-inactive';
                    a.dataset.linkId = link.id;
                    a.innerHTML = `<i class="fas ${link.icon} w-5 text-center"></i> ${link.label}`;
                    a.addEventListener('click', function(e) {
                        e.preventDefault();
                        const targetId = this.getAttribute('href').substring(1);
                        const targetEl = document.getElementById(targetId);
                        if (targetEl) targetEl.scrollIntoView({ behavior: 'smooth' });
                        setActiveLink(this.dataset.linkId);
                        closeMobileMenu();
                    });
                    li.appendChild(a);
                    navList.appendChild(li);
                });
                setActiveLink('home');
            }

            function setActiveLink(linkId) {
                document.querySelectorAll('#navLinks a').forEach(a => {
                    a.classList.remove('nav-link-active');
                    a.classList.add('nav-link-inactive');
                    if (a.dataset.linkId === linkId) {
                        a.classList.remove('nav-link-inactive');
                        a.classList.add('nav-link-active');
                    }
                });
            }

            function toggleMobileMenu() {
                const isOpen = navList.classList.contains('md:flex');
                if (isOpen) {
                    navList.classList.remove('md:flex');
                    navList.classList.add('mobile-menu', 'open');
                    hamburgerBtn.setAttribute('aria-expanded', 'true');
                    const spans = hamburgerBtn.querySelectorAll('span');
                    spans[0].classList.add('rotate-45', 'translate-y-1.5');
                    spans[1].classList.add('opacity-0', 'scale-x-0');
                    spans[2].classList.add('-rotate-45', '-translate-y-1.5');
                } else {
                    closeMobileMenu();
                }
            }

            function closeMobileMenu() {
                navList.classList.remove('mobile-menu', 'open');
                navList.classList.add('md:flex');
                hamburgerBtn.setAttribute('aria-expanded', 'false');
                const spans = hamburgerBtn.querySelectorAll('span');
                spans.forEach(span => span.classList.remove('rotate-45', 'translate-y-1.5', 'opacity-0', 'scale-x-0', '-rotate-45', '-translate-y-1.5'));
            }

            hamburgerBtn.addEventListener('click', toggleMobileMenu);
            document.addEventListener('click', function(e) {
                if (mainNav && !mainNav.contains(e.target) && navList.classList.contains('open')) {
                    closeMobileMenu();
                }
            });
            window.addEventListener('resize', function() {
                if (window.innerWidth > 640 && navList.classList.contains('open')) closeMobileMenu();
            });

            // Hero Slider
            const heroSlides = [
                { url: 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=1200&h=600&fit=crop&q=80', caption: 'सहकारीको सामूहिक भावना', sub: 'एकता, विश्वास र विकास' },
                { url: 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=1200&h=600&fit=crop&q=80', caption: 'बचत र लगानीको यात्रा', sub: 'सुरक्षित भविष्यको लागि' },
                { url: 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1200&h=600&fit=crop&q=80', caption: 'सामुदायिक सहकार्य', sub: 'सबैको लागि समृद्धि' },
                { url: 'https://images.unsplash.com/photo-1573164713988-8665fc963095?w=1200&h=600&fit=crop&q=80', caption: 'व्यवसायिक साझेदारी', sub: 'स्थानीय उद्यमशीलता प्रवर्द्धन' },
                { url: 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1200&h=600&fit=crop&q=80', caption: 'टोली कार्य', sub: 'सहकारी सफलताको आधार' },
            ];

            const track = document.getElementById('heroSliderTrack');
            const dotsContainer = document.getElementById('heroDots');
            const prevBtn = document.getElementById('heroPrev');
            const nextBtn = document.getElementById('heroNext');
            let currentIndex = 0, isTransitioning = false, autoInterval = null;
            const INTERVAL = 4500;

            function renderSlides() {
                track.innerHTML = '';
                heroSlides.forEach((slide, idx) => {
                    const div = document.createElement('div');
                    div.className = 'min-w-full h-full relative';
                    div.innerHTML = `
                        <img src="${slide.url}" alt="${slide.caption || 'Slider ' + (idx+1)}" class="w-full h-full object-cover" loading="lazy" />
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent px-5 py-4 md:px-6 md:py-5">
                            <div class="text-white font-bold text-sm md:text-lg">${slide.caption || ''}</div>
                            ${slide.sub ? `<div class="text-white/80 text-xs md:text-sm">${slide.sub}</div>` : ''}
                        </div>
                    `;
                    track.appendChild(div);
                });
            }

            function renderDots() {
                dotsContainer.innerHTML = '';
                heroSlides.forEach((_, idx) => {
                    const btn = document.createElement('button');
                    btn.className = `h-2 rounded-full transition-all duration-300 ${idx === currentIndex ? 'w-6 bg-amber-500' : 'w-2 bg-white/60 hover:bg-white/90'}`;
                    btn.setAttribute('aria-label', `Go to slide ${idx + 1}`);
                    btn.dataset.index = idx;
                    btn.addEventListener('click', function() {
                        goToSlide(parseInt(this.dataset.index));
                    });
                    dotsContainer.appendChild(btn);
                });
            }

            function updateDots() {
                const btns = dotsContainer.querySelectorAll('button');
                btns.forEach((btn, idx) => {
                    if (idx === currentIndex) {
                        btn.className = 'h-2 rounded-full transition-all duration-300 w-6 bg-amber-500';
                    } else {
                        btn.className = 'h-2 rounded-full transition-all duration-300 w-2 bg-white/60 hover:bg-white/90';
                    }
                });
            }

            function goToSlide(index) {
                if (isTransitioning || index === currentIndex) return;
                isTransitioning = true;
                currentIndex = index;
                track.style.transform = `translateX(-${currentIndex * 100}%)`;
                updateDots();
                setTimeout(() => { isTransitioning = false; }, 500);
            }

            function nextSlide() {
                const next = (currentIndex === heroSlides.length - 1) ? 0 : currentIndex + 1;
                goToSlide(next);
            }
            function prevSlide() {
                const prev = (currentIndex === 0) ? heroSlides.length - 1 : currentIndex - 1;
                goToSlide(prev);
            }

            function startAuto() {
                if (autoInterval) clearInterval(autoInterval);
                autoInterval = setInterval(nextSlide, INTERVAL);
            }
            function stopAuto() {
                if (autoInterval) { clearInterval(autoInterval); autoInterval = null; }
            }

            function initSlider() {
                renderSlides();
                renderDots();
                track.style.transform = 'translateX(0%)';
                startAuto();
                prevBtn.addEventListener('click', function(e) { e.stopPropagation(); stopAuto(); prevSlide(); startAuto(); });
                nextBtn.addEventListener('click', function(e) { e.stopPropagation(); stopAuto(); nextSlide(); startAuto(); });
                const container = track.closest('.relative');
                container.addEventListener('mouseenter', stopAuto);
                container.addEventListener('mouseleave', startAuto);
                let touchStartX = 0, touchEndX = 0;
                container.addEventListener('touchstart', function(e) { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
                container.addEventListener('touchend', function(e) {
                    touchEndX = e.changedTouches[0].screenX;
                    const diff = touchStartX - touchEndX;
                    if (Math.abs(diff) > 40) {
                        stopAuto();
                        if (diff > 0) nextSlide(); else prevSlide();
                        startAuto();
                    }
                }, { passive: true });
            }

            // Initialize everything
            buildNav();
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSlider);
            } else {
                initSlider();
            }

            // Update active link on scroll
            const sections = document.querySelectorAll('section[id]');
            window.addEventListener('scroll', function() {
                let current = '';
                sections.forEach(section => {
                    const sectionTop = section.offsetTop - 120;
                    if (window.scrollY >= sectionTop) {
                        current = section.getAttribute('id');
                    }
                });
                if (current) setActiveLink(current);
            });
        })();
    </script>
@endpush