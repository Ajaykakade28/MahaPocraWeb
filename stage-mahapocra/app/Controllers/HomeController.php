<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class HomeController extends BaseController
{
    public function index()
    {
   
        return view('home');
    }
    
    public function document()
    {
        return view('document');
    }

    public function document_phase1()
    {
        return view('document_phase1');
    }

    public function home()
    {
        return view('home');
    }
    
   
    public function about_us()
    {
        return view('about_us');
    }
    

     public function project_steering_committee()
    {
        return view('project_steering_committee');
    }

     public function applications()
    {
        return view('applications');
    }
    
     public function faqs()
    {
        return view('faqs');
    }
 
     public function coming_soon()
    {
        return view('coming_soon');
    }

   
     public function coming_soon1()
    {
        return view('coming_soon1');
    }

    
   
     public function government_resolutions()
    {
        return view('government_resolutions');
    }

      public function government_resolutions_phase1()
    {
        return view('government_resolutions_phase1');
    }

    public function guidelines()
    {
        return view('guidelines');
    }

     public function guidelines_phase1()
    {
        return view('guidelines_phase1');
    }

    public function contact()
    {
        return view('contact');
    }

     public function evaluation()
    {
        return view('evaluation');
    }

     public function user()
    {
        return view('user');
    }
     
     public function tender_notice()
     {
        return view('tender_notice');
     }

      public function tender_notice_phase1()
     {
        return view('tender_notice_phase1');
     }
     
     public function about()
     {
        return view('about');
     }

       public function project()
     {
        return view('project');
     }

     
    
    }
    ?>




