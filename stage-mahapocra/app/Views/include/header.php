<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp,container-queries"></script>
  
   <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#009444',
                        secondary: '#FFCD1E',
                        lightGreen: '#96CA2D',
                        lightBrown: '#F8F6F1'
                       
                    },
                    screens: {
                        'xs': '360px',
                        '1xl': '1366px',
                        '3xl': '1920px',

                    },

                    backgroundImage: {
                        'hero': "url('images/hero-bg.png')",

                    },

                }
            }
        }

    </script>

      
      <style>
          @import url('https://fonts.googleapis.com/css2?family=M+PLUS+Rounded+1c:wght@100;300;400;500;700;800;900&display=swap');
          @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');
          
          
          body {
            font-family: "Montserrat", sans-serif;
            font-optical-sizing: auto;
            font-style: normal;
            color: #374151;
            font-size: 16px;
        }
          
          
          .secondary-font {
            font-family: "M PLUS Rounded 1c", sans-serif;
            font-style: normal !important;
            

        }
          
     .fade-slide {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      z-index: 0;
      transition: opacity 1s ease-in-out;
    }
    .fade-slide.active {
      opacity: 1;
      z-index: 10;
    } 
          
     #carousel-inner {
      scroll-snap-type: x mandatory;
    }
    #carousel-inner > div {
      scroll-snap-align: start;
    }
    .scrollbar-hide::-webkit-scrollbar {
      display: none;
    }
    .scrollbar-hide {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }
    @media (max-width: 768px) {
      .carousel-btn {
        opacity: 1;
        
      }
    }  
          
          
           @media (min-width: 768px) {
    .group:hover > .submenu {
      max-height: 5000px !important;
      overflow: visible !important;
    }
  }
  
          
          
      </style>
      
      
      
      
      
  </head>
   <div id="google_translate_element"></div>

  <script type="text/javascript">
    function googleTranslateElementInit() {
      new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'mr',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE
      }, 'google_translate_element');
    }
  </script>

  <script type="text/javascript" 
          src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
  </script>
    
  <body class="h-screen">
   <div class="w-full flex h-full flex-col justify-between">
      <div class="w-full">
     <div class="max-w-[1366px] mx-auto relative">
         <img src="images/floral-bg3.png" class="w-[200px] hidden lg:block absolute top-[-45px] right-[5rem] -rotate-45 z-0">
     <div class="flex flex-col md:flex-row items-start md:items-center justify-between py-4 px-6 2xl:px-0">
         
        <div class="flex w-full justify-between">
             <div class="flex md:items-center gap-x-5">
             <img alt="POCRA" class="w-14 md:w-20 flex-none mb-auto md:my-auto " title="POCRA" src="images/pocra.png">
         <div class="hidden md:block">
             <p class="secondary-font text-primary font-bold text-lg md:text-1xl lg:text-2xl uppercase">Nanaji Deshmukh Krishi Sanjivani Prakalp</p>
             <span class="text-xs md:text-sm">( Project of Government of Maharashtra in Partnership with the World Bank )</span>
         </div>
         </div>
         
         <div class="flex flex-none gap-x-2.5 mt-0">
             <img class="w-12 h-12 md:w-16 md:h-16" src="images/mudra.png" />
             <img class="w-12 h-12 md:w-16 md:h-16" src="images/krishi-vibhag.png" />
         </div>
         </div>
         
         <div class="block mt-3 md:mt-0 md:hidden">
             <p class="secondary-font text-primary font-bold text-base uppercase">Nanaji Deshmukh Krishi Sanjivani Prakalp</p>
             <span class="text-xs md:text-sm">( Project of Government of Maharashtra in Partnership with the World Bank )</span>
         </div>
         
        
         
     </div>

    </div>
          
          
      <div class="bg-primary relative w-full h-10 border-b-2 border-black border-opacity-10 px-6 2xl:px-0">
          <div class="flex justify-between max-w-[1366px] mx-auto">
           <nav class="mt-2.5">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="flex justify-between items-center">

      <!-- Hamburger -->
      <button id="menu-toggle" class="lg:hidden text-white focus:outline-none">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 6h16M4 12h16M4 18h16"></path>
        </svg>
      </button>

      <!-- Main Navigation -->
      <div id="nav-links" class="lg:flex transition-all duration-300 ease-in-out lg:max-h-none lg:overflow-visible max-h-0 overflow-hidden lg:items-center lg:space-x-6 xl:space-x-8 flex-col lg:flex-row absolute lg:static top-[2.5rem] left-0 w-full lg:w-auto bg-yellow-800 lg:bg-transparent shadow-md lg:shadow-none z-20 lg:z-auto px-4 lg:px-0 py-0 lg:py-0">

        <div class="relative group w-full lg:w-auto">
          <a href="https://stage.mahapocra.gov.in/" class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-secondary hover:opacity-90 font-medium py-2 lg:py-0 ">
            Home
