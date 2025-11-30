<?php
use Illuminate\Support\Facades\DB;
use App\Models\Enquire;
use App\Models\ContactUs;
use App\Models\Projects;
use App\Models\Country;
use App\Models\Properties;
use App\Models\Internationaldevelopers;
use App\Models\Developers;
use App\Models\Media;
use App\Models\Permission_individual;
function input_text($lable,$name,$placeholder,$value=null, $group = null, $attribute=null, $add_more = null, $type=null){
	$id ='';$class='';$star='';
	if($attribute == 'id'){
		$id = 'id="'.$name.'"';
		$attribute = '';
	}
	if($attribute == 'required'){
		$class = 'class="text required '.$type.'"';
		$star = '<span class="alert_star">*</span>';
	}else{
		$class = 'class="text '.$type.'"';
	}

	$add_more_btn = '';
	if($add_more != ''){
		$add_more_btn = '<div class="bor-8 ml-4 b-1-e4 bg-f9 p-6 pull-right" id="'.$add_more.'"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.00033 1.16663V12.8333M1.16699 6.99996H12.8337" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></div>';
	}
	$arrow_right = '';
	$value = (!empty($value))? $value : '';
	if($group =='arrow_right'){
		$arrow_right = '<span class="input-arrow-right"><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.1665 6.99996H12.8332M12.8332 6.99996L6.99984 1.16663M12.8332 6.99996L6.99984 12.8333" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
	}
	return '<div class="input_box pb-6 relative w-100 '.$add_more.'"><label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">'.$lable.''.$star.'</label><input type="text" '.$class.' name="'.$name.'" '.$id.' placeholder="'.$placeholder.'" value="'.$value.'" />'.$arrow_right.''.$add_more_btn.'</div>';
}
function input_select($lable,$name,$value, $items, $attribute=null){
	$id ='';$class='';$star='';
	if($attribute == 'id'){
		$id = 'id="'.$name.'"';
		$attribute = '';
	}
	if($attribute == 'required'){
		$class = 'class="form-select text required"';
		$star = '<span class="alert_star">*</span>';
	}else{
		$class = 'class="form-select text"';
	}
	$html = '<div class="input_box input_select pb-6"><label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">'.$lable.''.$star.'</label><select '.$class.' name="'.$name.'" '.$id.'>';
	if(!empty($items)){	
		foreach($items as $k=>$v){
			$checked = ($k == $value)? 'selected' : '';
			$html .= '<option value="'.$k.'" '.$checked.'>'.$v.'</option>';
		}
	}
		$html .= '</select></div>';
	return $html;
}
function input_radio($lable,$name,$value,$items, $attribute=null){
	$id ='';
	$star = '';
	if($attribute == 'id'){
		$id = $name;
		$attribute = '';
	}
	if($attribute == 'required'){
		$class = 'class="form-check-input required"';
		$star = '<span class="alert_star">*</span>';
	}else{
		$class = 'class="form-check-input"';
	}
	$html = '<div class="input_radio pb-6"><label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">'.$lable.''.$star.'</label><div class="w-100 lh-38">';
				$i=1;
				foreach($items as $k=>$v){
					$checked = ($k == $value)? 'checked' : '';
					$html .= '<div class="form-check form-check-inline"><input '.$class.' type="radio" name="'.$name.'" id="'.$name.'_'.$i.'" value="'.$k.'" '.$checked.'><label class="fw-400 fs-14 lh-20 c-47 m-0 pl-4 pr-12" for="'.$name.'_'.$i.'">'.$v.'</label></div>';
					$i++;
				}
			$html .= '</div></div>';
	return $html;
}
function input_checkbox($lable,$name,$value,$items, $attribute=null){
	$id ='';
	$star='';
	if($attribute == 'id'){
		$id = $name;
		$attribute = '';
	}
	if($attribute == 'required'){
		$class = 'class="form-check-input m-0 required"';
		$star = '<span class="alert_star">*</span>';
	}else{
		$class = 'class="form-check-input m-0"';
	}
	$html = '<div class="w-100 pt-6 pb-6">';
	if($lable !=''){
		$html .= '<label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">'.$lable.''.$star.'</label>';
	}
	$html .= '<div class="w-100">';
				$i=1;
				foreach($items as $k=>$v){
					$checked = '';
					if($value !=''){
						if(strpos($value,',') !== false){
							if(in_array($k, explode(',',$value))){
								$checked ='checked';
							}else{
								$checked ='';
							}
						}else{
							$checked = ($k == $value)? 'checked' : '';
						}
					}
					$html .= '<div class="form-check form-check-inline pr-40">';
					$html .= '<input '.$class.' type="checkbox" name="'.$name.'" id="'.$name.'_'.$i.'" value="'.$k.'" '.$checked.'>';
					$html .= '<label class="fw-400 fs-14 lh-20 c-47 m-0 pl-4 pr-12 pl-8" for="'.$name.'_'.$i.'">'.$v.'</label>';
					$html .= '</div>';
					
					$i++;
				}
	$html .= '</div>
				</div>';
	return $html;
}
function input_textarea($lable,$name,$placeholder,$value=null,$attribute=null){
	$id ='';$class='';$star='';
	if($attribute == 'id'){
		$id = 'id="'.$name.'"';
		$attribute = '';
	}
	if($attribute == 'required'){
		$class = 'class="text required"';
		$star = '<span class="alert_star">*</span>';
	}else{
		$class = 'class="text"';
	}
	$value = (!empty($value))? $value : '';

	return '<div class="input_box pb-6 relative w-100"><label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">'.$lable.''.$star.'</label><textarea '.$class.' name="'.$name.'" '.$id.' placeholder="'.$placeholder.'" />'.$value.'</textarea></div>';
}
function input_date($lable,$name,$placeholder,$value=null, $attribute=null){
	$id ='';$class='';$star='';
	if($attribute == 'id'){
		$id = 'id="'.$name.'"';
		$attribute = '';
	}
	if($attribute == 'required'){
		$class = 'class="text required"';
		$star = '<span class="alert_star">*</span>';
	}else{
		$class = 'class="text"';
	}

	$value = (!empty($value))? $value : '';

	return '<div class="input_box pb-6 relative w-100"><label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">'.$lable.''.$star.'</label><input type="date" '.$class.' name="'.$name.'" '.$id.' placeholder="'.$placeholder.'" value="'.$value.'" /></div>';
}
function input_number($lable,$name,$placeholder,$value=null, $group = null, $attribute=null, $add_more = null, $type=null){
	$id ='';$class='';$star='';
	if($attribute == 'id'){
		$id = 'id="'.$name.'"';
		$attribute = '';
	}
	if($attribute == 'required'){
		$class = 'class="text required '.$type.'"';
		$star = '<span class="alert_star">*</span>';
	}else{
		$class = 'class="text '.$type.'"';
	}
	$arrow_right = '';
	$value = (!empty($value))? $value : '';
	if($group =='arrow_right'){
		$arrow_right = '<span class="input-arrow-right"><svg width="20" height="15" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 5L5 19M9 6.5C9 7.88071 7.88071 9 6.5 9C5.11929 9 4 7.88071 4 6.5C4 5.11929 5.11929 4 6.5 4C7.88071 4 9 5.11929 9 6.5ZM20 17.5C20 18.8807 18.8807 20 17.5 20C16.1193 20 15 18.8807 15 17.5C15 16.1193 16.1193 15 17.5 15C18.8807 15 20 16.1193 20 17.5Z" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
	}
	return '<div class="input_box pb-6 relative w-100 '.$add_more.'"><label class="fw-400 fs-12 lh-18 c-66 pb-2 w-100 m-0">'.$lable.''.$star.'</label><input type="number" '.$class.' name="'.$name.'" '.$id.' placeholder="'.$placeholder.'" value="'.$value.'" />'.$arrow_right.'</div>';
}
function load_contact_tr($enquires){
	$html = '';
	foreach($enquires as $enquire){
		$enqu = Enquire::where('contact_id', $enquire->id)->get(); 
		$enqu_count = $enqu->count();
			$html .='<tr>';
				if(col('88') == 1){
					$html .='<td>
						<input type="checkbox" name="checkall" /> 
							<span class="pl-8">'.$enquire->name.'</span>
						
					</td>';
				}
				if(col('87') == 1){
					$html .='<td>';
					if(iupcheck('update', 'contacts') == 1){
					$html .='<a class="link" style="color: #448aff;" href="'.url('/admin/contact/edit/'.$enquire->id).'">'.$enquire->id.'</a>';
					}else{
					$html .=''.$enquire->id.'</td>';
					}
				}
				$email = (!empty($enquire->email))? $enquire->email : '';
				if(strpos($email, ',') !== false){
					$em = explode(",",$email);
					$email = $em[0];
				}else{
					$email = $email;
				}

				$phone = (!empty($enquire->phone))? $enquire->phone : '';
				if(strpos($phone, ',') !== false){
					$ph = explode(",",$phone);
					$phone = $ph[0];
				}else{
					$phone = $phone;
				}					
				if(col('89') == 1){
					$html .='<td>'.$email.'</td>';
				}
				if(col('90') == 1){
					$html .='<td>'.$phone.'</td>';
				}
				if(col('91') == 1){
					 $d=strtotime($enquire->created_at);
					$publish_date = date("d M y", $d);
					$html .='<td>'.$publish_date.'</td>';
				}
				if(col('92') == 1){
					$enq_count = (!empty($enqu_count))? $enqu_count : 0;
					$html .='<td>'.$enq_count.'</td> ';
				}
				if(col('93') == 1){
					$html .='<td>';
						$verified = (!empty($enquire->verified))? $enquire->verified : '';
						if(!empty($verified)){
							if(strpos($verified, ',') !== false){
								$verified = explode(",",$verified);
							}else{
								$verified = array($verified);
							}
						}
						if(!empty($verified)){
							if(in_array("call", $verified)){
							$html .='<span>
								<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M14.6667 11.28V13.28C14.6674 13.4657 14.6294 13.6494 14.555 13.8195C14.4806 13.9897 14.3715 14.1424 14.2347 14.2679C14.0979 14.3934 13.9364 14.489 13.7605 14.5485C13.5846 14.6079 13.3983 14.63 13.2133 14.6133C11.1619 14.3904 9.19134 13.6894 7.46001 12.5667C5.84923 11.5431 4.48356 10.1774 3.46001 8.56665C2.33333 6.82745 1.63217 4.84731 1.41334 2.78665C1.39668 2.60229 1.41859 2.41649 1.47767 2.24107C1.53676 2.06564 1.63172 1.90444 1.75652 1.76773C1.88131 1.63102 2.03321 1.52179 2.20253 1.447C2.37186 1.37221 2.5549 1.33349 2.74001 1.33332H4.74001C5.06354 1.33013 5.3772 1.4447 5.62251 1.65567C5.86783 1.86664 6.02806 2.15961 6.07334 2.47998C6.15776 3.12003 6.31431 3.74847 6.54001 4.35332C6.6297 4.59193 6.64911 4.85126 6.59594 5.10057C6.54277 5.34988 6.41925 5.57872 6.24001 5.75998L5.39334 6.60665C6.34238 8.27568 7.72431 9.65761 9.39334 10.6066L10.24 9.75998C10.4213 9.58074 10.6501 9.45722 10.8994 9.40405C11.1487 9.35087 11.4081 9.37029 11.6467 9.45998C12.2515 9.68568 12.88 9.84223 13.52 9.92665C13.8439 9.97234 14.1396 10.1355 14.351 10.385C14.5624 10.6345 14.6748 10.953 14.6667 11.28Z" stroke="#6938EF" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
							</span>';
							}
							if(in_array("email", $verified)){
								$html .='<span class="pl-18">
								<svg width="16" height="12" viewBox="0 0 16 12" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M14.6667 2.00008C14.6667 1.26675 14.0667 0.666748 13.3333 0.666748H2.66668C1.93334 0.666748 1.33334 1.26675 1.33334 2.00008M14.6667 2.00008V10.0001C14.6667 10.7334 14.0667 11.3334 13.3333 11.3334H2.66668C1.93334 11.3334 1.33334 10.7334 1.33334 10.0001V2.00008M14.6667 2.00008L8.00001 6.66675L1.33334 2.00008" stroke="#DC6803" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
								</svg>
								</span>';
							}
							if(in_array("whatsapp", $verified)){
								$html .='<span class="pl-18">
									<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
										<g clip-path="url(#clip0_1416_2964)">
										<path d="M4.78257 12.7492L5.31506 13.0339C6.14026 13.475 7.06181 13.7052 7.99754 13.7038C12.3665 13.6969 2.02803 15.0509 1.88888 13.0339C1.5309 7.84507 1.52906 8.40749 2.29629 8.00008V8.00253C2.29488 8.93826 2.52502 9.85981 2.9662 10.685L3.25088 11.2175L2.81315 13.1869L4.78257 12.7492ZM0.666665 15.3334L1.52906 11.4533C0.961121 10.391 0.664851 9.20468 0.666665 8.00008C0.666665 3.94988 3.9498 0.666748 7.99999 0.666748C12.0502 0.666748 15.3333 3.94988 15.3333 8.00008C15.3333 12.0503 12.0502 15.3334 7.99999 15.3334C6.79539 15.3352 5.60905 15.0389 4.54673 14.471L0.666665 15.3334Z" fill="#039855"/>
										<path d="M10.9156 11.3334C7.36077 11.3385 4.66286 8.6082 4.66666 5.08446C4.66666 4.85434 4.85321 4.66675 5.08333 4.66675H6.18306C6.38955 4.66675 6.56496 4.81847 6.59528 5.02272C6.66795 5.51225 6.81048 5.98882 7.01853 6.43787L7.06134 6.53029C7.12088 6.65879 7.08052 6.81147 6.96527 6.89378C6.6247 7.13699 6.49454 7.62656 6.75986 8.00856C7.09281 8.48793 7.51251 8.90754 7.99177 9.24034C8.37375 9.50559 8.86324 9.37545 9.10645 9.03493C9.18881 8.91962 9.34158 8.87925 9.47016 8.93881L9.56215 8.98142C10.0112 9.18945 10.4878 9.33199 10.9774 9.40465C11.1817 9.43496 11.3333 9.61036 11.3333 9.81686V10.9167C11.3333 11.1469 11.1463 11.3334 10.9162 11.3334L10.9156 11.3334Z" fill="#FCFCFD"/>
										</g>
										<defs>
										<clipPath id="clip0_1416_2964">
										<rect width="16" height="16" fill="white"/>
										</clipPath>
										</defs>
									</svg>
								</span>';
							}
						}
					$html .='</td>';
				}
				if(col('94') == 1){
					$status = (!empty($enquire->status))? $enquire->status : 0;
					$a_status = 'Inactive';
					if($status == 1){
						$a_status = 'Active';
					}
					$html .='<td><span class="btn-light light-green">'.$a_status.'</span></td>';
				}
				if(col('95') == 1){
					$html .='<td valign="center" class="text-center">';
					if(iupcheck('remove', 'contacts') == 1){
						$html .='<a href="'.url('/admin/contact/delete/'.Crypt::encryptString($enquire->id)).'" class="del_confirm"><span class="text-start"><svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>	</svg></span></a><br><br> ';
					}
					if(iupcheck('update', 'contacts') == 1){
					$html .='<a href="'.url('/admin/contact/edit/'.$enquire->id).'" class="link">
						<svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					</a>
				</td>';
					}
				}
			$html .='</tr>';
		}
		return $html;
}
function load_inquiry_tr($u_inquiries){
	$html ='';
	foreach($u_inquiries as $inquiries){
		$inq_id = (!empty($inquiries->id))? $inquiries->id : '';
		if(!empty($inquiries->contact_id)){
			$cid= $inquiries->contact_id;
			$cont = ContactUs::where('id', $cid)->first();
		}
	   $html .='<tr>';
		$html .='<td><input type="checkbox" edit-url="'.url('admin/inquiries/add/'.Crypt::encryptString($inq_id)).'" class="check_item" name="check_item" value="'.$inq_id .'" /></td>';
		//id_prefix($inquiries->property_id, $inquiries->type, $inquiries->item_type).
		if(col(1) == 1){ $html .='<td><a href="'.url('admin/inquiries/add/'.Crypt::encryptString($inq_id)).'">'.'EN'.$inq_id.'</a></td>';}
		if(col(23) == 1){
			$html .='<td><span class="box-light">';
			$ls = (!empty($inquiries->lead_status))? $inquiries->lead_status: 0;
			if($ls == 1 || $ls == 0){ $html .= 'Not Yet contacted'; }
			if($ls == 2){ $html .= 'Not contactable'; }
			if($ls == 3){ $html .= 'Searching'; }
			if($ls == 4){ $html .= 'Viewing'; }
			if($ls == 5){ $html .= 'Under offer'; }
			$html .='</span></td>';
		}
		$name =(!empty($cont->name))? $cont->name :'';
		$phone = (!empty($cont->phone))? $cont->phone :'';
		$email = (!empty($cont->email))? $cont->email :'';
		if(col(2) == 1){ $html .='<td>'.$name .'</td>'; }
		if(col(3) == 1){ $html .='<td>'.$phone .'</td>'; }
		if(col(4) == 1){ $html .='<td>'.$email .'</td>'; }
		if(col(21) == 1){
			$html .='<td  style="width:80px;">';
			if(!empty($inquiries->property_image)){ 
				$html .= '<img class="img-responsive" src="'.url('/public/upload/enquery/'.$inquiries->property_image).'" />';
			}else{ 
				$html .=''; 
			}
			$html .='</td>';
		}
		$contact_date = (!empty($inquiries->contact_date))? $inquiries->contact_date :'';
		if(col(20) == 1){ $html .='<td>'. $contact_date.'</td>'; }
		if(col(5) == 1){
			$html .='<td>';
			$property_id = (!empty($inquiries->project_item_id))? $inquiries->project_item_id : '';
			$property_id = (!empty($inquiries->property_id))? $inquiries->property_id : $property_id;
			
			if(!empty($property_id)){
				if(!empty($inquiries->item_type)){
					if($inquiries->item_type == 'project'){
						$project = Projects::where('id', $property_id)->first();
						$building ='';
						if(!empty($project->BuildingName)){ $building = ' (Building : '.$project->BuildingName.')';}
						$html .= '<a href="'.url('/new-project/in-dubai/'.$project->project_slug).' ">'.$project->ProjectName.' '.$building.' ID:'.$project->id.'</a>';
					}
					if($inquiries->item_type == 'property'){
						$property = Properties::where('id', $property_id)->first();
						$building ='';
						if(!empty($property->building)){ $building = ' (Building : '.$property->building.')';}
						$html .= '<a href="'.url('/properties'.$property->property_slug).'">'.$property->property_name.' '.$building.' ID:'.$property->id.'</a>';
					}
				}
			}
			$html .='</td>';
		}
		if(col(6) == 1){
			$html .='<td>';
			if(!empty($inquiries->agent_id)){
				$agent= getUserInfo($inquiries->agent_id);
				if(!empty($agent->image_icon)){ $agent_img = 'members/'.$agent->image_icon.'-s.jpg'; }else{ $agent_img = 'no-image.png'; }
			$html .='<div class="col-sm-2"><img class="img-responsive img-circle" src="'.url('/public/upload/'.$agent_img).'" /></div>';
			$html .='<div class="col-sm-10 p-0">';
			$full_name = (!empty($agent->full_name))? $agent->full_name: '';
			$mobile_phone =(!empty($agent->mobile_phone))? $agent->mobile_phone: '';
				$html .='<span class="w-100">'.$full_name.'</span>';
				$html .='<span class="w-100">'.$mobile_phone.'</span>';
				$ag_email = (!empty($agent->email))? $agent->email : '';
				$html .='<a data-toggle="tooltip" data-placement="top" title="'.$ag_email.'" href="mailto:'.$ag_email.'">'.$ag_email.'</a>';
				$rera_brn = (!empty($agent->rera_brn))? $agent->rera_brn : '';
				$html .='<span class="pt-10 w-100">RERA Brn. '.$rera_brn.'</span>';
			$html .='</div>';
			}
			$html .='</td>';
		}
		if(col(7) == 1){ $update_date = date("F Y", strtotime($inquiries->updated_at));$html .='<td>'.$update_date.'</td>'; }
		if(col(8) == 1){ $listing_type =(!empty($inquiries->listing_type))? $inquiries->listing_type : '';$html .='<td>'.$listing_type.'</td>'; }
		if(col(9) == 1){ $exclusive_status=(!empty($inquiries->exclusive_status))? $inquiries->exclusive_status : ''; $html .='<td>'.$exclusive_status.'</td>'; }
		if(col(10) == 1){$construction_status=(!empty($inquiries->construction_status))? $inquiries->construction_status :'';$html .='<td>'.$construction_status.'</td>'; }
		if(col(11) == 1){
			$con_name = '';
			if(!empty($inquiries->country)){
				$country = get_country_id($inquiries->country); 
				$con_name = (!empty($country->name))? $country->name : ''; 
			}
			$html .='<td>'.$con_name.'</td>'; 
		}
		if(col(12) == 1){ 
			$city_name = '';
			if(!empty($inquiries->state_id)){ 
				$city = get_city_data($inquiries->state_id); 
				$city_name = (!empty($city->name))? $city->name : ''; 
			}
			$html .='<td>'.$city_name.'</td>'; 
		}
		if(col(13) == 1){ 
			$comm_name = '';
			if(!empty($inquiries->community_id)){
				$comm = get_community_data($inquiries->community_id); 
				$comm_name = (!empty($comm->name))? $comm->name : ''; 
			} 
			$html .='<td>'.$comm_name.'</td>';
		}
		if(col(14) == 1){ 
			$su_comm_name ='';
			if(!empty($inquiries->sub_community_id)){
				$scomm = get_sub_community_data($inquiries->sub_community_id); 
				$su_comm_name = (!empty($scomm->name))? $scomm->name : ''; 
			}
			$html .='<td>'.$su_comm_name.'</td>'; 
		}
		if(col(15) == 1){ 
			$building_name ='';
			if(!empty($inquiries->project_id)){ 
				$proj = get_project_data($inquiries->project_id); 
				$building_name = (!empty($proj->name))? $proj->name : '';
			}else{
				$building_name .= (!empty($inquiries->building))? $inquiries->building : '';
			}
			$html .='<td>'.$building_name.'</td>'; 
		}
		if(col(16) == 1){ 
			$price_max= '';
			if(!empty($inquiries->price_max)){
				if($inquiries->price_max !=null){
					$price_max=(!empty($inquiries->price_max))? ' To '.$inquiries->price_max : '';
				}
			}
			$price_t = $inquiries->price_min .' '.$price_max;
			$html .='<td>'.$price_t.'</td>'; 
		}
		if(col(17) == 1){ 
			$bedroom_max = '';
			if(!empty($inquiries->bedroom_max)){
				if($inquiries->bedroom_max !=null){
					$bedroom_max=(!empty($inquiries->bedroom_max))? ' To '.$inquiries->bedroom_max : '';
				}
			}
			$bedroom_t = $inquiries->bedroom_min.' '.$bedroom_max;
			$html .='<td>'.$bedroom_t.'</td>'; 
		}
		if(col(18) == 1){ $html .='<td>'.$inquiries->contact_source .'</td>'; }
		if(col(19) == 1){ $html .='<td>'.$inquiries->lead_source .'</td>'; }
		$message = substr($inquiries->message, 0, 45).'..';
		if(col(22) == 1){ $html .='<td>'.$message.'</td>'; }
		$html .='<td class="text-center" style="width: 90px;">';
			if(iupcheck('remove', 'inquiries') == 1){
			$html .='<a class="del_confirm" href="'.url('admin/inquiries/delete/'.Crypt::encryptString($inq_id)).'"><span class="text-start pr-20">
							<svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>	</svg>
						</span></a> ';
			}
			if(iupcheck('update', 'inquiries') == 1){
			$html .='<span class="text-end f-right"><a href="'.url('admin/inquiries/add/'.Crypt::encryptString($inq_id)).'" class="link"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></span>';
			}
		$html .='</td>';
		$html .='</tr>';
	}
	return $html;
}
function property_table_thead(){
	$html ='';
	$html .='<thead>';
	   $html .='<tr>';
		   $html .='<th><input type="checkbox" class="checkall" name="checkall" /></th>';
			if(col('24') == 1){
				$html .='<th>ID <span>'.order_arrow('id', 'desc').'</span></th>';
			}
			if(col('25') == 1){
				$html .='<th>Picture</th>';
			}
			if(col('26') == 1){
				$html .='<th>Property Name <span>'.order_arrow('property_name').'</span></th>';
			}
			if(col('27') == 1){
				$html .='<th>Status <span>'.order_arrow('status').'</span></th>';
			}
			if(col('28') == 1){
				$html .='<th>Full Location</th>';
			}
			if(col('29') == 1){
				$html .='<th>Sale/Rent <span>'.order_arrow('listing_type').'</span></th>';
			}
			if(col('30') == 1){
				$html .='<th>Price <span>'.order_arrow('price').'</span></th>';
			}
			if(col('31') == 1){
				$html .='<th>Beds <span>'.order_arrow('bedroom').'</span></th>';
			}
			if(col('32') == 1){
				$html .='<th>Plot <span>'.order_arrow('area').'</span></th>'; 
			}
			if(col('34') == 1){
				$html .='<th>Agent <span>'.order_arrow('agent_id').'</span></th>';
			}
			if(col('35') == 1){
				$html .='<th>Agreement <span>'.order_arrow('owner_agreement').'</span></th>';
			}
			if(col('36') == 1){
				$html .='<th>Featured</th>';
			}
			if(col('37') == 1){
				$html .='<th>DLD Permit <span>'.order_arrow('dld_permit').'</span></th>';
			}
			if(col('33') == 1){
				$html .='<th>BUA <span>'.order_arrow('building').'</span></th>';
			}
			if(col('38') == 1){
				$html .='<th>Project Id <span>'.order_arrow('project_id').'</span></th>';
			}
			if(col('39') == 1){
				$html .='<th>Listing Type <span>'.order_arrow('listing_type').'</span></th>';
			}
			if(col('40') == 1){
				$html .='<th>Bathrooms <span>'.order_arrow('bathrooms').'</span></th>';
			}
			if(col('41') == 1){
				$html .='<th>Title Deep <span>'.order_arrow('title_deep').'</span></th>';
			}
			if(col('42') == 1){
				$html .='<th>Spa Number <span>'.order_arrow('Spa_number').'</span></th>';
			}
			if(col('43') == 1){
				$html .='<th>Duration <span>'.order_arrow('from_duration').'</span></th>';
			}
			if(col('44') == 1){
				$html .='<th>Availability Type <span>'.order_arrow('availability_type').'</span></th>';
			}
			if(col('45') == 1){
				$html .='<th>User Id <span>'.order_arrow('user_id').'</span></th>';
			}
			if(col('46') == 1){
				$html .='<th>Developer</th>';
			}
			if(col('47') == 1){
				$html .='<th>Featured Property <span>'.order_arrow('featured_property').'</span></th>';
			}
			if(col('50') == 1){
				$html .='<th>Askprice  <span>'.order_arrow('askprice').'</span></th>';
			}
			if(col('51') == 1){
				$html .='<th>Area <span>'.order_arrow('area').'</span></th>';
			}
			if(col('52') == 1){
				$html .='<th>Unit <span>'.order_arrow('unit').'</span></th>';
			}
			if(col('53') == 1){
				$html .='<th>Listing Agent Id <span>'.order_arrow('listing_agent_id').'</span></th>';
			}
			if(col('54') == 1){
				$html .='<th>Owner Id <span>'.order_arrow('owner_id').'</span></th>';
			}
			if(col('82') == 1){
				$html .='<th>Description Word Count <span>'.order_arrow('description').'</span></th>';
			}
			if(col('83') == 1){
				$html .='<th>Media Count</th>';
			}
			$html .='<th>Action</th>';
		$html .='</tr>';
	$html .='</thead>';
	return $html;
}
function property_table_tr($propertieslist){
	$html ='';
	foreach($propertieslist as $i => $property){
		$listing_type = (!empty($property->listing_type))? $property->listing_type : ''; 
		$project_type = '';
		if($listing_type =='Rental'){
			$project_type = 'LR';
		}
		if($listing_type =='Resale'){
			$project_type = 'LS';
		}
		if($listing_type =='Off plan'){
			$project_type = 'LN';
		}
		if(!empty($property->created_at)){
			$c_date =  date("y", strtotime($property->created_at));
			$project_type = $project_type.''.$c_date;
		}
		$country =get_country_id($property->country); 
		$html .='<tr>';
		$html .='<td><input value="'.$property->id.'" type="checkbox" url="'.url('/properties/'.$property->property_slug).'" edit-url="'.url('admin/properties/edit/'.Crypt::encryptString($property->id)).'" class="check_item" name="check_item" /></td>';
		if(col('24') == 1){
			if(iupcheck('update', 'property') == 1){
				$html .='<td><a href="'.url('admin/properties/edit/'.Crypt::encryptString($property->id)).'" target="_blank">'.$project_type.''. $property->id.'</a></td>';
			}else{
				$html .='<td>'.$project_type.''. $property->id.'</td>';
			}
		}
		if(col('25') == 1){
			$html .='<td style="width:40px">';
				$media_img_f = '';
				 $fmedia = Media::where(['module_id'=>$property->id, 'module_type'=>'property', 'featured'=> 1])->first();
				 if(!empty($fmedia->featured)){
					 if($fmedia->featured == 1){
						 if(!empty($fmedia->path)){
							 if(file_exists(public_path('upload/media/thumbnail/'.$fmedia->path))){
								$media_img_f =   url('/').'/public/upload/media/thumbnail/'.$fmedia->path;
							 }else{
								if(file_exists(public_path('upload/media/'.$fmedia->path))){
									$media_img_f =   url('/').'/public/upload/media/'.$fmedia->path;
								} 
							 }
						 }
					 }
				 }
				if($media_img_f != ''){
					$html .='<img class="img-responsive" src="'. $media_img_f .'" />';
				}else{
					$html .='No Featured Image';
				}
			$html .='</td>';
		}
		if(col('26') == 1){
			$property_name = (!empty($property->property_name))? $property->property_name : '';
			$html .='<td>';
			if(iupcheck('view', 'property') == 1){
			$html .='<a target="_blank" href="'. url($property->property_slug).'" target="_blank">'.$property_name.'</a>';
			}else{
			$html .=''.$property_name.'</td>';
			}
		}
		if(col('27') == 1){
			$html .='<td>';
			$html .=get_status($property->status);
			$html .='</td>';
		}
		$_code = (!empty($country->code))? $country->code : '';
		$_name = (!empty($country->name))? $country->name : '';
		if(col('28') == 1){
			$html .='<td>';
			$html .= $_code.' ('.$_name.')';
			$html .='</td>';
		}
		if(col('29') == 1){
			$html .='<td>';
				$listing_type = (!empty($property->listing_type))? $property->listing_type : '';
				$project_type = '';
				if($listing_type =='Rental'){
					$project_type = 'For Rent';
				}
				if($listing_type =='Resale'){
					$project_type = 'For Sale';
				}
				if($listing_type =='Off plan'){
					$project_type = 'New Project';
				}
				$html .=$project_type;
			$html .='</td>';
		}
		if(col('30') == 1){
			$html .='<td>';
			if(!empty($property->price)){
				$html .= $_code.' '.$property->price;
			}
			$html .='</td>';
		}
		if(col('31') == 1){
			$html .='<td>';
			if(!empty($property->bedroom)){
				$html .= bedroom($property->bedroom);
			}
			$html .='</td>';
		}
		if(col('32') == 1){
			$html .='<td>';
			if(!empty($property->area)){
				if(strpos($property->area, ',') !== false){
					$html .= $property->area;
				}else{
				   $html .= number_format($property->area);
				} 
			}
			$html .='</td>';
		}
		if(col('34') == 1){
			$html .='<td>';
			if(!empty($property->agent_id)){
				$full_name =getUserInfo($property->agent_id)->full_name;
				$image_icon = getUserInfo($property->agent_id)->image_icon;
					if(!empty($image_icon)){
						$agent_img = url('/').'/public/upload/members/'.$image_icon.'-s.webp';
					}else{
						$agent_img = url('/').'/public/upload/members/no-image.png';
					}
				if(!empty($full_name)){
					$html .='<div class="pl-0">';
						$html .='<img class="img-responsive img-circle" style="height: 40px;width: 40px;" src="'.$agent_img .'" />';
					$html .='</div>';
					$html .='<div class="p-0">';
						$html .=$full_name;
					$html .='</div>';
				}
			}
			$html .='</td>';
		}
		if(col('35') == 1){
			$owner_agreement = (!empty($property->owner_agreement))? $property->owner_agreement : '';
			$html .='<td>'.$owner_agreement.'</td>';
		}
		if(col('36') == 1){
		   $html .='<td align="center">';
		   if($property->featured_property == 1){
				$html .='<i style="font-size:20px;" class="fa fa-star" aria-hidden="true"></i>';
		   }else{
				$html .='<i style="font-size:20px;" class="fa fa-star-o" aria-hidden="true"></i>';
		   }
			$html .='</td>';
		}
		if(col('37') == 1){
			$dld_permit = (!empty($property->dld_permit))? $property->dld_permit : '';
			$html .='<td>'.$dld_permit.'</td>';
		}
		if(col('33') == 1){
			$building = (!empty($property->building))? $property->building : '';
			$html .='<td>'.$building.'</td>';
		}
		if(col('38') == 1){
			$_project_id = (!empty($property->project_id))? $property->project_id : '';
			$html .='<td>'.$_project_id.'</td>';
		}
		if(col('39') == 1){
			$listing_type = (!empty($property->listing_type))? $property->listing_type : '';
			$html .='<td>'.$listing_type.'</td>';
		}
		if(col('40') == 1){
			$bathrooms = (!empty($property->bathrooms))? $property->bathrooms : '';
			$html .='<td>'.$bathrooms.'</td>';
		}
		if(col('41') == 1){
			$title_deep =(!empty($property->title_deep))? $property->title_deep : '';
			$html .='<td>'.$title_deep.'</td>';
		}
		if(col('42') == 1){
			$spa_number = (!empty($property->Spa_number))? $property->Spa_number : '';
			$html .='<td>'.$spa_number.'</td>';
		}
		if(col('43') == 1){
			$from_duration = (!empty($property->from_duration))? $property->from_duration : '';
			$to_duration = (!empty($property->to_duration))? ' To '.$property->to_duration : '';
			$html .='<td>'.$from_duration.''.$to_duration.'</td>';
		}
		if(col('44') == 1){
			$availability_type = (!empty($property->availability_type))? $property->availability_type : '';
			$html .='<td>'.$availability_type.'</td>';
		}
		if(col('45') == 1){
			$user_id = (!empty($property->user_id))? $property->user_id : '';
			$html .='<td>'.$user_id.'</td>';
		}
		if(col('46') == 1){
			$html .='<td>';
					$media_img_f = '';
					 $fmedia = Media::where(['module_id'=>$property->id, 'module_type'=>'property', 'featured'=> 1])->first();
					 if(!empty($fmedia->featured)){
						 if($fmedia->featured == 1){
							 if(!empty($fmedia->path)){
								 if(file_exists(public_path('upload/developers/'.$fmedia->path))){
									$media_img_f =   url('/').'/public/upload/developers/'.$fmedia->path;
								 }else{
									if(file_exists(public_path('upload/developers/'.$fmedia->path))){
									$media_img_f =   url('/').'/public/upload/developers/'.$fmedia->path;
									} 
								 }
							 }
						 }
					 }
					if($media_img_f != ''){
						$html .='<img class="img-responsive" src="'. $media_img_f .'" />';
					}else{
						$html .='No Developer Image';
					}
			$html .='</td>';
		}
		if(col('47') == 1){
			$html .='<td>';
			if(!empty($property->featured_property)){
				if($property->featured_property == 1){
					$html .='<i style="font-size:20px;" class="fa fa-star" aria-hidden="true"></i>';
				}else{
					$html .='<i style="font-size:20px;" class="fa fa-star-o" aria-hidden="true"></i>';
				}
			}
			$html .='</td>';
		}
		if(col('50') == 1){
			$html .='<td>'; 
			if(!empty($property->askprice)){
				if($property->askprice == 'yes'){
					$html .= 'Yes';
				}else{
					$html .= 'No';
				}
			}
			$html .='</td>';
		}
		if(col('51') == 1){
			$html .='<td>';
			if(!empty($property->area)){
				if(strpos($property->area, ',') !== false) {
					$html .= $property->area;
				}else{
				   $html .= number_format($property->area);
				} 
			}
			$html .='</td>';
		}
		if(col('52') == 1){
			$unit = (!empty($property->unit))? $property->unit : '';
			$html .='<td>'.$unit.'</td>';
		}
		if(col('53') == 1){
			$listing_agent_id=(!empty($property->listing_agent_id))? $property->listing_agent_id : '';
			$html .='<td>'.$listing_agent_id.'</td>';
		}
		if(col('54') == 1){
			$owner_id = (!empty($property->owner_id))? $property->owner_id : '';
			$html .='<td>'.$owner_id.'</td>';
		}
		if(col('82') == 1){
			$html .='<td>';
			if(!empty($property->description)){
				$html .= str_word_count(strip_tags($property->description));
			}
			$html .='</td>';
		}
		if(col('83') == 1){
			$html .='<td>';
			$p_ids = array();
			if(!empty($property->gallery_media_ids)){
				$mids = $property->gallery_media_ids;
				if (strpos($mids, ',') !== false) {
					$p_ids = explode(",",$mids);
				}else{
					$p_ids[] = $mids;
				}
				$html .= count($p_ids);
			}
		$html .='</td>';
		}
		$html .='<td class="text-center" style="width: 90px;">';
			if(iupcheck('remove', 'property') == 1){
				$html .='<a href="'.url('admin/properties/delete/'.Crypt::encryptString($property->id)).'" class="delete_item"><span class="text-start"><svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>	</svg></span></a> ';
			}	
			if(iupcheck('update', 'property') == 1){
				$html .='<a style="margin-left:10px;" href="'.url('admin/properties/edit/'.Crypt::encryptString($property->id)).'" class="link"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>';
			}
		$html .='</td>';
		$html .='</tr>';
	}
	return $html;
}
function project_table_thead(){
	$html ='';
	$html .='<thead>';
		$html .='<tr>';
			$html .='<th class="p-0 no-sort text-center"><input type="checkbox" class="checkall" name="checkall" /></th>';
			if(col('55') == 1){
				$html .='<th>ID <span>'.order_arrow('id', 'desc').'</span></th>';
			}
			if(col('56') == 1){
				$html .='<th width="80">Picture </th>';
			}
			if(col('58') == 1){
				$html .='<th>Status <span>'.order_arrow('status').'</span></th>';
			}
			if(col('59') == 1){
				$html .='<th width="100">Full Location</th>';
			}
			if(col('57') == 1){
				$html .='<th width="100">Project Name <span>'.order_arrow('ProjectName').'</span></th>';
			}
			if(col('65') == 1){
				$html .='<th width="100">Agent <span>'.order_arrow('agent_id').'</span></th>';
			}
			if(col('84') == 1){
				$html .='<th>Description Word Count <span>'.order_arrow('Description').'</span></th>';
			}
			if(col('85') == 1){
				$html .='<th>Media Count</th>';
			}
			if(col('67') == 1){
				$html .='<th>Featured (Agent) <span>'.order_arrow('featured_property').'</span></th>';
			}
			if(col('68') == 1){
				$html .='<th>DLD Permit <span>'.order_arrow('dld_permit').'</span></th>';
			}
			if(col('60') == 1){
				$html .='<th>Sale/Rent <span>'.order_arrow('listing_type').'</span></th>';
			}
			if(col('61') == 1){
				$html .='<th>Price <span>'.order_arrow('price').'</span></th>';
			}
			if(col('62') == 1){
				$html .='<th>Beds <span>'.order_arrow('bedroom').'</span></th>';
			}
			if(col('63') == 1){
				$html .='<th>Plot <span>'.order_arrow('area').'</span></th>';
			}
			if(col('64') == 1){
				$html .='<th>BUA <span>'.order_arrow('BuildingName').'</span></th>';
			}
			if(col('66') == 1){
				$html .='<th>Agreement <span>'.order_arrow('owner_agreement').'</span></th>';
			}
			if(col('69') == 1){
				$html .='<th>Project Id <span>'.order_arrow('id').'</span></th>';
			}
			if(col('70') == 1){
				$html .='<th>Listing Type <span>'.order_arrow('listing_type').'</span></th>';
			}
			if(col('72') == 1){
				$html .='<th>Title Deep <span>'.order_arrow('title_deep').'</span></th>';
			}
			if(col('73') == 1){
				$html .='<th>Spa Number <span>'.order_arrow('Spa_number').'</span></th>';
			}
			if(col('74') == 1){
				$html .='<th>Duration <span>'.order_arrow('from_duration').'</span></th>';
			}
			if(col('75') == 1){
				$html .='<th>Availability Type <span>'.order_arrow('availability_type').'</span></th>';
			}
			if(col('76') == 1){
				$html .='<th>User Id <span>'.order_arrow('user_id').'</span></th>';
			}
			if(col('77') == 1){
				$html .='<th style="min-width: 100px;display: block;">Developer </th>';
			}
			if(col('78') == 1){
				$html .='<th>Featured Property <span>'.order_arrow('featured_project').'</span></th>';
			}
			if(col('81') == 1){
				$html .='<th>Askprice <span>'.order_arrow('askprice').'</span></th>';
			}							
			if(col('86') == 1){
				$html .='<th>Project Number <span>'.order_arrow('ProjectNumber').'</span></th>';
			}
			$html .='<th>Action</th>';
		$html .='</tr>';
	$html .='</thead>';
	
	return $html;
}

