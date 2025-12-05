(function ($) {
    "use strict";



 $(document).ready(function () {
     
  
   var swiper = new Swiper(".cliental-swiper", {
  loop: true,
  freeMode: true,
  spaceBetween:5,
  slidesPerView: "auto",
  speed:4000,
  freeModeMomentum: false,
  // Optional autoplay
   autoplay: {
     delay: 1,
     disableOnInteraction: false,
   },
   
   
     breakpoints: {
           
            1200: {
                slidesPerView: 6,
            },
            768: {
                slidesPerView:5,
                
            },
             820: {
                slidesPerView:3,
                
            },
            575: {
                slidesPerView: 3,
            },
            0: {
                slidesPerView: 3,
                spaceBetween: 20,
            },
        },
   
   
});


 //testimonmial swiper start
        
var swiper = new Swiper('.mySwiper-customerfeedack', {
  loop: true,
  freeMode: true,
  spaceBetween:20,
  grabCursor: true,
  slidesPerView: 9,
  autoplay: {
    delay: 1
  },
  speed:8000,
  freeModeMomentum: false,
   breakpoints: {
                 1600: {
                    slidesPerView: 4,
                },
                 
                1200: {
                    slidesPerView:3,
                },
                900: {
                    slidesPerView: 3,
                },
                768: {
                    slidesPerView: 2,
                },
                0: {
                    slidesPerView: 1,
                },
   }
    }); 
    

// tech logo

var swiper = new Swiper(".logoSwiper", {
  slidesPerView: 7,
  spaceBetween:10,
  loop: true,
  speed: 4000, 
  autoplay: {
    delay: 0, 
    disableOnInteraction: false,
  },
  freeMode: true, 
  freeModeMomentum: false,
  allowTouchMove: false, 
  breakpoints: {
    0: { 
        slidesPerView: 4 
        
    },
    641: { 
        slidesPerView: 5 
        
    },
    992: { 
        slidesPerView: 9 
        
    },
  },
});

var swiper = new Swiper(".logoSwiper-1", {
  slidesPerView: 7,
  spaceBetween:10,
  loop: true,
  speed: 4000,
  autoplay: {
    delay: 0,
    disableOnInteraction: false,
    reverseDirection: true,
  },
  freeMode: true,
  freeModeMomentum: false,
  allowTouchMove: false,
  breakpoints: {
    0: { 
        slidesPerView:4
        
    },
    641: { 
        slidesPerView:5
        },
    992: {
        slidesPerView: 9
        },
  },
});

    
       // header
    window.onscroll = function() {myFunction()};

var header = document.getElementById("myHeader");
var sticky = header.offsetTop;

function myFunction() {
  if (window.pageYOffset > sticky) {
    header.classList.add("sticky");
  } else {
    header.classList.remove("sticky");
  }
} 
    
    

    
    
var swiper = new Swiper(".weare-techi", {
  slidesPerView: 7,
  spaceBetween:15,
  loop: true,
  speed: 6000, 
  autoplay: {
    delay: 0, 
    disableOnInteraction: false,
  },
  freeMode: true, 
  freeModeMomentum: false,
  allowTouchMove: false, 
  breakpoints: {
    0: { 
        slidesPerView: 2 
        
    },
    641: { 
        slidesPerView: 3 
        
    },
    992: { 
        slidesPerView: 4 
        
    },
  },
});

var swiper = new Swiper(".weare-tegrc", {
  slidesPerView: 7,
  spaceBetween:15,
  loop: true,
  speed: 6000,
  autoplay: {
    delay: 0,
    disableOnInteraction: false,
    reverseDirection: true,
  },
  freeMode: true,
  freeModeMomentum: false,
  allowTouchMove: false,
  breakpoints: {
    0: { 
        slidesPerView: 2 
        
    },
    641: { 
        slidesPerView: 3
        },
    992: {
        slidesPerView: 4
        },
  },
});   
    

 
 
 
 
  
  
  

   var swiper = new Swiper(".footer-swiper", {
  loop: true,
  freeMode: true,
  spaceBetween:15,
  slidesPerView: "auto",
  speed:4000,
  freeModeMomentum: false,
  // Optional autoplay
   autoplay: {
     delay: 1,
     disableOnInteraction: false,
   },
   
   
     breakpoints: {
           
            1200: {
                slidesPerView: 3,
            },
            768: {
                slidesPerView: 3,
                
            },
            575: {
                slidesPerView: 3,
            },
            0: {
                slidesPerView: 3,
            },
        },
   
   
});


   
         AOS.init();
      

 $(".memnu-clos-open").click(function(){
        $(".navigation").toggleClass("shows");
    });
    
    
    
      
 });

 
 

  
  
  
  
        // navigaition menu
 document.addEventListener('DOMContentLoaded', function() { 
// Add event listeners to all dropdown buttons 
document.querySelectorAll('.meun-dop-btn').forEach(function(button) {
 button.addEventListener('click', function() { 
// Close all other submenus
 document.querySelectorAll('.menu-megas').forEach(function(submenu) {
 if (submenu !== button.nextElementSibling) {
 submenu.classList.remove('visible'); } });
 // Toggle the visibility of the current submenu
 var submenu = button.nextElementSibling;
 submenu.classList.toggle('visible'); });
 });});    
    
    
    
        
  
    $("#contact-form").validate({
        rules: {
            // Name: Only alphabets and spaces allowed
            name: {
                required: true,
                pattern: /^[A-Za-z\s]+$/
            },
            // Phone: Only numbers, spaces, and '+' allowed (max 12 characters)
            mobile: {
                required: true,
                pattern: /^[\d\s\+]{1,12}$/
            },
            // Email: Must be a valid email format
            email: {
                required: true,
                email: true
            },
            services: {
                required: true
              
            },

            // Location: Only alphabets and spaces
            location: {
                required: true,
                pattern: /^[A-Za-z\s]+$/
            },
            
             // Industry: Only alphabets and spaces
            industry: {
                required: true,
                pattern: /^[A-Za-z\s]+$/
            },
            
            // Message: Disallow URLs (only normal text is allowed)
            message: {
                required: true,
                pattern: /^(?!.*(?:https?|ftp):\/\/.*|www\..*\..{2,})/s
            }
        },
        messages: {
            // Custom error messages
            name: {
                required: "Please enter your name.",
                pattern: "Name can only contain letters and spaces."
            },
            mobile: {
                required: "Please enter your phone number.",
                pattern: "Only numbers, spaces, and '+' are allowed, and the number should be up to 12 characters."
            },
             email: {
                required: "Please enter a valid email address.",
                email: "Please enter a valid email address."
            },
            services: {
               
               required: "Please select a services.",
            },
           
            location: {
                required: "Please enter the location.",
                pattern: "Location can only contain letters and spaces."
            },
            
            
             industry: {
                required: "Please enter the industry.",
                pattern: "Industry can only contain letters and spaces."
            },
            
            message: {
                required: "Please enter a message.",
                pattern: "URLs are not allowed in the message.",
              
            }
        },
        submitHandler: function(form) {
            form.submit(); // Submit the form if validation passes
        }
    });
    // Initialize form validation
    
    
    
    
     
    $("#carrer-form").validate({
        rules: {
            // Name: Only alphabets and spaces allowed
            name: {
                required: true,
                pattern: /^[A-Za-z\s]+$/
            },
            // Phone: Only numbers, spaces, and '+' allowed (max 12 characters)
            mobile: {
                required: true,
                pattern: /^[\d\s\+]{1,12}$/
            },
            // Email: Must be a valid email format
            email: {
                required: true,
                email: true
            },
           jobryole: {
                required: true,
                pattern: /^[A-Za-z\s]+$/
            },
            
              jobexprence: {
            required: true,
            pattern: /^\d{1,2}$/ // Only 1–2 digit numbers
        },

              degree: {
            required: true,
            pattern: /^[A-Za-z\s]+$/
        },
        
      
            // Message: Disallow URLs (only normal text is allowed)
            remarks: {
                required: true,
                pattern: /^(?!.*(?:https?|ftp):\/\/.*|www\..*\..{2,})/s
            }
        },
        messages: {
            // Custom error messages
            name: {
                required: "Please enter your name.",
                pattern: "Name can only contain letters and spaces."
            },
            mobile: {
                required: "Please enter your phone number.",
                pattern: "Only numbers, spaces, and '+' are allowed, and the number should be up to 12 characters."
            },
             email: {
                required: "Please enter a valid email address.",
                email: "Please enter a valid email address."
            },
            jobryole: {
                required: "Please enter your job role.",
                pattern: "Name can only contain letters and spaces."
            },
           
          jobexprence: {
            required: "Please enter your years of experience.",
            pattern: "Please enter a valid number (1–99)."
        },
           degree: {
            required: "Please enter your degree.",
            pattern: "Degree can only contain letters and spaces."
        },
            remarks: {
                required: "Please enter a message.",
                pattern: "URLs are not allowed in the message.",
              
            }
        },
        submitHandler: function(form) {
            form.submit(); // Submit the form if validation passes
        }
    });
    // Initialize form validation
    


})(jQuery);


