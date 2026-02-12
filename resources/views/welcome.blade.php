@extends('layouts.app')

@section('content')
<!-- home -->
<section class="relative bg-burgundy-600 text-white py-20 px-6 overflow-hidden">
  <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-12">

    <!-- Left Column: Text -->
    <div class="md:w-1/2 flex flex-col justify-center">
      <div class="w-20 h-1 bg-butter-500 mb-6 rounded-full"></div>

      <h1 class="text-5xl md:text-6xl font-extrabold mb-6 leading-snug drop-shadow-lg">
        Your Path to Total Wellness
      </h1>

      <p class="text-lg md:text-xl mb-8 text-white leading-relaxed tracking-wide">
        Step into <span class="ml-1 text-butter-500 "> Saffron Sanctuary </span> — a haven of calm, warmth, and indulgence. 
        Experience personalized spa treatments that nurture your body, calm your mind, and restore your inner balance.
       Because you deserve moments of true relaxation.
      </p>
      

      <div class="flex items-center gap-4">
      <a href="{{ url('/book') }}" 
       class="inline-block bg-butter-500 hover:bg-butter-600 text-burgundy-500 font-semibold px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 w-max">
      Book Your Appointment
      </a>

  <a href="{{ url('/services') }}" 
     class="inline-block border-2 border-butter-500 text-butter-500 hover:bg-butter-500 hover:text-burgundy-500 font-semibold px-6 py-3 rounded-full transition-all duration-300 w-max">
    View Treatments
  </a>
</div>

    </div>

    <!-- Right Column: Non-Overlapping Bento Grid -->
    <div class="md:w-1/2 grid grid-cols-4 grid-rows-4 gap-2 h-[32rem]">

      <!-- Top Left Image -->
      <img src="/images/spa-hero1.jpg" alt="Spa Relaxation"
           class="col-span-2 row-span-2 rounded-sm shadow-xl border-2  border-burgundy-400 object-cover w-full h-full">

      <!-- Top Right Image -->
      <img src="/images/spa-hero2.jpg" alt="Aromatherapy"
           class="col-span-2 row-span-1 rounded-sm shadow-xl border-2  border-burgundy-400 object-cover w-full h-full">

      <!-- Bottom Left Image -->
      <img src="/images/spa-hero3.jpg" alt="Massage"
           class="col-span-2 row-span-1 rounded-sm shadow-xl border-2  border-burgundy-400 object-cover w-full h-full">

      <!-- Bottom Right Image -->
      <img src="/images/spa-hero4.jpg" alt="Spa Interior"
           class="col-span-4 row-span-2 rounded-smshadow-xl border-2  border-burgundy-400 object-cover w-full h-full">

    </div>
  </div>
</section>