function project_table_tr($propertieslist){
	$html ='';
	foreach($propertieslist as $i => $property){
		$listing_type = (!empty($property->listing_type))? $property->listing_type : ''; 
		$project_type = '';
		if($listing_type =='Rental'){
			$project_type = 'LR';
		}
		if($listing_type =='Resale'){
			$project_type = 'LS';
		}
		if($listing_type =='Off plan'){
			$project_type = 'LN';
		}
		if(!empty($property->created_at)){
			$c_date =  date("y", strtotime($property->created_at));
			$project_type = $project_type.''.$c_date;
		}
		$country = Country::where(['status' => 1, 'id' => $property->country])->first(); 

		$html .='<tr>';
		$html .='<td><input type="checkbox" url="'.url('/new-project/in-dubai/'.$property->project_slug).'" edit-url="'.url('admin/projects/edit/'.Crypt::encryptString($property->id)).'" class="check_item" name="check_item" value="'.$property->id .'" /></td>';
		if(col('55') == 1){
			if(iupcheck('update', 'project') == 1){
				$html .='<td><a href="'.url('admin/projects/edit/'.Crypt::encryptString($property->id)).'" target="_blank">'.$project_type .' '. $property->id .'</td>';
			}else{
				$html .='<td>'.$project_type .' '. $property->id .'</td>';
				}
		}
		if(col('56') == 1){
		$html .='<td>';
			$media_img_f = '';
			 $fmedia = Media::where('module_id', $property->id)->where('featured', 1)->first();
			 if(!empty($fmedia->featured)){
				 if($fmedia->featured == 1){
					 if(!empty($fmedia->path)){
						 if(file_exists(public_path('upload/media/thumbnail/'.$fmedia->path))){
							$media_img_f =   url('/').'/public/upload/media/thumbnail/'.$fmedia->path;
						 }
					 }
				 }
			 }
			if($media_img_f != ''){
				$html .= '<img class="img-responsive" src="'. $media_img_f .'" />';
				}else{
					$html .= 'No Featured Image';
				}
			$html .='</td>';
		}
		if(col('58') == 1){
		
		$html .='<td>
			<div class="w-100 text-center">';
				$html .= get_status($property->status);
			$html .='</div>';
			$html .='<div class="w-100 text-center">';
				if(!empty($property->verified)){ 
					$html .= ($property->verified == 1)? '<span style="color:green">Verified</span>' : '<span style="color:red">Not Verified</span>'; 
				}else{
					$html .= '<span style="color:red">Not Verified</span>';
				}
			$html .='</div>
		</td>';
		}
		if(col('59') == 1){
			$html .='<td>';
			$html .= (!empty($country->code))? $country->code : '';
			$html .=' (';
			$html .=(!empty($country->name))? $country->name : '';
			$html .=')</td>';
		}
		if(col('57') == 1){
			$html .='<td class="project_name">';
			$commu = (!empty($property->BuildingName))? $property->BuildingName : '';
			if(!empty($property->city_id)){
				$cid = get_community_data($property->city_id);
				$commu = str_replace(' ', '-', strtolower($cid['name']));
			}
			if(iupcheck('view', 'project') == 1){
				$html .='<a target="_blank" href="'. url('/dubai/'.$commu.'/'. $property->project_slug).'" target="_blank">'.$property->ProjectName .'</a>';
			}else{
				$html .=''.$property->ProjectName .'</td>';
			}
		}
		if(col('65') == 1){
		$html .='<td class="agent">';
			$full_name =@getUserInfo(@$property->agent_id)->full_name;
			$image_icon = @getUserInfo(@$property->agent_id)->image_icon;
				if(!empty($image_icon)){
					$agent_img = url('/').'/public/upload/members/'.$image_icon.'-s.jpg';
				}else{
					$agent_img = url('/').'/public/upload/members/no-image.png';
				}
			if(!empty($full_name)){
			$html .='<div class="col-sm-6 pl-0">
				<img class="img-responsive img-circle" style="height: 40px;width: 40px;" src="'.$agent_img .'" />
			</div>
			<div class="col-sm-6 p-0">'.$full_name .'
			</div>';
			}
		$html .='</td>';
		}
		if(col('84') == 1){
			$html .='<td class="text-center desc_count">';
			
			if(!empty($property->Description)){
				$html .= str_word_count(strip_tags($property->Description));
			}
			$html .='</td>';
		}
		if(col('85') == 1){
			$html .='<td class="text-center media_count">';
			$p_ids = array();
			if(!empty($property->gallery_media_ids)){
				$mids = $property->gallery_media_ids;
				if (strpos($mids, ',') !== false) {
					$p_ids = explode(",",$mids);
				}else{
					$p_ids[] = $mids;
				}
				$html .= count($p_ids);
			}
			$html .='</td>';
		}
		if(col('67') == 1){
			$html .='<td align="center" class="featured"><i style="font-size:20px;" class="fa fa-star-o" aria-hidden="true"></i></td>';
		}
		if(col('68') == 1){
			$html .='<td class="dld_permit">'.$property->dld_permit .'</td>';
		}
		if(col('60') == 1){
			$html .='<td class="listing_type">'.$property->listing_type .'</td>';
		}
		if(col('61') == 1){
		$html .='<td class="price">';
			if(!empty($property->price)){
				if(strpos($property->price, ',') !== false) {
					$html .= 'AED '.$property->price;
				}else{
				   //$html .= 'AED '.number_format($property->price);
				   $html .= 'AED '.$property->price;
				} 
			}else{
				$html .= 'Ask Price';
			}
		$html .='</td>';
		}
		if(col('62') == 1){
			$html .='<td class="bedroom">'. bedroom($property->bedroom) .'</td>';
		}
		if(col('63') == 1){
			$html .='<td class="area">';
			if(!empty($property->area)){
				if(strpos($property->area, ',') !== false) {
					$html .= $property->area;
				}else{
					//echo number_format($property->area);
					$html .= $property->area;
				} 
			}
		$html .='</td>';
		}
		if(col('64') == 1){
			$html .='<td class="bua">'.$property->BuildingName .'</td>';
		}
		if(col('66') == 1){
			$html .='<td class="Agreement">'.$property->owner_agreement .'</td>';
		}
		if(col('69') == 1){
			$html .='<td class="listingID">'.$property->id .'</td>';
		}
		if(col('70') == 1){
			$listing_type = '';
			if(!empty($property->listing_type)){
				if($property->listing_type == 'Off plan'){ $listing_type = 'New Development'; }else{ $listing_type = $property->listing_type; }
			}
			$html .='<td class="listing_type">'.$listing_type .'</td>';
		}
		if(col('72') == 1){
			$html .='<td class="title_deep">'.$property->title_deep .'</td>';
		}
		if(col('73') == 1){
			$html .='<td class="Spa_number">'.$property->Spa_number .'</td>';
		}
		if(col('74') == 1){
			$html .='<td class="duration">'.$property->from_duration .' To '. $property->to_duration .'</td>';
		}
		if(col('75') == 1){
			$html .='<td class="availability_type">'.$property->availability_type .'</td>';
		}
		if(col('76') == 1){
			$html .='<td class="user_id">'.$property->user_id .'</td>';
		}
		if(col('77') == 1){
			$html .='<td class="developer">';
				$s_country = (!empty($_COOKIE['country']))? $_COOKIE['country'] : 250;
				if($s_country == 250){
					$developer = Internationaldevelopers::where('id', $property->developer_id)->first();   
				}else{
					$developer = Developers::where('status','1')->where('id', $property->developer_id)->first();  
				}
				if(!empty($developer->image)){ 
					if(file_exists(public_path('/upload/developers/'.$developer->image.'.webp'))){
						$developer_img = 'developers/'.$developer->image.'.webp';
					}else{
						$developer_img = 'developers/'.$developer->image.'.jpg';
					}
				}else{ 
					$developer_img = 'no-image.png'; 
				}
				$html .='<div class="col-sm-6 pl-0">
					<img class="img-responsive img-circle" style="height: 40px;width: 40px;" src="'. url('/public/upload/'.$developer_img).'" />
				</div>
				<div class="col-sm-6 p-0">
					<span class="w-100">';
					$html .=(!empty($developer->name))? $developer->name: '';
					$html .='</span>
				</div>
		</td>';
		}
		if(col('78') == 1){
			$html .='<td class="featured_project">';
			if(!empty($property->featured_project)){
				if($property->featured_project == 1){
					$html .= 'Yes';
				}else{
					$html .= 'No';
				}
			}
			$html .='</td>';
		}
		if(col('81') == 1){
			$html .='<td class="askprice">';
			if(!empty($property->askprice)){
				if($property->askprice == 'yes'){
					$html .= 'Yes';
				}else{
					$html .= 'No';
				}
			}
			$html .='</td>';
		}							
		if(col('86') == 1){
			$html .='<td>'.$property->ProjectNumber .'</td>';
		}
		$html .='<td valign="center" style="width: 90px;" class="pr-15">';
			$msg = 'Are you sure? You will not be able to recover this user and related properties data.';
			if(iupcheck('remove', 'project') == 1){
				$html .='<span class="text-start pr-20"><a class="pl-20" href="'.url('admin/projects/delete/'.Crypt::encryptString($property->id)) .'" onclick="return confirm('.$msg.')"><svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.49988 4.99984H3.16654M3.16654 4.99984H16.4999M3.16654 4.99984V16.6665C3.16654 17.1085 3.34214 17.5325 3.6547 17.845C3.96726 18.1576 4.39118 18.3332 4.83321 18.3332H13.1665C13.6086 18.3332 14.0325 18.1576 14.3451 17.845C14.6576 17.5325 14.8332 17.1085 14.8332 16.6665V4.99984H3.16654ZM5.66654 4.99984V3.33317C5.66654 2.89114 5.84214 2.46722 6.1547 2.15466C6.46726 1.8421 6.89118 1.6665 7.33321 1.6665H10.6665C11.1086 1.6665 11.5325 1.8421 11.8451 2.15466C12.1576 2.46722 12.3332 2.89114 12.3332 3.33317V4.99984M7.33321 9.1665V14.1665M10.6665 9.1665V14.1665" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></span>';
			}
			if(iupcheck('update', 'project') == 1){
				$html .='<span class="text-end f-right"><a href="'.url('admin/projects/edit/'.Crypt::encryptString($property->id)) .'" class="link"><svg width="16" height="15" viewBox="0 0 16 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 13.9999H14.75M11.375 1.62493C11.6734 1.32656 12.078 1.15894 12.5 1.15894C12.7089 1.15894 12.9158 1.20009 13.1088 1.28004C13.3019 1.36 13.4773 1.47719 13.625 1.62493C13.7727 1.77266 13.8899 1.94805 13.9699 2.14108C14.0498 2.33411 14.091 2.54099 14.091 2.74993C14.091 2.95886 14.0498 3.16574 13.9699 3.35877C13.8899 3.5518 13.7727 3.72719 13.625 3.87493L4.25 13.2499L1.25 13.9999L2 10.9999L11.375 1.62493Z" stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a></span>';
			}
		$html .='</td>';
		$html .='</tr>';
	}
	return $html;
}

