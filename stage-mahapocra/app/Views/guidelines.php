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
          <a href="<?php echo base_url('/about_us'); ?>" class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle">
            About Us
            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 9l6 6 6-6"></path>
            </svg>
          </a>

          <!-- Submenu: What We Do -->
          <div class="submenu bg-black/10 max-h-0 overflow-hidden transition-all duration-300 ease-in-out lg:max-h-0 lg:overflow-hidden lg:absolute z-20 lg:left-0 lg:top-[24px] lg:bg-black lg:shadow-lg w-full lg:w-64">
            <div class="relative group w-full">
              <a href="<?php echo base_url('/about_us');?>" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm ">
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
              <a href="<?php echo base_url('/applications');?>" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm ">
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
          <a href="<?php echo base_url('/contact');?>" class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0">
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
          
         <div class="w-full flex bg-[#E1B866] py-5 ">
   
             
             <div class="w-full max-w-[1336px] mx-auto flex flex-col justify-between">
                 
                <ul class="flex gap-x-2 mb-4 border-b border-dashed border-black/20  pb-2 mx-6 2xl:mx-0">
                     
                     <li class="flex gap-x-2">
                          <a href="https://stage.mahapocra.gov.in/" class="flex items-center hover:text-white text-white text-xs">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" class="text-black/60 w-3 h-3 hover:opacity-90"><path fill-rule="evenodd" d="M9.293 2.293a1 1 0 011.414 0l7 7A1 1 0 0117 11h-1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-3a1 1 0 00-1-1H9a1 1 0 00-1 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-6H3a1 1 0 01-.707-1.707l7-7z" clip-rule="evenodd"></path></svg> 

                          </a>
                          
                          <svg xmlns="http://www.w3.org/2000/svg" class="w-1 text-gray-700 stroke-current " viewBox="0 0 17 30" fill="none">
  <path d="M2 2.5L14.5 15L2 27.5" stroke="fillCurrent" stroke-width="3.75" stroke-linecap="round" stroke-linejoin="round"></path>
                          
                         </svg>
                    </li>
                    
                    
                   
                      
                      <li class="text-black/60 text-xs">
                          Project Information
                      
                      </li>
                     
                     <li class="flex gap-x-2">

                          <svg xmlns="http://www.w3.org/2000/svg" class="w-1 text-gray-700 stroke-current " viewBox="0 0 17 30" fill="none">
  <path d="M2 2.5L14.5 15L2 27.5" stroke="fillCurrent" stroke-width="3.75" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
                          
                      </li>
                     
                     <li class="text-black/60 text-xs">
                          Important Documents
                      
                      </li>
                    
                    <li class="flex gap-x-2">

                          <svg xmlns="http://www.w3.org/2000/svg" class="w-1 text-gray-700 stroke-current " viewBox="0 0 17 30" fill="none">
  <path d="M2 2.5L14.5 15L2 27.5" stroke="fillCurrent" stroke-width="3.75" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
                          
                      </li>
                    
                    <li class="text-black/60 text-xs">
                          Guidelines
                      
                      </li>

                  </ul> 
              
                 
             <div class="px-6 2xl:px-0">
                 <h2 class="text-black/50 text-3xl font-semibold">Guidelines</h2>
             
             </div>
                  
         </div>
          </div>
          
          
          <div class="w-full bg-white pt-14 pb-20">
              <div class="max-w-[1336px] mx-auto px-6 2xl:px-0">
                  <div class="w-full shadow-md overflow-auto">
                     <table class="text-sm border w-full border-gray-400 border-collapse text-gray-500">
                     
                         <thead>
                             <tr class="text-left bg-green-50 border-b border-gray-400">
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary w-10 text-center">Sr.No.</th>
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Document name</th>
                                  <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Date</th>
                              
                              
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Download</th>
                                 
                             </tr>   
                         </thead>
                     <tbody>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">1</td>
                             <td class="border border-gray-300 p-2.5 text-left ">Guidelines for promoting the adoption of Zero Tillage (SRT) Technology</td>
                          <td class="border border-gray-300  p-2.5 text-left ">01/01/2025</td>
                             <td class="border border-gray-300 p-2.5 text-center">
                              <a href="https://mahapocra.gov.in/assets/docs/%E0%A4%B6%E0%A5%82%E0%A4%A8%E0%A5%8D%E0%A4%AF%20%E0%A4%AE%E0%A4%B6%E0%A4%BE%E0%A4%97%E0%A4%A4%20(SRT)%20%E0%A4%A4%E0%A4%82%E0%A4%A4%E0%A5%8D%E0%A4%B0%E0%A4%9C%E0%A5%8D%E0%A4%9E%E0%A4%BE%E0%A4%A8%20%E0%A4%85%E0%A4%B5%E0%A4%B2%E0%A4%82%E0%A4%AC%E0%A4%A3%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B8%20%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A5%8B%E0%A4%A4%E0%A5%8D%E0%A4%B8%E0%A4%BE%E0%A4%B9%E0%A4%A8%20-%20%E0%A4%AE%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%97%E0%A4%A6%E0%A4%B0%E0%A5%8D%E0%A4%B6%E0%A4%95%20%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">

                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-gray-50">
                             <td class="border border-gray-300 p-2.5 text-center">2</td>
                             <td class="border border-gray-300 p-2.5  text-left">Kharif season planning based on the concept of 'Week to Pick' - Guidelines</td>
                               <td class="border border-gray-300  p-2.5 text-left ">01/01/2025</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                 <a href="https://mahapocra.gov.in/assets/docs/%E0%A4%96%E0%A4%B0%E0%A5%80%E0%A4%AA_%E0%A4%B9%E0%A4%82%E0%A4%97%E0%A4%BE%E0%A4%AE_%E0%A4%A8%E0%A4%BF%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8_%E0%A5%A8%E0%A5%A6%E0%A5%A8%E0%A5%A7-%E0%A5%A8%E0%A5%A8_%E0%A4%A6%E0%A4%BF_10-03-2021.pdf" 
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                              

                          </span>
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">3</td>
                             <td class="border border-gray-300 p-2.5 text-left ">Guidelines for Participatory Micro-Planning</td>
                             <td class="border border-gray-300 p-2.5 text-left ">01/01/2025</td>
                            
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/assets/docs/%E0%A4%B2%E0%A5%8B%E0%A4%95%E0%A4%B8%E0%A4%B9%E0%A4%AD%E0%A4%BE%E0%A4%97%E0%A5%80_%E0%A4%AA%E0%A4%A6%E0%A5%8D%E0%A4%A7%E0%A4%A4%E0%A5%80%E0%A4%A8%E0%A5%87_%E0%A4%B8%E0%A5%81%E0%A4%95%E0%A5%8D%E0%A4%B7%E0%A5%8D%E0%A4%AE%E0%A4%A8%E0%A4%BF%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8_%E0%A4%AE%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%97%E0%A4%A6%E0%A4%B0%E0%A5%8D%E0%A4%B6%E0%A4%95_%E0%A4%B8%E0%A5%81%E0%A4%9A%E0%A4%A8%E0%A4%BE_5-11-2020.pdf" 
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-gray-50">
                             <td class="border border-gray-300 p-2.5 text-center">4</td>
                             <td class="border border-gray-300  p-2.5 text-left">Krishitai (Women Farmer Friend)</td>
                               <td class="border border-gray-300  p-2.5 text-left ">01/01/2025</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/assets/docs/kt/krishitai.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">5</td>
                             <td class="border border-gray-300 p-2.5  text-left ">Krishitai (Women Farmer Friend)</td>
                               <td class="border border-gray-300  p-2.5 text-left ">01/01/2025</td>
                           
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/assets/docs/kt/krishitai_contrib.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">6</td>
                             <td class="border border-gray-300 p-2.5 text-left ">Contribution of Krishitai under the project</td>
                            <td class="border border-gray-300  p-2.5 text-left ">01/01/2025</td>
                            
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/assets/docs/kt/krishitai_contrib.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                              
                             </span>
                             
                             </td>
                          
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">7</td>
                             <td class="border border-gray-300  p-2.5 text-left">Broad Beam and Spray Seed Drill (BBF Drill) Instructions</td>
                             <td class="border border-gray-300  p-2.5 text-left ">01/01/2025</td>
                            
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/assets/docs/%E0%A4%B0%E0%A5%81%E0%A4%82%E0%A4%A6_%E0%A4%B5%E0%A4%BE%E0%A4%AB%E0%A4%BE_%E0%A4%B5_%E0%A4%B8%E0%A4%B0%E0%A5%80_%E0%A4%AA%E0%A5%87%E0%A4%B0%E0%A4%A3%E0%A5%80_%E0%A4%AF%E0%A4%82%E0%A4%A4%E0%A5%8D%E0%A4%B0_(%E0%A4%AC%E0%A5%80%E0%A4%AC%E0%A5%80%E0%A4%8F%E0%A4%AB_%E0%A4%AF%E0%A4%82%E0%A4%A4%E0%A5%8D%E0%A4%B0)_%E0%A4%AE%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%97%E0%A4%A6%E0%A4%B0%E0%A5%8D%E0%A4%B6%E0%A4%95_%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                            <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">8</td>
                             <td class="border border-gray-300  p-2.5 text-left ">Guidelines for promoting the adoption of wide-area steam and spray technology</td>
                               <td class="border border-gray-300  p-2.5 text-left ">01/01/2025</td>
                            
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/assets/docs/%E0%A4%B0%E0%A5%81%E0%A4%82%E0%A4%A6_%E0%A4%B5%E0%A4%BE%E0%A4%AB%E0%A4%BE_%E0%A4%B5_%E0%A4%B8%E0%A4%B0%E0%A5%80_%E0%A4%A4%E0%A4%82%E0%A4%A4%E0%A5%8D%E0%A4%B0%E0%A4%9C%E0%A5%8D%E0%A4%9E%E0%A4%BE%E0%A4%A8_%E0%A4%85%E0%A4%B5%E0%A4%B2%E0%A4%82%E0%A4%AC%E0%A4%A3%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B8_%E0%A4%AA%E0%A5%8D%E0%A4%B0%E0%A5%8B%E0%A4%A4%E0%A5%8D%E0%A4%B8%E0%A4%BE%E0%A4%B9%E0%A4%A8_%E0%A4%AE%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%97%E0%A4%A6%E0%A4%B0%E0%A5%8D%E0%A4%B6%E0%A4%95_%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                            
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                        
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">9</td>
                             <td class="border border-gray-300  p-2.5 text-left ">Climate Friendly Technology Farm School Guidelines 2020-21</td>
                               <td class="border border-gray-300  p-2.5 text-left ">01/01/2025</td>
                            
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/assets/docs/%E0%A4%B9%E0%A4%B5%E0%A4%BE%E0%A4%AE%E0%A4%BE%E0%A4%A8_%E0%A4%85%E0%A4%A8%E0%A5%81%E0%A4%95%E0%A5%82%E0%A4%B2_%E0%A4%A4%E0%A4%82%E0%A4%A4%E0%A5%8D%E0%A4%B0%E0%A4%9C%E0%A5%8D%E0%A4%9E%E0%A4%BE%E0%A4%A8_%E0%A4%B6%E0%A5%87%E0%A4%A4%E0%A5%80%E0%A4%B6%E0%A4%BE%E0%A4%B3%E0%A4%BE_%E0%A4%AE%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%97%E0%A4%A6%E0%A4%B0%E0%A5%8D%E0%A4%B6%E0%A4%95_%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE_%E0%A5%A8%E0%A5%A6%E0%A5%A8%E0%A5%A6-%E0%A5%A8%E0%A5%A7.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                            
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                           <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">10</td>
                             <td class="border border-gray-300  p-2.5 text-left ">Guidelines for Seed Production of Basic and Certified Seeds of Climate Adaptable Varieties 2019-20</td>
                              <td class="border border-gray-300  p-2.5 text-left ">01/01/2025</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/assets/docs/%E0%A4%AC%E0%A4%BF%E0%A4%AF%E0%A4%BE%E0%A4%A3%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%82%E0%A4%9A%E0%A5%87_%E0%A4%AC%E0%A4%BF%E0%A4%9C%E0%A5%8B%E0%A4%A4%E0%A5%8D%E0%A4%AA%E0%A4%BE%E0%A4%A6%E0%A4%A8_%E0%A4%A4%E0%A4%AF%E0%A4%BE%E0%A4%B0_%E0%A4%95%E0%A4%B0%E0%A4%A3%E0%A5%87_%E0%A4%AE%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%97%E0%A4%A6%E0%A4%B0%E0%A5%8D%E0%A4%B6%E0%A4%95_%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE_%E0%A5%A8%E0%A5%A6%E0%A5%A7%E0%A5%AF-%E0%A5%A8%E0%A5%A6.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                            <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">11</td>
                             <td class="border border-gray-300  p-2.5 text-left ">FAQ &amp; Answers asked during the DBT Live Streaming Training Program Q&amp;A session on 13.02.2019</td>
                              <td class="border border-gray-300  p-2.5 text-left ">16/02/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/margdarshak/Soil%20Conservation%20component%20Guidelines%20in%20NDKSP.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">12</td>
                             <td class="border border-gray-300  p-2.5 text-left ">General Environmental Safety Guide</td>
                              <td class="border border-gray-300  p-2.5 text-left ">24/07/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/pdf/%E0%A4%B8%E0%A4%BE%E0%A4%AE%E0%A4%BE%E0%A4%A8%E0%A5%8D%E0%A4%AF%20%E0%A4%AA%E0%A4%B0%E0%A5%8D%E0%A4%AF%E0%A4%BE%E0%A4%B5%E0%A4%B0%E0%A4%A3%E0%A5%80%E0%A4%AF%20%E0%A4%B8%E0%A5%81%E0%A4%B0%E0%A4%95%E0%A5%8D%E0%A4%B7%E0%A4%BE%20%E0%A4%AE%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%97%E0%A4%A6%E0%A4%B0%E0%A5%8D%E0%A4%B6%E0%A4%BF%E0%A4%95%E0%A4%BE.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">13</td>
                             <td class="border border-gray-300  p-2.5 text-left ">Executive Summary - Social Management and Tribal People Planning Structure</td>
                              <td class="border border-gray-300  p-2.5 text-left ">24/07/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/pdf/%E0%A4%95%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%AF%E0%A4%95%E0%A4%BE%E0%A4%B0%E0%A5%80%20%E0%A4%B8%E0%A4%BE%E0%A4%B0%E0%A4%BE%E0%A4%82%E0%A4%B6%20-%20%E0%A4%B8%E0%A4%BE%E0%A4%AE%E0%A4%BE%E0%A4%9C%E0%A4%BF%E0%A4%95%20%E0%A4%B5%E0%A5%8D%E0%A4%AF%E0%A4%B5%E0%A4%B8%E0%A5%8D%E0%A4%A5%E0%A4%BE%E0%A4%AA%E0%A4%A8%20%E0%A4%86%E0%A4%A3%E0%A4%BF%20%E0%A4%86%E0%A4%A6%E0%A4%BF%E0%A4%B5%E0%A4%BE%E0%A4%B8%E0%A5%80%20%E0%A4%B2%E0%A5%8B%E0%A4%95%20%E0%A4%A8%E0%A4%BF%E0%A4%AF%E0%A5%8B%E0%A4%9C%E0%A4%A8%20%E0%A4%B8%E0%A4%82%E0%A4%B0%E0%A4%9A%E0%A4%A8%E0%A4%BE.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">14</td>
                             <td class="border border-gray-300  p-2.5 text-left "> Bamboo cultivation under agroforestry system</td>
                              <td class="border border-gray-300  p-2.5 text-left ">21/05/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/margdarshak/Soil%20Conservation%20component%20Guidelines%20in%20NDKSP.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">15</td>
                             <td class="border border-gray-300  p-2.5 text-left ">Vermicompost Production Unit and NADEP Compost Production Unit and Organic Input Production Unit Guidelines 2018-19</td>
                              <td class="border border-gray-300  p-2.5 text-left ">16/04/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/margdarshak/g1.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">16</td>
                             <td class="border border-gray-300  p-2.5 text-left ">Orchard Planting Guidelines 2018-19 </td>
                              <td class="border border-gray-300  p-2.5 text-left ">16/07/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/margdarshak/%E0%A4%AB%E0%A4%B3%E0%A4%AC%E0%A4%BE%E0%A4%97%20%E0%A4%B2%E0%A4%BE%E0%A4%97%E0%A4%B5%E0%A4%A1%20%E0%A4%AE%E0%A4%BE%E0%A4%B0%E0%A5%8D%E0%A4%97%E0%A4%A6%E0%A4%B0%E0%A5%8D%E0%A4%B6%E0%A4%95%20%E0%A4%B8%E0%A5%82%E0%A4%9A%E0%A4%A8%E0%A4%BE%20%E0%A5%A8%E0%A5%A6%E0%A5%A7%E0%A5%AE-%E0%A5%A7%E0%A5%AF.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">17</td>
                             <td class="border border-gray-300  p-2.5 text-left "> Tree Planting Guidelines 2018-19</td>
                              <td class="border border-gray-300  p-2.5 text-left ">16/04/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/margdarshak/g3.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">18</td>
                             <td class="border border-gray-300  p-2.5 text-left "> Beekeeping Guidelines 2018-19</td>
                              <td class="border border-gray-300  p-2.5 text-left ">16/04/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/margdarshak/g4.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">19</td>
                             <td class="border border-gray-300  p-2.5 text-left ">Farm ponds (with inlet and outlet, without inlet and outlet, lining of farm ponds) Guidelines 2018-19</td>
                              <td class="border border-gray-300  p-2.5 text-left ">16/04/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/margdarshak/g5.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">20</td>
                             <td class="border border-gray-300  p-2.5 text-left ">Conservation Agriculture Guidelines 2018-19</td>
                              <td class="border border-gray-300  p-2.5 text-left ">16/04/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/margdarshak/g6.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         <tr class="border-b border-gray-300 bg-white">
                             <td class="border border-gray-300 p-2.5 text-center">21</td>
                             <td class="border border-gray-300  p-2.5 text-left ">Water lifting equipment (pump sets) and pipes - HDPE, PVC Guidelines 2018-19</td>
                              <td class="border border-gray-300  p-2.5 text-left ">16/04/2019</td>
                             
                             <td class="border border-gray-300 p-2.5 text-center">
                                        <a href="https://mahapocra.gov.in/site/upload/margdarshak/g7.pdf"
                              target="_blank" 
                              rel="noopener noreferrer">


                             <span class="flex items-center gap-x-2">
                                 <svg xmlns="http://www.w3.org/2000/svg" class="w-10" viewBox="0 0 60 60" fill="none">
  <path d="M45.1875 3.88501L55.62 14.76V56.115H16.6481V56.25H55.7531V14.8969L45.1875 3.88501Z" fill="#909090"/>
  <path d="M45.0581 3.75H16.515V56.115H55.62V14.7619L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.2281 6.5625H4.24689V19.3631H41.9344V6.5625H16.2281Z" fill="#7A7B7C"/>
  <path d="M42.135 19.1456H4.49063V6.33563H42.135V19.1456Z" fill="#DD2025"/>
  <path d="M16.9725 8.50122H16.9162H16.5281H14.5219V17.5012H16.4494V14.4656L16.875 14.49C17.2885 14.4829 17.6982 14.4088 18.0881 14.2706C18.4299 14.153 18.7444 13.9674 19.0125 13.725C19.2853 13.494 19.5004 13.2025 19.6406 12.8737C19.8287 12.3272 19.8958 11.7463 19.8375 11.1712C19.8258 10.7604 19.7537 10.3536 19.6237 9.96372C19.5054 9.6823 19.3297 9.4286 19.1079 9.21877C18.8862 9.00894 18.6231 8.84759 18.3356 8.74497C18.087 8.65497 17.8301 8.58965 17.5687 8.54997C17.3708 8.51943 17.1709 8.50314 16.9706 8.50122M16.6162 12.8025H16.4494V10.0275H16.8112C16.9709 10.016 17.1312 10.0405 17.2802 10.0992C17.4291 10.158 17.563 10.2494 17.6719 10.3668C17.8974 10.6687 18.018 11.0362 18.015 11.4131C18.015 11.8743 18.015 12.2925 17.5987 12.5868C17.2989 12.7518 16.9575 12.8279 16.6162 12.8025Z" fill="#464648"/>
  <path d="M23.4994 8.47685C23.2912 8.47685 23.0887 8.49185 22.9462 8.49748L22.5 8.50873H21.0375V17.5087H22.7587C23.4165 17.5268 24.0714 17.4153 24.6862 17.1806C25.1811 16.9843 25.6192 16.6679 25.9612 16.26C26.2938 15.8483 26.5325 15.3691 26.6606 14.8556C26.8079 14.2741 26.8797 13.6761 26.8744 13.0762C26.9107 12.3678 26.8559 11.6576 26.7112 10.9631C26.5739 10.4519 26.3168 9.98078 25.9612 9.58873C25.6822 9.27216 25.3407 9.0168 24.9581 8.83873C24.6296 8.6867 24.284 8.57465 23.9287 8.50498C23.7875 8.48164 23.6444 8.47098 23.5012 8.4731M23.16 15.855H22.9725V10.11H22.9969C23.3834 10.0655 23.7745 10.1353 24.1218 10.3106C24.3762 10.5137 24.5835 10.7696 24.7294 11.0606C24.8868 11.3669 24.9775 11.703 24.9956 12.0469C25.0125 12.4594 24.9956 12.7969 24.9956 13.0762C25.0032 13.398 24.9825 13.7199 24.9337 14.0381C24.8759 14.3648 24.7691 14.6809 24.6168 14.9756C24.4445 15.2496 24.2117 15.4806 23.9362 15.6506C23.7049 15.8002 23.431 15.87 23.1562 15.8494" fill="#464648"/>
  <path d="M32.6813 8.50873H28.125V17.5087H30.0525V13.9387H32.49V12.2662H30.0525V10.1812H32.6775V8.50873" fill="#464648"/>
  <path d="M40.8393 37.9781C40.8393 37.9781 46.8168 36.8943 46.8168 38.9362C46.8168 40.9781 43.1137 40.1475 40.8393 37.9781ZM36.42 38.1337C35.4703 38.3436 34.5447 38.6508 33.6581 39.0506L34.4081 37.3631C35.1581 35.6756 35.9362 33.375 35.9362 33.375C36.8312 34.8812 37.8725 36.2955 39.045 37.5975C38.1607 37.7293 37.2844 37.9096 36.42 38.1375V38.1337ZM34.0537 25.9462C34.0537 24.1668 34.6293 23.6812 35.0775 23.6812C35.5256 23.6812 36.03 23.8968 36.0468 25.4418C35.9008 26.9954 35.5756 28.5268 35.0775 30.0056C34.3952 28.764 34.0421 27.3685 34.0518 25.9518L34.0537 25.9462ZM25.3368 45.6637C23.5031 44.5668 29.1825 41.19 30.2118 41.0812C30.2062 41.0831 27.2568 46.8112 25.3368 45.6637ZM48.5625 39.1781C48.5437 38.9906 48.375 36.915 44.6812 37.0031C43.1416 36.9783 41.6027 37.0868 40.0818 37.3275C38.6086 35.8432 37.3399 34.1691 36.3093 32.3493C36.9586 30.4733 37.3515 28.5181 37.4775 26.5368C37.4231 24.2868 36.885 22.9968 35.16 23.0156C33.435 23.0343 33.1837 24.5437 33.4106 26.79C33.6328 28.2994 34.052 29.7732 34.6575 31.1737C34.6575 31.1737 33.8606 33.6543 32.8068 36.1218C31.7531 38.5893 31.0331 39.8831 31.0331 39.8831C29.2007 40.4796 27.4757 41.3658 25.9237 42.5081C24.3787 43.9462 23.7506 45.0506 24.5643 46.155C25.2656 47.1075 27.72 47.3231 29.9137 44.4487C31.0793 42.9641 32.1442 41.4031 33.1012 39.7762C33.1012 39.7762 36.4462 38.8593 37.4868 38.6081C38.5275 38.3568 39.7856 38.1581 39.7856 38.1581C39.7856 38.1581 42.84 41.2312 45.7856 41.1225C48.7312 41.0137 48.5887 39.3618 48.57 39.1818" fill="#DD2025"/>
  <path d="M44.9138 3.89435V14.9062H55.4756L44.9138 3.89435Z" fill="#909090"/>
  <path d="M45.0581 3.75V14.7619H55.62L45.0581 3.75Z" fill="#F4F4F4"/>
  <path d="M16.8281 8.35687H16.7719H16.3838H14.3775V17.3569H16.3125V14.3231L16.74 14.3475C17.1536 14.3404 17.5633 14.2663 17.9531 14.1281C18.2949 14.0105 18.6094 13.8249 18.8775 13.5825C19.1483 13.3509 19.3614 13.0595 19.5 12.7312C19.6881 12.1847 19.7552 11.6038 19.6969 11.0287C19.6852 10.6179 19.6131 10.2111 19.4831 9.82125C19.3648 9.53982 19.1891 9.28612 18.9673 9.0763C18.7456 8.86647 18.4825 8.70511 18.195 8.6025C17.9452 8.51162 17.6871 8.44567 17.4244 8.40562C17.2264 8.37508 17.0265 8.35879 16.8263 8.35687M16.4719 12.6581H16.305V9.88312H16.6688C16.8285 9.87161 16.9887 9.89612 17.1377 9.95487C17.2867 10.0136 17.4205 10.1051 17.5294 10.2225C17.755 10.5244 17.8755 10.8919 17.8725 11.2687C17.8725 11.73 17.8725 12.1481 17.4563 12.4425C17.1564 12.6074 16.815 12.6817 16.4738 12.6562" fill="white"/>
  <path d="M23.355 8.33251C23.1469 8.33251 22.9444 8.34751 22.8019 8.35313L22.3612 8.36438H20.8987V17.3644H22.62C23.2778 17.3824 23.9327 17.2709 24.5475 17.0363C25.0423 16.84 25.4805 16.5236 25.8225 16.1156C26.155 15.704 26.3937 15.2247 26.5219 14.7113C26.6692 14.1298 26.741 13.5317 26.7356 12.9319C26.772 12.2234 26.7172 11.5132 26.5725 10.8188C26.4352 10.3076 26.1781 9.83643 25.8225 9.44438C25.5435 9.12781 25.2019 8.87245 24.8194 8.69438C24.4908 8.54235 24.1452 8.4303 23.79 8.36063C23.6487 8.3373 23.5057 8.32663 23.3625 8.32876M23.0212 15.7106H22.8337V9.96563H22.8581C23.2447 9.92116 23.6358 9.9909 23.9831 10.1663C24.2375 10.3694 24.4448 10.6253 24.5906 10.9163C24.748 11.2225 24.8388 11.5586 24.8569 11.9025C24.8737 12.315 24.8569 12.6525 24.8569 12.9319C24.8645 13.2537 24.8438 13.5756 24.795 13.8938C24.7372 14.2204 24.6304 14.5365 24.4781 14.8313C24.3058 15.1053 24.073 15.3362 23.7975 15.5063C23.5662 15.6559 23.2922 15.7257 23.0175 15.705" fill="white"/>
  <path d="M32.5369 8.36438H27.9807V17.3644H29.9082V13.7944H32.3457V12.1219H29.9082V10.0369H32.5332V8.36438" fill="white"/>
