<!doctype html> 
<html>
   <head>
      <meta charset="utf-8">
      <title>Dluxury Homes </title>
      <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
   
     <!-- font -->
     <link href="https://fonts.googleapis.com/css?family=Titillium+Web:300,400,600,700" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css?family=Nunito&display=swap" rel="stylesheet">
   </head>
   <body>
      <div style="margin:auto;background: #f7f7f7; float:left;  margin-top: 2px;padding:2px 0; border: 2px solid #cea8aa;
    border-radius: 10px;">
      <table  align="center;" border="0" style="margin:auto; width:100%; text-align:center;font-size: 15px;color: #666;">
         <tr>
            <td align="center" colspan="2" style="background-color:#eaeaea; border-radius: 8px 8px 0 0; padding: 7px 0;">
               	<a href="{{ url('/') }}" target="_blank">
					<img src="{{ URL::asset('public/assets/logo.webp') }}" alt="" style="width:120px;height:30px;">
				</a>
            </td>
         </tr>
         <tr>
            <td colspan="2">
               <h2 style="text-align:center;">We are glad you are here </h2>
            </td>
         </tr>
          <tr>
            <td colspan="2">
               <p style="text-align:center;">Hi  <b>@if(!empty($data['name']))
               {{ $data['name'] }}
               @else
                 {{ $data['email'] }}
               @endif </b>,</p>
              
            </td>
         </tr>
        
         <tr>
            <td colspan="2" align="center">
            Email :  {{ $data['email'] }}
            <br/>  
            </td>
         </tr>
		 <?php if(!empty($data['phone'])){ ?>
         <tr>
            <td colspan="2" align="center">
            Phone :  {{ $data['phone'] }}
            <br/>  
            </td>
         </tr>
		 <?php } ?>
         <tr>
             <p>
                <?php 
                if($data['message']) {
                    	echo	 $data['message'] ;
                   }
                   ?>
                </p>
         </tr>
       
          <tr>
            <td align="center" colspan="2" style="background-color:#eaeaea; border-radius:0px 0px 8px 8px; padding: 7px 0;">
			<a href="{{ url('/') }}" target="_blank">
				<img src="{{ URL::asset('public/assets/logo.png.webp') }}" alt="" style="width: 108px;height:26px;">
			</a>
            </td>    
         </tr>
      </table>
   </div>
   </body>
</html>