</a>
        </div>

        <!-- About Us -->
        <div class="relative group w-full lg:w-auto">
          <button class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle ">
            About Us
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 9l6 6 6-6"></path>
            </svg>
</button>

          <!-- Submenu: What We Do -->
          <div class="submenu bg-black/10 max-h-0 overflow-hidden transition-all duration-300 ease-in-out lg:max-h-0 lg:overflow-hidden lg:absolute z-20 lg:left-0 lg:top-[24px] lg:bg-black lg:shadow-lg w-full lg:w-64">
            <div class="relative group w-full">
              <a href=<?php echo base_url('/about_us');?> class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm ">
                About NDKSP
</a>
              <a href="<?php echo base_url('/coming_soon');?>" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm ">
                Project structure
</a>
              <a href="<?php echo base_url('/project_steering_committee');?>" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm ">
                Project steering committee
</a>
            </div>
          </div>
        </div>

        

        <!-- Project Info -->
        <div class="relative group w-full lg:w-auto">
          <button class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle">
            Project Information
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 9l6 6 6-6"></path>
            </svg>
          </button>

          <div class="submenu bg-black/10 max-h-0 overflow-hidden transition-all duration-300 ease-in-out lg:max-h-0 lg:overflow-hidden lg:absolute z-20 lg:left-0 lg:top-[24px] lg:bg-black lg:shadow-lg w-full lg:w-64">
            <a href="https://mahapocra.gov.in/home/phase_one_documents" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Project Dashboard</a>
            <a href="https://gis.mahapocra.gov.in/" class="block px-4 py-2 text-white hover:opacity-90 text-sm">GIS Dashboard</a>

            <!-- Nested -->
            <div class="relative group w-full">
              <button class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm submenu-toggle">
                Important Documents
                <svg class="w-4 h-4 ml-2 lg:-rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 9l6 6 6-6"></path>
                </svg>
              </button>
              <div class="submenu bg-black/10 max-h-0 overflow-hidden transition-all duration-300 ease-in-out 
                  lg:absolute z-20 lg:top-0 lg:left-full lg:bg-black lg:shadow-lg w-full lg:w-64">
                <a href="<?php echo base_url('/government_resolutions'); ?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Government Resolutions(GRs)</a>
                <a href="<?php echo base_url('/guidelines'); ?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Guidelines</a>
                <a href="<?php echo base_url('/document'); ?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Other Document</a>
              </div>
            </div>

            
            <a href="https://mahapocra.gov.in/profile/vp_phase_two" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Village Profile</a>
           
            <a href="<?php echo base_url('/tender_notice'); ?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Tenders &amp; Advertisements</a>
             <a href="<?php echo base_url('/user');?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">User Manual</a>
            <a href="<?php echo base_url('/faqs');?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">FAQs</a>
          </div>
        </div>
 <!-- About Us -->
        <div class="relative group w-full lg:w-auto">
          <button class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle ">
              Digital Initiatives
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 9l6 6 6-6"></path>
            </svg>
</button>

          <!-- Submenu: What We Do -->
          <div class="submenu bg-black/10 max-h-0 overflow-hidden transition-all duration-300 ease-in-out lg:max-h-0 lg:overflow-hidden lg:absolute z-20 lg:left-0 lg:top-[24px] lg:bg-black lg:shadow-lg w-full lg:w-64">
            <div class="relative group w-full">
              <a href="<?php echo base_url('/applications');?>" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm ">
                Applications
</a>
              <a href="<?php echo base_url('/coming_soon');?>" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm submenu-toggle">
                Project Dashboard