</svg></a>
                                 
                             </span>
                             
                             </td>
                             
                             
                             
                         </tr>
                         
                        
                     </tbody>
                     
                 </table>
                 </div>
              </div>
          </div>
          
          
         
        
      </div>
      <div class="w-full bg-primary relative py-12" style="background-image: url(images/footer-bg.png); background-size: cover; background-position: bottom center">
          
          
          <div class="max-w-[1336px] mx-auto ">
              <div class="grid grid-cols-12 gap-x-0 lg:gap-x-10 xl:gap-x-20 px-6 2xl:px-0">
             
              <div class="flex gap-x-10 col-span-12 md:col-span-2 lg:col-span-4">
                  <img class="w-20 h-20" src="images/pocra.png" title="POCRA" />
                  <div class="hidden lg:block">
                      <h2 class="capitalize font-semibold text-secondary mb-2">about us</h2>
                  <p class="text-white">Sed finibus vel leo sed faucibus. Morbi commodo leo orci, in faucibus neque viverra eu. Sed ornare dolor justo, Morbi commodo leo orci, in faucibus </p>
                  </div>
              </div>
                              <div class="col-span-12 md:col-span-2 mt-5 md:mt-0">
    <h2 class="capitalize font-semibold text-secondary mb-2">Useful Links</h2>
    <ul class="text-white leading-normal">
        <li class="capitalize"><a href="" class="hover:underline">About Us</a></li>
        <li class="capitalize"><a href="" class="hover:underline">Project Info</a></li>
        <li class="capitalize"><a href="" class="hover:underline">Digital Initiatives</a></li>
        <li class="capitalize"><a href="" class="hover:underline">project Archives</a></li>
        <li class="capitalize"><a href="" class="hover:underline">gallery</a></li>
        <li class="capitalize"><a href="" class="hover:underline">contact</a></li>
    </ul>
