<?php

$files = [
    'app/admin_helper.php',
    'app/Http/helpers.php',
    'app/Http/helpers-backup-27-10-2022.php',
    'app/Models/PaymentTransaction.php',
    'app/Http/Controllers/UserController.php',
    'app/Http/Controllers/ApiController.php',
    'app/Http/Controllers/ProjectController.php',
    'app/Http/Controllers/LocationController.php',
    'app/Http/Controllers/PropertiesController.php',
    'app/Http/Controllers/InternationlProperties.php',
    'app/Http/Controllers/Auth/AuthController.php',
    'app/Http/Controllers/Auth/backup/RegisterController.php',
    'app/Http/Controllers/BlogController.php',
    'app/Http/Controllers/ProjectsController.php',
    'app/Http/Controllers/Admin/AdminController.php',
    'app/Http/Controllers/Admin/SliderController.php',
    'app/Http/Controllers/Admin/LocationController.php',
    'app/Http/Controllers/Admin/PropertiesController.php',
    'app/Http/Controllers/Admin/TestimonialsController.php',
    'app/Http/Controllers/Admin/MenuController.php',
    'app/Http/Controllers/Admin/UsersController.php',
    'app/Http/Controllers/Admin/DashboardController.php',
    'app/Http/Controllers/Admin/ProjectsController.php',
    'app/Http/Controllers/Admin/InquiriesController.php',
    'app/Http/Controllers/Admin/ImportController.php',
    'app/Console/Commands/ContactUserCron.php',
    'app/Console/Commands/SwaggerApiCron.php'
];