</a>
    
            </div>
          </div>
        </div>
        

        <!-- Project 1 Info -->
        <div class="relative group w-full lg:w-auto">
          <button class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle">
            Project Archives (Phase 1)
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 9l6 6 6-6"></path>
            </svg>
          </button>

          <div class="submenu bg-black/10 bg-black/10 max-h-0 overflow-hidden transition-all duration-300 ease-in-out lg:max-h-0 lg:overflow-hidden lg:absolute z-20 lg:left-0 lg:top-[24px] lg:bg-black lg:shadow-lg w-full lg:w-64">
            <a href="https://mahapocra.gov.in/home/phase_one_documents" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Project Dashboard</a>

            <!-- Nested -->
            <div class="relative group w-full">
              <button class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm submenu-toggle">
                  Important Document
                <svg class="w-4 h-4 ml-2 lg:-rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 9l6 6 6-6"></path>
                </svg>
              </button>
              <div class="submenu bg-black/10 bg-black/10 max-h-0 overflow-hidden transition-all duration-300 ease-in-out 
                  lg:absolute z-20 lg:top-0 lg:left-full lg:bg-black lg:shadow-lg w-full lg:w-64">
                <a href="<?php echo base_url('/government_resolutions_phase1'); ?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Government Resolutions(GRs)</a>
                <a href="<?php echo base_url('/guidelines_phase1');?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Guidelines</a>
                <a href="<?php echo base_url('/document_phase1');?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Other Document</a>
               
              </div>
            </div>
  
            <a href="<?php echo base_url('/tender_notice_phase1'); ?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Tenders & Advertisements</a>
            <a href="https://mahapocra.gov.in/profile/vp_phase_two" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Village Profile</a>
            <a href="<?php echo base_url('/evaluation');?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Monitoring & Evaluation Reports</a>

               <div class="relative group w-full">
              <button class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm submenu-toggle">
                  Important Document
                <svg class="w-4 h-4 ml-2 lg:-rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 9l6 6 6-6"></path>
                </svg>
              </button>
              <div class="submenu bg-black/10 bg-black/10 max-h-0 overflow-hidden transition-all duration-300 ease-in-out 
                  lg:absolute z-20 lg:top-0 lg:left-full lg:bg-black lg:shadow-lg w-full lg:w-64">
                <a href="#" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Water Balance Calculation</a>
                <a href="#" class="block px-4 py-2 text-white hover:opacity-90 text-sm">GP Performance Index</a>
                <a href="#" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Testimonials</a>
               
              </div>
            </div>

            
         
          </div>
        </div>

        <!-- Additional Items -->
        

        <div class="relative group w-full lg:w-auto">
          <button class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle">
            Gallery
          </button>
        </div>

        <div class="relative group w-full lg:w-auto">
          <a href="<?php echo base_url('/contact');?>" class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle">
            Contact
</a>
        </div>

      </div>
    </div>
  </div>
</nav>
              
              <div class="flex gap-x-4 cursor-pointer group">
                  <div class="flex items-center text-white text-sm gap-x-2 mt-2">
                  
                      
                      
                      <svg class="w-7" viewBox="0 0 24 20" fill="none" xmlns="http://www.w3.org/2000/svg">
<rect x="0.5" y="0.5" width="23" height="19" rx="4.5" stroke="white" stroke-opacity="0.5"/>
<path d="M18.327 14.2307H14.3894L13.6641 16.2383H12.4207L15.6847 7.26228H17.0447L20.2957 16.2383H19.0523L18.327 14.2307ZM17.9902 13.2722L16.3582 8.71295L14.7262 13.2722H17.9902Z" fill="white" fill-opacity="0.5"/>
<path d="M14.1982 3.41524V4.3219H12.4885V13H11.4135V8.76457L9.367 8.75162C9.52243 9.08838 9.60014 9.44241 9.60014 9.81371C9.60014 10.5736 9.35837 11.1823 8.87481 11.64C8.39989 12.089 7.76522 12.3135 6.97081 12.3135C6.41817 12.3135 5.92167 12.2056 5.48129 11.9897C5.04954 11.7652 4.70846 11.4543 4.45805 11.0571C4.21627 10.6599 4.09538 10.2023 4.09538 9.68419H5.10567C5.10567 10.1764 5.26973 10.5822 5.59786 10.9017C5.93462 11.2212 6.36637 11.381 6.8931 11.381C7.41119 11.381 7.82567 11.2298 8.13652 10.9276C8.44738 10.6168 8.60281 10.2152 8.60281 9.72305C8.60281 9.35175 8.50351 9.02794 8.30491 8.75162H8.26605L8.2531 8.6739C7.9336 8.2767 7.44573 8.07809 6.78948 8.07809H6.28433V7.19733H6.78948C7.31621 7.19733 7.72637 7.05486 8.01995 6.7699C8.31354 6.47632 8.46033 6.13524 8.46033 5.74667C8.46033 5.28038 8.30922 4.90908 8.007 4.63276C7.70478 4.35644 7.32484 4.21829 6.86719 4.21829C6.39227 4.21829 5.99506 4.35644 5.67557 4.63276C5.35608 4.90044 5.19633 5.25879 5.19633 5.70781H4.18605C4.18605 4.97384 4.43646 4.39098 4.93729 3.95924C5.43811 3.51886 6.08141 3.29867 6.86719 3.29867C7.62706 3.29867 8.24446 3.51022 8.71938 3.93333C9.1943 4.34781 9.43176 4.90476 9.43176 5.60419C9.43176 6.10502 9.2936 6.53244 9.01729 6.88648C8.7496 7.23187 8.36103 7.46933 7.85157 7.59886V7.62476C8.09335 7.6593 8.32649 7.74133 8.551 7.87086H11.4135V3.41524H14.1982Z" fill="white" fill-opacity="0.5"/>
</svg>
                      
                      
                      <span class="group-hover:opacity-90">Marathi</span>
              </div>
              <div class="mt-2">
                  <a href="tel:022-22163352" class="capitalize flex items-center gap-x-2 text -sm text-white">
                  <span class="capitalize flex items-center gap-x-2 text-sm text-white whitespace-nowrap"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
  <rect x="1.5" y="0.75" width="20.5" height="20.5" rx="10.25" stroke="#FFCD1E" stroke-width="1.5"></rect>
  <path d="M13.6584 11.9158L13.4272 12.0882C13.4272 12.0882 12.8778 12.4979 11.3781 11.3795C9.8785 10.2612 10.4279 9.85144 10.4279 9.85144L10.5735 9.74289C10.9321 9.47549 10.9659 9.04617 10.653 8.73276L10.0131 8.09163C9.62584 7.70372 8.87763 7.65247 8.43381 7.98344L7.63724 8.57748C7.41718 8.74159 7.26971 8.95432 7.2876 9.19032C7.33335 9.79407 7.69757 11.0931 9.72992 12.6087C11.8851 14.2159 13.9074 14.2798 14.7343 14.222C14.9959 14.2037 15.2234 14.1038 15.4067 13.9671L16.1276 13.4295C16.6143 13.0665 16.477 12.4444 15.8544 12.1905L14.8848 11.7952C14.476 11.6286 13.9779 11.6775 13.6584 11.9158Z" fill="#FFCD1E"></path>