</div>
            
              <div class="col-span-12 md:col-span-5 lg:col-span-4">
                  <h2 class="capitalize font-semibold text-secondary mb-2">Get in touch</h2>
                  <p class="text-white mb-2">Nanaji Deshmukh Krishi Sanjeevani Project (PoCRA),
30 A/B, Arcade, World Trade Centre,
Cuffe Parade,
Mumbai 400005.</p>
                  <ul class="flex gap-x-4 text-white leading-[2] mb-3">
                      <li class="capitalize flex items-center gap-x-2"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
                              <a href="tel:02222163352" class="flex items-center gap-x-2">
  <rect x="1.5" y="0.75" width="20.5" height="20.5" rx="10.25" stroke="#FFCD1E" stroke-width="1.5"/>
  <path d="M13.6584 11.9158L13.4272 12.0882C13.4272 12.0882 12.8778 12.4979 11.3781 11.3795C9.8785 10.2612 10.4279 9.85144 10.4279 9.85144L10.5735 9.74289C10.9321 9.47549 10.9659 9.04617 10.653 8.73276L10.0131 8.09163C9.62584 7.70372 8.87763 7.65247 8.43381 7.98344L7.63724 8.57748C7.41718 8.74159 7.26971 8.95432 7.2876 9.19032C7.33335 9.79407 7.69757 11.0931 9.72992 12.6087C11.8851 14.2159 13.9074 14.2798 14.7343 14.222C14.9959 14.2037 15.2234 14.1038 15.4067 13.9671L16.1276 13.4295C16.6143 13.0665 16.477 12.4444 15.8544 12.1905L14.8848 11.7952C14.476 11.6286 13.9779 11.6775 13.6584 11.9158Z" fill="#FFCD1E"/>
