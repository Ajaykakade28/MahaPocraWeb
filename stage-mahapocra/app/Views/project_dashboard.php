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
         
        <a href="https://stage.mahapocra.gov.in/" class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle">
            Home
           </a>
        </div>

        <!-- About Us -->
        <div class="relative group w-full lg:w-auto">
          <button class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle">
            About Us
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 9l6 6 6-6"></path>
            </svg>
</button>

          <!-- Submenu: What We Do -->
          <div class="submenu bg-black/10 max-h-0 overflow-hidden transition-all duration-300 ease-in-out lg:max-h-0 lg:overflow-hidden lg:absolute z-20 lg:left-0 lg:top-[24px] lg:bg-black lg:shadow-lg w-full lg:w-64">
            <div class="relative group w-full">
              <a href="<?php echo base_url('/about_us'); ?>" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm submenu-toggle">
                About NDKSP
</a>
              <button class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm ">
                Project structure
              </button>
              <a href="<?php echo base_url('/project_steering_committee');?>" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm ">
                Project steering committee
</a>
            </div>
          </div>
        </div>

        <!-- Project Info -->
          <div class="relative group w-full lg:w-auto">
          <button class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-secondary hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle">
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

        <!-- Project 1 Info -->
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
              <a href="<?php echo base_url('/applications');?>" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm">
                Applications
</a>
              <a href="https://mahapocra.gov.in/home/phase_one_documents" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm ">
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