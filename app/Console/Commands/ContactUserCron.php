<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\Cron;
use App\Models\ContactUs;
use App\Models\Enquire;
use App\Models\Projects;
use App\Models\Properties;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Session;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt; 
use Mail;
use PDF;

class ContactUserCron extends Command{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'contactUser:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle(){
        $crons = Cron::where('status', 0)->get();
		if(!empty($crons)){
			foreach($crons as $cron){
				$inputs = json_decode($cron->inputs, true);
				$name   = (!empty($inputs['name']))?  $inputs['name']  : 'No Name';
				$email  = (!empty($inputs['email']))? $inputs['email'] : '';
				$phone  = (!empty($inputs['phone']))? $inputs['phone'] : '';
				$type       = (!empty($inputs['type']))? $inputs['type'] : '';
				$message =(!empty($inputs['message']))? $inputs['message'] : '';
				$property_id =(!empty($inputs['property_id']))? $inputs['property_id'] : '';
				$agent_id =(!empty($inputs['agent_id']))? $inputs['agent_id'] : '';
				$item_type =(!empty($inputs['item_type']))? $inputs['item_type'] : '';
				
				$contact = ContactUs::where('email', $email)->orWhere('phone', $phone)->first();
				if(!empty($contact->id)){
				   $enquire = new Enquire; 
				   $enquire->contact_id = $contact->id;
				}else{
					$enquire = new ContactUs;
					$enquire->name  = $name;
					$enquire->email = $email;
					$enquire->phone = $phone;
				}
				$enquire->property_id = $property_id;
				$enquire->agent_id = $agent_id;
				$enquire->item_type = $item_type;
				$enquire->source ='Website Contact Agent';
				$enquire->type  = $type;
				$enquire->message = $message;		
				$enquire->save();
				
				$data_email = array(
					'property_id' => $property_id,
					'email' => $email,
					'phone' => $phone
				);  
				if(!empty($name)){
					$data_email['name'] = $name;
				}
				if(!empty($message)){
					$data_email['message'] = $message;
				}
				if(!empty($agent_id)){
				   $data_email['agent_id'] = $agent_id;
				}
				if(!empty($item_type)){
				   $data_email['item_type'] = $item_type;
				}
				$id = (!empty($property_id))? $property_id : '';
				$item = ($item_type == 'project')? new Projects : new Properties;
				$data = $item->where('id', $id)->first();
				$data_email['data'] = $data;
				
				if($item_type == 'project'){
				  $data_email['project_name'] = (!empty($data->ProjectName))? $data->ProjectName : '';
				}else{
				  $data_email['project_name'] = (!empty($data->property_name))? $data->property_name : '';
				}
				//$data->item_type = $item_type;
				ini_set('memory_limit', '-1');				
				if($inputs['type'] == 'download_broucher'){
					$pdf = PDF::loadView('htmltopdfview',compact('data'));
					//$path = public_path() .'/upload/'.'download_brouchers/'.$data_email['project_name'].'.pdf';
					//$pdf->save($path);
					try{
						Mail::send('emails.contact', $data_email, function($message)use($inputs, $pdf) {
						$message->to($inputs['email'], (!empty($inputs['name']))? $inputs['name'] :'')
						//->cc(['b@dluxuryhomes.com','rajat@acasa.ae'])
						->from(getcong('site_email'), getcong('site_name'))
						->subject((!empty($inputs['subject']))? $inputs['subject'] : 'Your Brochure - Acasa')
					   ->attachData($pdf->output(), "Brochure.pdf");
						});
						Mail::send('emails.contact_owner', $data_email, function($message)use($inputs, $pdf) {
						$message->to(['b@dluxuryhomes.com','rajat@acasa.ae','findus@acasa.ae'], (!empty($inputs['name']))? $inputs['name'] :'')
						->bcc(getcong('contact_us_email'), getcong('site_name'))
						->from(getcong('site_email'), getcong('site_name'))
						->subject((!empty($inputs['subject']))? $inputs['subject'] : 'Your Brochure - Acasa')
					   ->attachData($pdf->output(), "Brochure.pdf");
					   });
					}catch(JWTException $exception){
						$this->serverstatuscode = "0";
						$this->serverstatusdes = $exception->getMessage();
					}
				}else{
					try{
						Mail::send('emails.contact', $data_email, function($message)use($inputs) {
						$message->to($inputs['email'], (!empty($inputs['name']))? $inputs['name']: '')
						->cc(['b@dluxuryhomes.com','rajat@acasa.ae'])
						->bcc(getcong('contact_us_email'), getcong('site_name'))
						->from(getcong('site_email'), getcong('site_name'))
						->subject((!empty($inputs['subject']))? $inputs['subject'] : 'Enquire - Acasa');
						});
					}catch(JWTException $exception){
						$this->serverstatuscode = "0";
						$this->serverstatusdes = $exception->getMessage();
					}
				}
				if(Mail::failures()){
					Cron::where('id', $cron->id)->update(['status' => 1]);
				}else{
					Cron::where('id', $cron->id)->update(['status' => 1, 'sent'=>1]);
				}
				\Log::info('Saved Item :'.$cron->id);
			}
		}
	}
}