</svg>022-22163352</a></li>
                      <li class="capitalize "><span class="text-secondary">helpline</span> :<a href="tel:9355056066" class="text-secondary hover:underline">9355056066</a></li>
                      
                  </ul>
                  <span class="block flex items-center gap-x-2 text-white"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="18" viewBox="0 0 23 18" fill="none">
                     <a href="mailto:pmu@mahapocra.gov.in" class="flex items-center gap-x-2">
  <path fill-rule="evenodd" clip-rule="evenodd" d="M21.375 14.5C21.375 14.6396 21.3482 14.7716 21.3097 14.8974L15.1875 8.3125L21.375 3.5V14.5ZM3.19475 15.8379L9.39874 9.22687L11.75 11.0041L13.9995 9.21587L20.3053 15.8379C20.2069 15.8606 3.29306 15.8606 3.19475 15.8379ZM2.125 14.5V3.5L8.3125 8.3125L2.19031 14.8974C2.15181 14.7716 2.125 14.6396 2.125 14.5ZM20.6875 2.125L11.75 9L2.8125 2.125H20.6875ZM20 0.75H3.5C1.98131 0.75 0.75 1.98131 0.75 3.5V14.5C0.75 16.0187 1.98131 17.25 3.5 17.25H20C21.5187 17.25 22.75 16.0187 22.75 14.5V3.5C22.75 1.98131 21.5187 0.75 20 0.75Z" fill="#FFCD1E"/>