</svg>022-22163352</a></span>
              </div>
              </div>

          </div>
          
          </div>
          <div class="w-full bg-secondary h-14 shadow-2xl">
            <div class="max-w-[1336px] mx-auto">
                <div class="flex items-center pt-3 px-6 2xl:px-0">
            <span class="text-primary text-lg font-bold mr-5 blink whitespace-nowrap">Latest Updates</span>
            <marquee class="w-full">
                <a href="" class="underline no-underline text-gray-700 text-sm sm:text-base mr-4">गावनिहाय लोक सहभागातून सूक्ष्म नियोजन, पाण्याचा ताळेबंद, नकाशा, मार्गदर्शक सूचना, शासन निर्णय, या सर्व बाबी "कर्मचाऱ्यांसाठी माहिती व सूचना" या सदरा खाली उपलब्ध आहे.</a> 
                <a href="" class="underline no-underline text-gray-700 text-sm sm:text-base mr-4">गावनिहाय लोक सहभागातून सूक्ष्म नियोजन, पाण्याचा ताळेबंद, नकाशा, मार्गदर्शक सूचना, शासन निर्णय, या सर्व बाबी "कर्मचाऱ्यांसाठी माहिती व सूचना" या सदरा खाली उपलब्ध आहे.</a>
            </marquee>
        </div>
            </div>  
              
          </div>
          
          <div class="w-full mx-auto ">
             <div class="relative w-full mx-auto h-[600px] overflow-hidden shadow-lg">
  <!-- Slides -->
  <div class="w-full h-full">
      <div class="fade-slide" alt="Slide 1">
          <img src="images/bannerimg1.jpg"   class="object-cover w-full h-full" />
          <div class="absolute inset-0 flex flex-col items-center justify-center text-white px-20 sm:px-40 2xl:px-60 3xl:px-0">
              <h2 class="font-bold mb-2.5 text-center leading-[1.1] text-3xl sm:text-5xl">Revitalizing Rural Agriculture for a Sustainable Future</h2>
              <p class="max-w-4xl text-lg text-center opacity-80">The Nanaji Deshmukh Krishi Sanjeevani Prakalp helps Maharashtra’s farmers adopt sustainable practices, boosting crop productivity and promoting long-term rural prosperity.</p>
          </div>
      </div>
      <div class="fade-slide" alt="Slide 2">
          <img src="images/bannerimg2.jpg"   class="object-cover w-full h-full" />
          <div class="absolute inset-0 flex flex-col items-center justify-center text-white px-20 sm:px-40 2xl:px-60 3xl:px-0">
              <h2 class="text-5xl font-bold mb-2.5 text-center leading-[1.1] text-3xl sm:text-5xl">Empowering Farmers with Advanced Agricultural Solutions</h2>
              <p class="max-w-4xl text-lg text-center opacity-80">By providing access to modern technology, training, and digital platforms, the program empowers farmers with tools and knowledge to enhance agricultural practices.</p>
          </div>
      </div>
      
      <div class="fade-slide" alt="Slide 3">
          <img src="images/bannerimg3.jpg"   class="object-cover w-full h-full" />
          <div class="absolute inset-0 flex flex-col items-center justify-center text-white px-20 sm:px-40 2xl:px-60 3xl:px-0">
              <h2 class="text-5xl font-bold mb-2.5 text-center leading-[1.1] text-3xl sm:text-5xl">Enhancing Water Conservation through Smart Irrigation</h2>
              <p class="max-w-4xl text-lg text-center opacity-80">The initiative promotes efficient irrigation systems like drip and sprinklers, enabling water conservation while improving crop yield and sustainability.</p>
          </div>
      </div>
      
      <div class="fade-slide" alt="Slide 4">
          <img src="images/bannerimg4.png"   class="object-cover w-full h-full" />
          <div class="absolute inset-0 flex flex-col items-center justify-center text-white px-20 sm:px-40 2xl:px-60 3xl:px-0">
              <h2 class="text-5xl font-bold mb-2.5 text-center leading-[1.1] text-3xl sm:text-5xl">Building Resilient Agricultural Communities</h2>
              <p class="max-w-4xl text-lg text-center opacity-80">The program strengthens rural communities by offering financial support, crop insurance, and disaster relief to help farmers recover from natural calamities.</p>
          </div>
      </div>
      
      
      
      
      
      
      
  </div>

  <!-- Arrows -->
  <button onclick="prevSlide()" class="absolute z-10 left-12 top-1/2 transform -translate-y-1/2 ">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 fill-current text-white opacity-50 hover:opacity-80" viewBox="0 0 30 50" fill="none">
  <path d="M28.1513 1.13506C28.8543 1.83829 29.2493 2.79194 29.2493 3.78631C29.2493 4.78067 28.8543 5.73433 28.1513 6.43756L9.58881 25.0001L28.1513 43.5626C28.8344 44.2698 29.2124 45.2171 29.2038 46.2003C29.1953 47.1836 28.8009 48.1241 28.1056 48.8194C27.4103 49.5147 26.4698 49.909 25.4866 49.9176C24.5033 49.9261 23.5561 49.5482 22.8488 48.8651L1.63506 27.6513C0.932042 26.9481 0.537109 25.9944 0.537109 25.0001C0.537109 24.0057 0.932042 23.052 1.63506 22.3488L22.8488 1.13506C23.552 0.432042 24.5057 0.0371094 25.5001 0.0371094C26.4944 0.0371094 27.4481 0.432042 28.1513 1.13506Z" fill="fillCurrent"/>