<!-- services -->
<section class="bg-burgundy-50 py-20 px-6">
  <div class="max-w-6xl mx-auto text-center">

    <!-- Section Header -->
    <h2 class="text-4xl md:text-5xl font-extrabold mb-4 text-burgundy-500">Our Signature Treatments</h2>
    <p class="text-gray-600 mb-12 max-w-2xl mx-auto">
      Each treatment is designed to restore your body, mind, and soul. Experience serenity, indulgence, and complete relaxation at Saffron Sanctuary.
    </p>

    <!-- Services Grid -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

  <!-- 1 -->
  <div class="p-6">
    <div class="relative group">

      <div class="absolute -top-3 -left-3 w-full h-full
                  bg-burgundy-500
                  transition-colors duration-300
                  group-hover:bg-burgundy-400"></div>

      <img src="/images/massage.jpg"
           alt="Luxury Massage"
           class="relative z-10 w-full h-80 object-cover
                  transition-transform duration-300
                  group-hover:translate-x-1 group-hover:-translate-y-1" />

      <a href="{{ url('/services/luxury-massage') }}"
         class="absolute bottom-0 left-0 w-full z-20
                bg-burgundy-400 text-white
                text-xl font-semibold tracking-wide
                px-4 py-3
                transition-colors duration-300
                group-hover:bg-burgundy-500">
        Luxury Massage
      </a>

    </div>
  </div>

  <!-- 2 -->
  <div class="p-6">
    <div class="relative group">

      <div class="absolute -top-3 -left-3 w-full h-full
                  bg-burgundy-500
                  transition-colors duration-300
                  group-hover:bg-burgundy-400"></div>

      <img src="/images/facial.jpg"
           alt="Rejuvenating Facial"
           class="relative z-10 w-full h-80 object-cover
                  transition-transform duration-300
                  group-hover:translate-x-1 group-hover:-translate-y-1" />

      <a href="{{ url('/services/facials') }}"
         class="absolute bottom-0 left-0 w-full z-20
                bg-burgundy-400 text-white
                text-xl font-semibold tracking-wide
                px-4 py-3
                transition-colors duration-300
                group-hover:bg-burgundy-500">
        Rejuvenating Facial
      </a>

    </div>
  </div>

  <!-- 3 -->
  <div class="p-6">
    <div class="relative group">

      <div class="absolute -top-3 -left-3 w-full h-full
                  bg-burgundy-500
                  transition-colors duration-300
                  group-hover:bg-burgundy-400"></div>

      <img src="/images/sauna.jpg"
           alt="Sauna & Steam"
           class="relative z-10 w-full h-80 object-cover
                  transition-transform duration-300
                  group-hover:translate-x-1 group-hover:-translate-y-1" />

      <a href="{{ url('/services/sauna') }}"
         class="absolute bottom-0 left-0 w-full z-20
                bg-burgundy-400 text-white
                text-xl font-semibold tracking-wide
                px-4 py-3
                transition-colors duration-300
                group-hover:bg-burgundy-500">
        Body Treatment
      </a>

    </div>
  </div>

  <!-- 4 -->
  <div class="p-6">
    <div class="relative group">

      <div class="absolute -top-3 -left-3 w-full h-full
                  bg-burgundy-500
                  transition-colors duration-300
                  group-hover:bg-burgundy-400"></div>

      <img src="/images/body-treatment.jpg"
           alt="Body Treatments"
           class="relative z-10 w-full h-80 object-cover
                  transition-transform duration-300
                  group-hover:translate-x-1 group-hover:-translate-y-1" />

      <a href="{{ url('/services/body-treatments') }}"
         class="absolute bottom-0 left-0 w-full z-20
                bg-burgundy-400 text-white
                text-xl font-semibold tracking-wide
                px-4 py-3
                transition-colors duration-300
                group-hover:bg-burgundy-500">
        Wellness & Relaxation
      </a>

    </div>
  </div>

  <!-- 5 -->
  <div class="p-6">
    <div class="relative group">

      <div class="absolute -top-3 -left-3 w-full h-full
                  bg-burgundy-500
                  transition-colors duration-300
                  group-hover:bg-burgundy-400"></div>

      <img src="/images/beauty.jpg"
           alt="Wellness Therapy"
           class="relative z-10 w-full h-80 object-cover
                  transition-transform duration-300
                  group-hover:translate-x-1 group-hover:-translate-y-1" />

      <a href="{{ url('/services/wellness') }}"
         class="absolute bottom-0 left-0 w-full z-20
                bg-burgundy-400 text-white
                text-xl font-semibold tracking-wide
                px-4 py-3
                transition-colors duration-300
                group-hover:bg-burgundy-500">
        Beauty & Grooming
      </a>
      

    </div>
  </div>

  <!-- 6 -->
  <div class="p-6">
    <div class="relative group">

      <div class="absolute -top-3 -left-3 w-full h-full
                  bg-burgundy-500
                  transition-colors duration-300
                  group-hover:bg-burgundy-400"></div>

      <img src="/images/waxing.jpg"
           alt="Beauty Services"
           class="relative z-10 w-full h-80 object-cover
                  transition-transform duration-300
                  group-hover:translate-x-1 group-hover:-translate-y-1 " />

      <a href="{{ url('/services/beauty') }}"
         class="absolute bottom-0 left-0 w-full z-20
                bg-burgundy-400 text-white
                text-xl font-semibold tracking-wide
                px-4 py-3
                transition-colors duration-300
                group-hover:bg-burgundy-500">
        Hair Removal
      </a>

    </div>
  </div>

  </div>


    <!-- Optional CTA -->
    <div class="mt-12">
      <a href="{{ url('/book') }}"
         class="inline-block bg-burgundy-500 hover:bg-burgundy-600 text-white font-bold px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300">
        Book Your Session
      </a>
    </div>

  </div>
