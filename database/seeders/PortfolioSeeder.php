<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Client;
use App\Models\Skill;

class PortfolioSeeder extends Seeder {
    public function run() {
        Skill::insert([
            ['name'=>'Laravel','percentage'=>95,'category'=>'Backend','icon'=>'fab fa-laravel','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'PHP','percentage'=>92,'category'=>'Backend','icon'=>'fab fa-php','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'MySQL','percentage'=>88,'category'=>'Database','icon'=>'fas fa-database','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'JavaScript','percentage'=>85,'category'=>'Frontend','icon'=>'fab fa-js','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Vue.js','percentage'=>80,'category'=>'Frontend','icon'=>'fab fa-vuejs','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'HTML/CSS','percentage'=>98,'category'=>'Frontend','icon'=>'fab fa-html5','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'React','percentage'=>75,'category'=>'Frontend','icon'=>'fab fa-react','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Git','percentage'=>90,'category'=>'Tools','icon'=>'fab fa-git-alt','created_at'=>now(),'updated_at'=>now()],
        ]);

        Project::insert([
            ['title'=>'E-Commerce Platform','description'=>'Full-featured online store with payment gateway, inventory management and admin dashboard.','image'=>'project1.jpg','tech_stack'=>'Laravel, Vue.js, MySQL, Stripe','link'=>'#','created_at'=>now(),'updated_at'=>now()],
            ['title'=>'Hospital Management System','description'=>'Complete HMS with patient records, appointment scheduling and billing system.','image'=>'project2.jpg','tech_stack'=>'Laravel, MySQL, Bootstrap','link'=>'#','created_at'=>now(),'updated_at'=>now()],
            ['title'=>'Real Estate Portal','description'=>'Property listing platform with advanced search filters and agent management.','image'=>'project3.jpg','tech_stack'=>'Laravel, React, PostgreSQL','link'=>'#','created_at'=>now(),'updated_at'=>now()],
            ['title'=>'School Management System','description'=>'Student management with attendance, grades and parent portal.','image'=>'project4.jpg','tech_stack'=>'Laravel, JavaScript, MySQL','link'=>'#','created_at'=>now(),'updated_at'=>now()],
        ]);

        Client::insert([
            ['name'=>'Ahmed Hassan','company'=>'TechCorp Pakistan','review'=>'Malaika ne hamare project ko bilkul perfect deliver kiya. Kaam ki quality outstanding hai aur deadline se pehle deliver kiya.','rating'=>5,'avatar'=>'client1.jpg','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Sara Khan','company'=>'Digital Solutions Ltd','review'=>'Exceptional work! Laravel backend itna clean aur well-structured tha ke hamare team ko maintain karna bohot aasan ho gaya.','rating'=>5,'avatar'=>'client2.jpg','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Bilal Mehmood','company'=>'StartUp Hub','review'=>'Professional, responsive aur highly skilled developer. Highly recommend karein ge!','rating'=>5,'avatar'=>'client3.jpg','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}