</svg>pmu@mahapocra.gov.in</a></span>
              </div>
              
              <div class="col-span-12 md:col-span-3 lg:col-span-2 flex flex-col gap-y-10 mt-5 md:mt-0">
                  <div class="flex justify-start md:justify-end gap-x-5">
             <img class="w-16 h-16" src="images/mudra.png">
             <img class="w-16 h-16" src="images/krishi-vibhag.png">
         </div>
                  <div class="flex justify-start md:justify-end gap-x-5">
                      <span title="Facebook">
                        <a href="https://www.facebook.com/PoCRAMaharashtra/" 
     onclick="openCenteredPopup(this.href); return false;" 
     title="Facebook"
     class="cursor-pointer hover:opacity-90">
                          <svg xmlns="http://www.w3.org/2000/svg" class="cursor-pointer hover:opacity-90" class="cursor-pointer hover:opacity-90" width="21" height="20" viewBox="0 0 21 20" fill="none">
  <path d="M10.5 0C4.9772 0 0.5 4.4772 0.5 10C0.5 14.6896 3.7288 18.6248 8.0844 19.7056V13.056H6.0224V10H8.0844V8.6832C8.0844 5.2796 9.6248 3.702 12.9664 3.702C13.6 3.702 14.6932 3.8264 15.1404 3.9504V6.7204C14.9044 6.6956 14.4944 6.6832 13.9852 6.6832C12.3456 6.6832 11.712 7.3044 11.712 8.9192V10H14.9784L14.4172 13.056H11.712V19.9268C16.6636 19.3288 20.5004 15.1128 20.5004 10C20.5 4.4772 16.0228 0 10.5 0Z" fill="white"/>
