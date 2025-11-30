<footer class="footer inverse-wrapper" id="top-footer" style="margin-bottom: 23px;">
    <div class="container our_global">
      <div class="row">
        <div class="foot_signup">
       @if(getcong('signup_newslatter') == 1)
      	<div class="signupform">
    		<div class="heading">SUBSCRIBE TO OUR NEWSLETTER</div>
    		<div class="signupform_data pt-10">
    		@if(Session::has('flash_message_subscribe'))  		
                <button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_newslatter">On Success</button>
            	<div class="modal fade" id="on_success_newslatter" tabindex="-1" aria-labelledby="on_success_newslatter" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                                <div class="modal-title">{{ Session::get('flash_message_subscribe') }}</div>
                            </div>
                            <div class="modal-body">
                                <div class="row p-0">
                                    <div class="col-10">
                                        <h4>Yo've successfully subscribed to our newsletter.</h4>
                                        <div class="text-left">
                                            <button type="button" class="btn bg-black text-white pull-left" data-bs-dismiss="modal" aria-label="Close">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
			@endif
    		@if(Session::has('error_flash_message'))
			    <button style="display:none" id="on_success" data-bs-toggle="modal" data-bs-target="#on_success_newslatter">On Fail</button>
            	<div class="modal fade" id="on_success_newslatter" tabindex="-1" aria-labelledby="on_success_newslatter" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                                <div class="modal-title">Something Went Wrong..</div>
                            </div>
                            <div class="modal-body">
                                <div class="row p-0">
                                    <div class="col-10">
                                        <h4>{{ Session::get('error_flash_message') }}</h4>
                                        <div class="text-left">
                                            <button type="button" class="btn bg-black text-white pull-left" data-bs-dismiss="modal" aria-label="Close">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    		@endif
    		
    		{!! Form::open(array('url' => array('subscribe'),'name'=>'search_form','id'=>'newsletter-form','role'=>'form')) !!}   
            <meta name="_token" content="{!! csrf_token() !!}"/>
              <div class="newsletter news_button">
                <input class="float_input" type="text" name="email" id="email_id" placeholder="Enter your e-mail address" required>
              </div>
              <button type="submit" class="btn btn-default btn_float">SIGN UP <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
            {!! Form::close() !!}
            </div>
        </div>
        @endif
        <div class="clearfix"></div>
        @if(getcong('address_footer') == 1)
        <div class="col-sm-6 col-md-offset-1">
            <div class="contact-info d-flex">
                <i class="icon-location stay_let"></i> 
                <span class="address">Address<br>{{getcong('contact_us_address')}}</span>
            </div>
        </div>
        @endif
        @if(getcong('telephone_footer') == 1)
        <div class="col-sm-5">
            <div class="contact-info d-flex">
                <i class="icon-phone stay_let"></i> 
                <span class="address">Telephone <br />{{getcong('contact_us_phone')}}</span>
            </div>
        </div>
        @endif
        <div class="clearfix"></div>
        
        </div> 

      </div>
	  <div class="row footer_menu_item">
	  @if(getcong('footer_col1_status') == 1)
	  <div class="col-sm-3 col-xs-6">
	  <strong>{{getcong('footer_col1_title')}}</strong>
	  <ul class="list-unstyled">
      <?php
          $col_link = getcong('footer_widget1_link');
          if(!empty($col_link)){
            $res = json_decode($col_link, TRUE);
            foreach($res as $re){
                echo '<li><a href="'.$re['url'].'">'.$re['title'].'</a></li>';
            }
          }
      ?>
      </ul>
	  </div>
	  @endif
	  @if(getcong('footer_col2_status') == 1)
	  <div class="col-sm-3 col-xs-6">
	  <strong>{{getcong('footer_col2_title')}}</strong>
	  <ul class="list-unstyled">
	  <?php
          $col_link = getcong('footer_widget2_link');
          if(!empty($col_link)){
            $res = json_decode($col_link, TRUE);
            foreach($res as $re){
                echo '<li><a href="'.$re['url'].'">'.$re['title'].'</a></li>';
            }
          }
      ?>
	  </ul>
	  </div>
	  @endif
	  @if(getcong('footer_col3_status') == 1)
	  <div class="col-sm-3 col-xs-6">
	  <strong>{{getcong('footer_col3_title')}}</strong>
	  <ul class="list-unstyled">
	  <?php
          $col_link = getcong('footer_widget3_link');
          if(!empty($col_link)){
            $res = json_decode($col_link, TRUE);
            foreach($res as $re){
                echo '<li><a href="'.$re['url'].'">'.$re['title'].'</a></li>';
            }
          }
      ?>
	  </ul>
	  </div>
	  @endif
	  @if(getcong('footer_col4_status') == 1)
	  <div class="col-sm-3 col-xs-6">
	  <strong>{{getcong('footer_col4_title')}}</strong>
	  <ul class="list-unstyled">
	  <?php
          $col_link = getcong('footer_widget4_link');
          if(!empty($col_link)){
            $res = json_decode($col_link, TRUE);
            foreach($res as $re){
                echo '<li><a href="'.$re['url'].'">'.$re['title'].'</a></li>';
            }
          }
      ?>
	  </ul>
	  </div>
	  @endif
	  </div>
    </div>
    <div class="sub-footer">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
              <p class="pull-left">{{getcong('site_copyright')}}</p>
          </div>
          <div class="col-md-4">
 			    <p class="text-center">Website Design & Developed By : <a href="https://digitalemantra.com/" target="_blank">DigitaleMantra</a></p>
          </div>
          <div class="col-md-4">
            <ul class="social text-right">
              <li><a target="_blank" href="https://twitter.com/ae_acasa"><i class="icon-s-twitter"></i></a></li>
              <li><a target="_blank" href="https://www.facebook.com/dluxuryhomesmumbai"><i class="icon-s-facebook"></i></a></li>
              <li><a target="_blank" href="https://www.linkedin.com/company/14414645/admin/"><i class="icon-s-linkedin"></i></a></li>
			  <li><a target="_blank" href="https://www.youtube.com/channel/UCH8sUS6ZOnFNi2m8TlOEa7A/featured?disable_polymer=1"><i class="icon-s-youtube"></i></a></li>
              <li><a target="_blank" href="https://www.instagram.com/luxuryhomes_mumbai/"><i class="icon-s-instagram"></i></a></li>
                                 
            </ul>
          </div>
        </div>
      </div>
    </div>
  </footer>