</section>

<!-- about -->
<section class="  py-20 bg-burgundy-500">
  <div class="container mx-auto px-6 md:px-12 lg:px-24 flex flex-col md:flex-row items-center gap-12">

    <!-- Image side with Bento grid -->
    <div class="md:w-1/2 rounded-xl p-4 grid grid-cols-2 grid-rows-2 gap-4 h-[28rem] md:h-[36rem]">

      <!-- Top-left image -->
      <div class="row-span-2 rounded-sm border-2  border-burgundy-400 overflow-hidden shadow-lg">
        <img src="/images/spa-hero1.jpg" alt="Spa Interior" class="w-full h-full object-cover">
      </div>
      <!-- Top-right image -->
      <div class="rounded-sm border-2  border-burgundy-400 overflow-hidden shadow-lg">
        <img src="/images/spa-hero2.jpg" alt="Spa Treatment" class="w-full h-full object-cover">
      </div>
      <!-- Bottom-right image -->
      <div class="rounded-sm border-2  border-burgundy-400 overflow-hidden shadow-lg">
        <img src="/images/spa-hero3.jpg" alt="Relaxing Spa" class="w-full h-full object-cover">
      </div>
    </div>

    <!-- Text side -->
    <div class="md:w-1/2 flex flex-col justify-center">
  <!-- Accent Line -->
  <div class="w-20 h-1 bg-butter-500 mb-6 rounded-full"></div>

  <!-- Headline -->
  <h2 class="text-4xl md:text-5xl font-extrabold mb-6 leading-snug drop-shadow-lg text-butter-50">
    About Saffron Sanctuary
  </h2>

  <!-- Description -->
  <p class="text-lg md:text-xl mb-8 text-white/90 leading-relaxed tracking-wide">
    At <strong>Saffron Sanctuary</strong>, we believe in creating a serene environment where mind, body, and soul can rejuvenate. Our expert therapists and estheticians provide personalized treatments designed to help you relax, restore, and revitalize.
  </p>

  <p class="text-lg md:text-xl mb-8 text-white/90 leading-relaxed tracking-wide">
    From luxurious massages to specialized skincare, every service is crafted with care, using premium products to enhance your well-being. Our mission is to ensure every guest leaves feeling refreshed, balanced, and beautifully renewed.
  </p>

  <!-- Call to Action -->
  <a href="{{ url('/services') }}" 
     class="inline-block bg-butter-500 hover:bg-butter-600 text-burgundy-500 font-semibold px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 text-lg w-max">
    Explore Our Services
  </a>
  </div>
  </div>
</section>