</svg></a>
                      </span>
        <span title="X">
           <a href="https://x.com/PoCRA_/status/1656882020872515584" 
     onclick="openCenteredPopup(this.href); return false;" 
     title="Facebook"
     class="cursor-pointer hover:opacity-90">
            <svg xmlns="http://www.w3.org/2000/svg" class="cursor-pointer hover:opacity-90" width="21" height="20" viewBox="0 0 21 20" fill="none">
  <path d="M15.7721 1.58643H18.5833L12.4416 8.606L19.6668 18.1581H14.0095L9.57853 12.3648L4.50845 18.1581H1.69552L8.26469 10.6498L1.3335 1.58643H7.13442L11.1397 6.8817L15.7721 1.58643ZM14.7854 16.4754H16.3432L6.28799 3.1807H4.61638L14.7854 16.4754Z" fill="white"/>
</svg></a>

        </span>
        <span title="Instagram">
           <a href="https://www.instagram.com/yourusername" 
     onclick="openCenteredPopup(this.href); return false;" 
     title="Facebook"
     class="cursor-pointer hover:opacity-90">
            <svg xmlns="http://www.w3.org/2000/svg" class="cursor-pointer hover:opacity-90" width="21" height="20" viewBox="0 0 21 20" fill="none">
  <g clip-path="url(#clip0_3255_1066)">
    <path d="M10.5 1.80078C13.1719 1.80078 13.4883 1.8125 14.5391 1.85937C15.5156 1.90234 16.043 2.06641 16.3945 2.20313C16.8594 2.38281 17.1953 2.60156 17.543 2.94922C17.8945 3.30078 18.1094 3.63281 18.2891 4.09766C18.4258 4.44922 18.5898 4.98047 18.6328 5.95312C18.6797 7.00781 18.6914 7.32422 18.6914 9.99219C18.6914 12.6641 18.6797 12.9805 18.6328 14.0313C18.5898 15.0078 18.4258 15.5352 18.2891 15.8867C18.1094 16.3516 17.8906 16.6875 17.543 17.0352C17.1914 17.3867 16.8594 17.6016 16.3945 17.7813C16.043 17.918 15.5117 18.082 14.5391 18.125C13.4844 18.1719 13.168 18.1836 10.5 18.1836C7.82813 18.1836 7.51172 18.1719 6.46094 18.125C5.48438 18.082 4.95703 17.918 4.60547 17.7813C4.14063 17.6016 3.80469 17.3828 3.45703 17.0352C3.10547 16.6836 2.89063 16.3516 2.71094 15.8867C2.57422 15.5352 2.41016 15.0039 2.36719 14.0313C2.32031 12.9766 2.30859 12.6602 2.30859 9.99219C2.30859 7.32031 2.32031 7.00391 2.36719 5.95312C2.41016 4.97656 2.57422 4.44922 2.71094 4.09766C2.89063 3.63281 3.10938 3.29688 3.45703 2.94922C3.80859 2.59766 4.14063 2.38281 4.60547 2.20313C4.95703 2.06641 5.48828 1.90234 6.46094 1.85937C7.51172 1.8125 7.82813 1.80078 10.5 1.80078ZM10.5 0C7.78516 0 7.44531 0.0117187 6.37891 0.0585938C5.31641 0.105469 4.58594 0.277344 3.95313 0.523438C3.29297 0.78125 2.73438 1.12109 2.17969 1.67969C1.62109 2.23438 1.28125 2.79297 1.02344 3.44922C0.777344 4.08594 0.605469 4.8125 0.558594 5.875C0.511719 6.94531 0.5 7.28516 0.5 10C0.5 12.7148 0.511719 13.0547 0.558594 14.1211C0.605469 15.1836 0.777344 15.9141 1.02344 16.5469C1.28125 17.207 1.62109 17.7656 2.17969 18.3203C2.73438 18.875 3.29297 19.2188 3.94922 19.4727C4.58594 19.7188 5.3125 19.8906 6.375 19.9375C7.44141 19.9844 7.78125 19.9961 10.4961 19.9961C13.2109 19.9961 13.5508 19.9844 14.6172 19.9375C15.6797 19.8906 16.4102 19.7188 17.043 19.4727C17.6992 19.2188 18.2578 18.875 18.8125 18.3203C19.3672 17.7656 19.7109 17.207 19.9648 16.5508C20.2109 15.9141 20.3828 15.1875 20.4297 14.125C20.4766 13.0586 20.4883 12.7188 20.4883 10.0039C20.4883 7.28906 20.4766 6.94922 20.4297 5.88281C20.3828 4.82031 20.2109 4.08984 19.9648 3.45703C19.7188 2.79297 19.3789 2.23438 18.8203 1.67969C18.2656 1.125 17.707 0.78125 17.0508 0.527344C16.4141 0.28125 15.6875 0.109375 14.625 0.0625C13.5547 0.0117188 13.2148 0 10.5 0Z" fill="white"/>
    <path d="M10.5 4.86328C7.66406 4.86328 5.36328 7.16406 5.36328 10C5.36328 12.8359 7.66406 15.1367 10.5 15.1367C13.3359 15.1367 15.6367 12.8359 15.6367 10C15.6367 7.16406 13.3359 4.86328 10.5 4.86328ZM10.5 13.332C8.66016 13.332 7.16797 11.8398 7.16797 10C7.16797 8.16016 8.66016 6.66797 10.5 6.66797C12.3398 6.66797 13.832 8.16016 13.832 10C13.832 11.8398 12.3398 13.332 10.5 13.332Z" fill="white"/>
    <path d="M17.0391 4.65991C17.0391 5.32398 16.5 5.85913 15.8398 5.85913C15.1758 5.85913 14.6406 5.32007 14.6406 4.65991C14.6406 3.99585 15.1797 3.46069 15.8398 3.46069C16.5 3.46069 17.0391 3.99976 17.0391 4.65991Z" fill="white"/>
  </g>
  <defs>
    <clipPath id="clip0_3255_1066">
      <rect width="20" height="20" fill="white" transform="translate(0.5)"/>
    </clipPath>
  </defs>