$replacements = [
    'use App\Models\Agents' => 'use App\Models\Agents',
    'use App\Models\Agency' => 'use App\Models\Agency',
    'use App\Models\Agent' => 'use App\Models\Agent',
    'use App\Models\Areas' => 'use App\Models\Areas',
    'use App\Models\Blog' => 'use App\Models\Blog',
    'use App\Block_email' => 'use App\Models\Block_email',
    'use App\Blockcontrol' => 'use App\Models\Blockcontrol',
    'use App\Models\Buildingstyle' => 'use App\Models\Buildingstyle',
    'use App\Models\Category' => 'use App\Models\Category',
    'use App\Chat' => 'use App\Models\Chat',
    'use App\Chatanswer' => 'use App\Models\Chatanswer',
    'use App\Chatquestion' => 'use App\Models\Chatquestion',
    'use App\Models\Cities' => 'use App\Models\Cities',
    'use App\Models\City' => 'use App\Models\City',
    'use App\Models\City_data' => 'use App\Models\City_data',
    'use App\Models\Column_action' => 'use App\Models\Column_action',
    'use App\Comments' => 'use App\Models\Comments',
    'use App\Models\Commercialamenities' => 'use App\Models\Commercialamenities',
    'use App\Models\Community' => 'use App\Models\Community',
    'use App\Models\Community_data' => 'use App\Models\Community_data',
    'use App\Models\ContactUs' => 'use App\Models\ContactUs',
    'use App\Models\Contact_documents' => 'use App\Models\Contact_documents',
    'use App\Models\Constructiontype' => 'use App\Models\Constructiontype',
    'use App\Models\Country' => 'use App\Models\Country',
    'use App\Cron' => 'use App\Models\Cron',
    'use App\Models\CsvData' => 'use App\Models\CsvData',
    'use App\Models\Currency' => 'use App\Models\Currency',
    'use App\Models\Deals' => 'use App\Models\Deals',
    'use App\Models\Developers' => 'use App\Models\Developers',
    'use App\Emailer' => 'use App\Models\Emailer',
    'use App\Emailertemplate' => 'use App\Models\Emailertemplate',
    'use App\Employee' => 'use App\Models\Employee',
    'use App\Models\Enquire' => 'use App\Models\Enquire',
    'use App\Models\Facilities' => 'use App\Models\Facilities',
    'use App\Models\Floortype' => 'use App\Models\Floortype',
    'use App\Models\HeatingType' => 'use App\Models\HeatingType',
    'use App\Models\Indiapropertymeta' => 'use App\Models\Indiapropertymeta',
    'use App\Models\Internationaldevelopers' => 'use App\Models\Internationaldevelopers',
    'use App\Models\Jobs' => 'use App\Models\Jobs',
    'use App\Models\Lead_comments' => 'use App\Models\Lead_comments',
    'use App\Models\Leads' => 'use App\Models\Leads',
    'use App\Models\Lifestyle' => 'use App\Models\Lifestyle',
    'use App\Models\Location' => 'use App\Models\Location',
    'use App\Models\Maxareaunit' => 'use App\Models\Maxareaunit',
    'use App\Models\Media' => 'use App\Models\Media',
    'use App\Models\MenuItems' => 'use App\Models\MenuItems',
    'use App\Models\Menus' => 'use App\Models\Menus',
    'use App\Models\Minareaunit' => 'use App\Models\Minareaunit',
    'use App\Models\Notice' => 'use App\Models\Notice',
    'use App\Models\Partners' => 'use App\Models\Partners',
    'use App\Models\PaymentTransaction' => 'use App\Models\PaymentTransaction',
    'use App\Permission_individual' => 'use App\Models\Permission_individual',
    'use App\Payment_plan' => 'use App\Models\Payment_plan',
    'use App\Models\PropertieType' => 'use App\Models\PropertieType',
    'use App\Properties' => 'use App\Models\Properties',
    'use App\Models\PropertiesInternational' => 'use App\Models\PropertiesInternational',
    'use App\Models\Propertiesaddress' => 'use App\Models\Propertiesaddress',
    'use App\Models\Propertiesage' => 'use App\Models\Propertiesage',
    'use App\Models\Propertiescity' => 'use App\Models\Propertiescity',
    'use App\Models\Propertiesfee' => 'use App\Models\Propertiesfee',
    'use App\Models\Propertiesmetadata' => 'use App\Models\Propertiesmetadata',
    'use App\Models\Propertiespricerooms' => 'use App\Models\Propertiespricerooms',
    'use App\Models\Propertiesprices' => 'use App\Models\Propertiesprices',
    'use App\Models\Propertiesspec' => 'use App\Models\Propertiesspec',
    'use App\Models\Projects' => 'use App\Models\Projects',
    'use App\Models\Project_data' => 'use App\Models\Project_data',
    'use App\Project_gallery' => 'use App\Models\Project_gallery',
    'use App\Models\Project_specs' => 'use App\Models\Project_specs',
    'use App\Models\PropertyGallery' => 'use App\Models\PropertyGallery',
    'use App\Models\Property_locations' => 'use App\Models\Property_locations',
    'use App\Models\Property_sub_type' => 'use App\Models\Property_sub_type',
    'use App\Models\SavedProperty' => 'use App\Models\SavedProperty',
    'use App\Models\Settings' => 'use App\Models\Settings',
    'use App\Slider' => 'use App\Models\Slider',
    'use App\Models\Specification' => 'use App\Models\Specification',
    'use App\Models\State' => 'use App\Models\State',
    'use App\Models\Submenu' => 'use App\Models\Submenu',
    'use App\Models\SubCommunity' => 'use App\Models\SubCommunity',
    'use App\Models\Sub_community_data' => 'use App\Models\Sub_community_data',
    'use App\Models\Subscriber' => 'use App\Models\Subscriber',
    'use App\Target' => 'use App\Models\Target',
    'use App\Models\Task' => 'use App\Models\Task',
    'use App\Models\Template' => 'use App\Models\Template',
    'use App\Models\Testimonials' => 'use App\Models\Testimonials',
    'use App\Tour' => 'use App\Models\Tour',
    'use App\Models\Types' => 'use App\Models\Types',
    'use App\Model\Units' => 'use App\Models\Units',
    'use App\Models\User' => 'use App\Models\User',
    'use App\Models\User_documents' => 'use App\Models\User_documents',
    'use App\Models\User_permission' => 'use App\Models\User_permission',
    'use App\Models\Webcontrol' => 'use App\Models\Webcontrol'
];

// Backup directory
$backupDir = 'namespace_updates_backup_' . date('Y_m_d_H_i_s');
mkdir($backupDir);

foreach ($files as $file) {
    if (file_exists($file)) {
        // Create backup
        $backupFile = $backupDir . '/' . basename($file);
        copy($file, $backupFile);

        // Read file content
        $content = file_get_contents($file);
        
        // Perform replacements
        $newContent = str_replace(array_keys($replacements), array_values($replacements), $content);
        
        // Write updated content
        if ($content !== $newContent) {
            file_put_contents($file, $newContent);
            echo "Updated: $file\n";
        } else {
            echo "No changes needed in: $file\n";
        }
    } else {
        echo "File not found: $file\n";
    }
}

echo "\nBackups created in: $backupDir\n";
echo "Namespace updates completed!\n";