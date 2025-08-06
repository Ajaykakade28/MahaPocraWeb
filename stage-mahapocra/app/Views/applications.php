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
              <button class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm submenu-toggle">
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
          <button class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-secondary hover:opacity-90 font-medium py-2 lg:py-0 submenu-toggle">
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
              <a href="https://mahapocra.gov.in/home/phase_one_documents" class="w-full flex items-center justify-between px-4 py-2 text-white hover:opacity-90 text-sm">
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
                <a href="<?php echo base_url('/government_resolutions'); ?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Government Resolutions(GRs)</a>
                <a href="<?php echo base_url('/guidelines');?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Guidelines</a>
                <a href="<?php echo base_url('/document');?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Other Document</a>
               
              </div>
            </div>
  
            <a href="<?php echo base_url('/tender_notice'); ?>" class="block px-4 py-2 text-white hover:opacity-90 text-sm">Tenders & Advertisements</a>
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
          <a href="<?php echo base_url('/contact');?>" class="w-full text-sm lg:w-auto flex items-center justify-between lg:justify-start text-white hover:opacity-90 font-medium py-2 lg:py-0 ">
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
          
          
         <div class="w-full flex bg-[#D7DA6D] py-5 ">
   
             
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
                          Digital initiatives
                      
                      </li>
                     
                     <li class="flex gap-x-2">

                          <svg xmlns="http://www.w3.org/2000/svg" class="w-1 text-gray-700 stroke-current " viewBox="0 0 17 30" fill="none">
  <path d="M2 2.5L14.5 15L2 27.5" stroke="fillCurrent" stroke-width="3.75" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
                          
                      </li>
                     
                     <li class="text-black/60 text-xs">
                          Applications
                      
                      </li>
                    
                    

                  </ul> 
              
                 
             <div class="px-6 2xl:px-0">
                 <h2 class="text-black/50 text-3xl font-semibold">Applications</h2>
             
             </div>
                  
         </div>
          </div>
          
          
          <div class="w-full bg-white pt-14 pb-20">
              <div class="max-w-[1336px] mx-auto px-6 2xl:px-0">
                 <h2 class="font-semibold text-gray-500 text-xl inline-block mb-5">For Project Staff</h2>
                  
                  <div class="w-full shadow-md overflow-auto">
                     <table class="text-sm border w-full border-gray-400 border-collapse text-gray-500">
                     
                         <thead>
                             <tr class="text-left bg-green-50 border-b border-gray-400">
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary w-10 text-center">Sr.No.</th>
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Application name</th>
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Description</th>
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Portal</th>
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Mobile app</th>
                                 
                             </tr>
                         </thead>
                     <tbody class="[&amp;&gt;tr:nth-child(odd)]:bg-white [&amp;&gt;tr:nth-child(even)]:bg-gray-50">
                         <tr class="border-b border-gray-300">
                             <td class="border border-gray-300 p-2.5 text-center">1</td>
                             <td class="border border-gray-300 p-2.5 text-left">Integrated Dashboard</td>
                             <td class="border border-gray-300 p-2.5 text-left">MLP is Micro Level Planning used by POCRA for getting the statistics of a village</td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="https://ndksp-dashboard.mahapocra.gov.in/dashboard" class="text-blue-500 hover:underline">Link</a>
                             </span>
                             
                             </td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="" class="text-blue-500 hover:underline">Download APK</a>
                             </span>
                             
                             </td>

                         </tr>
                         <tr class="border-b border-gray-300">
                             <td class="border border-gray-300 p-2.5 text-center">2</td>
                             <td class="border border-gray-300 p-2.5 text-left">Micro-level planning (MLP)</td>
                             <td class="border border-gray-300 p-2.5 text-left">MLP is Micro Level Planning used by POCRA for getting the statistics of a village</td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="https://mlp-ndksp.mahapocra.gov.in/user/login" class="text-blue-500 hover:underline">Link</a>
                             </span>
                             
                             </td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="" class="text-blue-500 hover:underline">Download APK</a>
                             </span>
                             
                             </td>

                         </tr>
                         <tr class="border-b border-gray-300">
                             <td class="border border-gray-300 p-2.5 text-center">3</td>
                             <td class="border border-gray-300 p-2.5 text-left">Water Budget</td>
                             <td class="border border-gray-300 p-2.5 text-left">MLP is Micro Level Planning used by POCRA for getting the statistics of a village</td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="" class="text-blue-500 hover:underline">Link</a>
                             </span>
                             
                             </td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="" class="text-blue-500 hover:underline">Download APK</a>
                             </span>
                             
                             </td>

                         </tr>
                         <tr class="border-b border-gray-300">
                             <td class="border border-gray-300 p-2.5 text-center">4</td>
                             <td class="border border-gray-300 p-2.5 text-left">Teams</td>
                             <td class="border border-gray-300 p-2.5 text-left">MLP is Micro Level Planning used by POCRA for getting the statistics of a village</td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="https://team-ndksp.mahapocra.gov.in/" class="text-blue-500 hover:underline">Link</a>
                             </span>
                             
                             </td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="" class="text-blue-500 hover:underline">Download APK</a>
                             </span>
                             
                             </td>

                         </tr>
                         <tr class="border-b border-gray-300">
                             <td class="border border-gray-300 p-2.5 text-center">5</td>
                             <td class="border border-gray-300 p-2.5 text-left">GKVs</td>
                             <td class="border border-gray-300 p-2.5 text-left">MLP is Micro Level Planning used by POCRA for getting the statistics of a village</td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="https://gkvs-ndksp.mahapocra.gov.in/" class="text-blue-500 hover:underline">Link</a>
                             </span>
                             
                             </td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="" class="text-blue-500 hover:underline">Download APK</a>
                             </span>
                             
                             </td>

                         </tr>

                        </tbody>
                        </table>
                        </div>
                         <h2 class="font-semibold text-gray-500 text-xl inline-block mb-5 mt-10">For Farmers</h2>
                  
                  <div class="w-full shadow-md overflow-auto">
                     <table class="text-sm border w-full border-gray-400 border-collapse text-gray-500">
                     
                         <thead>
                             <tr class="text-left bg-green-50 border-b border-gray-400">
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary w-10 text-center">Sr.No.</th>
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Application name</th>
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Description</th>
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Portal</th>
                                 <th class="border border-gray-300 p-2.5 font-semibold align-bottom text-primary">Mobile app</th>
                                 
                             </tr>
                         </thead>
                     <tbody class="[&amp;&gt;tr:nth-child(odd)]:bg-white [&amp;&gt;tr:nth-child(even)]:bg-gray-50">
                         <tr class="border-b border-gray-300">
                             <td class="border border-gray-300 p-2.5 text-center">1</td>
                             <td class="border border-gray-300 p-2.5 text-left">DBT</td>
                             <td class="border border-gray-300 p-2.5 text-left">MLP is Micro Level Planning used by POCRA for getting the statistics of a village</td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="https://dbt.mahapocra.gov.in/" class="text-blue-500 hover:underline">Link</a>
                             </span>
                             
                             </td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="" class="text-blue-500 hover:underline">Download APK</a>
                             </span>
                             
                             </td>

                         </tr>
                         <tr class="border-b border-gray-300">
                             <td class="border border-gray-300 p-2.5 text-center">2</td>
                             <td class="border border-gray-300 p-2.5 text-left">MahaVISTAAR-AI</td>
                             <td class="border border-gray-300 p-2.5 text-left">MLP is Micro Level Planning used by POCRA for getting the statistics of a village</td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="https://vistaar.maharashtra.gov.in/" class="text-blue-500 hover:underline">Link</a>
                             </span>
                             
                             </td>
                             <td class="border border-gray-300 p-2.5 text-center">
                             <span class="flex items-center gap-x-2">
                                 
                                 <a href="" class="text-blue-500 hover:underline">Download APK</a>
                             </span>
                             
                             </td>

                         </tr>
                         
                        
                     </tbody>
                     
                 </table>
                 </div>
                        </div>
                        </div>  </div>

                        
          
     
        
    
      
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
        <li class="capitalize"><a href="" class="hover:underline">Project Archives</a></li>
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