</svg></a>
        </span>
                      
          <span title="youtube">
             <a href="https://www.youtube.com/@PoCRAMaharashtra" 
     onclick="openCenteredPopup(this.href); return false;" 
     title="Facebook"
     class="cursor-pointer hover:opacity-90">
              <svg xmlns="http://www.w3.org/2000/svg" class="cursor-pointer hover:opacity-90" width="21" height="20" viewBox="0 0 21 20" fill="none">
  <g clip-path="url(#clip0_3255_1070)">
    <path d="M20.3008 6.00024C20.3008 6.00024 20.1055 4.62134 19.5039 4.01587C18.7422 3.21899 17.8906 3.21509 17.5 3.16821C14.7031 2.96509 10.5039 2.96509 10.5039 2.96509H10.4961C10.4961 2.96509 6.29688 2.96509 3.5 3.16821C3.10938 3.21509 2.25781 3.21899 1.49609 4.01587C0.894531 4.62134 0.703125 6.00024 0.703125 6.00024C0.703125 6.00024 0.5 7.62134 0.5 9.23853V10.7541C0.5 12.3713 0.699219 13.9924 0.699219 13.9924C0.699219 13.9924 0.894531 15.3713 1.49219 15.9768C2.25391 16.7737 3.25391 16.7463 3.69922 16.8323C5.30078 16.9846 10.5 17.0315 10.5 17.0315C10.5 17.0315 14.7031 17.0237 17.5 16.8245C17.8906 16.7776 18.7422 16.7737 19.5039 15.9768C20.1055 15.3713 20.3008 13.9924 20.3008 13.9924C20.3008 13.9924 20.5 12.3752 20.5 10.7541V9.23853C20.5 7.62134 20.3008 6.00024 20.3008 6.00024ZM8.43359 12.594V6.9729L13.8359 9.79321L8.43359 12.594Z" fill="white"/>
  </g>
  <defs>
    <clipPath id="clip0_3255_1070">
      <rect width="20" height="20" fill="white" transform="translate(0.5)"/>
    </clipPath>
  </defs>