<!-- gift cards -->
<section class="py-20 bg-burgundy-50 px-6">
  <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-12">

    <!-- Left Column: Image -->
    

    <!-- Right Column: Text -->
    <div class="md:w-1/2 flex flex-col justify-center">
      <!-- Accent Line -->
      <div class="w-20 h-1 bg-butter-500 mb-6 rounded-full"></div>

      <!-- Headline -->
      <h2 class="text-4xl md:text-5xl font-extrabold mb-6 leading-snug  text-burgundy-700">
        Give the Gift of Relaxation
      </h2>

      <!-- Description -->
      <p class="text-lg md:text-xl mb-8 text-gray-600 leading-relaxed tracking-wide">
        Delight your loved ones with a Saffron Sanctuary gift card. Perfect for birthdays, anniversaries, or just because — let them choose from our luxurious massages, facials, and wellness treatments. Share the experience of total relaxation.
      </p>

      <!-- Call to Action -->
      <a href="{{ url('/gifts') }}" 
         class="inline-block bg-butter-500 hover:bg-butter-600 text-burgundy-500 font-semibold px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 text-lg w-max">
        Shop Gift Cards
      </a>
    </div>
    <div class="md:w-1/2 rounded-xl  shadow-2xl">
      <img src="/images/giftcarrd.jpg" 
           alt="Saffron Sanctuary Gift Card" 
           class=" w-full h-auto object-contain">
    </div>
  </div>
</section>

<!-- cta -->
<section class="relative bg-burgundy-500 text-white py-24 px-6">
  <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-12">

    <!-- Left Column: Image -->
    <div class="md:w-1/2">
      <img src="/images/spa-interior.jpg" 
           alt="Spa Interior" 
           class="rounded-xl shadow-2xl w-full h-[28rem] object-cover">
    </div>

    <!-- Right Column: Text -->
    <div class="md:w-1/2 flex flex-col justify-center">
      <!-- Accent Line -->
      <div class="w-20 h-1 bg-butter-500 mb-6 rounded-full"></div>

      <!-- Headline -->
      <h2 class="text-4xl md:text-5xl font-extrabold mb-6 leading-snug drop-shadow-lg">
        Immerse Yourself in Tranquility
      </h2>

      <!-- Description -->
      <p class="text-lg md:text-xl mb-8 text-white/90 leading-relaxed tracking-wide">
        At Saffron Sanctuary, every detail is designed to soothe your senses. Soft candlelight, calming aromas, and gentle sounds combine to create a haven of relaxation. Step in, unwind, and let the world melt away.
      </p>

      <!-- Call to Action -->
      <a href="{{ url('/book') }}"
         class="inline-block bg-butter-500 hover:bg-butter-600 text-burgundy-500 font-semibold px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 text-lg w-max">
        Book Your Experience
      </a>
    </div>

  </div>
</section>