//   keynumbaer
   
  // Counter functionality: Check if #counter-box exists before starting the counter
        if ($("#counter-box").length) {
            var hasAnimated = false;

            function startCounters() {
                var $counterBox = $("#counter-box");
                if ($counterBox.length) {
                    var oTop = $counterBox.offset().top - window.innerHeight;
                    if (!hasAnimated && $(window).scrollTop() > oTop) {
                        $(".counter").each(function () {
                            var $this = $(this),
                                countTo = $this.attr("data-target");
                            $({
                                countNum: $this.text()
                            }).animate(
                                {
                                    countNum: countTo
                                },
                                {
                                    duration: 2050,
                                    easing: "swing",
                                    step: function () {
                                        $this.text(
                                            Math.ceil(this.countNum).toLocaleString("en")
                                        );
                                    },
                                    complete: function () {
                                        $this.text(
                                            Math.ceil(this.countNum).toLocaleString("en")
                                        );
                                    }
                                }
                            );
                        });
                        hasAnimated = true; // Ensure it only animates once
                    }
                } else {
                    console.warn("#counter-box not found on this page.");
                }
            }

            // Trigger the counter animation on scroll
            $(window).on('scroll', startCounters);

            // Trigger scroll event on page load to check if already in view
            $(window).trigger('scroll');
        }