function order_arrow($column, $order=null){
	$asc = '<svg width="16" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 5V19M12 19L19 12M12 19L5 12" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	$desc='<svg width="16" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 19V5M12 5L5 12M12 5L19 12" stroke="#101828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
	$id_arrow = '<a class="link" href="?'.$column.'=desc">'.$asc.'</a>';
	if(!empty($order)){
		if($order == 'desc'){
			$id_arrow = '<a class="link" href="?'.$column.'=asc">'.$desc.'</a>';
		}
	}
	if(!empty($_REQUEST[$column])){
		if($_REQUEST[$column] == 'asc'){
			$id_arrow = '<a class="link" href="?'.$column.'=desc">'.$asc.'</a>';
		}
		if($_REQUEST[$column] == 'desc'){
			$id_arrow = '<a class="link" href="?'.$column.'=asc">'.$desc.'</a>';
		}
	}
	return $id_arrow;
}
function get_status($st){
    $res = '';
    if($st == 0){
        $res = '<i style="color:black; font-size:9px;" class="fa fa-circle" aria-hidden="true"></i> &nbsp; Not Active';
    }
    if($st == 1){
        $res = '<i style="color:green; font-size:9px;" class="fa fa-circle" aria-hidden="true"></i> &nbsp; Active';
    }
    if($st == 2){
        $res = '<i style="color:black; font-size:9px;" class="fa fa-circle" aria-hidden="true"></i> &nbsp; Draft';
    }
    if($st == 3){
        $res = '<i style="color:black; font-size:9px;" class="fa fa-circle" aria-hidden="true"></i> &nbsp; Content creation';
    }
    if($st == 4){
        $res = '<i style="color:black; font-size:9px;" class="fa fa-circle" aria-hidden="true"></i> &nbsp; SOLD / Rented';
    }
    if($st == 5){
        $res = '<i style="color:black; font-size:9px;" class="fa fa-circle" aria-hidden="true"></i> &nbsp; Archived';
    }
    // &nbsp;<i class="fa fa-angle-down" aria-hidden="true"></i>
    return $res.' &nbsp;';
}
function iupchk($user_id, $cta_key, $module){
	$iup = Permission_individual::where(['user_id'=> $user_id,'cta_key'=> $cta_key,'module'=> $module])->first();
	$value = 0;
	if(!empty($iup->value)){
		$value = $iup->value;
	}
	return $value;
}
function iupcheck($cta_key, $module){
	$user_id = Auth::User()->id;
	$iup = Permission_individual::where(['user_id'=> $user_id,'cta_key'=> $cta_key,'module'=> $module])->first();
	$value = 0;
	if(!empty($iup->value)){
		$value = $iup->value;
	}
	return $value;
}