</svg>
  </button>
  <button onclick="nextSlide()" class="absolute z-10 right-12 top-1/2 transform -translate-y-1/2 ">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 fill-current text-white opacity-50 hover:opacity-80" viewBox="0 0 29 50" fill="none">
  <path d="M1.09772 1.09795C0.394699 1.80118 -0.000234008 2.75483 -0.000234008 3.7492C-0.000234008 4.74356 0.394699 5.69722 1.09772 6.40045L19.6602 24.9629L1.09772 43.5255C0.414623 44.2327 0.0366442 45.18 0.0451883 46.1632C0.0537324 47.1464 0.448115 48.087 1.1434 48.7823C1.83868 49.4776 2.77922 49.8719 3.76246 49.8805C4.7457 49.889 5.69296 49.511 6.40021 48.8279L27.614 27.6142C28.317 26.911 28.7119 25.9573 28.7119 24.9629C28.7119 23.9686 28.317 23.0149 27.614 22.3117L6.40021 1.09795C5.69699 0.394933 4.74333 0 3.74896 0C2.7546 0 1.80094 0.394933 1.09772 1.09795Z" fill="fillCurrent"/>
</svg>
  </button>

  <!-- Dots -->
  <div class="absolute z-10 bottom-5 left-1/2 transform -translate-x-1/2 flex gap-2">
    <button onclick="goToSlide(0)" class="dot w-2 h-2 rounded-full bg-white opacity-70"></button>
    <button onclick="goToSlide(1)" class="dot w-2 h-2 rounded-full bg-white opacity-70"></button>
    <button onclick="goToSlide(2)" class="dot w-2 h-2 rounded-full bg-white opacity-70"></button>
    <button onclick="goToSlide(3)" class="dot w-2 h-2 rounded-full bg-white opacity-70"></button>
  </div>
</div>
         </div>