<button style="display:none;" id="popup_subs_btn" type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#mypopup_subs">Open Modal</button>  
<div id="mypopup_subs" class="modal fade" role="dialog" aria-hidden="false">
  <div class="modal-dialog modal-sm">
    <!-- Modal content-->
    <div class="modal-content" style="border-radius: 0; margin-top:100px">
      <div class="modal-header" style="border:0px;">
        <button type="button" class="close" data-dismiss="modal">×</button>
      </div>
      <div class="modal-body text-center">
          <h2 class="heading" style="text-transform: uppercase;font-size: 14px;margin: 0 0px 10px 0;">Subscribe <br>To our newsletter</h2>
			{!! Form::open(array('url'=>'subscribe','method'=>'POST', 'name'=>'search_form', 'id'=>'newsletter-form1')) !!}
				<input style="border: 1px solid #ccc;width:88%;" class="float_input sub-inp" type="text" name="email" id="email_id1" placeholder="your email address" required="">
				<button style="border: 1px solid #ccc;margin: 0;border-left: 0;padding: 2px 8px !important;float: right;" type="submit" class="btn-default btn_float sum-but"><i style="font-size: 34px;" class="fa fa-angle-right" aria-hidden="true"></i>
				</button>
				<div class="modal-subscribe-info modal-subscribe-info--light">
					<label for="form-accept" style="color:#000; font-size:12px;"><input type="checkbox" required="">
							  I accept the <a style="color:#000; font-size:12px;" href="{{ url('/privacy')}}" target="_blank">Privacy &amp; Cookies Policy</a> and <a style="color:#000; font-size:12px;" href="{{ url('/term')}}" target="_blank">Terms &amp; Conditions</a> *
					</label>
				</div>
			{!! Form::close() !!}
      </div>
    </div>
  </div>
</div>
  
  <div id="myModal_inquire" class="modal fade" role="dialog">
  <div class="modal-dialog">
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Inquire Now</h4>
        </div>
        {!! Form::open(array('url'=>'agentscontact','method'=>'POST', 'id'=>'agent_contact_form')) !!}
        <div class="modal-body">
			<input type="hidden" name="property_id" value="{{(!empty($property->id))? $property->id : ''}}">
			<input type="hidden" name="agent_id" value="{{(!empty($agent->id))? $agent->id : 0}}">
			<input type="hidden" name="subject" value="Agent Form Enquery - Luxiador" />
			<input type="text" placeholder="Name *" name="name" required> 
			<input type="email" placeholder="Email *" name="email" required> 
			<input type="text" id="phone" name="phone" placeholder="Phone" style="margin-bottom: 10px !important;" required>
			<textarea id="message" name="message" placeholder="Your Message *" style="height: auto;padding: 8px 13px;margin-bottom: 0px;min-height: 100px;" required></textarea>
        </div>
        <div class="modal-footer">
            <input type="hidden" name="g-recaptcha-response" id="recaptcha" />
            <button type="submit" class="btn btn-outline btn-blue pull-right">Submit <i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
        {!! Form::close() !!}
      </div>
    </div>
  </div>
  
  <div id="myDIV2" class="myDIV2 hide">
	<div class="container float_boar_sec">
	    <div class="row">
	    <div class="col-xs-4 col-sm-4 border-right text-center">
	        <a href="https://web.whatsapp.com/send?phone=+971 55 827 1452&text=I am interested in property. Please contact me with more information." class="book_whats whatsapp_link" target="_blank"><i class="fa fa-whatsapp"></i></a>
	    </div> 
	    <div class="col-xs-4 col-sm-4 border-right text-center">
	        <a href="tel:+(91) 9982 417 862" class="teli_call"><i class="fa fa-phone-square" aria-hidden="true"></i></a>
	    </div> 
	    <div class="col-xs-4 col-sm-4 text-center">
	        <a type="button" data-toggle="modal" data-target="#myModal_inquire" id="search_icon_btn" class="book_btn"><i class="fa fa-calendar-check-o" aria-hidden="true"></i></a>
	    </div>
	     </div>
	 </div> 
  </div>