<!-- contact -->
<section class="bg-butter-50 py-24 overflow-x-hidden">
  <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

    <!-- LEFT : Info -->
    <div>
      <!-- Accent Line -->
      <div class="w-20 h-1 bg-butter-500 mb-6 rounded-full"></div>

      <!-- Headline -->
      <h2 class="text-4xl md:text-5xl text-burgundy-500 font-extrabold mb-6 leading-snug">
        Let’s Connect
      </h2>

      <!-- Description -->
      <p class="text-lg md:text-xl mb-8 text-gray-600 leading-relaxed tracking-wide max-w-xl">
        Whether you’re ready to book a treatment or simply have a question, our team is here to guide you.
        Reach out and allow us to create a personalized experience designed around your well-being.
      </p>

      <!-- Contact Details -->
      <div class="space-y-5 text-gray-700 mb-10">

        <!-- Phone -->
        <div class="flex items-center gap-4">
          <div class="w-10 h-10 rounded-full bg-burgundy-500 flex items-center justify-center">
            <svg class="w-5 h-5 text-burgundy-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M2 4.5A2.5 2.5 0 014.5 2h2A2.5 2.5 0 019 4.5v1a2.5 2.5 0 01-2.5 2.5H6a14.5 14.5 0 007 7v-.5A2.5 2.5 0 0115.5 12h1a2.5 2.5 0 012.5 2.5v2A2.5 2.5 0 0116.5 19h-.5C8.82 19 2 12.18 2 4.5z"/>
            </svg>
          </div>
          <p><span class="font-semibold">Phone:</span> +1 (234) 567-890</p>
        </div>

        <!-- Email -->
        <div class="flex items-center gap-4">
          <div class="w-10 h-10 rounded-full bg-burgundy-500 flex items-center justify-center">
            <svg class="w-5 h-5 text-burgundy-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z"/>
            </svg>
          </div>
          <p><span class="font-semibold">Email:</span> hello@saffronsanctuary.com</p>
        </div>

        <!-- Location -->
        <div class="flex items-center gap-4">
          <div class="w-10 h-10 rounded-full bg-burgundy-500 flex items-center justify-center">
            <svg class="w-5 h-5 text-burgundy-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 11.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 10c0 5-7 12-7 12S5 15 5 10a7 7 0 1114 0z"/>
            </svg>
          </div>
          <p><span class="font-semibold">Location:</span> 123 Serenity Lane, Wellness District</p>
        </div>

      </div>

      <!-- CTA -->
      <a href="{{ url('/book') }}"
         class="inline-block bg-butter-500 hover:bg-butter-600
                text-burgundy-500 font-semibold
                px-6 py-3 rounded-full
                shadow-lg hover:shadow-xl
                transition-all duration-300
                text-lg w-max">
        Book Your Visit
      </a>
    </div>

    <!-- RIGHT : Form -->
    <div class="relative">
      <!-- subtle burgundy accent -->
      <div class="absolute -top-4 -left-4 w-full h-full bg-burgundy-500 opacity-10 rounded-2xl"></div>
      

      <form class="relative z-10 bg-white p-8 md:p-10 max-w-lg mx-auto shadow-xl rounded-2xl space-y-6">
      <h3 class="text-xl md:text-3xl text-burgundy-500 font-extrabold mb-6 text-center md:text-left">
      Let’s Start Your Journey
      </h3>
        <!-- Floating Label: Full Name -->
        <div class="relative">
          <input type="text" id="name" placeholder=" " 
                 class="peer w-full border border-gray-200 rounded-lg px-4 pt-5 pb-3 text-gray-800 focus:outline-none focus:ring-1 focus:ring-burgundy-300 focus:border-burgundy-300 transition" />
          <label for="name" class="absolute left-4 top-3 text-gray-400 text-sm transition-all
                                     peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base
                                     peer-focus:top-2 peer-focus:text-burgundy-500 peer-focus:text-sm">
            Full Name
          </label>
        </div>

        <!-- Floating Label: Email -->
        <div class="relative">
          <input type="email" id="email" placeholder=" "
                 class="peer w-full border border-gray-200 rounded-lg px-4 pt-5 pb-3 text-gray-800 focus:outline-none focus:ring-1 focus:ring-burgundy-300 focus:border-burgundy-300 transition" />
          <label for="email" class="absolute left-4 top-3 text-gray-400 text-sm transition-all
                                     peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base
                                     peer-focus:top-2 peer-focus:text-burgundy-500 peer-focus:text-sm">
            Email Address
          </label>
        </div>

        <!-- Floating Label: Message -->
        <div class="relative">
          <textarea id="message" rows="4" placeholder=" "
                    class="peer w-full border border-gray-200 rounded-lg px-4 pt-5 pb-3 text-gray-800 focus:outline-none focus:ring-1 focus:ring-burgundy-300 focus:border-burgundy-300 transition resize-none"></textarea>
          <label for="message" class="absolute left-4 top-3 text-gray-400 text-sm transition-all
                                       peer-placeholder-shown:top-5 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base
                                       peer-focus:top-2 peer-focus:text-burgundy-500 peer-focus:text-sm">
            Message
          </label>
        </div>

        <!-- Submit Button -->
        <button type="submit"
                class="w-full bg-burgundy-500 hover:bg-burgundy-600 text-white font-semibold py-3 rounded-lg shadow-md hover:shadow-lg transition-transform transform hover:scale-105">
          Send Message
        </button>

      </form>
    </div>

  </div>
</section>









