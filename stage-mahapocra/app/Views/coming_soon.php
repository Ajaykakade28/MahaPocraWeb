<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,container-queries"></script>
  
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
    
  <body class="h-screen bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 h-screen flex items-center justify-center text-white">
   
      
      <div class="text-center px-6">
    <h1 class="text-5xl font-bold mb-4">🚀 Coming Soon</h1>
    <p class="text-lg mb-8">We're working hard to bring you something amazing.</p>

    

    
  </div>
      
      
      
      
   <script>
       
       
       
       
   const launchDate = new Date("2025-12-31T00:00:00").getTime();
const countdown = document.getElementById("countdown");

const updateCountdown = () => {
  const now = new Date().getTime();
  const distance = launchDate - now;

  if (distance < 0) {
    countdown.innerText = "We're Live!";
    return;
  }

  const days = Math.floor(distance / (1000 * 60 * 60 * 24));
  const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((distance % (1000 * 60)) / 1000);

  countdown.innerText = `${days}d ${hours}h ${minutes}m ${seconds}s`;
};

updateCountdown(); // run once immediately
setInterval(updateCountdown, 1000); // update every second  
    
       
       
       
       
    </script>   
      
  </body>
</html>