</svg></a>
          </span>            
                      
                  </div>
                  <a href="https://mahapocra.gov.in/home/apk_file" download>
                  <div class="flex cursor-pointer hover:bg-black/30 mr-auto md:ml-auto gap-x-2 px-2.5 py-2 justify-center items-center text-white bg-black/20 rounded-2xl text-xs font-semibold whitespace-nowrap">
                      <svg xmlns="http://www.w3.org/2000/svg"  class="opacity-80 w-5"  viewBox="0 0 27 18" fill="none">
  <path opacity="0.8" d="M22.9113 7.97995C22.9113 7.97995 23.4062 1.30255 17.2894 0.541095C12.0456 0.0057117 10.4501 4.87839 10.4501 4.87839C10.4501 4.87839 8.87146 3.36007 6.7284 4.60039C4.8114 5.78419 5.14974 7.95169 5.14974 7.95169C5.14974 7.95169 0.891113 8.77882 0.891113 13.1207C0.986581 17.4565 5.51557 17.5 5.51557 17.5H14.1848L10.3661 13.6813H12.6573V9.09883H15.7123V13.6813H18.0035L14.1848 17.5H22.1789C22.1789 17.5 26.3948 17.5046 26.9867 13.3796C27.2685 8.86895 22.9113 7.97995 22.9113 7.97995Z" fill="white"/>
</svg>Download APK
                  </div>
</a>
              </div>
          </div>
          </div>
          <div class="border-t border-white/50 max-w-[1366px] mx-auto pt-6 mt-8 text-white md:text-center">
              <p class="text-xs px-6 2xl:px-0">© This is the official website of Agriculture Department, Government of Maharashtra, India. All rights reserved.</p>
          </div>
      </div>
      </div>
      
      
      
      
   <script>
       
   const menuToggle = document.getElementById('menu-toggle');
  const navLinks = document.getElementById('nav-links');

  // Mobile menu toggle
  menuToggle.addEventListener('click', (e) => {
    e.stopPropagation();
    if (navLinks.classList.contains('max-h-0')) {
      navLinks.classList.remove('max-h-0');
      navLinks.classList.add('max-h-[5000px]', 'py-4');
    } else {
      navLinks.classList.remove('max-h-[5000px]', 'py-4');
      navLinks.classList.add('max-h-0');
    }
  });

  // Close on outside click
  document.addEventListener('click', (event) => {
    const isClickInsideNav = navLinks.contains(event.target);
    const isClickOnToggle = menuToggle.contains(event.target);

    if (!isClickInsideNav && !isClickOnToggle && window.innerWidth < 768) {
      navLinks.classList.remove('max-h-[5000px]', 'py-4');
      navLinks.classList.add('max-h-0');
    }
  });

  // Mobile submenu toggle
  const submenuToggles = document.querySelectorAll('.submenu-toggle');
  submenuToggles.forEach(toggle => {
    toggle.addEventListener('click', (e) => {
      if (window.innerWidth < 1024) {
        e.preventDefault();
        const submenu = toggle.nextElementSibling;
        if (submenu) {
          submenu.classList.toggle('max-h-0');
          submenu.classList.toggle('max-h-[2000px]');
        }
      }
    });
  });

  
  
  
  
  let currentSlide = 0;
  const slides = document.querySelectorAll('.fade-slide');
  const dots = document.querySelectorAll('.dot');
  let autoSlideInterval;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.toggle('active', i === index);
    });
    dots.forEach((dot, i) => {
      dot.classList.toggle('bg-yellow-400', i === index);
      dot.classList.toggle('bg-white', i !== index);
    });
    currentSlide = index;
  }

  function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
  }

  function prevSlide() {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(currentSlide);
  }

  function goToSlide(index) {
    showSlide(index);
    resetAutoSlide();
  }

  function startAutoSlide() {
    autoSlideInterval = setInterval(nextSlide, 4000);
  }

  function resetAutoSlide() {
    clearInterval(autoSlideInterval);
    startAutoSlide();
  }

  // Init
  showSlide(currentSlide);
  startAutoSlide();

  
  
  
  
  // Gallery Carousal
  const carouselInner = document.getElementById('carousel-inner');
    const prevBtn = document.getElementById('prev');
    const nextBtn = document.getElementById('next');

    function scrollToNext() {
      const maxScrollLeft = carouselInner.scrollWidth - carouselInner.clientWidth;
      if (carouselInner.scrollLeft >= maxScrollLeft - 1) {
        carouselInner.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        carouselInner.scrollBy({ left: 300, behavior: 'smooth' });
      }
    }

    function scrollToPrev() {
      if (carouselInner.scrollLeft <= 0) {
        carouselInner.scrollTo({ left: carouselInner.scrollWidth, behavior: 'smooth' });
      } else {
        carouselInner.scrollBy({ left: -300, behavior: 'smooth' });
      }
    }

    prevBtn.addEventListener('click', scrollToPrev);
    nextBtn.addEventListener('click', scrollToNext);

    let autoScroll = setInterval(scrollToNext, 4000);

    carouselInner.addEventListener('mouseenter', () => clearInterval(autoScroll));
    carouselInner.addEventListener('mouseleave', () => {
      autoScroll = setInterval(scrollToNext, 4000);
    });
       
       
       
       
       
       document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".card");

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry, i) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.classList.remove("opacity-0", "translate-y-8");
              entry.target.classList.add("opacity-100", "translate-y-0");
            }, i * 200); // stagger each card by 200ms
            observer.unobserve(entry.target);
          }
        });
      },
      {
        threshold: 0.2,
      }
    );

    cards.forEach((card) => observer.observe(card));
  });
       
    </script> 
    
    <script>
function openCenteredPopup(url) {
  const width = 600;
  const height = 500;
  const left = (screen.width / 2) - (width / 3);
  const top = (screen.height / 2) - (height / 3);

  window.open(url, 'FacebookWindow', `width=${width},height=${height},top=${top},left=${left},resizable=yes,scrollbars=yes`);
}
</script>
      
  </body>
</html>